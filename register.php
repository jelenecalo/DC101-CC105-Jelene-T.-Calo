<?php
require 'db.php';
$conn = get_conn();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$event_id = intval($_POST['event_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if (!$event_id || !$name || !$email) {
    header('Location: index.php?error=missing');
    exit;
}

// Check event exists and capacity (simple check)
$ev = $conn->prepare('SELECT capacity FROM events WHERE event_id = ? LIMIT 1');
$ev->bind_param('i', $event_id);
$ev->execute();
$res = $ev->get_result();
if ($res->num_rows === 0) {
    header('Location: index.php?error=event');
    exit;
}
$row = $res->fetch_assoc();

// Insert or find attendee
$att = $conn->prepare('SELECT attendee_id FROM attendees WHERE email = ? LIMIT 1');
$att->bind_param('s', $email);
$att->execute();
$r2 = $att->get_result();
if ($r2->num_rows) {
    $attrow = $r2->fetch_assoc();
    $attendee_id = (int)$attrow['attendee_id'];
} else {
    $ins = $conn->prepare('INSERT INTO attendees (name,email,phone) VALUES (?,?,?)');
    $ins->bind_param('sss',$name,$email,$phone);
    $ins->execute();
    $attendee_id = $ins->insert_id;
}

// Create registration
$reg = $conn->prepare('INSERT INTO registrations (event_id, attendee_id) VALUES (?,?)');
$reg->bind_param('ii', $event_id, $attendee_id);
if ($reg->execute()) {
    header('Location: index.php?success=1&ev=' . urlencode((string)$event_id));
    exit;
} else {
    echo 'Registration failed: ' . $conn->error;
}
