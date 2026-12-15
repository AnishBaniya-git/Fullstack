<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$categoryId = filter_var($_GET['category'] ?? '', FILTER_VALIDATE_INT);
$levelId = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];
if ($search !== '') {
  $where[] = 'c.Title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($categoryId !== false && $categoryId > 0) {
  $where[] = 'c.CategoryID = :category';
  $params['category'] = $categoryId;
}
if ($levelId !== false && $levelId > 0) {
  $where[] = 'c.LevelID = :level';
  $params['level'] = $levelId;
}
// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses c
             INNER JOIN categories g ON c.CategoryID = g.CategoryID
             INNER JOIN levels l ON c.LevelID = l.LevelID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseNumber, c.Title, c.Description, c.Image, c.Alt, c.Link,
               c.LengthWeeks, c.ThumbnailFile, g.CategoryName, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// Filter dropdowns
$categories = $pdo->query('SELECT CategoryID, CategoryName FROM categories ORDER BY CategoryName')->fetchAll();
$levels = $pdo->query('SELECT LevelID, LevelName FROM levels ORDER BY LevelID')->fetchAll();

// "Course at a glance" (all courses, not just this page)
$glance = $pdo->query('SELECT Title, LengthWeeks FROM courses ORDER BY CourseID')->fetchAll();
$totalWeeks = array_sum(array_column($glance, 'LengthWeeks'));

$pageTitle = 'Canva Study Hub';
require __DIR__ . '/header.php';
?>

  <main>
    <div class="content">

      <section class="hero">
        <div class="hero-text">
          <p class="eyebrow">Free Canva lessons for students</p>
          <h1>Learn to design with Canva</h1>
          <p>Short, step-by-step lessons that take you from your first blank page to finished posters, slides and social posts.</p>
          <div class="hero-buttons">
            <a href="#courses" class="button">Start learning</a>
            <a href="#about" class="button button-outline">Practice projects</a>
          </div>
        </div>
        <video controls poster="Assets/moon.png">
          <source src="Assets/video.mp4" type="video/mp4">
        </video>
      </section>

      <section class="courses-section" id="courses">
        <h2>Courses</h2>

        <form method="get" action="index.php#courses" class="search-form">
          <input type="search" name="q" placeholder="Search courses" value="<?= e($search) ?>">
          <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int) $c['CategoryID'] ?>"
                <?= (int) $c['CategoryID'] === $categoryId ? 'selected' : '' ?>>
                <?= e($c['CategoryName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <select name="level">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?= (int) $l['LevelID'] ?>"
                <?= (int) $l['LevelID'] === $levelId ? 'selected' : '' ?>>
                <?= e($l['LevelName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="button">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <div class="gallery">
<?php if (!$courses): ?>
          <p class="no-records">No records found.</p>
<?php endif; ?>
<?php foreach ($courses as $i => $row): ?>
          <article class="card<?= $page === 1 && $i === 0 ? ' feature' : '' ?>">
            <img src="<?= e(courseImage($row)) ?>" alt="<?= e($row['Alt']) ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= e($row['CourseNumber']) ?></span><?= e($row['CategoryName']) ?> &middot; <?= e($row['LevelName']) ?> &middot; <?= e(formatDuration($row['LengthWeeks'])) ?></p>
              <h3><?= e($row['Title']) ?></h3>
              <p><?= e($row['Description']) ?></p>
              <a href="<?= e($row['Link']) ?>" class="card-link">Start course</a>
              <div class="card-actions">
                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
              </div>
            </div>
          </article>
<?php endforeach; ?>
        </div>

        <nav class="pagination" aria-label="Pages">
<?php
// Keep the search and filter values in every page link.
for ($i = 1; $i <= $totalPages; $i++) {
  $linkParams = ['page' => $i];
  if ($search !== '') {
    $linkParams['q'] = $search;
  }
  if ($categoryId !== false && $categoryId > 0) {
    $linkParams['category'] = $categoryId;
  }
  if ($levelId !== false && $levelId > 0) {
    $linkParams['level'] = $levelId;
  }
  $url = 'index.php?' . http_build_query($linkParams) . '#courses';
  $cls = $i === $page ? ' class="current" aria-current="page"' : '';
  echo '<a href="' . e($url) . '"' . $cls . '>' . $i . '</a> ';
}
?>
        </nav>
      </section>

      <section class="glance-section" id="glance">
        <h2>Course at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($glance as $g): ?>
          <li><?= e($g['Title']) ?> (<?= e(formatDuration($g['LengthWeeks'])) ?>)</li>
          <?php endforeach; ?>
        </ul>
        <p class="total-study">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
      </section>

    </div>

    <aside id="about">
      <h2>Practice projects</h2>
      <p>Try these projects once you finish the basic courses.</p>

      <figure>
        <img src="Assets/poster.png" alt="Sample poster">
        <figcaption>Example result: a finished poster from Project 1.</figcaption>
      </figure>

      <audio controls>
        <source src="Assets/audio.mp3" type="audio/mpeg">
      </audio>

      <dl class="meta-list">
        <dt>Project 1</dt>
        <dd>Event poster: design a poster for a college event using a free template.</dd>
        <dt>Project 2</dt>
        <dd>Class presentation: build a five-slide deck on a topic you like.</dd>
        <dt>Project 3</dt>
        <dd>Social media kit: make a profile picture, a post and a story that match.</dd>
      </dl>
    </aside>

  </main>

<?php require __DIR__ . '/footer.php'; ?>
