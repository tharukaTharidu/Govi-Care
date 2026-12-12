const CROP_CLASSES = {
    corn: [
        "cercospora_leaf_spot_gray_leaf_spot",
        "common_rust",
        "gray_leaf_spot",
        "healthy",
        "leaf_blight",
        "northern_leaf_blight",
        "rust_leaf"
    ],
    tomato: [
        "bacterial_spot",
        "early_blight",
        "early_blight_leaf",
        "healthy",
        "late_blight",
        "leaf",
        "leaf_bacterial_spot",
        "leaf_late_blight",
        "leaf_mold",
        "leaf_mosaic_virus",
        "leaf_yellow_virus",
        "mold_leaf",
        "septoria_leaf_spot",
        "spider_mites_two_spotted_spider_mite",
        "target_spot",
        "tomato_mosaic_virus",
        "tomato_yellow_leaf_curl_virus"
    ],
    brinjal: [
        "Bacterial_Blight",
        "Bacterial_Leaf_Spot",
        "Bacterial_Wilt",
        "Cercospora_Leaf_Spot",
        "Healthy",
        "Little_Leaf",
        "Mosaic_Virus",
        "Powdery_Mildew"
    ]
};

const MODEL_URLS = {
    corn: "./models/corn/model.json",
    tomato: "./models/tomato/model.json",
    brinjal: "./models/brinjal/model.json"
};

const loadedModels = {};

async function loadCropModel(crop) {
    if (loadedModels[crop]) {
        return loadedModels[crop];
    }
    const url = MODEL_URLS[crop];
    if (!url) {
        throw new Error("Unsupported crop: " + crop);
    }
    const model = await window.tf.loadGraphModel(url);
    loadedModels[crop] = model;
    return model;
}

function loadImageElement(src) {
    return new Promise((resolve, reject) => {
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = () => reject(new Error("Failed to decode image"));
        img.src = src;
    });
}

/**
 * Center-crop to square, resize to 224x224 (raw 0-255 float32),
 * and build a 2-image TTA batch (original + horizontally flipped).
 */
function buildTTABatch(imgElement) {
    const tf = window.tf;
    return tf.tidy(() => {
        let tensor = tf.browser.fromPixels(imgElement).toFloat();
        const [h, w] = tensor.shape;
        const side = Math.min(h, w);
        const top = Math.floor((h - side) / 2);
        const left = Math.floor((w - side) / 2);

        tensor = tensor.slice([top, left, 0], [side, side, 3]);
        const resized = tf.image.resizeBilinear(tensor, [224, 224]);
        const original = resized.expandDims(0);
        const flipped = tf.image.flipLeftRight(original);
        return tf.concat([original, flipped], 0);
    });
}

export async function predictDisease(crop, imageDataUrl) {
    if (!window.tf) {
        throw new Error("TensorFlow.js library failed to load.");
    }

    const classes = CROP_CLASSES[crop];
    if (!classes) {
        throw new Error("Unsupported crop selected.");
    }

    const [model, imgElement] = await Promise.all([
        loadCropModel(crop),
        loadImageElement(imageDataUrl)
    ]);

    const batch = buildTTABatch(imgElement);
    let rawOut = null;
    let probsTensor = null;

    try {
        rawOut = model.predict(batch);
        const outTensor = Array.isArray(rawOut) ? rawOut[0] : rawOut;
        probsTensor = outTensor.mean(0);
        const probs = await probsTensor.data();

        let bestIdx = 0;
        let bestProb = probs[0] ?? 0;
        for (let i = 1; i < probs.length; i++) {
            if (probs[i] > bestProb) {
                bestProb = probs[i];
                bestIdx = i;
            }
        }

        // Normalized Shannon entropy for Out-of-Distribution / Unknown detection
        const eps = 1e-8;
        let entropy = 0;
        for (let i = 0; i < probs.length; i++) {
            const p = Math.max(probs[i], eps);
            entropy -= p * Math.log(p);
        }
        const normalizedEntropy = probs.length > 1 ? entropy / Math.log(probs.length) : 0;

        const confidence = Math.round(bestProb * 10000) / 100;
        const isUnknown = confidence < 58 || normalizedEntropy > 0.78;
        return {
            success: true,
            crop,
            disease_name: classes[bestIdx],
            confidence,
            normalized_entropy: Math.round(normalizedEntropy * 1000) / 1000,
            low_confidence: confidence < 60,
            is_unknown: isUnknown
        };
    } finally {
        batch.dispose();
        if (probsTensor) probsTensor.dispose();
        if (Array.isArray(rawOut)) {
            rawOut.forEach(t => t.dispose());
        } else if (rawOut) {
            rawOut.dispose();
        }
    }
}
