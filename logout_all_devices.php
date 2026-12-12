
<?php

require_once __DIR__ . "/remember_auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/api/config.php";

// Delete all Remember Me tokens for current user
try {

    $stmt = $pdo->prepare("
        DELETE FROM remember_tokens
        WHERE user_id = ?
    ");

    $stmt->execute([$_SESSION["user_id"]]);

    $message = "All other devices have been logged out successfully.";

} catch (PDOException $e) {

    error_log("Logout all devices error: " . $e->getMessage());

    $message = "Something went wrong. Please try again.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GoviCare - Logout All Devices</title>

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
    margin: 80px auto;
    padding: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
}

h2 {
    color: #218838;
}

.message {
    background: #e3f7e7;
    color: #176b2c;
    padding: 15px;
    border-radius: 9px;
    margin: 20px 0;
    line-height: 1.5;
}

a {
    display: block;
    width: 100%;
    padding: 13px;
    background: #218838;
    color: white;
    text-decoration: none;
    border-radius: 9px;
    margin-top: 12px;
}

a:hover {
    background: #176b2c;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>Logout All Devices</h2>

<div class="message">
    <?php echo htmlspecialchars($message); ?>
</div>

<a href="profile.php">Back to My Profile</a>

</div>

</div>

</body>
</html>
