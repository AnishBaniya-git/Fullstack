<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "number" => "01",
    "title" => "Start here",
    "description" => "Learn the editor, the side panel, templates, text and the drag-and-drop tools. Finish with your first complete design.",
    "image" => "Assets/1.png",
    "alt" => "Canva editor with a side panel",
    "link" => "https://www.canva.com/designschool/",
    "category" => ["Name" => "Canva Basics", "Level" => "Beginner", "Length" => 3]
  ],
  [
    "number" => "02",
    "title" => "Posters and flyers",
    "description" => "Layout, colour and font pairing for eye-catching event posters.",
    "image" => "Assets/2.png",
    "alt" => "Porsche Poster",
    "link" => "https://www.canva.com/posters/templates/",
    "category" => ["Name" => "Posters", "Level" => "Beginner", "Length" => 2]
  ],
  [
    "number" => "03",
    "title" => "Presentations",
    "description" => "Build clear class presentations with animations and speaker notes.",
    "image" => "Assets/3.png",
    "alt" => "Presentation slide",
    "link" => "https://www.canva.com/presentations/",
    "category" => ["Name" => "Slides", "Level" => "Intermediate", "Length" => 3]
  ],
  [
    "number" => "04",
    "title" => "Social media posts",
    "description" => "Design posts and stories in the right sizes for each platform.",
    "image" => "Assets/4.png",
    "alt" => "Story design",
    "link" => "https://www.canva.com/social-media/",
    "category" => ["Name" => "Social", "Level" => "Beginner", "Length" => 1]
  ],
  [
    "number" => "05",
    "title" => "Logos and brand kits",
    "description" => "Create a logo and save your colours and fonts in a brand kit.",
    "image" => "Assets/5.png",
    "alt" => "Logo Example",
    "link" => "https://www.canva.com/logos/",
    "category" => ["Name" => "Branding", "Level" => "Intermediate", "Length" => 2]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Canva Study Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Canva Study Hub</a>
      <ul class="nav-links">
        <li><a href="#about">Projects</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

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

        <div class="gallery">

<?php foreach ($featuredCourses as $index => $course): ?>
          <article class="card<?= $index === 0 && true ? ' feature' : '' ?>">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= htmlspecialchars($course["number"]) ?></span><?= htmlspecialchars($course["category"]["Name"]) ?> &middot; <?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></p>
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <a href="<?= htmlspecialchars($course["link"]) ?>" class="card-link">Start course</a>
            </div>
          </article>
<?php endforeach; ?>

        </div>
      </section>

      <section class="beginner-section" id="beginner">
        <h2>Beginner Courses</h2>

        <div class="gallery">

<?php foreach ($beginnerCourses as $index => $course): ?>
          <article class="card<?= $index === 0 && false ? ' feature' : '' ?>">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= htmlspecialchars($course["number"]) ?></span><?= htmlspecialchars($course["category"]["Name"]) ?> &middot; <?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></p>
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <a href="<?= htmlspecialchars($course["link"]) ?>" class="card-link">Start course</a>
            </div>
          </article>
<?php endforeach; ?>

        </div>
      </section>

      <section class="glance-section" id="glance">
        <h2>Course at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-study">Total study time: <?= formatDuration($totalWeeks) ?></p>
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

  <footer id="contact">
    <div class="footer-grid">
      <div>
        <p class="footer-title">Canva Study Hub</p>
        <p>A student learning resource for Canva design.</p>
      </div>
      <div>
        <p class="footer-title">Contact</p>
        <p>Herald College Kathmandu</p>
        <p class="footer-mail"><a href="mailto:Anish_Baniya.com">Anish_Baniya.com</a></p>
      </div>
      <div>
        <p class="footer-title">Jump to</p>
        <p><a href="#courses">Courses</a></p>
        <p><a href="#about">Practice projects</a></p>
      </div>
    </div>
    <small>5CS045 Full Stack Web Development</small>
  </footer>

</body>
</html>
