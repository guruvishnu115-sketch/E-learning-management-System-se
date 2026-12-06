<?php
require 'config.php';
require_role(['student']);
$stmt = $pdo->prepare("SELECT c.id,c.title,
  (SELECT COUNT(*) FROM lessons l WHERE l.course_id=c.id) AS total,
  (SELECT COUNT(*) FROM lesson_completions lc JOIN lessons l2 ON l2.id=lc.lesson_id
   WHERE l2.course_id=c.id AND lc.student_id=?) AS done
  FROM courses c JOIN enrollments e ON e.course_id=c.id WHERE e.student_id=?");
$stmt->execute([$_SESSION['user']['id'],$_SESSION['user']['id']]);
$rows = $stmt->fetchAll();
require 'header.php';
?>
<h1>My learning progress</h1>
<table>
<thead><tr><th>Course</th><th>Completed lessons</th><th>Progress</th></tr></thead>
<tbody>
<?php foreach ($rows as $row):
  $percent = $row['total'] ? round(($row['done']/$row['total'])*100) : 0; ?>
<tr>
  <td><a href="course.php?id=<?= (int)$row['id'] ?>"><?= h($row['title']) ?></a></td>
  <td><?= (int)$row['done'] ?> / <?= (int)$row['total'] ?></td>
  <td><?= $percent ?>%</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require 'footer.php'; ?>
