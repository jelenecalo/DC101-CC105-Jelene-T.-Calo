<?php
// Very simple admin page for CRUD on events (no auth - for demo only)
require 'db.php';
$conn = get_conn();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // create/update/delete
    if (isset($_POST['create'])) {
        $stmt = $conn->prepare('INSERT INTO events (title,description,location,start_datetime,end_datetime,capacity) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('sssssi', $_POST['title'], $_POST['description'], $_POST['location'], $_POST['start_datetime'], $_POST['end_datetime'], $_POST['capacity']);
        $stmt->execute();
    } elseif (isset($_POST['update'])) {
        $stmt = $conn->prepare('UPDATE events SET title=?,description=?,location=?,start_datetime=?,end_datetime=?,capacity=? WHERE event_id=?');
        $stmt->bind_param('sssssii', $_POST['title'], $_POST['description'], $_POST['location'], $_POST['start_datetime'], $_POST['end_datetime'], $_POST['capacity'], $_POST['event_id']);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        $stmt = $conn->prepare('DELETE FROM events WHERE event_id=?');
        $stmt->bind_param('i', $_POST['event_id']);
        $stmt->execute();
    }
    header('Location: admin.php');
    exit;
}
$events = $conn->query('SELECT * FROM events ORDER BY start_datetime DESC');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin - Events</title><link rel="stylesheet" href="styles.css"></head>
<body>
<h1>Admin - Manage Events</h1>
<section>
  <h2>Create Event</h2>
  <form method="post">
    <input name="title" placeholder="Title" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input name="location" placeholder="Location">
    <input name="start_datetime" placeholder="YYYY-MM-DD HH:MM:SS">
    <input name="end_datetime" placeholder="YYYY-MM-DD HH:MM:SS">
    <input name="capacity" type="number" value="50">
    <button name="create">Create</button>
  </form>
</section>
<section>
  <h2>Existing Events</h2>
  <ul>
  <?php while($e = $events->fetch_assoc()): ?>
    <li>
      <form method="post" style="display:inline-block; margin-bottom:10px;">
        <input type="hidden" name="event_id" value="<?= $e['event_id'] ?>">
        <input name="title" value="<?= htmlspecialchars($e['title']) ?>">
        <input name="location" value="<?= htmlspecialchars($e['location']) ?>">
        <input name="start_datetime" value="<?= htmlspecialchars($e['start_datetime']) ?>">
        <input name="end_datetime" value="<?= htmlspecialchars($e['end_datetime']) ?>">
        <input name="capacity" value="<?= (int)$e['capacity'] ?>">
        <button name="update">Update</button>
        <button name="delete" onclick="return confirm('Delete event?')">Delete</button>
      </form>
    </li>
  <?php endwhile; ?>
  </ul>
</section>
</body></html>
