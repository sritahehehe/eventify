<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Eventify | Welcome</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-inner">
      <a href="index.php" class="nav-logo">Event<span>ify</span></a>
      <ul class="nav-links" id="navMenu">
        <li><a href="index.php"        class="nav-link active">Home</a></li>
        <li><a href="add_event.php"    class="nav-link">Add Event</a></li>
        <li><a href="view_events.php"  class="nav-link">View Events</a></li>
        <li><a href="about.php"        class="nav-link">About</a></li>
      </ul>
      <button class="hamburger" id="hamburger" aria-label="Menu">&#9776;</button>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-grid">
      <div class="hero-left">
        <span class="hero-eyebrow">&#x1F4C5; Your Event Platform</span>
        <h1>Discover &amp; Advertise<br><em>Public Events</em></h1>
        <p class="hero-sub">Eventify helps organisers promote their events and audiences find what's happening around them — all in one place.</p>
        <div class="btn-row">
          <a href="add_event.php"   class="btn btn-primary">&#x2B; Add Event</a>
          <a href="view_events.php" class="btn btn-ghost">View Events &rarr;</a>
        </div>
      </div>
      <div class="hero-img-wrap">
        <img
          src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=700&auto=format&fit=crop&q=80"
          alt="Public event crowd"
          class="hero-img"
        />
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="section bg-alt">
    <div class="container">
      <p class="section-eyebrow">Why Eventify?</p>
      <h2 class="section-h2">Platform Highlights</h2>
      <div class="grid-3">

        <div class="feat-card">
          <div class="feat-icon i1">&#x1F4C5;</div>
          <h3>Easy Scheduling</h3>
          <p>Add your event in seconds — set dates, categories, keywords, and media links with our clean structured form.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon i2">&#x1F30D;</div>
          <h3>Public Visibility</h3>
          <p>Every event is instantly visible to all visitors. Reach a wider audience without any extra effort or signup.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon i3">&#x1F3AF;</div>
          <h3>Smart Search</h3>
          <p>Visitors can search and filter events by name, keyword, or category to find exactly what interests them.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- RECENT EVENTS -->
  <section class="section bg-surface">
    <div class="container">
      <p class="section-eyebrow">Latest Additions</p>
      <h2 class="section-h2">Recently Added Events</h2>

      <div class="grid-3" id="recentGrid">
        <?php
          include 'db_connect.php';
          $sql    = "SELECT * FROM event_details ORDER BY event_id DESC LIMIT 3";
          $result = mysqli_query($conn, $sql);
          $bgs    = ['bg1','bg2','bg3'];
          $icons  = ['&#x1F3AA;','&#x2764;','&#x1F3B5;'];
          $i = 0;
          if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
              $bg = $bgs[$i % 3];
              $ic = $icons[$i % 3];
              $i++;
        ?>
        <div class="event-card">
          <div class="card-img <?= $bg ?>">
            <?php if (!empty($row['image_url'])): ?>
              <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['event_name']) ?>" />
            <?php else: ?>
              <div class="no-img-icon"><?= $ic ?></div>
            <?php endif; ?>
            <div class="card-cat-badge"><?= htmlspecialchars($row['event_category']) ?></div>
          </div>
          <div class="card-body">
            <div class="card-title"><?= htmlspecialchars($row['event_name']) ?></div>
            <div class="card-dates">
              <span class="dot">&bull;</span>
              <?= $row['start_date'] ?> &rarr; <?= $row['end_date'] ?>
            </div>
          </div>
        </div>
        <?php
            endwhile;
          else:
        ?>
        <p class="empty-msg">No events yet. <a href="add_event.php">Add the first one!</a></p>
        <?php endif; ?>
      </div>

      <div class="center-cta">
        <a href="view_events.php" class="btn btn-primary">View All Events &rarr;</a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <p>&copy; 2025 Eventify &nbsp;&bull;&nbsp; <a href="#">Privacy Policy</a> &nbsp;&bull;&nbsp; <a href="about.php">Contact</a></p>
  </footer>

  <script>
    // Hamburger toggle
    document.getElementById('hamburger').addEventListener('click', function () {
      document.getElementById('navMenu').classList.toggle('open');
    });

    // Scroll reveal
    var cards = document.querySelectorAll('.feat-card, .event-card');
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity   = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });

    cards.forEach(function (card) {
      card.style.opacity   = '0';
      card.style.transform = 'translateY(24px)';
      card.style.transition = 'opacity 0.45s ease, transform 0.45s ease';
      observer.observe(card);
    });
  </script>

</body>
</html>
