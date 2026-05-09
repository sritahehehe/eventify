<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Eventify | Add Event</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-inner">
      <a href="index.php" class="nav-logo">Event<span>ify</span></a>
      <ul class="nav-links" id="navMenu">
        <li><a href="index.php"        class="nav-link">Home</a></li>
        <li><a href="add_event.php"    class="nav-link active">Add Event</a></li>
        <li><a href="view_events.php"  class="nav-link">View Events</a></li>
        <li><a href="about.php"        class="nav-link">About</a></li>
      </ul>
      <button class="hamburger" id="hamburger" aria-label="Menu">&#9776;</button>
    </div>
  </nav>

  <!-- PAGE CONTENT -->
  <div class="page-wrap">

    <?php
      $success = '';
      $error   = '';

      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        include 'db_connect.php';

        $event_name        = trim(mysqli_real_escape_string($conn, $_POST['event_name']));
        $event_description = trim(mysqli_real_escape_string($conn, $_POST['event_description']));
        $event_category    = trim(mysqli_real_escape_string($conn, $_POST['event_category']));
        $keywords          = trim(mysqli_real_escape_string($conn, $_POST['keywords']));
        $video_url         = trim(mysqli_real_escape_string($conn, $_POST['video_url']));
        $image_url         = trim(mysqli_real_escape_string($conn, $_POST['image_url']));
        $start_date        = $_POST['start_date'];
        $end_date          = $_POST['end_date'];
        $user_id           = 1;

        $errors = [];
        if (empty($event_name))        $errors[] = "Event Name is required.";
        if (empty($event_description)) $errors[] = "Event Description is required.";
        if (empty($event_category))    $errors[] = "Event Category is required.";
        if (empty($start_date))        $errors[] = "Start Date is required.";
        if (empty($end_date))          $errors[] = "End Date is required.";
        if (!empty($start_date) && !empty($end_date) && $end_date < $start_date) {
          $errors[] = "End Date cannot be before Start Date.";
        }

        if (empty($errors)) {
          $stmt = $conn->prepare(
            "INSERT INTO event_details
             (user_id, event_name, event_description, event_category, keywords, video_url, image_url, start_date, end_date)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
          );
          $stmt->bind_param("issssssss",
            $user_id, $event_name, $event_description,
            $event_category, $keywords, $video_url,
            $image_url, $start_date, $end_date
          );

          if ($stmt->execute()) {
            $success = "Event added successfully!";
          } else {
            $error = "Something went wrong. Please try again.";
          }
          $stmt->close();
        } else {
          $error = implode('<br>', $errors);
        }
      }
    ?>

    <div class="form-card">

      <!-- Form header -->
      <div class="form-header">
        <div class="form-header-icon">&#x1F4CC;</div>
        <div class="form-header-text">
          <h2>Add New Event</h2>
          <p>Fill in the details below to publish your event on Eventify</p>
        </div>
      </div>

      <div class="form-body">

        <?php if ($success): ?>
          <div class="alert alert-success">
            &#x2705; <?= $success ?> &nbsp; <a href="view_events.php" style="color:inherit;font-weight:700;">View all events &rarr;</a>
          </div>
        <?php endif; ?>

        <?php if ($error): ?>
          <div class="alert alert-error">&#x274C; <?= $error ?></div>
        <?php endif; ?>

        <!-- FORM -->
        <form id="addEventForm" method="POST" action="add_event.php" novalidate>

          <!-- Event name -->
          <div class="form-group">
            <label for="event_name">Event Name <span class="req">*</span></label>
            <input type="text" id="event_name" name="event_name"
                   placeholder="e.g. Cardiff Summer Music Festival"
                   maxlength="100" />
            <span class="field-error" id="err_name">&#x26A0; Event name is required.</span>
          </div>

          <!-- Description -->
          <div class="form-group">
            <label for="event_description">Event Description <span class="req">*</span></label>
            <textarea id="event_description" name="event_description"
                      placeholder="Describe your event — what, where, who it's for..."
                      maxlength="500"></textarea>
            <div class="char-counter"><span id="charCount">0</span> / 500</div>
            <span class="field-error" id="err_desc">&#x26A0; Event description is required.</span>
          </div>

          <!-- Category -->
          <div class="form-group">
            <label for="event_category">Category <span class="req">*</span></label>
            <select id="event_category" name="event_category">
              <option value="">Select a category...</option>
              <option value="Music">&#x1F3B5; Music</option>
              <option value="Sports">&#x26BD; Sports</option>
              <option value="Technology">&#x1F4BB; Technology</option>
              <option value="Arts">&#x1F3A8; Arts &amp; Culture</option>
              <option value="Food">&#x1F37D; Food &amp; Drink</option>
              <option value="Business">&#x1F4BC; Business</option>
              <option value="Health">&#x1F3CB; Health &amp; Wellness</option>
              <option value="Education">&#x1F4DA; Education</option>
              <option value="Community">&#x1F91D; Community</option>
              <option value="Other">&#x2022; Other</option>
            </select>
            <span class="field-error" id="err_cat">&#x26A0; Please select a category.</span>
          </div>

          <!-- Keywords -->
          <div class="form-group">
            <label for="keywords">Keywords</label>
            <input type="text" id="keywords" name="keywords"
                   placeholder="e.g. outdoor, family-friendly, free entry"
                   maxlength="100" />
            <span class="input-hint">Separate keywords with commas — helps visitors find your event</span>
          </div>

          <!-- Divider -->
          <div class="form-divider"></div>

          <!-- Video URL -->
          <div class="form-group">
            <label for="video_url">Video URL</label>
            <div class="input-wrap">
              <span class="input-icon">&#x1F3A5;</span>
              <input type="url" id="video_url" name="video_url"
                     placeholder="https://youtube.com/watch?v=..."
                     maxlength="100" />
            </div>
            <span class="field-error" id="err_video">&#x26A0; Please enter a valid URL (https://).</span>
          </div>

          <!-- Image URL -->
          <div class="form-group">
            <label for="image_url">Image URL</label>
            <div class="input-wrap">
              <span class="input-icon">&#x1F5BC;</span>
              <input type="url" id="image_url" name="image_url"
                     placeholder="https://example.com/event-image.jpg"
                     maxlength="100" />
            </div>
            <span class="field-error" id="err_image">&#x26A0; Please enter a valid URL (https://).</span>
            <span class="input-hint">Use Creative Commons licensed images only</span>
          </div>

          <!-- Dates -->
          <div class="date-row">
            <div class="form-group">
              <label for="start_date">Start Date <span class="req">*</span></label>
              <input type="date" id="start_date" name="start_date" />
              <span class="field-error" id="err_start">&#x26A0; Start date is required.</span>
            </div>
            <div class="form-group">
              <label for="end_date">End Date <span class="req">*</span></label>
              <input type="date" id="end_date" name="end_date" />
              <span class="field-error" id="err_end">&#x26A0; End date must be on or after start date.</span>
            </div>
          </div>

          <!-- Submit row -->
          <div class="submit-row">
            <span class="validation-badge">&#x1F512; JS + PHP Validated</span>
            <a href="view_events.php" class="btn btn-cancel">Cancel</a>
            <button type="submit" class="btn btn-submit">&#x1F680; Publish Event</button>
          </div>

        </form>
      </div><!-- /form-body -->
    </div><!-- /form-card -->

  </div><!-- /page-wrap -->

  <!-- FOOTER -->
  <footer class="footer">
    <p>&copy; 2025 Eventify &nbsp;&bull;&nbsp; <a href="#">Privacy Policy</a> &nbsp;&bull;&nbsp; <a href="about.php">Contact</a></p>
  </footer>

  <script>
    // Character counter
    var descField = document.getElementById('event_description');
    var charCount = document.getElementById('charCount');
    descField.addEventListener('input', function () {
      charCount.textContent = descField.value.length;
    });

    // Error helper
    function showErr(id, show) {
      document.getElementById(id).style.display = show ? 'block' : 'none';
    }

    // URL validation
    function validUrl(val) {
      if (val === '') return true;
      return val.startsWith('http://') || val.startsWith('https://');
    }

    // Form validation
    document.getElementById('addEventForm').addEventListener('submit', function (e) {
      var ok = true;

      var name = document.getElementById('event_name').value.trim();
      showErr('err_name', !name);
      if (!name) ok = false;

      var desc = document.getElementById('event_description').value.trim();
      showErr('err_desc', !desc);
      if (!desc) ok = false;

      var cat = document.getElementById('event_category').value;
      showErr('err_cat', !cat);
      if (!cat) ok = false;

      var video = document.getElementById('video_url').value.trim();
      showErr('err_video', !validUrl(video));
      if (!validUrl(video)) ok = false;

      var image = document.getElementById('image_url').value.trim();
      showErr('err_image', !validUrl(image));
      if (!validUrl(image)) ok = false;

      var start = document.getElementById('start_date').value;
      showErr('err_start', !start);
      if (!start) ok = false;

      var end = document.getElementById('end_date').value;
      var endErr = !end || (start && end < start);
      showErr('err_end', endErr);
      if (endErr) ok = false;

      if (!ok) e.preventDefault();
    });

    // Hamburger
    document.getElementById('hamburger').addEventListener('click', function () {
      document.getElementById('navMenu').classList.toggle('open');
    });
  </script>

</body>
</html>
