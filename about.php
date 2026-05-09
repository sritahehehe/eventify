<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Eventify | About</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-inner">
      <a href="index.php" class="nav-logo">Event<span>ify</span></a>
      <ul class="nav-links" id="navMenu">
        <li><a href="index.php"        class="nav-link">Home</a></li>
        <li><a href="add_event.php"    class="nav-link">Add Event</a></li>
        <li><a href="view_events.php"  class="nav-link">View Events</a></li>
        <li><a href="about.php"        class="nav-link active">About</a></li>
      </ul>
      <button class="hamburger" id="hamburger" aria-label="Menu">&#9776;</button>
    </div>
  </nav>

  <!-- ABOUT HERO -->
  <div class="about-hero">
    <h1>About <span>Eventify</span></h1>
    <p>Eventify is a web-based event management platform designed to help event organisers advertise public events and help audiences discover what's happening around them. Built as part of the SEN4001 Web Design &amp; Databases module at Cardiff Metropolitan University.</p>
  </div>

  <!-- FEATURE CARDS -->
  <div class="bg-alt">
    <div class="about-wrap">
      <div class="about-cards-section">
        <div class="grid-3">

          <div class="abt-card">
            <div class="abt-icon p">&#x1F3AF;</div>
            <h3>Our Purpose</h3>
            <p>A single platform where event organisers can publish events and the public can easily browse and discover them — no login required to view.</p>
          </div>

          <div class="abt-card">
            <div class="abt-icon o">&#x2699;</div>
            <h3>How It Works</h3>
            <p>Events are added via a structured form, validated by JavaScript and PHP, then saved to a MySQL database. All events are retrieved and displayed dynamically.</p>
          </div>

          <div class="abt-card">
            <div class="abt-icon g">&#x1F6E0;</div>
            <h3>Technologies</h3>
            <p>Built with HTML5, CSS3, JavaScript (vanilla), PHP 8.x, Apache (XAMPP), and MySQL. No frameworks — all hand-coded as per module requirements.</p>
          </div>

        </div>
      </div>

      <!-- Tech stack tags -->
      <div style="padding-bottom: 48px;">
        <div class="tech-stack">
          <span class="tech-tag">HTML5</span>
          <span class="tech-tag">CSS3</span>
          <span class="tech-tag">JavaScript</span>
          <span class="tech-tag">PHP 8.x</span>
          <span class="tech-tag">MySQL / MariaDB</span>
          <span class="tech-tag">Apache</span>
          <span class="tech-tag">XAMPP</span>
        </div>
      </div>

      <!-- DEVELOPER SECTION -->
      <div class="dev-section">
        <h2 class="dev-section-title">About the Developer</h2>

        <div class="dev-card">

          <!-- Photo placeholder -->
          <div class="dev-photo">
            <div class="dev-photo-icon">&#x1F464;</div>
            <span>[ Developer Photo ]</span>
            <span style="font-size:10px; margin-top:4px; color:var(--muted);">200 &times; 200px recommended</span>
          </div>

          <!-- Bio info -->
          <div>
            <div class="dev-name">[ Developer Name ]</div>
            <div class="dev-role">BSc Web Development &middot; Cardiff Metropolitan University</div>

            <div class="dev-bio-line hl">
              [ Developer bio line 1 — your background, degree programme, and why you chose this project ]
            </div>
            <div class="dev-bio-line">
              [ Developer bio line 2 — your experience with web technologies and interests in design/development ]
            </div>
            <div class="dev-bio-line">
              [ Developer bio line 3 — contact information, professional interests, or goals ]
            </div>
            <div class="dev-bio-line">
              &#x1F4E7; your.email@cardiffmet.ac.uk &nbsp;&nbsp; &#x1F393; Student ID: stXXXXXXXX
            </div>

            <div class="dev-links">
              <a href="#" class="dev-link">&#x1F4E7; Email</a>
              <a href="#" class="dev-link">&#x1F517; LinkedIn</a>
              <a href="#" class="dev-link">&#x1F4BB; GitHub</a>
              <a href="#" class="dev-link">&#x1F310; Portfolio</a>
            </div>
          </div>

        </div>
      </div><!-- /dev-section -->

    </div><!-- /about-wrap -->
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <p>&copy; 2025 Eventify &nbsp;&bull;&nbsp; <a href="#">Privacy Policy</a> &nbsp;&bull;&nbsp; <a href="about.php">Contact</a></p>
  </footer>

  <script>
    // Hamburger toggle
    document.getElementById('hamburger').addEventListener('click', function () {
      document.getElementById('navMenu').classList.toggle('open');
    });

    // Scroll reveal on about cards
    var items = document.querySelectorAll('.abt-card, .dev-card');
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity   = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });

    items.forEach(function (el) {
      el.style.opacity   = '0';
      el.style.transform = 'translateY(24px)';
      el.style.transition = 'opacity 0.45s ease, transform 0.45s ease';
      obs.observe(el);
    });
  </script>

</body>
</html>
