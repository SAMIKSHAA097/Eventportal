<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = $_POST['event_date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);

    if (!$title || !$eventDate || $capacity <= 0) {
        $error = 'Title, date, and a capacity greater than 0 are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, venue, capacity, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $eventDate, $venue, $capacity, $_SESSION['admin_id']]);
        header('Location: /admin/index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>New Event</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<header><h1>🎓 Event Portal — Admin</h1></header>
<main>
<div class="card" style="max-width:500px;">
    <h2>Create Event</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="title" placeholder="Event title" required>
        <textarea name="description" placeholder="Description" rows="4"></textarea>
        <input type="date" name="event_date" required>
        <input type="text" name="venue" placeholder="Venue">
        <input type="number" name="capacity" placeholder="Capacity" min="1" required>
        <button type="submit" class="primary">Create</button>
    </form>
</div>
</main>
</body>
</html>
