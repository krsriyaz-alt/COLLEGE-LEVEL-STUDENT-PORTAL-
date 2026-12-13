<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Login - Student Portal</title>
    <link rel="stylesheet" href="style.css"> <!-- Reusing your existing style.css -->
    <style>
        /* Specific styles if needed, else reuse style.css */
        body { background: #0f172a; display: flex; justify-content: center; align-items: center; min-height: 100vh; color: #f8fafc; font-family: sans-serif; }
        .login-card { background: rgba(30, 41, 59, 0.8); padding: 50px; border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); text-align: center; width: 450px;}
        h1 { font-size: 28px; margin-bottom: 10px; }
        .input-group { border-bottom: 2px solid rgba(255,255,255,0.2); margin-bottom: 20px;}
        .input-group input { background: transparent; border: none; color: #fff; padding: 10px; width: 100%; outline: none;}
        .btn-login { background: linear-gradient(135deg, #6366f1, #4338ca); color: #fff; border: none; padding: 15px; border-radius: 30px; width: 100%; font-weight: bold; cursor: pointer;}
        .forgot-link { display: block; text-align: right; font-size: 13px; color: #a5b4fc; margin-top: -10px; margin-bottom: 20px; text-decoration: none;}
        .back-link { display: block; margin-top: 20px; color: #cbd5e1; text-decoration: none; font-size: 14px;}
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Registrar Login</h1>
        <p class="subtitle" style="color:#cbd5e1; margin-bottom:30px;">Login to access the student registration form</p>
        <form action="check_login.php" method="POST">
            <input type="hidden" name="login_type" value="registrar">
            <div class="input-group"><input type="text" name="username" placeholder="Username" required></div>
            <div class="input-group"><input type="password" name="password" placeholder="Password" required></div>
            
            <!-- Added Forgot Password for Registrar -->
            <a href="forgot_password.php?type=registrar" class="forgot-link">Forgot Password?</a>
            
            <button type="submit" class="btn-login">Login to Register Students</button>
        </form>
        <a href="login.php" class="back-link">&larr; Back to Main Portal</a>
    </div>
</body>
</html>