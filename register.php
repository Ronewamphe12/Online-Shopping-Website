<?php
require_once 'config.php';
if (current_user()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter your name, a valid email and a password of at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => 'customer'];
            header('Location: index.php'); exit;
        } catch (PDOException $e) { $error = 'That email address is already registered.'; }
    }
}
$pageTitle = 'Create account'; require 'includes/header.php';
?>
<div class="auth-wrap"><form method="post" class="form-card auth-card">
    <span class="eyebrow">JOIN SHopease</span><h1>Create your account</h1><p>Save your details and check out faster.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <label>Full name<input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
    <label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" minlength="8" required></label>
    <button class="button button-dark full-width">Create account</button>
    <p class="form-foot">Already registered? <a href="login.php">Sign in</a></p>
</form></div>
<?php require 'includes/footer.php'; ?>
