<?php
require 'config.php';
require_role(['student']);
$quiz_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$quiz_id) { exit('Invalid quiz.'); }
$stmt = $pdo->prepare("SELECT q.*,c.id AS course_id FROM quizzes q JOIN courses c ON c.id=q.course_id WHERE q.id=?");
$stmt->execute([$quiz_id]); $quiz = $stmt->fetch();
if (!$quiz) { exit('Quiz not found.'); }
$stmt = $pdo->prepare("SELECT id FROM enrollments WHERE student_id=? AND course_id=?");
$stmt->execute([$_SESSION['user']['id'],$quiz['course_id']]);
if (!$stmt->fetch()) { http_response_code(403); exit('Enroll in the course first.'); }

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['answer'] ?? '';
    if (!in_array($selected, ['A','B','C','D'], true)) {
        $result = 'Please select an answer.';
    } else {
        $score = ($selected === $quiz['correct_option']) ? 1 : 0;
        $stmt = $pdo->prepare("INSERT INTO quiz_attempts (student_id,quiz_id,selected_option,score) VALUES (?,?,?,?)");
        $stmt->execute([$_SESSION['user']['id'],$quiz_id,$selected,$score]);
        $result = $score ? 'Correct answer! Score: 100%' : 'Not quite. Score: 0%';
    }
}
require 'header.php';
?>
<h1><?= h($quiz['title']) ?></h1>
<?php if ($result !== null): ?><p class="notice"><?= h($result) ?></p><?php endif; ?>
<form method="post" class="form card">
  <h3><?= h($quiz['question']) ?></h3>
  <?php foreach (['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'] as $letter=>$field): ?>
  <label class="radio"><input type="radio" name="answer" value="<?= $letter ?>" required> <?= $letter ?>. <?= h($quiz[$field]) ?></label>
  <?php endforeach; ?>
  <button type="submit">Submit answer</button>
</form>
<p><a href="course.php?id=<?= (int)$quiz['course_id'] ?>">Back to course</a></p>
<?php require 'footer.php'; ?>
