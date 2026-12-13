<?php
require 'db.php'; // DB connection

$message = '';
$type = isset($_GET['type']) ? $_GET['type'] : 'admin'; // 'admin' or 'registrar'
$table = ($type === 'registrar') ? 'registrars' : 'admins';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $type = $_POST['type'];
    $table = ($type === 'registrar') ? 'registrars' : 'admins';

    // Check if email exists
    $sql = "SELECT id FROM $table WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Generate a secure, random token (Reset Key)
        $token = bin2hex(random_bytes(32)); 
        $hashedToken = password_hash($token, PASSWORD_DEFAULT); // Hash it for DB storage
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Valid for 1 hour

        // Update the user record with the token and expiry
        $updateSql = "UPDATE $table SET reset_key = '$hashedToken', reset_key_expires = '$expiry' WHERE email = '$email'";
        if ($conn->query($updateSql) === TRUE) {
            // Real application-la: Send email with link like `reset_password.php?key=$token&email=$email&type=$type`
            $message = "<span style='color:#34d399;'>If the email exists, a password reset key has been sent. Please check your inbox.</span><br>(Simulated Key for testing: $token)";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        // For security, don't confirm if email exists or not
        $message = "<span style='color:#34d399;'>If the email exists, a password reset key has been sent. Please check your inbox.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Student Portal</title>
    <style>
        body { background: #0f172a; display: flex; justify-content: center; align-items: center; min-height: 100vh; color: #f8fafc; font-family: sans-serif; text-align: center;}
        .card { background: rgba(30, 41, 59, 0.8); padding: 40px; border-radius: 20px; width: 400px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);}
        input { background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 12px; border-radius: 8px; width: 100%; box-sizing: border-box; margin-bottom: 20px;}
        button { background: linear-gradient(135deg, #6366f1, #4338ca); color: #fff; border: none; padding: 12px 20px; border-radius: 25px; font-weight: bold; cursor: pointer;}
        a { color: #a5b4fc; text-decoration: none; font-size: 14px; display: block; margin-top: 20px;}
    </style>
</head>
<body>
    <div class="card">
        <h2>Forgot Password?</h2>
        <p style="color:#cbd5e1; margin-bottom:30px;">Enter your registered email to receive a password reset key.</p>
        <?php if($message) echo "<p>$message</p>"; ?>
        <form action="" method="POST">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
            <input type="email" name="email" placeholder="Enter your Email" required>
            <button type="submit">Request Reset Key</button>
        </form>
        <a href="login.php">&larr; Back to Login</a>
    </div>
</body>
</html>