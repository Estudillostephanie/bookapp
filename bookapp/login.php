<?php
require "inc/db.php";
require "inc/functions.php";

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // fetch user by username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // verify password
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        redirect("index.php");
    } else {
        $error = "Incorrect username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .login-container { height: 100vh; }
        .brand-text { font-size: 45px; font-weight: 700; color: #1877f2; }
        .login-card { width: 380px; border-radius: 10px; padding: 20px; }
        .btn-login { background: #1877f2; font-size: 18px; }
        .btn-login:hover { background: #0f5ec4; }
        .btn-back { background: #6c757d; color: white; margin-bottom: 10px; }
        .btn-back:hover { background: #5a6268; }
    </style>
</head>
<body>

<div class="container login-container d-flex align-items-center justify-content-center">
    <div class="row w-100 d-flex justify-content-center">

        <!-- LEFT SIDE BRAND -->
        <div class="col-md-6 text-center text-md-start mb-4">
            <div class="brand-text">bookapp</div>
            <h4 class="fw-normal">Connect and manage your books easily.</h4>
        </div>

        <!-- RIGHT SIDE LOGIN FORM -->
        <div class="col-md-4">
            <div class="card login-card shadow-sm">

                <!-- BACK BUTTON -->
                <a href="index.php" class="btn btn-back w-100 mb-3">← Back</a>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <button class="btn btn-login w-100 text-white mb-3">Log In</button>
                </form>

                <hr>
                <a href="register.php" class="btn btn-success w-100 mt-3">Create new account</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
