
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

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Check empty fields
    if (
        $currentPassword === "" ||
        $newPassword === "" ||
        $confirmPassword === ""
    ) {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (strlen($newPassword) < 8) {

        $message = "New password must contain at least 8 characters.";
        $messageType = "error";

    } elseif ($newPassword !== $confirmPassword) {

        $message = "New password and confirm password do not match.";
        $messageType = "error";

    } else {

        try {

            // Get current password from database
            $stmt = $pdo->prepare("
                SELECT password
                FROM users
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$_SESSION["user_id"]]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify current password
            if (
                !$user ||
                !password_verify($currentPassword, $user["password"])
            ) {

                $message = "Current password is incorrect.";
                $messageType = "error";

            } else {

                // Hash new password
                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                // Start database transaction
                $pdo->beginTransaction();

                // Update password
                $update = $pdo->prepare("
                    UPDATE users
                    SET password = ?
                    WHERE id = ?
                ");

                $update->execute([
                    $hashedPassword,
                    $_SESSION["user_id"]
                ]);

                // Delete all Remember Me tokens
                $deleteTokens = $pdo->prepare("
                    DELETE FROM remember_tokens
                    WHERE user_id = ?
                ");

                $deleteTokens->execute([
                    $_SESSION["user_id"]
                ]);

                // Complete transaction
                $pdo->commit();

                $message = "Password changed successfully! Please login again on other devices.";
                $messageType = "success";
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log("Password change error: " . $e->getMessage());

            $message = "Something went wrong. Please try again.";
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

<title>GoviCare - Change Password</title>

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
    color: #218838;
    text-align: center;
    margin-top: 0;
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
    border-color: #218838;
}

button, .back {
    display: block;
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 9px;
    background: #218838;
    color: white;
    font-size: 15px;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    margin-top: 12px;
}

.back {
    background: #68756c;
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
    line-height: 1.5;
}

.error {
    background: #ffe5e5;
    color: #b00020;
}

.success {
    background: #e3f7e7;
    color: #176b2c;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>Change Password</h2>

<?php if ($message !== ""): ?>

    <div class="message <?php echo htmlspecialchars($messageType); ?>">

        <?php echo htmlspecialchars($message); ?>

    </div>

<?php endif; ?>


<form method="POST">

    <div class="form-group">

        <label>Current Password</label>

        <input
            type="password"
            name="current_password"
            required
        >

    </div>


    <div class="form-group">

        <label>New Password</label>

        <input
            type="password"
            name="new_password"
            minlength="8"
            required
        >

    </div>


    <div class="form-group">

        <label>Confirm New Password</label>

        <input
            type="password"
            name="confirm_password"
            minlength="8"
            required
        >

    </div>


    <button type="submit">
        Update Password
    </button>


    <a href="profile.php" class="back">
        Back to Profile
    </a>

</form>

</div>

</div>

</body>
</html>
