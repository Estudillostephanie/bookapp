<?php
require "inc/db.php";
require "inc/functions.php";

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // check if username already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $error = "Username already exists.";
    } else {
        // hash password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // insert user
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);

        $_SESSION["success"] = "Account created! Please log in.";
        redirect("login.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .register-card { width: 420px; border-radius: 10px; padding: 25px; }
        .btn-register { background: #42b72a; font-size: 17px; }
        .btn-register:hover { background: #36a420; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">

    <div class="card register-card shadow-sm">

        <h3 class="text-center mb-3">Create an account</h3>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <label class="fw-bold">Username</label>
            <input class="form-control mb-3" type="text" name="username" required>

            <label class="fw-bold">Password</label>
            <input class="form-control mb-3" type="password" name="password" required>

            <button class="btn btn-register w-100 text-white">Sign Up</button>
        </form>

        <div class="text-center mt-3">
            <a href="login.php">Already have an account?</a>
        </div>

    </div>

</div>

</body>
</html>
