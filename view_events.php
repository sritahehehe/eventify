<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Eventify | View Events</title>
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
        <li><a href="view_events.php"  class="nav-link active">View Events</a></li>
        <li><a href="about.php"        class="nav-link">About</a></li>
      </ul>
      <button class="hamburger" id="hamburger" aria-label="Menu">&#9776;</button>
    </div>
  </nav>

  <!-- SEARCH & FILTER -->
  <div class="search-section">
    <div class="search-row">
      <div class="search-wrap">
        <span class="search-icon">&#x1F50D;</span>
        <input type="text" id="searchInput" class="search-input"
               placeholder="Search events by name or keyword..." />
      </div>
      <select id="categoryFilter" class="filter-select">
        <option value="">All Categories</option>
        <option value="Music">&#x1F3B5; Music</option>
        <option value="Sports">&#x26BD; Sports</option>
        <option value="Technology">&#x1F4BB; Technology</option>
        <option value="Arts">&#x1F3A8; Arts &amp; Culture</option>
        <option value="Food">&#x1F37D; Food &amp; Drink</option>
        <option value="Business">&#x1F4BC; Business</option>
        <option value="Health">&#x1F3CB; Health &amp; Wellness</option>
        <option value="Education">&#x1F4DA; Education</option>
        <option value="Community">&#x1F91D; Community</option>
        <option value="Other">Other</option>
      </select>
    </div>

    <!-- Category pills -->
    <div class="cat-row">
      <button class="cat-pill active" data-cat="">All</button>
      <button class="cat-pill" data-cat="Music">Music</button>
      <button class="cat-pill" data-cat="Sports">Sports</button>
      <button class="cat-pill" data-cat="Technology">Technology</button>
      <button class="cat-pill" data-cat="Arts">Arts</button>
      <button class="cat-pill" data-cat="Food">Food &amp; Drink</button>
      <button class="cat-pill" data-cat="Business">Business</button>
      <button class="cat-pill" data-cat="Health">Health</button>
      <button class="cat-pill" data-cat="Education">Education</button>
      <button class="cat-pill" data-cat="Community">Community</button>
    </div>
  </div>

  <!-- EVENTS LISTING -->
  <div class="section bg-alt">
    <div class="container">

      <?php
        include 'db_connect.php';
        $sql    = "SELECT * FROM event_details ORDER BY event_id DESC";
        $result = mysqli_query($conn, $sql);
        $total  = mysqli_num_rows($result);
      ?>

      <div class="listing-meta">
        <span class="listing-title">Event Listings</span>
        <span class="result-count" id="resultCount">
          <?= $total ?> event<?= $total !== 1 ? 's' : '' ?> found
        </span>
      </div>

      <div class="grid-3" id="eventsGrid">
        <?php
          $bgs   = ['bg1','bg2','bg3','bg4','bg5'];
          $icons = ['&#x1F3AA;','&#x26BD;','&#x1F4BB;','&#x1F3A8;','&#x1F37D;','&#x1F4BC;'];
          $i = 0;
          if ($total > 0):
            while ($row = mysqli_fetch_assoc($result)):
              $bg = $bgs[$i % count($bgs)];
              $ic = $icons[$i % count($icons)];
              $i++;
        ?>
        <div class="event-card"
             data-name="<?= strtolower(htmlspecialchars($row['event_name'])) ?>"
             data-cat="<?= htmlspecialchars($row['event_category']) ?>"
             data-keys="<?= strtolower(htmlspecialchars($row['keywords'])) ?>">

          <div class="card-img <?= $bg ?>">
            <?php if (!empty($row['image_url'])): ?>
              <img src="<?= htmlspecialchars($row['image_url']) ?>"
                   alt="<?= htmlspecialchars($row['event_name']) ?>" />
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
            <p class="card-desc"><?= htmlspecialchars(substr($row['event_description'], 0, 100)) ?>...</p>
            <?php if (!empty($row['keywords'])): ?>
              <p class="card-tags">&#x1F3F7; <?= htmlspecialchars($row['keywords']) ?></p>
            <?php endif; ?>
            <?php if (!empty($row['video_url'])): ?>
              <a href="<?= htmlspecialchars($row['video_url']) ?>" target="_blank" class="btn-sm">
                &#x1F3AC; Watch Video
              </a>
            <?php endif; ?>
          </div>

        </div>
        <?php
            endwhile;
          else:
        ?>
        <p class="empty-msg">No events found. <a href="add_event.php">Add the first event!</a></p>
        <?php endif; ?>
      </div>

      <div id="noResultMsg" style="display:none; text-align:center; padding:60px 0; color:var(--muted); font-size:16px;">
        &#x1F615; No events match your search. <a href="add_event.php">Add one?</a>
      </div>

    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <p>&copy; 2025 Eventify &nbsp;&bull;&nbsp; <a href="#">Privacy Policy</a> &nbsp;&bull;&nbsp; <a href="about.php">Contact</a></p>
  </footer>

  <script>
    var searchInput    = document.getElementById('searchInput');
    var categoryFilter = document.getElementById('categoryFilter');
    var catPills       = document.querySelectorAll('.cat-pill');
    var cards          = document.querySelectorAll('.event-card');
    var noResult       = document.getElementById('noResultMsg');
    var resultCount    = document.getElementById('resultCount');
    var activeCat      = '';

    function filterEvents() {
      var search  = searchInput.value.toLowerCase().trim();
      var visible = 0;

      cards.forEach(function (card) {
        var name  = card.getAttribute('data-name')  || '';
        var ccat  = card.getAttribute('data-cat')   || '';
        var keys  = card.getAttribute('data-keys')  || '';

        var matchSearch = name.includes(search) || keys.includes(search);
        var matchCat    = activeCat === '' || ccat === activeCat;

        if (matchSearch && matchCat) {
          card.style.display = '';
          visible++;
        } else {
          card.style.display = 'none';
        }
      });

      noResult.style.display    = visible === 0 ? 'block' : 'none';
      resultCount.textContent   = visible + ' event' + (visible !== 1 ? 's' : '') + ' found';
    }

    searchInput.addEventListener('input', filterEvents);

    // Category select dropdown
    categoryFilter.addEventListener('change', function () {
      activeCat = this.value;
      catPills.forEach(function (p) {
        p.classList.toggle('active', p.getAttribute('data-cat') === activeCat);
      });
      filterEvents();
    });

    // Category pills
    catPills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        activeCat = this.getAttribute('data-cat');
        catPills.forEach(function (p) { p.classList.remove('active'); });
        this.classList.add('active');
        categoryFilter.value = activeCat;
        filterEvents();
      });
    });

    // Hamburger
    document.getElementById('hamburger').addEventListener('click', function () {
      document.getElementById('navMenu').classList.toggle('open');
    });
  </script>

</body>
</html>
