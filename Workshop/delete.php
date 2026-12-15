<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, ThumbnailFile FROM courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
  exit('Record not found.');
}

$lc = $pdo->prepare('SELECT COUNT(*) FROM lessons WHERE CourseID = :id');
$lc->execute(['id' => $id]);
$lessonCount = (int) $lc->fetchColumn();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM lessons WHERE CourseID = :id')->execute(['id' => $id]);
    $pdo->prepare('DELETE FROM courses WHERE CourseID = :id')->execute(['id' => $id]);
    $pdo->commit();
    deleteUpload($course['ThumbnailFile']);
    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }
    error_log($e->getMessage());
    $error = 'This record could not be deleted. It may still be in use.';
  }
}

$pageTitle = 'Delete course | Canva Study Hub';
require __DIR__ . '/header.php';
?>
  <main class="single">
    <div class="content">
      <h1>Delete course</h1>
<?php if ($error): ?>
      <p class="errors"><?= e($error) ?></p>
<?php endif; ?>
      <p>Are you sure you want to delete <strong><?= e($course['Title']) ?></strong>?</p>
<?php if ($lessonCount > 0): ?>
      <p>Its <?= $lessonCount ?> lesson<?= $lessonCount === 1 ? '' : 's' ?> will be deleted too.</p>
<?php endif; ?>
      <form method="post">
        <button type="submit" class="button button-danger">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </div>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
