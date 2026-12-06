<?php
require 'config.php';
require_login();
$user = $_SESSION['user'];
if ($user['role'] === 'student') {
    $stmt = $pdo->prepare("SELECT c.id,c.title,c.description FROM courses c
        JOIN enrollments e ON e.course_id=c.id WHERE e.student_id=? ORDER BY c.title");
    $stmt->execute([$user['id']]);
    $courses = $stmt->fetchAll();
} elseif ($user['role'] === 'instructor') {
    $stmt = $pdo->prepare("SELECT id,title,description FROM courses WHERE instructor_id=? ORDER BY title");
    $stmt->execute([$user['id']]);
    $courses = $stmt->fetchAll();
} else {
    $courses = $pdo->query("SELECT id,title,description FROM courses ORDER BY title")->fetchAll();
}
require 'header.php';
?>
<h1>Dashboard</h1>
<p>Welcome, <?= h($user['name']) ?>. Role: <strong><?= h(ucfirst($user['role'])) ?></strong></p>
<?php if ($user['role'] === 'admin'): ?>
  <p class="notice">Administrator view: all courses are listed. User roles can be managed in the database for this demo.</p>
<?php endif; ?>
<h2><?= $user['role'] === 'student' ? 'My enrolled courses' : 'Courses you manage' ?></h2>
<div class="grid">
<?php foreach ($courses as $course): ?>
  <article class="card">
    <h3><?= h($course['title']) ?></h3>
    <p><?= h($course['description']) ?></p>
    <a class="button" href="course.php?id=<?= (int)$course['id'] ?>">Open</a>
  </article>
<?php endforeach; ?>
<?php if (!$courses): ?><p>No courses to display.</p><?php endif; ?>
</div>
<?php require 'footer.php'; ?>
