
<?php

session_start();

require_once __DIR__ . "/api/config.php";

header("Content-Type: application/json; charset=UTF-8");


// ------------------------------------------
// 1. POST REQUEST ONLY
// ------------------------------------------

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "POST method required"
    ]);

    exit;
}


// ------------------------------------------
// 2. GET FORM DATA
// ------------------------------------------

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

$remember = isset($_POST["remember"]) &&
            $_POST["remember"] === "1";


// ------------------------------------------
// 3. VALIDATE INPUTS
// ------------------------------------------

if ($email === "" || $password === "") {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter email and password"
    ]);

    exit;
}


try {

    // --------------------------------------
    // 4. FIND USER
    // --------------------------------------

    $stmt = $pdo->prepare("
        SELECT id, full_name, email, password
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    // --------------------------------------
    // 5. VERIFY PASSWORD
    // --------------------------------------

    if (
        !$user ||
        !password_verify($password, $user["password"])
    ) {

        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Invalid email or password"
        ]);

        exit;
    }


    // --------------------------------------
    // 6. REGENERATE SESSION
    // --------------------------------------

    session_regenerate_id(true);


    // --------------------------------------
    // 7. SAVE USER SESSION
    // --------------------------------------

    $_SESSION["user_id"] = (int) $user["id"];

    $_SESSION["user_name"] = $user["full_name"];

    $_SESSION["user_email"] = $user["email"];


    // --------------------------------------
    // 8. REMEMBER ME - 30 DAYS
    // --------------------------------------

    $cookieName = "govicare_remember";

    $cookieOptions = [
        "expires" => time() + (30 * 24 * 60 * 60),
        "path" => "/",
        "secure" => (
            !empty($_SERVER["HTTPS"]) &&
            $_SERVER["HTTPS"] !== "off"
        ),
        "httponly" => true,
        "samesite" => "Lax"
    ];


    if ($remember) {

        // Generate secure random tokens
        $selector = bin2hex(random_bytes(16));

        $validator = bin2hex(random_bytes(32));

        $tokenHash = hash("sha256", $validator);

        $expiresAt = date(
            "Y-m-d H:i:s",
            time() + (30 * 24 * 60 * 60)
        );


        // Store hashed token in database
        $stmt = $pdo->prepare("
            INSERT INTO remember_tokens
            (
                user_id,
                selector,
                token_hash,
                expires_at
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            (int) $user["id"],
            $selector,
            $tokenHash,
            $expiresAt
        ]);


        // Store selector and validator in browser cookie
        setcookie(
            $cookieName,
            $selector . ":" . $validator,
            $cookieOptions
        );

    } else {

        // Remove old remember cookie if present
        setcookie(
            $cookieName,
            "",
            [
                "expires" => time() - 3600,
                "path" => "/",
                "secure" => $cookieOptions["secure"],
                "httponly" => true,
                "samesite" => "Lax"
            ]
        );

    }


    // --------------------------------------
    // 9. SUCCESS RESPONSE
    // --------------------------------------

    echo json_encode([
        "success" => true,
        "message" => "Login successful",
        "remembered" => $remember,
        "user" => [
            "id" => (int) $user["id"],
            "name" => $user["full_name"],
            "email" => $user["email"]
        ]
    ]);

} catch (Throwable $e) {

    error_log("Login error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Login failed. Please try again."
    ]);

}

?>
