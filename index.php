<?php
require 'db.php';
$conn = get_conn();
$events = $conn->query('SELECT * FROM events ORDER BY start_datetime ASC');
$events_data = $events->fetch_all(MYSQLI_ASSOC);
$success = isset($_GET['success']);
$error = $_GET['error'] ?? '';
$success_event_id = isset($_GET['ev']) ? intval($_GET['ev']) : 0;
$success_event = null;
$error_text = '';
if ($error === 'missing') {
  $error_text = 'Please choose an event and fill in the required fields.';
} elseif ($error === 'event') {
  $error_text = 'That event was not found. Please pick another.';
}
if ($success_event_id) {
  foreach ($events_data as $evt) {
    if ((int)$evt['event_id'] === $success_event_id) {
      $success_event = $evt;
      break;
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Event Registration</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="gradient-bg"></div>
<header class="hero">
  <div class="hero__content">
    <p class="eyebrow">Plan • Discover • Attend</p>
    <h1>Event Registration Hub</h1>
    <p class="subtitle">Find inspiring events and reserve your seat in seconds.</p>
    <a class="ghost-btn" href="#register-section">Jump to registration</a>
  </div>
</header>
<main class="shell">
  <section id="events" class="panel">
    <div class="panel__header">
      <div>
        <p class="eyebrow">Lineup</p>
        <h2>Upcoming Events</h2>
      </div>
      <div class="hint">Click an event to prefill the form</div>
    </div>
    <?php if($error_text): ?>
      <div class="msg error"><?= htmlspecialchars($error_text) ?></div>
    <?php endif; ?>
    <?php if($success && $success_event): ?>
      <div class="success-card">
        <div>
          <p class="eyebrow">Done</p>
          <h3>Registration confirmed!</h3>
          <p class="muted">You’re in for “<?= htmlspecialchars($success_event['title']) ?>”.</p>
        </div>
        <button class="ghost-btn" onclick="document.querySelector('#register-section').scrollIntoView({behavior:'smooth'});">Register another</button>
      </div>
    <?php endif; ?>
    <?php if(count($events_data) === 0) echo '<p class="muted">No events available.</p>'; ?>
    <div class="event-list">
    <?php foreach($events_data as $e): ?>
      <div class="event-card" <?= $success_event_id === (int)$e['event_id'] ? 'data-highlight="true"' : '' ?>>
        <div class="event-card__top">
          <h3><?= htmlspecialchars($e['title']) ?></h3>
          <p class="muted"><?= htmlspecialchars($e['location']) ?></p>
        </div>
        <p><?= nl2br(htmlspecialchars($e['description'])) ?></p>
        <p class="meta"><strong>When:</strong> <?= htmlspecialchars($e['start_datetime']) ?> to <?= htmlspecialchars($e['end_datetime']) ?></p>
        <p class="meta"><strong>Capacity:</strong> <?= (int)$e['capacity'] ?></p>
        <button class="open-register" data-eventid="<?= $e['event_id'] ?>" data-title="<?= htmlspecialchars($e['title']) ?>">Register</button>
      </div>
    <?php endforeach; ?>
    </div>
  </section>

  <section id="register-section" class="panel form-panel">
    <div class="panel__header">
      <div>
        <p class="eyebrow">Save your spot</p>
        <h2 id="form-title">Register for an event</h2>
      </div>
      <?php if ($success): ?>
        <div class="badge success">Registered!</div>
      <?php endif; ?>
    </div>
    <form id="regForm" class="form" action="register.php" method="post">
      <input type="hidden" name="event_id" id="event_id">
      <label>
        <span>Name</span>
        <input type="text" name="name" id="name" placeholder="Alex Doe" required>
      </label>
      <label>
        <span>Email</span>
        <input type="email" name="email" id="email" placeholder="you@example.com" required>
      </label>
      <label>
        <span>Phone</span>
        <input type="text" name="phone" id="phone" placeholder="+1 555 123 4567">
      </label>
      <button type="submit" class="primary">Submit Registration</button>
    </form>
    <div id="msg"></div>
  </section>
</main>
<script src="script.js"></script>
</body>
</html>
