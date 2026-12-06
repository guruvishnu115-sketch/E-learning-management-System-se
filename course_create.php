<?php
require 'config.php';
require_role(['instructor','admin']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title === '') {
        $error = 'Course title is required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO courses (title,description,instructor_id) VALUES (?,?,?)");
        $stmt->execute([$title, $description, $_SESSION['user']['id']]);
        flash('Course created successfully.');
        header('Location: course.php?id=' . $pdo->lastInsertId());
        exit;
    }
}
require 'header.php';
?>
<h1>Create course</h1>
<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="form">
  <label>Course title<input name="title" required maxlength="150"></label>
  <label>Description<textarea name="description" rows="5"></textarea></label>
  <button type="submit">Create course</button>
</form>
<?php require 'footer.php'; ?>
