
<?php
require_once __DIR__ . "/remember_auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

require_once __DIR__ . "/api/config.php";

$stmt = $pdo->prepare("
    SELECT id, full_name, email, phone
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

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($fullName === "" || $email === "") {
        $message = "Full Name and Email are required.";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";
    } else {
        $check = $pdo->prepare("
            SELECT id FROM users
            WHERE email = ? AND id != ?
            LIMIT 1
        ");
        $check->execute([$email, $_SESSION["user_id"]]);

        if ($check->fetch()) {
            $message = "This email is already used by another account.";
            $messageType = "error";
        } else {
            $update = $pdo->prepare("
                UPDATE users
                SET full_name = ?, email = ?, phone = ?
                WHERE id = ?
            ");

            $update->execute([
                $fullName,
                $email,
                $phone,
                $_SESSION["user_id"]
            ]);

            header("Location: profile.php?updated=1");
            exit;
        }
    }

    $user["full_name"] = $fullName;
    $user["email"] = $email;
    $user["phone"] = $phone;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GoviCare - Edit Profile</title>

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
    max-width: 550px;
    margin: 40px auto;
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

<h2>Edit My Profile</h2>

<?php if ($message !== ""): ?>
    <div class="message error">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<form method="POST">

    <div class="form-group">
        <label>Full Name</label>
        <input
            type="text"
            name="full_name"
            value="<?php echo htmlspecialchars($user["full_name"]); ?>"
            required
        >
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($user["email"]); ?>"
            required
        >
    </div>

    <div class="form-group">
        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
        >
    </div>

    <button type="submit">Save Changes</button>

    <a href="profile.php" class="back">Cancel</a>

</form>

</div>
</div>

</body>
</html>
