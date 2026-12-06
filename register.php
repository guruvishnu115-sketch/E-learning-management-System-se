<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a name, valid email, and password with at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'student')");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('Registration successful. Please log in.');
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $error = 'That email address is already registered.';
        }
    }
}
require 'header.php';
?>
<h1>Student registration</h1>
<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="form">
  <label>Full name<input name="name" required maxlength="100"></label>
  <label>Email<input type="email" name="email" required maxlength="150"></label>
  <label>Password (minimum 8 characters)<input type="password" name="password" required minlength="8"></label>
  <button type="submit">Create account</button>
</form>
<?php require 'footer.php'; ?>
