
<?php

require_once __DIR__ . "/remember_auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/api/config.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    if ($password === "" || $confirmation !== "DELETE") {

        $message = "Please enter your password and type DELETE correctly.";
        $messageType = "error";

    } else {

        try {

            $userId = (int) $_SESSION["user_id"];

            // Verify current password
            $stmt = $pdo->prepare("
                SELECT password
                FROM users
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                !$user ||
                !password_verify($password, $user["password"])
            ) {

                $message = "Incorrect password. Account was not deleted.";
                $messageType = "error";

            } else {

                // Get this user's uploaded image filenames
                $stmt = $pdo->prepare("
                    SELECT image_path
                    FROM scans
                    WHERE user_id = ?
                ");

                $stmt->execute([$userId]);
                $scans = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Start database transaction
                $pdo->beginTransaction();

                // Delete user's scan history
                $stmt = $pdo->prepare("
                    DELETE FROM scans
                    WHERE user_id = ?
                ");

                $stmt->execute([$userId]);

                // Delete user's Remember Me tokens
                $stmt = $pdo->prepare("
                    DELETE FROM remember_tokens
                    WHERE user_id = ?
                ");

                $stmt->execute([$userId]);

                // Delete user account
                $stmt = $pdo->prepare("
                    DELETE FROM users
                    WHERE id = ?
                ");

                $stmt->execute([$userId]);

                if ($stmt->rowCount() !== 1) {
                    throw new Exception("Account deletion failed.");
                }

                // Complete database transaction
                $pdo->commit();

                // Delete only this user's uploaded images
                $uploadDir = __DIR__ . "/uploads/";

                foreach ($scans as $scan) {

                    $fileName = basename(
                        (string) $scan["image_path"]
                    );

                    // Only delete generated scan image files
                    if (
                        preg_match(
                            '/^scan_[a-zA-Z0-9_.-]+$/',
                            $fileName
                        )
                    ) {

                        $filePath = $uploadDir . $fileName;

                        if (is_file($filePath)) {
                            if (!@unlink($filePath)) {
                                error_log(
                                    "Could not delete uploaded image: " .
                                    $fileName
                                );
                            }
                        }
                    }
                }

                // Clear Remember Me cookie
                setcookie(
                    "govicare_remember",
                    "",
                    [
                        "expires" => time() - 3600,
                        "path" => "/",
                        "secure" => !empty($_SERVER["HTTPS"]) &&
                                    $_SERVER["HTTPS"] !== "off",
                        "httponly" => true,
                        "samesite" => "Lax"
                    ]
                );

                // Destroy current session
                $_SESSION = [];

                if (ini_get("session.use_cookies")) {

                    $params = session_get_cookie_params();

                    setcookie(
                        session_name(),
                        "",
                        time() - 42000,
                        $params["path"],
                        $params["domain"],
                        $params["secure"],
                        $params["httponly"]
                    );
                }

                session_destroy();

                // Redirect after successful deletion
                header("Location: login.html?account_deleted=1");
                exit;
            }

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                "GoviCare account deletion error: " .
                $e->getMessage()
            );

            $message = "Unable to delete account. Please try again.";
            $messageType = "error";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GoviCare - Delete Account</title>

<style>

* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f1f8f2;
    color: #26352a;
}

.container {
    max-width: 500px;
    margin: 50px auto;
    padding: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
}

h2 {
    color: #c62828;
    text-align: center;
    margin-top: 0;
}

.warning {
    background: #fff0f0;
    color: #a71919;
    padding: 15px;
    border-radius: 9px;
    line-height: 1.6;
    margin-bottom: 22px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #c62828;
}

button, .back {
    display: block;
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 9px;
    font-size: 15px;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    margin-top: 12px;
}

button {
    background: #c62828;
    color: white;
}

.back {
    background: #68756c;
    color: white;
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
}

.error {
    background: #ffe5e5;
    color: #b00020;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>Delete My Account</h2>

<div class="warning">

<strong>Warning!</strong><br>

Deleting your account will permanently remove:

<ul>
    <li>Your user account</li>
    <li>Your scan history</li>
    <li>Your uploaded scan images</li>
    <li>Your Remember Me login tokens</li>
</ul>

This action cannot be undone.

</div>

<?php if ($message !== ""): ?>

<div class="message error">
    <?php echo htmlspecialchars($message); ?>
</div>

<?php endif; ?>

<form method="POST">

    <div class="form-group">

        <label>Current Password</label>

        <input
            type="password"
            name="password"
            required
        >

    </div>

    <div class="form-group">

        <label>Type DELETE to confirm</label>

        <input
            type="text"
            name="confirmation"
            placeholder="Type DELETE"
            required
        >

    </div>

    <button
        type="submit"
        onclick="return confirm('Are you absolutely sure? This action cannot be undone.');"
    >
        Permanently Delete Account
    </button>

    <a href="profile.php" class="back">
        Cancel
    </a>

</form>

</div>

</div>

</body>
</html>
