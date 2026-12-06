<?php
require 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('Invalid course.'); }
$stmt = $pdo->prepare("SELECT c.*,u.name AS instructor FROM courses c JOIN users u ON u.id=c.instructor_id WHERE c.id=?");
$stmt->execute([$id]);
$course = $stmt->fetch();
if (!$course) { http_response_code(404); exit('Course not found.'); }

$is_enrolled = false;
if (logged_in() && $_SESSION['user']['role'] === 'student') {
    $stmt = $pdo->prepare("SELECT id FROM enrollments WHERE student_id=? AND course_id=?");
    $stmt->execute([$_SESSION['user']['id'], $id]);
    $is_enrolled = (bool)$stmt->fetch();
}
$can_manage = logged_in() && in_array($_SESSION['user']['role'], ['admin','instructor'], true)
    && ($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['id'] == $course['instructor_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    require_login();
    if ($_SESSION['user']['role'] !== 'student') { exit('Only students can enroll.'); }
    $stmt = $pdo->prepare("INSERT IGNORE INTO enrollments (student_id,course_id) VALUES (?,?)");
    $stmt->execute([$_SESSION['user']['id'], $id]);
    flash('You are enrolled in this course.');
    header('Location: course.php?id=' . $id);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_lesson'])) {
    if (!$can_manage) { http_response_code(403); exit('Access denied.'); }
    $title = trim($_POST['lesson_title'] ?? '');
    $content = trim($_POST['lesson_content'] ?? '');
    if ($title !== '') {
        $stmt = $pdo->prepare("INSERT INTO lessons (course_id,title,content,lesson_order) VALUES (?,?,?,(SELECT COALESCE(MAX(x.lesson_order),0)+1 FROM (SELECT lesson_order FROM lessons WHERE course_id=?) x))");
        $stmt->execute([$id, $title, $content, $id]);
        flash('Lesson added.');
    }
    header('Location: course.php?id=' . $id);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_quiz'])) {
    if (!$can_manage) { http_response_code(403); exit('Access denied.'); }
    $title = trim($_POST['quiz_title'] ?? '');
    $question = trim($_POST['question'] ?? '');
    $opts = [trim($_POST['a'] ?? ''), trim($_POST['b'] ?? ''), trim($_POST['c'] ?? ''), trim($_POST['d'] ?? '')];
    $correct = $_POST['correct'] ?? '';
    if ($title && $question && !in_array('', $opts, true) && in_array($correct, ['A','B','C','D'], true)) {
        $stmt = $pdo->prepare("INSERT INTO quizzes (course_id,title,question,option_a,option_b,option_c,option_d,correct_option) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$id,$title,$question,$opts[0],$opts[1],$opts[2],$opts[3],$correct]);
        flash('Quiz question added.');
    }
    header('Location: course.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id=? ORDER BY lesson_order,id");
$stmt->execute([$id]); $lessons = $stmt->fetchAll();
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE course_id=? ORDER BY id");
$stmt->execute([$id]); $quizzes = $stmt->fetchAll();

$completed = [];
if (logged_in() && $_SESSION['user']['role'] === 'student') {
    $stmt = $pdo->prepare("SELECT lesson_id FROM lesson_completions WHERE student_id=?");
    $stmt->execute([$_SESSION['user']['id']]);
    $completed = array_column($stmt->fetchAll(), 'lesson_id');
}
require 'header.php';
?>
<h1><?= h($course['title']) ?></h1>
<p><?= nl2br(h($course['description'])) ?></p>
<p><small>Instructor: <?= h($course['instructor']) ?></small></p>
<?php if (logged_in() && $_SESSION['user']['role'] === 'student' && !$is_enrolled): ?>
<form method="post"><button name="enroll" value="1">Enroll in course</button></form>
<?php elseif (!logged_in()): ?>
<p><a class="button" href="login.php">Log in to enroll</a></p>
<?php endif; ?>

<?php if ($is_enrolled || $can_manage || (logged_in() && $_SESSION['user']['role']==='admin')): ?>
<h2>Lessons</h2>
<?php foreach ($lessons as $lesson): ?>
  <article class="card lesson">
    <h3><?= (int)$lesson['lesson_order'] ?>. <?= h($lesson['title']) ?></h3>
    <p><?= nl2br(h($lesson['content'])) ?></p>
    <?php if (logged_in() && $_SESSION['user']['role']==='student' && $is_enrolled): ?>
      <?php if (in_array($lesson['id'], $completed)): ?><span class="badge">Completed</span>
      <?php else: ?>
      <form method="post" action="complete_lesson.php">
        <input type="hidden" name="lesson_id" value="<?= (int)$lesson['id'] ?>">
        <input type="hidden" name="course_id" value="<?= (int)$id ?>">
        <button type="submit">Mark completed</button>
      </form>
      <?php endif; ?>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$lessons): ?><p>No lessons have been added yet.</p><?php endif; ?>

<h2>Quizzes</h2>
<?php foreach ($quizzes as $quiz): ?>
  <article class="card">
    <h3><?= h($quiz['title']) ?></h3>
    <p><?= h($quiz['question']) ?></p>
    <?php if ($is_enrolled): ?><a class="button" href="quiz.php?id=<?= (int)$quiz['id'] ?>">Attempt quiz</a><?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$quizzes): ?><p>No quizzes have been added yet.</p><?php endif; ?>

<?php if ($can_manage): ?>
<section class="card">
<h2>Add lesson</h2>
<form method="post" class="form">
  <label>Lesson title<input name="lesson_title" required></label>
  <label>Lesson content<textarea name="lesson_content" rows="4"></textarea></label>
  <button name="add_lesson" value="1">Add lesson</button>
</form>
</section>
<section class="card">
<h2>Add multiple-choice quiz question</h2>
<form method="post" class="form">
  <label>Quiz title<input name="quiz_title" required></label>
  <label>Question<textarea name="question" required></textarea></label>
  <label>Option A<input name="a" required></label>
  <label>Option B<input name="b" required></label>
  <label>Option C<input name="c" required></label>
  <label>Option D<input name="d" required></label>
  <label>Correct option<select name="correct"><option>A</option><option>B</option><option>C</option><option>D</option></select></label>
  <button name="add_quiz" value="1">Add quiz</button>
</form>
</section>
<?php endif; ?>
<?php else: ?>
<p class="notice">Enroll in this course to view lessons and quizzes.</p>
<?php endif; ?>
<?php require 'footer.php'; ?>
