
<?php

require_once __DIR__ . "/api/config.php";

header("Content-Type: application/json; charset=UTF-8");

// POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "POST method required"
    ]);
    exit;
}

// Get form data
$fullName = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

// Validate required fields
if (
    $fullName === "" ||
    $email === "" ||
    $password === "" ||
    $confirmPassword === ""
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please fill all required fields"
    ]);
    exit;
}

// Validate name
if (strlen($fullName) > 100) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Name is too long"
    ]);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid email address"
    ]);
    exit;
}

// Validate phone
if (strlen($phone) > 20) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Phone number is too long"
    ]);
    exit;
}

// Validate password
if (strlen($password) < 8) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Password must contain at least 8 characters"
    ]);
    exit;
}

// Confirm password
if ($password !== $confirmPassword) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Passwords do not match"
    ]);
    exit;
}

try {

    // Check existing email
    $check = $pdo->prepare(
        "SELECT id FROM users WHERE email = ? LIMIT 1"
    );

    $check->execute([$email]);

    if ($check->fetch()) {
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "This email is already registered"
        ]);
        exit;
    }

    // Securely hash password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert new user
    $stmt = $pdo->prepare("
        INSERT INTO users (
            full_name,
            email,
            phone,
            password
        )
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $fullName,
        $email,
        $phone,
        $hashedPassword
    ]);

    http_response_code(201);

    echo json_encode([
        "success" => true,
        "message" => "Registration successful",
        "user_id" => (int) $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {

    error_log("Registration error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Registration failed. Please try again."
    ]);
}

?>
