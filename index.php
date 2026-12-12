
<?php
header("Content-Type: text/html; charset=UTF-8");

require_once __DIR__ . "/remember_auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="si">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>GoviCare - ගොවි සත්කාර</title>
  <meta name="theme-color" content="#2e7d32" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    :root {
      --primary: #2e7d32;
      --primary-dark: #1b5e20;
      --primary-light: #e8f5e9;
      --accent: #ff9800;
      --danger: #c62828;
      --text: #212121;
      --text-light: #616161;
      --bg: #f5f7f5;
      --card: #ffffff;
      --radius: 16px;
      --shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      max-width: 480px;
      margin: 0 auto;
      position: relative;
      overflow-x: hidden;
    }

    .header {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      padding: 16px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 12px rgba(46,125,50,0.3);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo-icon {
      font-size: 32px;
      background: rgba(255,255,255,0.2);
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo h1 {
      font-size: 20px;
      font-weight: 700;
      line-height: 1.2;
    }

    .logo p {
      font-size: 12px;
      opacity: 0.9;
    }

    .icon-btn {
      background: rgba(255,255,255,0.2);
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 10px;
      font-size: 20px;
      cursor: pointer;
      color: white;
    }

    .main {
      padding: 20px 16px 90px;
      min-height: calc(100vh - 140px);
    }

    .screen {
      display: none;
      animation: fadeIn 0.3s ease;
    }

    .screen.active {
      display: block;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(8px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .hero {
      text-align: center;
      margin-bottom: 24px;
    }

    .hero h2 {
      font-size: 22px;
      color: var(--primary-dark);
      margin-bottom: 8px;
    }

    .hero p {
      color: var(--text-light);
      font-size: 14px;
      line-height: 1.5;
    }

    .upload-card {
      background: var(--card);
      border-radius: var(--radius);
      padding: 20px;
      box-shadow: var(--shadow);
      margin-bottom: 20px;
    }

    .drop-zone {
      border: 2px dashed #a5d6a7;
      border-radius: 12px;
      padding: 36px 20px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s;
      background: var(--primary-light);
    }

    .drop-zone:hover,
    .drop-zone.dragover {
      border-color: var(--primary);
      background: #c8e6c9;
    }

    .upload-icon {
      font-size: 48px;
      margin-bottom: 12px;
    }

    .drop-zone p {
      font-weight: 600;
      color: var(--primary-dark);
      margin-bottom: 4px;
    }

    .drop-zone span {
      font-size: 13px;
      color: var(--text-light);
    }

    .preview-img {
      display: none;
      width: 100%;
      max-height: 280px;
      object-fit: contain;
      border-radius: 12px;
      margin-top: 16px;
    }

    .crop-selection {
      margin-top: 20px;
    }

    .crop-selection label {
      display: block;
      font-weight: 600;
      margin-bottom: 10px;
      color: var(--primary-dark);
    }

    .crop-selection select {
      width: 100%;
      padding: 14px;
      border: 1px solid #a5d6a7;
      border-radius: 10px;
      font-size: 15px;
      background: white;
      color: var(--text);
      outline: none;
    }

    .crop-selection select:focus {
      border-color: var(--primary);
    }

    .btn {
      width: 100%;
      padding: 16px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .btn.primary {
      background: var(--primary);
      color: white;
      box-shadow: 0 4px 14px rgba(46,125,50,0.35);
    }

    .btn.primary:hover:not(:disabled) {
      background: var(--primary-dark);
      transform: translateY(-1px);
    }

    .btn.secondary {
      background: white;
      color: var(--primary);
      border: 2px solid var(--primary);
    }

    .btn.danger {
      background: #ffebee;
      color: var(--danger);
    }

    .btn.small {
      padding: 10px;
      font-size: 14px;
      width: auto;
      margin: 16px auto 0;
      display: block;
    }

    .btn.camera {
      margin-top: 12px;
      background: var(--accent);
      color: white;
      box-shadow: 0 4px 14px rgba(255,152,0,0.35);
    }

    .or-divider {
      text-align: center;
      color: var(--text-light);
      font-size: 13px;
      margin: 14px 0 0;
    }

    .tips {
      margin-top: 28px;
      background: white;
      border-radius: var(--radius);
      padding: 18px;
      box-shadow: var(--shadow);
    }

    .tips h3 {
      font-size: 15px;
      color: var(--primary-dark);
      margin-bottom: 10px;
    }

    .tips ul {
      padding-left: 18px;
      color: var(--text-light);
      font-size: 13px;
      line-height: 1.7;
    }

    .result-card {
      background: white;
      border-radius: var(--radius);
      padding: 20px;
      box-shadow: var(--shadow);
    }

    .result-header {
      display: flex;
      gap: 16px;
      margin-bottom: 24px;
      align-items: flex-start;
    }

    .result-thumb {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 12px;
      border: 3px solid var(--primary-light);
    }

    .badge {
      display: inline-block;
      background: var(--primary-light);
      color: var(--primary-dark);
      font-size: 12px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
      margin-bottom: 6px;
    }

    .result-header h2 {
      font-size: 20px;
      color: var(--primary-dark);
      margin-bottom: 2px;
    }

    .result-header p {
      font-size: 13px;
      color: var(--text-light);
    }

    .result-section {
      margin-bottom: 20px;
    }

    .result-section h3 {
      font-size: 15px;
      margin-bottom: 8px;
      color: var(--text);
    }

    .result-section p {
      font-size: 14px;
      line-height: 1.6;
      color: var(--text-light);
    }

    .treatment-box {
      background: #fff8e1;
      border-left: 4px solid var(--accent);
      padding: 14px;
      border-radius: 0 10px 10px 0;
      font-size: 14px;
      line-height: 1.6;
      white-space: pre-wrap;
    }

    .actions {
      display: flex;
      gap: 12px;
      margin-top: 24px;
    }

    .actions .btn {
      flex: 1;
    }

    .screen-title {
      font-size: 20px;
      margin-bottom: 16px;
      color: var(--primary-dark);
    }

    .history-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .history-item {
      background: white;
      border-radius: 12px;
      padding: 14px;
      display: flex;
      gap: 14px;
      align-items: center;
      box-shadow: var(--shadow);
    }

    .history-item img {
      width: 64px;
      height: 64px;
      object-fit: cover;
      border-radius: 10px;
      flex-shrink: 0;
    }

    .history-item .info {
      flex: 1;
      min-width: 0;
    }

    .history-item .info h4 {
      font-size: 15px;
      margin-bottom: 4px;
    }

    .history-item .info p {
      font-size: 12px;
      color: var(--text-light);
      overflow-wrap: anywhere;
    }

    .delete-scan-btn {
      background: #ffebee;
      color: #c62828;
      border: none;
      border-radius: 8px;
      padding: 9px 11px;
      font-size: 17px;
      cursor: pointer;
      flex-shrink: 0;
    }

    .delete-scan-btn:hover {
      background: #ffcdd2;
    }

    .delete-scan-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .empty-history {
      text-align: center;
      padding: 40px 20px;
      color: var(--text-light);
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100%;
      max-width: 480px;
      background: white;
      display: flex;
      border-top: 1px solid #e0e0e0;
      padding: 8px 0 calc(8px + env(safe-area-inset-bottom));
      z-index: 100;
      box-shadow: 0 -2px 12px rgba(0,0,0,0.06);
    }

    .nav-item {
      flex: 1;
      background: none;
      border: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
      padding: 8px;
      cursor: pointer;
      color: var(--text-light);
      font-size: 20px;
    }

    .nav-item small {
      font-size: 11px;
    }

    .nav-item.active {
      color: var(--primary);
    }

    .loading {
      position: fixed;
      inset: 0;
      background: rgba(255,255,255,0.92);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 999;
    }

    .loading.hidden {
      display: none;
    }

    .spinner {
      width: 48px;
      height: 48px;
      border: 4px solid var(--primary-light);
      border-top-color: var(--primary);
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
      margin-bottom: 16px;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .loading p {
      color: var(--primary-dark);
      font-weight: 500;
    }

    .camera-modal {
      position: fixed;
      inset: 0;
      background: black;
      z-index: 1000;
      display: none;
      flex-direction: column;
    }

    .camera-modal.active {
      display: flex;
    }

    .camera-modal video {
      flex: 1;
      width: 100%;
      object-fit: cover;
      min-height: 0;
    }

    .camera-controls {
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 20px 16px calc(20px + env(safe-area-inset-bottom));
      background: rgba(0,0,0,0.85);
    }

    .shutter-btn {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      border: 5px solid white;
      background: white;
      box-shadow: inset 0 0 0 4px black;
      cursor: pointer;
    }

    .cam-ctrl-btn {
      background: rgba(255,255,255,0.2);
      color: white;
      border: none;
      width: 52px;
      height: 52px;
      border-radius: 50%;
      font-size: 22px;
      cursor: pointer;
    }

    @media (max-width: 360px) {
      .actions {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>
<div id="app">

<header class="header">
    <div class="logo">
      <span class="logo-icon">🌿</span>
      <div>
        <h1>GoviCare</h1>
        <p>ආයුබෝවන්,
          <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
        </p>
      </div>
    </div>

    <div style="display:flex; gap:8px;">
      <button id="historyBtn" class="icon-btn" type="button">📋</button>

      <button
        type="button"
        class="icon-btn"
        onclick="window.location.href='logout.php'"
        title="Logout">
        🚪
      </button>
    </div>
</header>

<main class="main">

    <!-- HOME SCREEN -->
    <section id="homeScreen" class="screen active">

      <div class="hero">
        <h2>ඔබේ බෝග රෝගය හඳුනා ගන්න</h2>
        <p>කොළේ හෝ පළතුරේ ඡායාරූපයක් ගෙන AI මගින් රෝගය හඳුනාගෙන උපදෙස් ලබා ගන්න</p>
      </div>

      <div class="upload-card">

        <div id="dropZone" class="drop-zone">
          <div class="upload-icon">📷</div>
          <p>ඡායාරූපය උඩුගත කරන්න</p>
          <span>හෝ මෙතනට drag & drop කරන්න</span>
          <input type="file" id="imageInput" accept="image/jpeg,image/png,image/webp" hidden />
        </div>

        <div id="cameraOptions">
          <p class="or-divider">— හෝ —</p>
          <button id="openCameraBtn" class="btn camera" type="button">
            📸 කැමරාව විවෘත කරන්න
          </button>
        </div>

        <input type="file" id="cameraFallbackInput" accept="image/*" capture="environment" hidden />

        <img id="previewImage" class="preview-img" alt="Preview" />

        <div class="crop-selection">
          <label for="cropSelect">🌱 ඔබේ බෝගය තෝරන්න</label>
          <select id="cropSelect">
            <option value="">-- බෝගය තෝරන්න --</option>
            <option value="corn">බඩඉරිඟු (Corn)</option>
            <option value="tomato">තක්කාලි (Tomato)</option>
            <option value="brinjal">වම්බටු (Brinjal)</option>
          </select>
        </div>

      </div>

      <button id="analyzeBtn" class="btn primary" disabled type="button">
        <span>රෝගය හඳුනා ගන්න</span>
      </button>

      <div class="tips">
        <h3>හොඳ ප්‍රතිඵල සඳහා</h3>
        <ul>
          <li>රෝගී කොළ හෝ කොටස පැහැදිලිව ඡායාරූප ගන්න</li>
          <li>ස්වාභාවික ආලෝකය යටතේ ගන්න</li>
          <li>එකවර එක රෝගයක් පමණක් පෙන්වන්න</li>
        </ul>
      </div>

    </section>

    <!-- RESULT SCREEN -->
    <section id="resultScreen" class="screen">
      <div class="result-card">

        <div class="result-header">
          <img id="resultImage" class="result-thumb" alt="Uploaded" />
          <div>
            <span id="confidenceBadge" class="badge">විශ්ලේෂණය බලාපොරොත්තුවෙන්...</span>
            <h2 id="diseaseName">රෝගයේ නම</h2>
            <p id="cropType">බෝග වර්ගය</p>
          </div>
        </div>

        <div class="result-section">
          <h3>🔍 රෝග විස්තරය</h3>
          <p id="diseaseDesc"></p>
        </div>

        <div class="result-section">
          <h3>💊 ප්‍රතිකාර උපදෙස්</h3>
          <div id="treatment" class="treatment-box"></div>
        </div>

        <div class="result-section">
          <h3>⚠️ ආරක්ෂාව</h3>
          <p id="prevention"></p>
        </div>

        <div class="actions">
          <button id="newScanBtn" class="btn primary" type="button">නව ස්කෑන්</button>
          <button id="saveBtn" class="btn secondary" type="button">ඉතිහාසයට සුරකින්න</button>
        </div>

      </div>
    </section>

    <!-- HISTORY SCREEN -->
    <section id="historyScreen" class="screen">
      <h2 class="screen-title">මගේ ඉතිහාසය</h2>

      <div id="historyList" class="history-list"></div>

      <button id="clearHistoryBtn" class="btn danger small" type="button">
        සියල්ල මකන්න
      </button>
    </section>

</main>

<nav class="bottom-nav">
    <button class="nav-item active" data-screen="homeScreen" type="button">
      <span>🏠</span><small>මුල් පිටුව</small>
    </button>

    <button class="nav-item" data-screen="historyScreen" type="button">
      <span>📋</span><small>ඉතිහාසය</small>
    </button>
</nav>

</div>

<!-- LOADING -->
<div id="loading" class="loading hidden">
  <div class="spinner"></div>
  <p>AI විශ්ලේෂණය කරමින්...</p>
</div>

<!-- CAMERA -->
<div id="cameraModal" class="camera-modal">
  <video id="cameraVideo" autoplay playsinline muted></video>
  <canvas id="cameraCanvas" hidden></canvas>

  <div class="camera-controls">
    <button id="closeCameraBtn" class="cam-ctrl-btn" type="button">✕</button>
    <button id="captureBtn" class="shutter-btn" type="button" aria-label="Capture"></button>
    <button id="switchCameraBtn" class="cam-ctrl-btn" type="button">🔄</button>
  </div>
</div>

<script>

// ----------------------------------------
// 1. API CONFIGURATION
// ----------------------------------------

const API_URL = "api/analyze.php";
const HISTORY_URL = "api/history.php";


// ----------------------------------------
// 2. APPLICATION STATE
// ----------------------------------------

let currentImage = null;
let currentResult = null;
let currentFile = null;


// ----------------------------------------
// 3. ELEMENT REFERENCES
// ----------------------------------------

const dropZone = document.getElementById("dropZone");
const imageInput = document.getElementById("imageInput");
const previewImage = document.getElementById("previewImage");
const analyzeBtn = document.getElementById("analyzeBtn");
const loading = document.getElementById("loading");
const historyList = document.getElementById("historyList");
const cameraOptions = document.getElementById("cameraOptions");
const cropSelect = document.getElementById("cropSelect");


// ----------------------------------------
// 4. NAVIGATION
// ----------------------------------------

document.querySelectorAll(".nav-item").forEach(btn => {

  btn.addEventListener("click", () => {

    showScreen(btn.dataset.screen);

    document.querySelectorAll(".nav-item").forEach(b => {
      b.classList.remove("active");
    });

    btn.classList.add("active");

  });

});

document.getElementById("historyBtn").addEventListener("click", () => {

  showScreen("historyScreen");

  document.querySelectorAll(".nav-item").forEach(b => {
    b.classList.remove("active");
  });

  document.querySelector('[data-screen="historyScreen"]').classList.add("active");

});

function showScreen(id) {

  document.querySelectorAll(".screen").forEach(s => {
    s.classList.remove("active");
  });

  document.getElementById(id).classList.add("active");

  if (id === "historyScreen") {
    loadHistoryFromServer();
  }

}


// ----------------------------------------
// 5. IMAGE UPLOAD
// ----------------------------------------

dropZone.addEventListener("click", () => imageInput.click());

dropZone.addEventListener("dragover", e => {
  e.preventDefault();
  dropZone.classList.add("dragover");
});

dropZone.addEventListener("dragleave", () => {
  dropZone.classList.remove("dragover");
});

dropZone.addEventListener("drop", e => {

  e.preventDefault();

  dropZone.classList.remove("dragover");

  if (e.dataTransfer.files[0]) {
    handleFile(e.dataTransfer.files[0]);
  }

});

imageInput.addEventListener("change", e => {

  if (e.target.files[0]) {
    handleFile(e.target.files[0]);
  }

});

function handleFile(file) {

  const allowedTypes = [
    "image/jpeg",
    "image/png",
    "image/webp"
  ];

  if (!allowedTypes.includes(file.type)) {
    alert("කරුණාකර JPG, PNG හෝ WEBP ඡායාරූපයක් තෝරන්න.");
    return;
  }

  if (file.size > 8 * 1024 * 1024) {
    alert("ඡායාරූපයේ ප්‍රමාණය 8MB ට වඩා අඩු විය යුතුයි.");
    return;
  }

  currentFile = file;

  const reader = new FileReader();

  reader.onload = e => {

    currentImage = e.target.result;

    previewImage.src = currentImage;
    previewImage.style.display = "block";

    dropZone.style.display = "none";
    cameraOptions.style.display = "none";

    updateAnalyzeButton();

  };

  reader.onerror = () => {

    alert("ඡායාරූපය කියවීමට නොහැකි වුණා.");

    currentFile = null;

    updateAnalyzeButton();

  };

  reader.readAsDataURL(file);

}


// Analyze button requires BOTH image and crop
function updateAnalyzeButton() {

  analyzeBtn.disabled = !(currentFile && cropSelect.value);

}

cropSelect.addEventListener("change", updateAnalyzeButton);


// ----------------------------------------
// 6. CAMERA
// ----------------------------------------

const cameraModal = document.getElementById("cameraModal");
const cameraVideo = document.getElementById("cameraVideo");
const cameraCanvas = document.getElementById("cameraCanvas");
const cameraFallbackInput = document.getElementById("cameraFallbackInput");
const switchCameraBtn = document.getElementById("switchCameraBtn");

let cameraStream = null;
let facingMode = "environment";


async function startCamera() {

  stopCamera();

  try {

    cameraStream = await navigator.mediaDevices.getUserMedia({

      video: {
        facingMode: { ideal: facingMode },
        width: { ideal: 1280 },
        height: { ideal: 720 }
      },

      audio: false

    });

    cameraVideo.srcObject = cameraStream;

    try {

      const devices = await navigator.mediaDevices.enumerateDevices();

      const cams = devices.filter(d => d.kind === "videoinput");

      switchCameraBtn.style.visibility =
        cams.length > 1 ? "visible" : "hidden";

    } catch (_) {}

  } catch (err) {

    console.error(err);

    closeCamera();

    if (err.name === "NotAllowedError") {
      alert("කැමරා අවසරය ලබා දෙන්න (Browser settings බලන්න).");
    } else {
      alert("කැමරාව විවෘත කිරීමට නොහැකි වුණා.");
    }

  }

}


function stopCamera() {

  if (cameraStream) {

    cameraStream.getTracks().forEach(t => t.stop());

    cameraStream = null;

  }

  cameraVideo.srcObject = null;

}


function closeCamera() {

  stopCamera();

  cameraModal.classList.remove("active");

}


document.getElementById("openCameraBtn").addEventListener("click", () => {

  if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {

    cameraFallbackInput.click();

    return;

  }

  cameraModal.classList.add("active");

  startCamera();

});


document.getElementById("closeCameraBtn").addEventListener("click", closeCamera);


switchCameraBtn.addEventListener("click", () => {

  facingMode =
    facingMode === "environment" ? "user" : "environment";

  startCamera();

});


document.getElementById("captureBtn").addEventListener("click", () => {

  if (!cameraVideo.videoWidth) return;

  cameraCanvas.width = cameraVideo.videoWidth;
  cameraCanvas.height = cameraVideo.videoHeight;

  cameraCanvas.getContext("2d").drawImage(
    cameraVideo,
    0,
    0
  );

  cameraCanvas.toBlob(blob => {

    if (!blob) {

      alert("ඡායාරූපය ලබා ගැනීමට නොහැකි වුණා.");

      return;

    }

    const file = new File(
      [blob],
      "camera_" + Date.now() + ".jpg",
      { type: "image/jpeg" }
    );

    closeCamera();

    handleFile(file);

  }, "image/jpeg", 0.9);

});


cameraFallbackInput.addEventListener("change", e => {

  if (e.target.files[0]) {
    handleFile(e.target.files[0]);
  }

});


// ----------------------------------------
// 7. AI ANALYSIS - PHP BACKEND
// ----------------------------------------

analyzeBtn.addEventListener("click", async () => {

  if (!currentFile) {

    alert("කරුණාකර පළමුව ඡායාරූපයක් තෝරන්න.");

    return;

  }

  if (!cropSelect.value) {

    alert("කරුණාකර බෝගය තෝරන්න.");

    return;

  }

  loading.classList.remove("hidden");

  analyzeBtn.disabled = true;

  const formData = new FormData();

  formData.append("image", currentFile);

  formData.append("crop", cropSelect.value);

  try {

    const res = await fetch(API_URL, {
      method: "POST",
      body: formData
    });

    let data;

    try {

      data = await res.json();

    } catch (_) {

      throw new Error("Server එකෙන් නිවැරදි JSON response එකක් ලැබුණේ නැහැ.");

    }

    console.log("GoviCare API response:", data);
    console.log("API CONFIDENCE:", data.confidence);

    if (res.status === 401) {

      window.location.href = "login.html";

      return;

    }

    if (!res.ok || !data.success) {

      throw new Error(data.error || "රෝගය හඳුනා ගැනීමට නොහැකි වුණා.");

    }

    currentResult = {

      name: data.name,
      confidence: data.confidence,
      crop: data.crop,
      description: data.description,
      treatment: data.treatment,
      prevention: data.prevention,
      image: currentImage,
      date: new Date().toISOString()

    };

    document.getElementById("resultImage").src = currentImage;

    document.getElementById("confidenceBadge").textContent =
      data.confidence + "% විශ්වාසය";

    document.getElementById("diseaseName").textContent =
      data.name;

    document.getElementById("cropType").textContent =
      "බෝග: " + data.crop;

    document.getElementById("diseaseDesc").textContent =
      data.description || "විස්තර ලබා ගත නොහැක.";

    document.getElementById("treatment").textContent =
      data.treatment || "ප්‍රතිකාර තොරතුරු ලබා ගත නොහැක.";

    document.getElementById("prevention").textContent =
      data.prevention || "ආරක්ෂණ තොරතුරු ලබා ගත නොහැක.";

    showScreen("resultScreen");

  } catch (err) {

    console.error("Analysis error:", err);

    alert(
      "විශ්ලේෂණය අසාර්ථකයි!\n\n" +
      err.message +
      "\n\nපරීක්ෂා කරන්න:\n" +
      "1. PHP server එක run කරලා තියෙනවද?\n" +
      "2. Python AI API එක run වෙනවද?\n" +
      "3. api/analyze.php නිවැරදිද?"
    );

  } finally {

    loading.classList.add("hidden");

    updateAnalyzeButton();

  }

});


// ----------------------------------------
// 8. NEW SCAN / RESET
// ----------------------------------------

document.getElementById("newScanBtn").addEventListener("click", () => {

  currentImage = null;
  currentResult = null;
  currentFile = null;

  previewImage.src = "";
  previewImage.style.display = "none";

  dropZone.style.display = "block";
  cameraOptions.style.display = "block";

  imageInput.value = "";
  cameraFallbackInput.value = "";

  cropSelect.value = "";

  analyzeBtn.disabled = true;

  showScreen("homeScreen");

  document.querySelectorAll(".nav-item").forEach(b => {
    b.classList.remove("active");
  });

  document.querySelector('[data-screen="homeScreen"]').classList.add("active");

});


// ----------------------------------------
// 9. SAVE BUTTON
// ----------------------------------------

document.getElementById("saveBtn").addEventListener("click", () => {

  alert("ස්කෑන් ප්‍රතිඵලය Database එකට සුරකින ලදී!");

});


// ----------------------------------------
// 10. HISTORY
// ----------------------------------------

async function loadHistoryFromServer() {

  historyList.innerHTML =
    '<div class="empty-history"><p>History ලබා ගනිමින්...</p></div>';

  try {

    const res = await fetch(HISTORY_URL);

    const data = await res.json();

    if (res.status === 401) {

      window.location.href = "login.html";

      return;

    }

    if (!res.ok || !data.success) {

      throw new Error(data.error || "Unable to load history");

    }

    if (data.data && data.data.length > 0) {

      historyList.innerHTML = data.data.map(item => {

        const imagePath = "uploads/" +
          encodeURIComponent(item.image_path || "");

        const diseaseName = escapeHTML(item.disease_name || "");
        const cropName = escapeHTML(item.crop || "");
        const createdAt = escapeHTML(item.created_at || "");
        const confidence = Number(item.confidence) || 0;
        const scanId = Number(item.id);

        return `
          <div class="history-item">

            <img
              src="${imagePath}"
              alt="scan"
              onerror="this.style.display='none'"
            />

            <div class="info">

              <h4>${diseaseName}</h4>

              <p>${cropName} • ${createdAt}</p>

              <p style="color:var(--primary);font-weight:600">
                ${confidence}% විශ්වාසය
              </p>

            </div>

            <button
              class="delete-scan-btn"
              type="button"
              data-scan-id="${scanId}"
              title="Delete this scan"
              aria-label="Delete this scan">
              🗑️
            </button>

          </div>
        `;

      }).join("");

    } else {

      historyList.innerHTML = `
        <div class="empty-history">

          <p style="font-size:40px;margin-bottom:12px">📭</p>

          <p>තවම කිසිදු ස්කෑන් එකක් නැත</p>

        </div>
      `;

    }

  } catch (err) {

    console.error("History error:", err);

    historyList.innerHTML = `
      <div class="empty-history">
        <p>History load කරන්න බැරි වුණා</p>
      </div>
    `;

  }

}


// Safe HTML display for history text
function escapeHTML(value) {

  return String(value).replace(/[&<>"']/g, char => ({

    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;"

  })[char]);

}


// ----------------------------------------
// 10.1 DELETE SINGLE SCAN
// ----------------------------------------

historyList.addEventListener("click", async function(e) {

  const deleteBtn = e.target.closest(".delete-scan-btn");

  if (!deleteBtn) {
    return;
  }

  const scanId = Number(deleteBtn.dataset.scanId);

  if (!Number.isInteger(scanId) || scanId < 1) {

    alert("Invalid scan ID");

    return;

  }

  if (!confirm("මෙම Scan එක පමණක් මකා දැමීමට අවශ්‍යද?")) {

    return;

  }

  deleteBtn.disabled = true;

  try {

    const res = await fetch(
      HISTORY_URL + "?id=" + encodeURIComponent(scanId),
      {
        method: "DELETE"
      }
    );

    const data = await res.json();

    if (res.status === 401) {

      window.location.href = "login.html";

      return;

    }

    if (!res.ok || !data.success) {

      throw new Error(data.error || "Scan delete failed");

    }

    alert("Scan එක සාර්ථකව මකා දැමුවා!");

    // Reload updated history
    await loadHistoryFromServer();

  } catch (error) {

    console.error("Single delete error:", error);

    alert(error.message || "Scan එක මකා දැමීමට නොහැකි වුණා.");

    deleteBtn.disabled = false;

  }

});


// ----------------------------------------
// 11. CLEAR ALL HISTORY
// ----------------------------------------

document.getElementById("clearHistoryBtn").addEventListener("click", async () => {

  if (!confirm("ඔබට සියලුම History මකා දැමීමට අවශ්‍යද?")) {

    return;

  }

  try {

    const res = await fetch(HISTORY_URL + "?all=1", {
      method: "DELETE"
    });

    const data = await res.json();

    if (res.status === 401) {

      window.location.href = "login.html";

      return;

    }

    if (data.success) {

      alert("History සාර්ථකව මකා දැමුවා!");

      loadHistoryFromServer();

    } else {

      alert(data.error || "History delete කිරීමට නොහැකි වුණා.");

    }

  } catch (error) {

    console.error(error);

    alert("History delete කරන්න බැරි වුණා!");

  }

});

</script>
</body>
</html>
