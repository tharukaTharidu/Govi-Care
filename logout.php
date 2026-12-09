

<?php

session_start();

require_once __DIR__ . "/api/config.php";

$cookieName = "govicare_remember";

// Remove Remember Me token from database
if (!empty($_COOKIE[$cookieName])) {

    $parts = explode(":", $_COOKIE[$cookieName]);

    if (
        count($parts) === 2 &&
        preg_match('/^[a-f0-9]{32}$/', $parts[0])
    ) {
        try {
            $stmt = $pdo->prepare("
                DELETE FROM remember_tokens
                WHERE selector = ?
            ");

            $stmt->execute([$parts[0]]);

        } catch (PDOException $e) {
            error_log("Remember token logout error: " . $e->getMessage());
        }
    }
}

// Remove Remember Me cookie
$secure = (
    isset($_SERVER["HTTPS"]) &&
    $_SERVER["HTTPS"] !== "off"
);

setcookie($cookieName, "", [
    "expires" => time() - 3600,
    "path" => "/",
    "secure" => $secure,
    "httponly" => true,
    "samesite" => "Lax"
]);

// Clear session
$_SESSION = [];

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $params["path"],
        "domain" => $params["domain"],
        "secure" => $params["secure"],
        "httponly" => $params["httponly"],
        "samesite" => "Lax"
    ]);
}

session_destroy();

header("Location: login.html");
exit;

?>
