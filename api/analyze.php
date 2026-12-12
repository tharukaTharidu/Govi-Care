
<?php

session_start();

require_once __DIR__ . "/config.php";

header("Content-Type: application/json; charset=UTF-8");

// JSON response
function sendResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

// Delete uploaded image after failure
function deleteImage($path) {
    if ($path && file_exists($path)) {
        @unlink($path);
    }
}

// Check user login session
if (!isset($_SESSION["user_id"])) {
    sendResponse([
        "success" => false,
        "error" => "Please login to continue"
    ], 401);
}

// Get logged-in user ID
$userId = (int) $_SESSION["user_id"];

// Allow POST only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse([
        "success" => false,
        "error" => "POST method required"
    ], 405);
}

// Check image upload
if (
    !isset($_FILES["image"]) ||
    $_FILES["image"]["error"] !== UPLOAD_ERR_OK
) {
    sendResponse([
        "success" => false,
        "error" => "Image upload failed"
    ], 400);
}

$image = $_FILES["image"];

// Check image size (8 MB)
if ($image["size"] > 8 * 1024 * 1024) {
    sendResponse([
        "success" => false,
        "error" => "Image must be smaller than 8 MB"
    ], 400);
}

// Validate selected crop
$crop = strtolower(trim($_POST["crop"] ?? ""));

$cropMap = [
    "corn" => "Corn",
    "tomato" => "Tomato",
    "brinjal" => "Brinjal"
];

$cropLabels = [
    "corn" => "බඩඉරිඟු",
    "tomato" => "තක්කාලි",
    "brinjal" => "වම්බටු"
];

if (!isset($cropMap[$crop])) {
    sendResponse([
        "success" => false,
        "error" => "Please select a valid crop"
    ], 400);
}

// Validate image MIME type
if (!class_exists("finfo")) {
    sendResponse([
        "success" => false,
        "error" => "PHP fileinfo extension is not enabled"
    ], 500);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($image["tmp_name"]);

$allowedTypes = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

if (
    !isset($allowedTypes[$mimeType]) ||
    @getimagesize($image["tmp_name"]) === false
) {
    sendResponse([
        "success" => false,
        "error" => "Invalid image format"
    ], 400);
}

// Create uploads folder
$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads"
           . DIRECTORY_SEPARATOR;

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        sendResponse([
            "success" => false,
            "error" => "Unable to create uploads folder"
        ], 500);
    }
}

// Generate unique filename
$fileName = "scan_" . date("Ymd_His") . "_"
          . bin2hex(random_bytes(8)) . "."
          . $allowedTypes[$mimeType];

$targetPath = $uploadDir . $fileName;

// Save image
if (!move_uploaded_file($image["tmp_name"], $targetPath)) {
    sendResponse([
        "success" => false,
        "error" => "Unable to save image"
    ], 500);
}

// Check cURL extension
if (!function_exists("curl_init")) {
    deleteImage($targetPath);

    sendResponse([
        "success" => false,
        "error" => "PHP cURL extension is not enabled"
    ], 500);
}

// Prepare FastAPI request
$apiUrl = "http://127.0.0.1:8000/predict";

$curlFile = new CURLFile(
    $targetPath,
    $mimeType,
    $fileName
);

$ch = curl_init($apiUrl);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => [
        "crop" => $crop,
        "file" => $curlFile
    ],
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 120,
    CURLOPT_HTTPHEADER => [
        "Accept: application/json"
    ]
]);

// Send image to AI service
$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

// Handle connection failure
if ($response === false) {
    deleteImage($targetPath);

    error_log("FastAPI CURL error: " . $curlError);

    sendResponse([
        "success" => false,
        "error" => "Cannot connect to AI service. Please check the AI server."
    ], 502);
}

// Decode FastAPI response
$aiResult = json_decode($response, true);

// Validate AI response
if (
    $httpCode < 200 ||
    $httpCode >= 300 ||
    !is_array($aiResult) ||
    !isset($aiResult["success"]) ||
    $aiResult["success"] !== true ||
    !isset($aiResult["disease_name"]) ||
    !isset($aiResult["confidence"]) ||
    !is_numeric($aiResult["confidence"])
) {
    deleteImage($targetPath);

    error_log("FastAPI response error: " . $response);

    sendResponse([
        "success" => false,
        "error" => "AI prediction failed. Please try again."
    ], 502);
}

// Predicted disease class
$diseaseName = trim($aiResult["disease_name"]);

if ($diseaseName === "") {
    deleteImage($targetPath);

    sendResponse([
        "success" => false,
        "error" => "AI returned an empty disease name"
    ], 502);
}

// Confidence value
$confidence = max(
    0,
    min(100, (int) round((float) $aiResult["confidence"]))
);

try {

    // Get disease information from database
    $stmt = $pdo->prepare("
        SELECT
            display_name,
            description,
            symptoms,
            treatment,
            prevention
        FROM diseases
        WHERE crop = ?
        AND disease_name = ?
        LIMIT 1
    ");

    $stmt->execute([
        $cropMap[$crop],
        $diseaseName
    ]);

    $disease = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check whether disease exists
    if (!$disease) {
        deleteImage($targetPath);

        error_log(
            "Disease not found: " .
            $cropMap[$crop] . " / " . $diseaseName
        );

        sendResponse([
            "success" => false,
            "error" => "මෙම රෝගයට අදාළ විස්තර Database එකේ නොමැත."
        ], 404);
    }

    // Get database information
    $displayName = !empty($disease["display_name"])
        ? $disease["display_name"]
        : $diseaseName;

    $description = $disease["description"] ?? "";
    $treatment = $disease["treatment"] ?? "";
    $prevention = $disease["prevention"] ?? "";

    // Save scan history for logged-in user
    $insert = $pdo->prepare("
        INSERT INTO scans (
            user_id,
            disease_name,
            confidence,
            crop,
            description,
            treatment,
            prevention,
            image_path
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $insert->execute([
        $userId,
        $displayName,
        $confidence,
        $cropMap[$crop],
        $description,
        $treatment,
        $prevention,
        $fileName
    ]);

    $scanId = (int) $pdo->lastInsertId();

} catch (Throwable $e) {

    deleteImage($targetPath);

    error_log("GoviCare database error: " . $e->getMessage());

    sendResponse([
        "success" => false,
        "error" => "Unable to retrieve or save scan information"
    ], 500);
}

// Return result to frontend
sendResponse([
    "success" => true,
    "scanId" => $scanId,
    "name" => $displayName,
    "confidence" => $confidence,
    "crop" => $cropLabels[$crop],
    "description" => $description,
    "treatment" => $treatment,
    "prevention" => $prevention,
    "imageUrl" => "uploads/" . $fileName
]);

?>
