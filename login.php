<?php
require_once 'config.php';
if (current_user()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? '')); $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']); $_SESSION['user'] = $user;
        header('Location: index.php'); exit;
    }
    $error = 'Email or password is incorrect.';
}
$pageTitle = 'Login'; require 'includes/header.php';
?>
<div class="auth-wrap"><form method="post" class="form-card auth-card">
    <span class="eyebrow">WELCOME BACK</span><h1>Sign in</h1><p>Log in to continue shopping.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="button button-dark full-width">Sign in</button>
    <p class="form-foot">New to ShopEase? <a href="register.php">Create an account</a></p>
</form></div>
<?php require 'includes/footer.php'; ?>
