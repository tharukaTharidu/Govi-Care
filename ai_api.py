
from pathlib import Path
from contextlib import asynccontextmanager
from io import BytesIO

import numpy as np
import tensorflow as tf

from PIL import Image, UnidentifiedImageError
from fastapi import FastAPI, UploadFile, File, Form, HTTPException
from fastapi.middleware.cors import CORSMiddleware


# ==========================================
# GOVICARE - MODEL CONFIGURATION
# ==========================================

BASE_DIR = Path(__file__).resolve().parent

MODEL_PATHS = {
    "corn": BASE_DIR / "models" / "corn" / "best_model.keras",
    "tomato": BASE_DIR / "models" / "tomato" / "fine_tuned_model.keras",
    "brinjal": BASE_DIR / "models" / "brinjal" / "recovery_best_model.keras",
}

CROP_CLASSES = {
    "corn": [
        "Cercospora_leaf_spot Gray_leaf_spot",
        "Common_rust",
        "Northern_Leaf_Blight",
        "healthy",
    ],

    "tomato": [
        "Bacterial_spot",
        "Early_blight",
        "Late_blight",
        "Leaf_Mold",
        "Septoria_leaf_spot",
        "Spider_mites Two-spotted_spider_mite",
        "Target_Spot",
        "Tomato_Yellow_Leaf_Curl_Virus",
        "Tomato_mosaic_virus",
        "healthy",
    ],

    "brinjal": [
        "Bacterial_Blight",
        "Bacterial_Leaf_Spot",
        "Bacterial_Wilt",
        "Cercospora_Leaf_Spot",
        "Healthy",
        "Little_Leaf",
        "Mosaic_Virus",
        "Powdery_Mildew",
    ],
}


# ==========================================
# LOAD ALL THREE AI MODELS
# ==========================================

@asynccontextmanager
async def lifespan(app: FastAPI):

    print("\n===================================")
    print("GOVICARE AI - LOADING MODELS")
    print("===================================")

    app.state.models = {}

    for crop, model_path in MODEL_PATHS.items():

        if not model_path.exists():
            raise FileNotFoundError(
                f"Model file not found: {model_path}"
            )

        print(f"Loading {crop} model...")

        model = tf.keras.models.load_model(
            model_path,
            compile=False
        )

        expected_classes = len(CROP_CLASSES[crop])
        actual_classes = model.output_shape[-1]

        if actual_classes != expected_classes:
            raise ValueError(
                f"{crop} model output mismatch: "
                f"Expected {expected_classes}, got {actual_classes}"
            )

        app.state.models[crop] = model

        print(f"{crop.capitalize()} model loaded successfully!")

    print("===================================")
    print("ALL GOVICARE MODELS READY")
    print("===================================\n")

    yield

    app.state.models.clear()
    print("GoviCare AI stopped.")


app = FastAPI(
    title="GoviCare AI API",
    description="Plant disease prediction API",
    version="1.0.0",
    lifespan=lifespan
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=False,
    allow_methods=["*"],
    allow_headers=["*"],
)


# ==========================================
# HEALTH CHECK
# ==========================================

@app.get("/")
def home():

    return {
        "message": "GoviCare AI API is running",
        "available_crops": list(CROP_CLASSES.keys())
    }


@app.get("/health")
def health_check():

    loaded_models = list(app.state.models.keys())

    return {
        "status": "healthy" if len(loaded_models) == 3 else "loading",
        "loaded_models": loaded_models
    }


# ==========================================
# IMAGE PREPROCESSING
# ==========================================

def preprocess_image(image_bytes):

    try:
        image = Image.open(BytesIO(image_bytes))
        image = image.convert("RGB")

        # Center-crop to square to preserve aspect ratio before resizing
        w, h = image.size
        side = min(w, h)
        left = (w - side) // 2
        top = (h - side) // 2
        image = image.crop((left, top, left + side, top + side))

        image = image.resize((224, 224), Image.Resampling.BILINEAR)

        # IMPORTANT:
        # Keep raw pixel values between 0 and 255.
        # Do NOT divide by 255.
        # Do NOT use MobileNetV2 preprocess_input.

        image_array = np.asarray(
            image,
            dtype=np.float32
        )

        image_array = np.expand_dims(
            image_array,
            axis=0
        )

        return image_array

    except (UnidentifiedImageError, OSError, ValueError):
        raise HTTPException(
            status_code=400,
            detail="Invalid image file."
        )


# ==========================================
# DISEASE PREDICTION
# ==========================================

@app.post("/predict")
async def predict_disease(
    crop: str = Form(...),
    file: UploadFile = File(...)
):

    crop = crop.strip().lower()

    if crop not in CROP_CLASSES:
        raise HTTPException(
            status_code=400,
            detail="Unsupported crop. Use corn, tomato, or brinjal."
        )

    image_bytes = await file.read()

    if not image_bytes:
        raise HTTPException(
            status_code=400,
            detail="No image uploaded."
        )

    if len(image_bytes) > 8 * 1024 * 1024:
        raise HTTPException(
            status_code=413,
            detail="Image size must be 8 MB or less."
        )

    image_array = preprocess_image(image_bytes)

    model = app.state.models[crop]

    # Test-Time Augmentation (original + horizontally flipped)
    flipped_array = np.flip(image_array, axis=2)
    batch = np.concatenate([image_array, flipped_array], axis=0)

    preds_batch = model.predict(
        batch,
        verbose=0
    )
    predictions = np.mean(preds_batch, axis=0)

    predicted_index = int(np.argmax(predictions))

    disease_name = CROP_CLASSES[crop][predicted_index]

    confidence = float(predictions[predicted_index]) * 100

    return {
        "success": True,
        "crop": crop,
        "disease_name": disease_name,
        "confidence": round(confidence, 2)
    }


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="127.0.0.1", port=8000)
