
<?php
require_once __DIR__ . "/remember_auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/api/config.php";

$stmt = $pdo->prepare("
    SELECT id, full_name, email, phone, created_at
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GoviCare - My Profile</title>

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
    max-width: 650px;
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
    margin-top: 0;
}

.avatar {
    width: 85px;
    height: 85px;
    background: #218838;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    margin: 20px auto;
}

.info {
    background: #f5faf5;
    padding: 15px;
    border-radius: 10px;
    margin: 15px 0;
}

.label {
    color: #718078;
    font-size: 13px;
    margin-bottom: 7px;
}

.value {
    font-size: 16px;
    font-weight: bold;
    word-break: break-word;
}

.back {
    display: block;
    width: 100%;
    padding: 13px;
    border-radius: 9px;
    background: #218838;
    color: white;
    font-size: 15px;
    text-align: center;
    text-decoration: none;
    margin-top: 20px;
}
</style>
</head>

<body>

<div class="container">
    <div class="card">

        <h2>My Profile</h2>

        <div class="avatar">👤</div>

        <div class="info">
            <div class="label">User ID</div>
            <div class="value">
                <?php echo htmlspecialchars($user["id"]); ?>
            </div>
        </div>

        <div class="info">
            <div class="label">Full Name</div>
            <div class="value">
                <?php echo htmlspecialchars($user["full_name"]); ?>
            </div>
        </div>

        <div class="info">
            <div class="label">Email Address</div>
            <div class="value">
                <?php echo htmlspecialchars($user["email"]); ?>
            </div>
        </div>

        <div class="info">
            <div class="label">Phone Number</div>
            <div class="value">
                <?php echo htmlspecialchars($user["phone"] ?? "Not provided"); ?>
            </div>
        </div>

        <div class="info">
            <div class="label">Account Created</div>
            <div class="value">
                <?php echo htmlspecialchars($user["created_at"]); ?>
            </div>
        </div>
        <a href="edit_profile.php" class="back">Edit Profile</a>
        <a href="change_password.php" class="back">Change Password</a>
        <a href="logout_all_devices.php" class="back"
   onclick="return confirm('Are you sure you want to logout all devices?');">
   Logout All Devices
</a>
        <a href="index.php" class="back">Back to Home</a>

    </div>
</div>

</body>
</html>
```