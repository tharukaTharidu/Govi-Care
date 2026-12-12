# GoviCare — Smart Crop Disease Diagnosis

GoviCare is a crop disease identification system for **Corn, Tomato, and Brinjal**. It supports both **AI image scanning** and a **60-disease symptom questionnaire**, with Sinhala treatment and prevention advice.

- **Live Web App:** https://govicare-fbd9e.web.app

---

## What Each File / Folder Does

### Python AI API & Training
- **`ai_api.py`**: FastAPI backend server that loads the trained Keras crop models, preprocesses uploaded leaf images (224x224 center-crop + Test-Time Augmentation), and returns the predicted disease, confidence, and Unknown/OOD status via `/predict`.
- **`requirements.txt`**: Python packages required to run the FastAPI AI server (`fastapi`, `uvicorn`, `tensorflow-cpu`, `pillow`, `numpy`, `python-multipart`).
- **`start_ai_api.bat`**: Quick Windows launcher script to start the local Python AI API on `http://127.0.0.1:8000`.
- **`Dockerfile` & `.dockerignore`**: Container setup for deploying `ai_api.py` to cloud services.
- **`training/GoviCare_60_Colab_Training.ipynb`**: Google Colab notebook that downloads public datasets (`PlantVillage`, `PlantDoc`), removes duplicate images (`MD5` + `dhash`), trains `EfficientNetV2B0` models on GPU, evaluates Accuracy/Macro-F1, and exports `.keras` and TensorFlow.js models.

### Web App (`public/`) & Firebase
- **`public/index.html`**: Main mobile-first web app (Photo AI Scan, 60-Disease Symptom Diagnosis, and History).
- **`public/tfjs_predict.js`**: Runs the converted TensorFlow.js models directly in the browser with Center-Crop, TTA, and Unknown/OOD detection.
- **`public/symptom_diagnosis.js`**: Weighted scoring engine for diagnosing 60 diseases without a photo.
- **`public/diseases_data.js`**: Sinhala disease descriptions, treatments, and prevention guides.
- **`public/login.html` & `public/register.html`**: Firebase Authentication (Google Sign-In & Email/Password).
- **`public/firebase_client.js`**: Firebase Auth & Cloud Firestore integration for saving user scan history.
- **`firebase.json`, `.firebaserc`, `firestore.rules`**: Firebase Hosting and Firestore security configuration.

---

## Quick Run (Python AI API)

```bash
pip install -r requirements.txt
uvicorn ai_api:app --host 127.0.0.1 --port 8000
```
