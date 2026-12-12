# 🔄 GoviCare — පද්ධති සංවර්ධන ජීවන චක්‍රය (SDLC)
*(System Development Life Cycle Implementation — Sinhala & English)*

```mermaid
flowchart LR
    P1["1. Planning (සැලසුම් කිරීම)"] --> P2["2. Analysis (අවශ්‍යතා විශ්ලේෂණය)"]
    P2 --> P3["3. Design (පද්ධති නිර්මාණය)"]
    P3 --> P4["4. Development (සංවර්ධනය)"]
    P4 --> P5["5. Testing (පරීක්ෂා කිරීම)"]
    P5 --> P6["6. Deployment (යෙදවීම)"]
    P6 --> P7["7. Maintenance (නඩත්තුව)"]
    P7 -.->|"Continuous Improvement"| P1
```

---

# 🇱🇰 සිංහල විස්තරය (Sinhala SDLC Documentation)

### 1. සැලසුම් කිරීම සහ ශක්‍යතා අධ්‍යයනය (Planning & Feasibility Study)
- **ගැටළුව හඳුනාගැනීම:** ශ්‍රී ලංකාවේ ගොවීන්ට බඩඉරිඟු (Corn), තක්කාලි (Tomato) සහ වම්බටු (Brinjal) වගාවන්හි රෝග ඉක්මනින් හඳුනාගැනීමට සහ සිංහලෙන්ම ප්‍රතිකාර උපදෙස් ලබාගැනීමට පහසු ක්‍රමයක් නොමැති වීම.
- **තාක්ෂණික සහ ආර්ථික ශක්‍යතාව:** මුලින් තිබූ Local PHP/MySQL/Python සැකැස්ම වෙනුවට, server ගාස්තු නොමැතිව 24/7 ඕනෑම device එකකින් run වන **Firebase Hosting + TensorFlow.js + Cloud Firestore** (100% Serverless) ව්‍යුහය තෝරා ගන්නා ලදී.

### 2. අවශ්‍යතා විශ්ලේෂණය (Requirements Analysis)
- **ක්‍රියාකාරී අවශ්‍යතා (Functional Requirements):**
  - Google Sign-In සහ Email/Password මගින් Login/Register වීම.
  - දුරකථන Camera හෝ Gallery මගින් පත්‍ර ඡායාරූප Scan කර රෝගය හඳුනාගැනීම.
  - ඡායාරූපයක් නොමැති විට හෝ මුල්/කඳ/ගෙඩි රෝග සඳහා ප්‍රශ්න 4කින් යුත් **රෝග 60 ලක්ෂණ පරීක්ෂාව (Symptom Diagnosis)**.
  - පැහැදිලි නැති හෝ නොදන්නා රූප සඳහා වැරදි නමක් නොදී **Unknown** ලෙස හඳුනාගැනීම.
  - Cloud Firestore හි පරිශීලකයාගේ Scan ඉතිහාසය සුරැකීම.
- **ක්‍රියාකාරී නොවන අවශ්‍යතා (Non-Functional Requirements):** Mobile-first responsive UI, වේගවත් Browser AI (`float16` models), සහ එක් එක් user ගේ දත්ත වෙනම ආරක්ෂා කිරීම (`firestore.rules`).

### 3. පද්ධති නිර්මාණය (System Design)
- **UI/UX නිර්මාණය:** ගොවි පරිසරයට ගැළපෙන Sunrise Farm සහ Agricultural Drone wallpapers, Glassmorphic cards, Pill crop selectors, Floating bottom navigation, සහ Browser alert වෙනුවට In-page Toast/Confirm modals නිර්මාණය කළා.
- **AI සහ Database නිර්මාණය:**
  - **Image AI:** `EfficientNetV2B0` Transfer Learning + Center-Crop + Test-Time Augmentation (TTA) + Shannon Entropy Unknown detection.
  - **Symptom Engine:** රෝග 60 (Corn 20, Tomato 20, Brinjal 20) සඳහා weighted scoring logic එක.
  - **Firestore Schema:** `users/{uid}/scans/{scanId}` ලෙස user-isolated structure එක.

### 4. සංවර්ධනය / ක්‍රියාත්මක කිරීම (Development / Implementation)
- **Frontend & Auth:** `public/login.html`, `public/register.html`, `public/index.html`, `public/firebase_client.js` ගොඩනැගීම.
- **Client-Side AI & Knowledge Base:** `public/tfjs_predict.js`, `public/diseases_data.js`, `public/symptom_diagnosis.js` නිර්මාණය කිරීම.
- **Model Training (Google Colab T4 GPU):** `training/GoviCare_60_Colab_Training.ipynb` හරහා `PlantVillage` + `PlantDoc` datasets එකතු කර, `MD5` සහ `dhash` මගින් duplicate photos ඉවත් කර, `EfficientNetV2B0` train කර `float16` (1MB shards) TensorFlow.js models ලෙස export කිරීම.

### 5. පරීක්ෂා කිරීම සහ ඇගයීම (Testing & Evaluation)
- **Model Test Evaluation (Independent Test Split):**
  - **Corn (7 classes):** **93.81% Test Accuracy** | **0.8278 Macro-F1**
  - **Tomato (17 classes):** **90.09% Test Accuracy** | **0.7329 Macro-F1**
  - **Brinjal (8 classes):** Baseline model එක සුරක්ෂිතව පවත්වාගෙන යාම.
- **System Testing:** Google Auth, Camera/Upload Scan, Symptom Diagnosis, Toast/Modal UI, Firestore History save/delete, සහ Cache-busting live web app එක මත පරීක්ෂා කිරීම.

### 6. යෙදවීම (Deployment)
- `firebase.json` සහ `firestore.rules` සකසා **Firebase Hosting** (`https://govicare-fbd9e.web.app`) වෙත live deploy කිරීම (model shards කුඩා කොටස් ලෙස reliable ලෙස upload කරන ලදී).

### 7. නඩත්තුව සහ ඉදිරි වැඩිදියුණු කිරීම් (Maintenance & Future Enhancements)
- ශ්‍රී ලංකාවේ සැබෑ ගොවිබිම් ඡායාරූප (HORDI තහවුරු කළ) එකතු කර Image AI එක රෝග 60ටම (විශේෂයෙන් Brinjal ඇතුළුව) පුළුල් කිරීම, Grad-CAM visual explanations එකතු කිරීම, සහ නිරන්තර accuracy පරීක්ෂාව.

---

# 🇬🇧 English Documentation (SDLC Implementation)

### 1. Planning & Feasibility Study
- **Problem Statement:** Sri Lankan farmers lack an accessible, Sinhala-language tool to quickly diagnose diseases in **Corn, Tomato, and Brinjal**, especially when symptoms occur on roots, stems, or fruits rather than leaves alone.
- **Feasibility:** Transitioned from a local PHP/MySQL/FastAPI setup to a **100% serverless architecture** (**Firebase Hosting + TensorFlow.js + Cloud Firestore**), eliminating server hosting costs and enabling 24/7 access on any smartphone or desktop browser.

### 2. Requirements Analysis
- **Functional Requirements:**
  - User authentication via Google Sign-In and Email/Password.
  - Leaf disease detection via live mobile camera or image upload.
  - **60-Disease Symptom Diagnosis** (4-step questionnaire: crop, plant part, symptoms, spread pattern) for photo-less or non-leaf diagnosis.
  - **Unknown / Out-of-Distribution (OOD) rejection** to avoid forcing incorrect disease labels on blurry or unrelated images.
  - Sinhala disease descriptions, treatment steps, prevention tips, and cloud-synced scan history.
- **Non-Functional Requirements:** Mobile-first responsiveness, fast client-side inference (`float16` quantized models), and strict per-user data security via `firestore.rules`.

### 3. System Design
- **UI/UX Design:** Agriculture-themed mobile-first UI featuring custom sunrise-field and sprayer-drone wallpapers, frosted-glass panels, pill-based crop selectors, a floating bottom navigation bar, and non-blocking in-page toast/confirm modals.
- **Architecture & Data Design:**
  - **Client-Side AI Pipeline:** `EfficientNetV2B0` TFJS graph models + aspect-ratio-preserving Center-Crop + Test-Time Augmentation (TTA) + Confidence/Entropy OOD check.
  - **Symptom Scoring Engine:** Weighted matching across 60 target diseases (20 Corn, 20 Tomato, 20 Brinjal).
  - **Database Schema:** Cloud Firestore `users/{uid}/scans/{scanId}` restricted to authenticated owners.

### 4. Development & Implementation
- **Frontend & Auth:** Built `public/login.html`, `public/register.html`, `public/index.html`, and `public/firebase_client.js`.
- **Inference & Knowledge Base:** Implemented `public/tfjs_predict.js`, `public/diseases_data.js`, and `public/symptom_diagnosis.js`.
- **Model Training Pipeline:** Created `training/GoviCare_60_Colab_Training.ipynb` on Google Colab (T4 GPU), merging `PlantVillage` and `PlantDoc`, performing `MD5` + perceptual `dhash` deduplication, training `EfficientNetV2B0` with class-weight balancing and field augmentations, and exporting `float16` 1MB-shard TensorFlow.js models.

### 5. Testing & Evaluation
- **Model Evaluation (Independent Test Set):**
  - **Corn (7 classes):** **93.81% Test Accuracy**, **0.8278 Macro-F1**
  - **Tomato (17 classes):** **90.09% Test Accuracy**, **0.7329 Macro-F1**
  - **Brinjal (8 classes):** Baseline model preserved for comparison
- **End-to-End Testing:** Verified Google Auth, camera/file inference, Unknown detection, Symptom Diagnosis, Firestore persistence, and cache-busted asset loading on the live site.

### 6. Deployment
- Configured `firebase.json` and `firestore.rules`, and deployed the 44-file production bundle (including sharded TFJS models) to **Firebase Hosting** at `https://govicare-fbd9e.web.app`.

### 7. Maintenance & Future Work
- Expand the image dataset with verified Sri Lankan field photographs (HORDI-validated) to cover all 60 diseases (including Brinjal expansion), integrate Grad-CAM visual heatmaps, and continuously monitor field accuracy.
