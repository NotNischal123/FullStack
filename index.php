<?php
  require_once 'functions.php';

 /*array for all the courses*/
  $featuredCourses = [
    [
      "title" => "HTML Basics",
      "description" => "Learn how to build a web page using semantic HTML tags.",
      "image" => "images/html-basics.jpg",
      "alt" => "A computer screen showing HTML code, next to the words HyperText Markup Language",
      "link" => "https://www.w3schools.com/html/",
      "linkText" => "Free HTML Tutorial",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title" => "CSS Layouts",
      "description" => "Use Flexbox and Grid to lay out pages for any screen.",
      "image" => "images/css-layouts.jpg",
      "alt" => "The CSS3 logo surrounded by lines of CSS code",
      "link" => "https://www.w3schools.com/css/css3_flexbox.asp",
      "linkText" => "Free CSS Flexbox Tutorial",
      "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "PHP Basics",
      "description" => "Use arrays, loops and functions to make pages dynamic.",
      "image" => "images/php-basics.jpg",
      "alt" => "A computer screen showing the PHP logo surrounded by coding icons",
      "link" => "https://www.w3schools.com/php/",
      "linkText" => "Free PHP Tutorial",
      "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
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
  <title>NischalStudies</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <nav>
      <a href="#" class="logo">NischalStudies</a>
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#announcements">Announcements</a></li>
      </ul>
    </nav>
  </header>

  <main>

    <div class="content">

      <section id="home" class="hero">
        <div class="hero-text">
          <h1>Welcome</h1>
          <p>This is a learning platform which focuses on web development for students.
             You can find various courses, useful links, videos and study tips here.</p>
          <a href="#courses" class="button">View Courses</a>
        </div>
        <figure>
          <img src="images/students.jpg">
        </figure>
      </section>

      <section id="courses">
        <h2>Courses</h2>
        <div class="course-grid">

          <?php foreach ($featuredCourses as $index => $course): ?>
            <article class="<?= $index === 0 ? 'card featured' : 'card' ?>">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p class="level"><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></p>
              <p class="info"><a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a></p>
            </article>
          <?php endforeach; ?>

        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to web development? Start with these.</p>
        <div class="course-grid">

          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p class="level"><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></p>
            </article>
          <?php endforeach; ?>

        </div>
      </section>

      <section id="glance">
        <h2>Courses at a Glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="resources">
        <h2>Resources</h2>
        <p>These websites will help you practise what you learn in class.</p>
        <ul>
          <li><a href="https://www.w3schools.com/">W3Schools</a>: tutorials with examples</li>
          <li><a href="https://developer.mozilla.org/">MDN Web Docs</a>: full HTML and CSS reference</li>
          <li><a href="https://flexboxfroggy.com/">Flexbox Froggy</a>: a game to practise Flexbox</li>
          <li><a href="https://cssgridgarden.com/">CSS Grid Garden</a>: a game to practise Grid</li>
        </ul>
      </section>

      <section id="media">
        <h2>Video and Audio</h2>
        <div class="media-box">

          <article>
            <h3>Video Lesson</h3>
            <video controls>
              <source src="media/css flexbox 100 seconds.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <p>CSS Flexbox explained in 100 seconds.</p>
          </article>

          <article>
            <h3>Calm Lofi Music</h3>
            <figure>
              <img src="images/lofi.gif" alt="Animated drawing of a girl with headphones studying at her desk while a cat sits by the window">
              <figcaption>Calm music to play while you study.</figcaption>
            </figure>
            <audio controls>
              <source src="media/1 Minute Lofi.mp3" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
          </article>

        </div>
      </section>

      <section id="announcements">
        <h2>Announcements</h2>

        <article class="announcement">
          <p class="info">5 Dec 2026</p>
          <h3>Practical exam dates released</h3>
          <p>Task 1 will take place in Week 7. Practise showing MySQL data with PHP.</p>
        </article>

        <article class="announcement">
          <p class="info">2 Dec 2026</p>
          <h3>Coding club every Friday</h3>
          <p>Join us in Lab 2 from 3 PM to 5 PM. Everyone is welcome.</p>
        </article>

        <article class="announcement">
          <p class="info">30 Nov 2026</p>
          <h3>Flexbox and Grid videos added</h3>
          <p>Watch the new video lessons in the Media section.</p>
        </article>

      </section>

    </div>

    <aside id="notices">
      <h2>Notices</h2>
      <ul>
        <li>New course: PHP Basics starts next week.</li>
        <li>Finish Flexbox Froggy levels 1 to 24.</li>
        <li>Upload your work to the student server.</li>
      </ul>

      <h2>Study Tips</h2>
      <ol>
        <li>Read the lecture and tutorial slides.</li>
        <li>Practise the workshop exercises and also practice for weekly viva.</li>
        <li>Build your workshop project.</li>
        <li>Upload to the server and push to GitHub.</li>
      </ol>
    </aside>

  </main>

  <footer>
    <div class="footer-columns">
     <div class="footer-links">

      <div>
        <h3>About</h3>
        <p>NischalStudies is a learning space about web development made by a student for the students. 
           It contains many useful notes,tutorials and medias that will help in your web development journey.</p>
      </div>

      <div>
        <h3>Pages</h3>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Media</a></li>
        </ul>
      </div>

      <div>
        <h3>Contact Us</h3>
        <p>Herald College, Kathmandu<br>
           study@heraldcollege.edu.np<br>
           01-4112345</p>
      </div>

     </div>
    </div>

    <p class="copyright">&copy; 2026 Nischal</p>
  </footer>

</body>
</html>
