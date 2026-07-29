<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$stmt = $pdo->query("
    SELECT e.*, COUNT(r.id) AS registered_count
    FROM events e
    LEFT JOIN registrations r ON r.event_id = e.id AND r.status = 'confirmed'
    GROUP BY e.id
    ORDER BY e.event_date ASC
");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header>
    <h1>🎓 Event Portal — Admin</h1>
    <nav>
        <a href="/admin/create_event.php">+ New Event</a>
        <a href="/admin/participants.php">Participants</a>
        <a href="/admin/logout.php">Logout</a>
    </nav>
</header>
<main>

<h2>All Events</h2>
<?php foreach ($events as $event): ?>
    <div class="card">
        <h3><?= htmlspecialchars($event['title']) ?></h3>
        <p>📅 <?= htmlspecialchars($event['event_date']) ?> &nbsp;|&nbsp; 📍 <?= htmlspecialchars($event['venue']) ?></p>
        <p>
            <span class="badge"><?= (int)$event['registered_count'] ?> / <?= (int)$event['capacity'] ?> registered</span>
            <?php if ($event['is_closed']): ?><span class="badge badge-closed">Closed</span><?php endif; ?>
        </p>
        <a href="/admin/edit_event.php?id=<?= (int)$event['id'] ?>">Edit</a> |
        <a href="/admin/participants.php?event_id=<?= (int)$event['id'] ?>">View participants</a> |
        <a href="/admin/delete_event.php?id=<?= (int)$event['id'] ?>" onclick="return confirm('Delete this event?')">Delete</a>
    </div>
<?php endforeach; ?>

<?php if (empty($events)): ?>
    <p>No events yet. <a href="/admin/create_event.php">Create one</a>.</p>
<?php endif; ?>

</main>
</body>
</html>
