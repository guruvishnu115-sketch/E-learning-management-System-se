<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-Learning Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">E-Learning LMS</a>
  <nav>
    <a href="index.php">Courses</a>
    <?php if (logged_in()): ?>
      <a href="dashboard.php">Dashboard</a>
      <?php if (in_array($_SESSION['user']['role'], ['instructor','admin'], true)): ?>
        <a href="course_create.php">Create course</a>
      <?php endif; ?>
      <span class="nav-user"><?= h($_SESSION['user']['name']) ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php show_flash(); ?>
