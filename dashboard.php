<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireStudentLogin();
require_once 'includes/header.php';

$stmt = $pdo->prepare("
    SELECT e.title, e.event_date, e.venue, r.status, r.registered_at
    FROM registrations r
    JOIN events e ON e.id = r.event_id
    WHERE r.student_id = ?
    ORDER BY e.event_date ASC
");
$stmt->execute([$_SESSION['student_id']]);
$registrations = $stmt->fetchAll();
?>

<h2>My Registrations</h2>

<?php foreach ($registrations as $r): ?>
    <div class="card">
        <strong><?= htmlspecialchars($r['title']) ?></strong><br>
        📅 <?= htmlspecialchars($r['event_date']) ?> &nbsp;|&nbsp; 📍 <?= htmlspecialchars($r['venue']) ?><br>
        <span class="badge">Status: <?= htmlspecialchars($r['status']) ?></span>
    </div>
<?php endforeach; ?>

<?php if (empty($registrations)): ?>
    <p>You haven't registered for any events yet.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
