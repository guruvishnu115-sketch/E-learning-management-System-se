<?php
require 'config.php';
require_role(['student']);
$lesson_id = filter_input(INPUT_POST, 'lesson_id', FILTER_VALIDATE_INT);
$course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
if (!$lesson_id || !$course_id) { exit('Invalid request.'); }

$stmt = $pdo->prepare("SELECT l.id FROM lessons l JOIN enrollments e ON e.course_id=l.course_id
 WHERE l.id=? AND l.course_id=? AND e.student_id=?");
$stmt->execute([$lesson_id,$course_id,$_SESSION['user']['id']]);
if (!$stmt->fetch()) { http_response_code(403); exit('You are not enrolled in this course.'); }

$stmt = $pdo->prepare("INSERT IGNORE INTO lesson_completions (student_id,lesson_id) VALUES (?,?)");
$stmt->execute([$_SESSION['user']['id'],$lesson_id]);
flash('Lesson marked as completed.');
header('Location: course.php?id=' . $course_id);
exit;
?>
