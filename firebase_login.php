<?php

session_start();

require_once __DIR__ . "/api/config.php";

header("Content-Type: application/json; charset=UTF-8");

const FIREBASE_PROJECT_ID = "govicare-fbd9e";
const FIREBASE_CERTS_URL = "https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "POST method required"
    ]);
    exit;
}

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

$idToken = trim($data["id_token"] ?? "");
$remember = ($data["remember"] ?? "0") === "1";

if ($idToken === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Missing Firebase ID token"
    ]);
    exit;
}

/**
 * Decode a base64url-encoded string.
 */
function base64UrlDecode(string $input): string
{
    $remainder = strlen($input) % 4;
    if ($remainder > 0) {
        $input .= str_repeat("=", 4 - $remainder);
    }
    $decoded = base64_decode(strtr($input, "-_", "+/"), true);
    if ($decoded === false) {
        throw new RuntimeException("Invalid base64url encoding");
    }
    return $decoded;
}

/**
 * Fetch Google's public X.509 certificates for Firebase ID token verification.
 */
function fetchFirebaseCerts(bool $forceRefresh = false): array
{
    $cacheFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "govicare_firebase_certs.json";

    if (!$forceRefresh && is_file($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }
    }

    $json = false;
    if (function_exists("curl_init")) {
        $ch = curl_init(FIREBASE_CERTS_URL);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true
        ]);
        $json = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($httpCode !== 200) {
            $json = false;
        }
    }

    if ($json === false) {
        $context = stream_context_create([
            "http" => ["timeout" => 10]
        ]);
        $json = @file_get_contents(FIREBASE_CERTS_URL, false, $context);
    }

    if ($json === false) {
        throw new RuntimeException("Unable to fetch Firebase public certificates");
    }

    $certs = json_decode($json, true);
    if (!is_array($certs) || empty($certs)) {
        throw new RuntimeException("Invalid Firebase certificates response");
    }

    @file_put_contents($cacheFile, $json);
    return $certs;
}

/**
 * Verify a Firebase ID token (RS256) and return its claims payload.
 */
function verifyFirebaseIdToken(string $idToken): array
{
    $parts = explode(".", $idToken);
    if (count($parts) !== 3) {
        throw new RuntimeException("Invalid token format");
    }

    [$headerB64, $payloadB64, $signatureB64] = $parts;

    $header = json_decode(base64UrlDecode($headerB64), true);
    $payload = json_decode(base64UrlDecode($payloadB64), true);
    $signature = base64UrlDecode($signatureB64);

    if (!is_array($header) || !is_array($payload)) {
        throw new RuntimeException("Invalid token JSON");
    }

    if (($header["alg"] ?? "") !== "RS256" || empty($header["kid"])) {
        throw new RuntimeException("Unsupported token algorithm or missing key ID");
    }

    $kid = (string) $header["kid"];
    $certs = fetchFirebaseCerts(false);
    if (!isset($certs[$kid])) {
        $certs = fetchFirebaseCerts(true);
    }

    if (!isset($certs[$kid])) {
        throw new RuntimeException("Public key not found for token");
    }

    $publicKey = openssl_pkey_get_public($certs[$kid]);
    if ($publicKey === false) {
        throw new RuntimeException("Invalid public certificate");
    }

    $verified = openssl_verify(
        $headerB64 . "." . $payloadB64,
        $signature,
        $publicKey,
        OPENSSL_ALGO_SHA256
    );

    if ($verified !== 1) {
        throw new RuntimeException("Invalid token signature");
    }

    $now = time();
    $expectedIssuer = "https://securetoken.google.com/" . FIREBASE_PROJECT_ID;

    if (($payload["aud"] ?? "") !== FIREBASE_PROJECT_ID) {
        throw new RuntimeException("Token audience mismatch");
    }
    if (($payload["iss"] ?? "") !== $expectedIssuer) {
        throw new RuntimeException("Token issuer mismatch");
    }
    if (empty($payload["sub"]) || !is_string($payload["sub"])) {
        throw new RuntimeException("Invalid token subject");
    }
    if ((int) ($payload["exp"] ?? 0) <= $now) {
        throw new RuntimeException("Token has expired");
    }
    if ((int) ($payload["iat"] ?? 0) > $now + 300) {
        throw new RuntimeException("Token issued-at time is in the future");
    }

    $email = trim((string) ($payload["email"] ?? ""));
    $emailVerified = (bool) ($payload["email_verified"] ?? false);
    if ($email === "" || !$emailVerified) {
        throw new RuntimeException("Verified Google email is required");
    }

    return $payload;
}

try {
    $claims = verifyFirebaseIdToken($idToken);

    $email = trim((string) $claims["email"]);
    $googleName = trim((string) ($claims["name"] ?? ""));
    if ($googleName === "") {
        $googleName = strstr($email, "@", true) ?: "GoviCare User";
    }
    $googleName = mb_substr($googleName, 0, 100);

    // Find existing user by email or create a new one
    $stmt = $pdo->prepare("
        SELECT id, full_name, email
        FROM users
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $userId = (int) $user["id"];
        $userName = $user["full_name"] !== "" ? $user["full_name"] : $googleName;
    } else {
        $randomPasswordHash = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);

        $insert = $pdo->prepare("
            INSERT INTO users (full_name, email, phone, password)
            VALUES (?, ?, ?, ?)
        ");
        $insert->execute([
            $googleName,
            $email,
            "",
            $randomPasswordHash
        ]);

        $userId = (int) $pdo->lastInsertId();
        $userName = $googleName;
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $userId;
    $_SESSION["user_name"] = $userName;
    $_SESSION["user_email"] = $email;

    // Remember Me - 30 days
    $cookieName = "govicare_remember";
    $cookieOptions = [
        "expires" => time() + (30 * 24 * 60 * 60),
        "path" => "/",
        "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"),
        "httponly" => true,
        "samesite" => "Lax"
    ];

    if ($remember) {
        $selector = bin2hex(random_bytes(16));
        $validator = bin2hex(random_bytes(32));
        $tokenHash = hash("sha256", $validator);
        $expiresAt = date("Y-m-d H:i:s", time() + (30 * 24 * 60 * 60));

        $tokenStmt = $pdo->prepare("
            INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at)
            VALUES (?, ?, ?, ?)
        ");
        $tokenStmt->execute([$userId, $selector, $tokenHash, $expiresAt]);

        setcookie($cookieName, $selector . ":" . $validator, $cookieOptions);
    }

    echo json_encode([
        "success" => true,
        "message" => "Google login successful",
        "user" => [
            "id" => $userId,
            "name" => $userName,
            "email" => $email
        ]
    ]);
} catch (Throwable $e) {
    error_log("Firebase login error: " . $e->getMessage());

    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Google authentication failed: " . $e->getMessage()
    ]);
}
