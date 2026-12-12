# 🌿 GoviCare (ගොවි සත්කාර) — සම්පූර්ණ හැඳින්වීම

**GoviCare** යනු ශ්‍රී ලංකාවේ ගොවීන්ට තම වගාවන්හි (**බඩඉරිඟු / Corn**, **තක්කාලි / Tomato**, **වම්බටු / Brinjal**) ඇතිවන රෝග ඉක්මනින් හඳුනාගෙන, සිංහලෙන්ම ප්‍රතිකාර හා ආරක්ෂක උපදෙස් ලබා ගැනීමට නිර්මාණය කළ **AI-බලගැන්වූ Smart කෘෂිකාර්මික Web App** එකකි.

> **Live Website:** https://govicare-fbd9e.web.app  
> *(Android, iPhone, Tablet, සහ Computer ඕනෑම Device එකකින් Browser එක හරහා භාවිතා කළ හැක.)*

---

## 1. ඇප් එක වැඩ කරන ආකාරය (රූප සටහන)

```mermaid
flowchart TD
    U["ගොවියා / පරිශීලකයා (Mobile හෝ PC)"] --> AUTH["Login / Register (Google හෝ Email/Password)"]
    AUTH -->|"Firebase Authentication"| HOME["මුල් පිටුව (GoviCare Home)"]

    HOME --> M1["ක්‍රමය 1: ඡායාරූපයකින් පරීක්ෂාව (Photo AI Scan)"]
    HOME --> M2["ක්‍රමය 2: ඡායාරූප නැතිව ලක්ෂණ අනුව (Symptom Diagnosis)"]

    M1 -->|"Camera හෝ Photo Upload"| PREP["Image Preprocessing (Center-Crop + 224x224 + TTA)"]
    PREP --> TFJS["Browser AI Model (TensorFlow.js - EfficientNetV2B0 / Keras)"]
    TFJS --> OOD{"විශ්වාසදායකද? (Confidence & Entropy Check)"}
    OOD -->|"නැත (Unknown)"| UNK["නිශ්චිත රෝගයක් හඳුනාගත නොහැක (නැවත Photo ගැනීමට හෝ ලක්ෂණ පරීක්ෂාවට උපදෙස්)"]
    OOD -->|"ඔව් (රෝගය හඳුනාගත්තා)"| RES["සිංහල ප්‍රතිඵල පිටුව (රෝග විස්තර, ප්‍රතිකාර, ආරක්ෂාව)"]

    M2 -->|"ප්‍රශ්න 4 (බෝගය, කොටස, ලක්ෂණ, පැතිරීම)"| SYM["රෝග 60 දත්ත පද්ධතිය (Corn 20, Tomato 20, Brinjal 20)"]
    SYM --> SYMRES["වඩාත් ගැළපෙන රෝගය + සැක සහිත රෝග + තහවුරු කිරීමේ උපදෙස්"]

    RES --> DB["Cloud Firestore (පරිශීලකයාගේ ඉතිහාසය සුරැකීම)"]
    SYMRES --> DB
    DB --> HIST["මගේ ඉතිහාසය (ඕනෑම Device එකකින් බැලීම)"]
```

---

## 2. ප්‍රධාන විශේෂාංග (Key Features)

### 1. ආරක්ෂිත පිවිසුම (Firebase Authentication)
- **Google Sign-In** (තනි click එකකින් Google ගිණුමෙන් පිවිසීම) හෝ **Email / Password** මගින් Register වී Login විය හැක.
- සෑම පරිශීලකයෙකුටම තමන්ගේම ගිණුමක් හා ඉතිහාසයක් වෙන්ව පවතී.

### 2. 📷 ඡායාරූප මගින් AI රෝග හඳුනාගැනීම (Photo AI Scan)
- දුරකථනයේ **කැමරාවෙන් කෙලින්ම ඡායාරූපයක් ගෙන** හෝ Gallery එකෙන් ඡායාරූපයක් Upload කර බෝගය තෝරා රෝගය පරීක්ෂා කළ හැක.
- **Server එකක් නොමැතිව Browser එකේම (TensorFlow.js)** run වන නිසා 24/7 වේගවත්ව ක්‍රියා කරයි:
  - **බඩඉරිඟු (Corn):** Classes 7 *(EfficientNetV2B0 — 93.81% Test Accuracy)*
  - **තක්කාලි (Tomato):** Classes 17 *(EfficientNetV2B0 — 90.09% Test Accuracy)*
  - **වම්බටු (Brinjal):** Classes 8
- **Accuracy වැඩිදියුණු කිරීම්:** Center-Crop (ඡායාරූප ඇදීම වැළැක්වීම), Test-Time Augmentation (TTA), සහ **Unknown Detection** (පැහැදිලි නැති හෝ නොදන්නා ඡායාරූපයකදී බලෙන් වැරදි රෝග නාමයක් නොදී "නිශ්චිත රෝගයක් හඳුනාගත නොහැක" ලෙස පෙන්වීම).

### 3. 🩺 ඡායාරූපයක් නැතිව ලක්ෂණ අනුව රෝග සෙවීම (Symptom Diagnosis — රෝග 60)
- කොළ පමණක් නොව **කඳ, මුල්, ගෙඩි සහ මුළු ශාකය** ආශ්‍රිත රෝග (උදා: Bacterial Wilt, Root Knot Nematode, Damping-off) හඳුනාගැනීමට ප්‍රශ්න 4කින් යුත් විශේෂ පද්ධතිය:
  1. වගාව (බඩඉරිඟු / තක්කාලි / වම්බටු)
  2. හානි වූ කොටස (කොළ / කඳ / මුල් / ගෙඩි / මුළු ශාකය)
  3. පෙනෙන ලක්ෂණ (කහ වීම, කළු පැල්ලම්, සුදු කුඩු, හැකිළීම, මැලවීම ආදිය)
  4. රෝගය පැතිරෙන ආකාරය
- **රෝග 60ම** (Corn 20 + Tomato 20 + Brinjal 20) සසඳා වඩාත් ගැළපෙන රෝගය, සැක සහිත අනෙක් රෝග, සහ තවත් තහවුරු කරගත යුතු ලක්ෂණ පෙන්වයි.

### 4. 📋 Cloud ඉතිහාසය (Cloud Firestore History)
- සිදු කළ සෑම Scan එකක්ම සහ ලක්ෂණ පරීක්ෂාවක්ම **Cloud Firestore** වල සුරැකෙන නිසා, දුරකථනයෙන් හෝ පරිගණකයෙන් පසුව නැවත පරීක්ෂා කළ හැක.

---

## 3. භාවිතා කර ඇති තාක්ෂණයන් (Tech Stack)

| කොටස | භාවිතා කළ තාක්ෂණය |
|---|---|
| **Frontend UI** | HTML5, CSS3 (Glassmorphic Mobile-First Design), JavaScript (ES Modules) |
| **Client-Side AI** | TensorFlow.js (`tf.loadGraphModel`, `float16` quantized models) |
| **Model Training** | TensorFlow / Keras (`EfficientNetV2B0` Transfer Learning + Fine-Tuning on Google Colab) |
| **Authentication** | Firebase Authentication (Google OAuth + Email/Password) |
| **Database** | Cloud Firestore (User-scoped `users/{uid}/scans`) |
| **Hosting** | Firebase Hosting (`https://govicare-fbd9e.web.app`) |

---

## 4. නව පරිශීලකයෙකුට භාවිතා කරන ආකාරය (Quick Guide)

1. Browser එකෙන් **https://govicare-fbd9e.web.app** වෙත යන්න.
2. **Google** බොත්තම ඔබා (හෝ Email එකෙන්) Login වන්න.
3. **ඡායාරූපයක් ඇත්නම් (🏠 මුල්):** බෝගය තෝරා ඡායාරූපය Upload කර හෝ Camera එකෙන් ගෙන **"රෝගය හඳුනා ගන්න"** ඔබන්න.
4. **ඡායාරූපයක් නැත්නම් (🩺 ලක්ෂණ):** ප්‍රශ්න 4ට පිළිතුරු තෝරා **"ලක්ෂණ පරීක්ෂා කරන්න"** ඔබන්න.
5. පැරණි පරීක්ෂණ බැලීමට **📋 ඉතිහාසය** වෙත යන්න.

---

## 5. Viva / Presentation ප්‍රශ්න සහ පිළිතුරු (Viva Q&A)

**Q1: ඇයි Python server එකක් වෙනුවට Browser එකේම (TensorFlow.js) AI model එක run කරන්නේ?**  
- Firebase Hosting මත **100% Serverless** ලෙස run වන නිසා server cost එකක් නැතිව 24/7 ඕනෑම device එකකින් වේගවත්ව භාවිතා කළ හැක. Models `float16` quantization මගින් කුඩා කර ඇති නිසා browser එකේ ඉක්මනින් load වේ.

**Q2: `EfficientNetV2B0` සහ Transfer Learning භාවිතා කළේ ඇයි?**  
- Mobile/Web devices වලට ගැළපෙන පරිදි අඩු parameter ගණනකින් ඉහළ accuracy එකක් ලබා දෙන නිසාය. ImageNet pretrained weights මත top layers fine-tune කිරීමෙන් **Corn (93.81% Test Accuracy)** සහ **Tomato (90.09% Test Accuracy)** ලබා ගැනීමට හැකි විය.

**Q3: Dataset එකේ Duplicate photos සහ Lab vs Field වෙනස පාලනය කළේ කෙසේද?**  
- `PlantVillage` (lab images) සහ `PlantDoc` (real-field images) ඒකාබද්ධ කර, `MD5` සහ Perceptual `dhash` මගින් exact හා near-duplicate ඡායාරූප සියල්ල Train/Val/Test split එකට පෙර ඉවත් කළෙමු (Leakage-free split).

**Q4: කොළයක් නොවන හෝ පැහැදිලි නැති ඡායාරූපයක් දැම්මොත් මොකද වෙන්නේ?**  
- **Unknown / Out-of-Distribution Detection** භාවිතා කරයි. Confidence `< 58%` හෝ Normalized Shannon Entropy `> 0.78` නම්, වැරදි රෝගයක් පෙන්වීම වෙනුවට **"නිශ්චිත රෝගයක් හඳුනාගත නොහැක (Unknown)"** ලෙස පෙන්වා නැවත පැහැදිලි ඡායාරූපයක් ගැනීමට හෝ ලක්ෂණ පරීක්ෂාවට යොමු කරයි.

**Q5: මුල්, කඳ හෝ ගෙඩි වල ඇතිවන රෝග (උදා: Bacterial Wilt, Root Knot Nematode) හඳුනාගන්නේ කෙසේද?**  
- කොළයේ ඡායාරූපයකින් පමණක් හඳුනාගත නොහැකි රෝග ඇතුළු **රෝග 60ම** ආවරණය වන පරිදි **Symptom Diagnosis (ලක්ෂණ පරීක්ෂාව)** පද්ධතිය නිර්මාණය කර ඇත.

---

## 6. English Executive Summary (For Reports & Slides)

**GoviCare** is a serverless, mobile-first web application built to help Sri Lankan farmers identify crop diseases in **Corn, Tomato, and Brinjal** and receive actionable Sinhala treatment and prevention guidance.

- **Authentication & Cloud Storage:** Powered by **Firebase Authentication** (Google Sign-In & Email/Password) and **Cloud Firestore** (`users/{uid}/scans`) for cross-device scan history synchronization.
- **Client-Side Image AI (`TensorFlow.js`):**
  - **Corn:** 7 classes (`EfficientNetV2B0`, **93.81% Test Accuracy**, **0.8278 Macro-F1**)
  - **Tomato:** 17 classes (`EfficientNetV2B0`, **90.09% Test Accuracy**, **0.7329 Macro-F1**)
  - **Brinjal:** 8 classes (baseline model)
  - Enhanced with aspect-ratio-preserving **Center-Crop**, **Test-Time Augmentation (TTA)**, and **Entropy-based Unknown/OOD Rejection**.
- **60-Disease Symptom Diagnosis Engine:** A 4-step questionnaire (Crop, Affected Plant Part, Visible Symptoms, Spread Pattern) covering **60 target diseases** (20 Corn, 20 Tomato, 20 Brinjal) for cases where a photo is unavailable or root/stem/whole-plant symptoms are involved.
- **Deployment:** Hosted on **Firebase Hosting** (`https://govicare-fbd9e.web.app`).

