<?php
require 'config.php';
$stmt = $pdo->query("SELECT c.*, u.name AS instructor,
    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id=c.id) AS learners
    FROM courses c JOIN users u ON u.id=c.instructor_id ORDER BY c.created_at DESC");
$courses = $stmt->fetchAll();
require 'header.php';
?>
<section class="hero">
  <h1>Learn at your own pace</h1>
  <p>Browse courses, study lessons and track your learning progress.</p>
</section>
<h2>Available courses</h2>
<div class="grid">
<?php foreach ($courses as $course): ?>
  <article class="card">
    <h3><?= h($course['title']) ?></h3>
    <p><?= nl2br(h($course['description'])) ?></p>
    <small>Instructor: <?= h($course['instructor']) ?> · <?= (int)$course['learners'] ?> enrolled</small>
    <p><a class="button" href="course.php?id=<?= (int)$course['id'] ?>">Open course</a></p>
  </article>
<?php endforeach; ?>
<?php if (!$courses): ?><p>No courses yet. An instructor can create the first course after logging in.</p><?php endif; ?>
</div>
<?php require 'footer.php'; ?>
