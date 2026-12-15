<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$v = ['title' => '', 'description' => '', 'alt' => '', 'link' => '', 'weeks' => '', 'category' => false, 'level' => false];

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
      $next = (int) $pdo->query('SELECT COALESCE(MAX(CAST(CourseNumber AS UNSIGNED)), 0) + 1 FROM courses')->fetchColumn();
      if ($next > 99) {
        throw new RuntimeException('CourseNumber is full (CHAR(2)).');
      }
      $stmt = $pdo->prepare(
        'INSERT INTO courses (CourseNumber, Title, Description, Image, Alt, Link, LengthWeeks, CategoryID, LevelID, ThumbnailFile)
         VALUES (:number, :title, :description, :image, :alt, :link, :weeks, :category, :level, :thumbnail)'
      );
      $stmt->execute([
        'number'      => sprintf('%02d', $next),
        'title'       => $v['title'],
        'description' => $v['description'],
        'image'       => 'Assets/placeholder.png',
        'alt'         => $v['alt'],
        'link'        => $v['link'],
        'weeks'       => $v['weeks'],
        'category'    => $v['category'],
        'level'       => $v['level'],
        'thumbnail'   => $thumbnailFile,          
      ]);
      header('Location: index.php');
      exit;
    } catch (PDOException | RuntimeException $e) {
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

$pageTitle = 'Add course | Canva Study Hub';
$submitLabel = 'Add course';
require __DIR__ . '/header.php';
?>
  <main class="single">
    <div class="content">
      <h1>Add course</h1>
<?php require __DIR__ . '/course-form.php'; ?>
    </div>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
