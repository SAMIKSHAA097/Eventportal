<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = $_POST['event_date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $isClosed = isset($_POST['is_closed']) ? 1 : 0;

    if (!$title || !$eventDate || $capacity <= 0) {
        $error = 'Title, date, and a capacity greater than 0 are required.';
    } else {
        $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, venue=?, capacity=?, is_closed=? WHERE id=?");
        $stmt->execute([$title, $description, $eventDate, $venue, $capacity, $isClosed, $id]);
        header('Location: /admin/index.php');
        exit;
    }
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    die('Event not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Edit Event</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<header><h1>🎓 Event Portal — Admin</h1></header>
<main>
<div class="card" style="max-width:500px;">
    <h2>Edit Event</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">
        <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>
        <textarea name="description" rows="4"><?= htmlspecialchars($event['description']) ?></textarea>
        <input type="date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required>
        <input type="text" name="venue" value="<?= htmlspecialchars($event['venue']) ?>">
        <input type="number" name="capacity" value="<?= (int)$event['capacity'] ?>" min="1" required>
        <label><input type="checkbox" name="is_closed" <?= $event['is_closed'] ? 'checked' : '' ?>> Registration closed</label>
        <button type="submit" class="primary">Save changes</button>
    </form>
</div>
</main>
</body>
</html>
