<?php
require_once 'functions.php';
if(isLoggedIn()) header('Location: dashboard.php');
$err = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user = login($_POST['username'] ?? '', $_POST['password'] ?? '');
    if($user){
        $_SESSION['user'] = $user;
        header('Location: dashboard.php');
        exit;
    } else {
        $err = 'Username atau password salah';
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - KreditApp</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="assets/css/custom.css" rel="stylesheet">


<style>
body {
    background: linear-gradient(135deg, #3a6ff3, #00b4d8);
    height: 100vh;
}
.login-box {
    max-width: 420px;
    background: #ffffff;
    border-radius: 14px;
    padding: 32px 30px;
    box-shadow: 0px 10px 28px rgba(0,0,0,.12);
}
.logo-title {
    font-size: 24px;
    font-weight: 700;
    color: #3a6ff3;
}
.input-group-text {
    background: #eef1ff;
    border-right: none;
}
.form-control {
    border-left: none;
    background: #f9fbff;
}
.form-control:focus {
    background: #ffffff;
}
.btn-login {
    font-weight: 600;
    border-radius: 8px;
}
.footer-info {
    color: #ffffff;
    opacity: .8;
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    
    <div class="login-box">
        <div class="text-center mb-3">
            <i class="fa fa-building-columns fa-2x text-primary"></i>
            <div class="logo-title mt-1">KreditApp</div>
            <p class="text-muted small">Aplikasi Penilaian Kredit</p>
        </div>

        <?php if($err): ?>
        <div class="alert alert-danger py-2 small">
            <i class="fa fa-exclamation-circle"></i> 
            <?php echo htmlspecialchars($err) ?>
        </div>
        <?php endif; ?>

        <form method="post">

            <label class="form-label small fw-semibold">Username</label>
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fa fa-user"></i>
                </span>
                <input class="form-control" name="username" required>
            </div>

            <label class="form-label small fw-semibold">Password</label>
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fa fa-lock"></i>
                </span>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button class="btn btn-primary w-100 btn-login">
                <i class="fa fa-sign-in-alt"></i> Masuk
            </button>

        </form>
    </div>

</div>

<p class="text-center small footer-info">
    Demo: username <b>admin</b> / password <b>admin123</b>
</p>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
