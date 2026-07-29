<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';

// Get events along with live registration counts
$stmt = $pdo->query("
    SELECT e.*, COUNT(r.id) AS registered_count
    FROM events e
    LEFT JOIN registrations r ON r.event_id = e.id AND r.status = 'confirmed'
    GROUP BY e.id
    ORDER BY e.event_date ASC
");
$events = $stmt->fetchAll();
?>

<h2>Upcoming Events</h2>

<?php foreach ($events as $event): ?>
    <?php
        $isFull = $event['registered_count'] >= $event['capacity'];
        $closed = $event['is_closed'] || $isFull;
    ?>
    <div class="card">
        <h3><?= htmlspecialchars($event['title']) ?></h3>
        <p><?= htmlspecialchars($event['description']) ?></p>
        <p>
            📅 <?= htmlspecialchars($event['event_date']) ?>
            &nbsp;|&nbsp; 📍 <?= htmlspecialchars($event['venue']) ?>
        </p>
        <p>
            <span class="badge"><?= (int)$event['registered_count'] ?> / <?= (int)$event['capacity'] ?> registered</span>
            <?php if ($closed): ?>
                <span class="badge badge-closed">Registration closed</span>
            <?php endif; ?>
        </p>
        <a href="/event.php?id=<?= (int)$event['id'] ?>">View details</a>
    </div>
<?php endforeach; ?>

<?php if (empty($events)): ?>
    <p>No events posted yet — check back soon.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
