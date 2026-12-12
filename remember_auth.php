
<?php

// ==========================================
// GOVICARE - REMEMBER ME AUTHENTICATION
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/api/config.php";


// ------------------------------------------
// 1. CHECK EXISTING SESSION
// ------------------------------------------

if (isset($_SESSION["user_id"])) {
    return;
}


// ------------------------------------------
// 2. CHECK REMEMBER ME COOKIE
// ------------------------------------------

$cookieName = "govicare_remember";

if (empty($_COOKIE[$cookieName])) {
    return;
}

$cookieValue = $_COOKIE[$cookieName];


// ------------------------------------------
// 3. VALIDATE COOKIE FORMAT
// ------------------------------------------

$parts = explode(":", $cookieValue);

if (count($parts) !== 2) {
    return;
}

$selector = $parts[0];
$validator = $parts[1];

if (
    !preg_match('/^[a-f0-9]{32}$/', $selector) ||
    !preg_match('/^[a-f0-9]{64}$/', $validator)
) {
    return;
}


try {

    // --------------------------------------
    // 4. FIND TOKEN IN DATABASE
    // --------------------------------------

    $stmt = $pdo->prepare("
        SELECT
            rt.id,
            rt.user_id,
            rt.token_hash,
            rt.expires_at,
            u.full_name,
            u.email
        FROM remember_tokens rt
        INNER JOIN users u ON u.id = rt.user_id
        WHERE rt.selector = ?
        LIMIT 1
    ");

    $stmt->execute([$selector]);

    $token = $stmt->fetch(PDO::FETCH_ASSOC);


    // --------------------------------------
    // 5. VERIFY TOKEN
    // --------------------------------------

    if (!$token) {
        return;
    }

    if (strtotime($token["expires_at"]) <= time()) {

        $stmt = $pdo->prepare("
            DELETE FROM remember_tokens
            WHERE id = ?
        ");

        $stmt->execute([$token["id"]]);

        return;
    }

    if (!hash_equals(
        $token["token_hash"],
        hash("sha256", $validator)
    )) {
        return;
    }


    // --------------------------------------
    // 6. RESTORE USER SESSION
    // --------------------------------------

    session_regenerate_id(true);

    $_SESSION["user_id"] = (int) $token["user_id"];
    $_SESSION["user_name"] = $token["full_name"];
    $_SESSION["user_email"] = $token["email"];


} catch (PDOException $e) {

    error_log("Remember authentication error: " . $e->getMessage());

    return;

}

?>
