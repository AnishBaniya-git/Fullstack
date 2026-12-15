<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare(
  'SELECT CourseID, Title, Description, Alt, Link, LengthWeeks, CategoryID, LevelID, ThumbnailFile
   FROM courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
  exit('Record not found.');
}

$errors = [];
$v = [
  'title'       => $course['Title'],
  'description' => $course['Description'],
  'alt'         => $course['Alt'],
  'link'        => $course['Link'],
  'weeks'       => (int) $course['LengthWeeks'],
  'category'    => (int) $course['CategoryID'],
  'level'       => (int) $course['LevelID'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $v = validateCourse($pdo, $_POST, $errors);

  $file = $_FILES['file'] ?? null;
  $ext = validateUpload($file, $errors);

  $thumbnailFile = null;
  $uploadedPath = null;
  if (!$errors && $ext !== null) {
    $moved = moveUpload($file, $ext, $errors);
    if ($moved) {
      [$thumbnailFile, $uploadedPath] = $moved;
    }
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'UPDATE courses
         SET Title = :title, Description = :description, Alt = :alt, Link = :link,
             LengthWeeks = :weeks, CategoryID = :category, LevelID = :level,
             ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
         WHERE CourseID = :id'
      );
      $stmt->execute([
        'title'       => $v['title'],
        'description' => $v['description'],
        'alt'         => $v['alt'],
        'link'        => $v['link'],
        'weeks'       => $v['weeks'],
        'category'    => $v['category'],
        'level'       => $v['level'],
        'thumbnail'   => $thumbnailFile,            
        'id'          => $id,
      ]);
      if ($thumbnailFile !== null) {
        deleteUpload($course['ThumbnailFile']);
      }
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      if ($uploadedPath !== null && is_file($uploadedPath)) {
        unlink($uploadedPath);
      }
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$categories = $pdo->query('SELECT CategoryID, CategoryName FROM categories ORDER BY CategoryName')->fetchAll();
$levels = $pdo->query('SELECT LevelID, LevelName FROM levels ORDER BY LevelID')->fetchAll();

$pageTitle = 'Edit course | Canva Study Hub';
$submitLabel = 'Save changes';
require __DIR__ . '/header.php';
?>
  <main class="single">
    <div class="content">
      <h1>Edit course</h1>
<?php require __DIR__ . '/course-form.php'; ?>
    </div>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
