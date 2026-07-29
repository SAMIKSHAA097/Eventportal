<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$events = $pdo->query("SELECT id, title FROM events ORDER BY event_date ASC")->fetchAll();
$selectedEventId = isset($_GET['event_id']) ? (int)$_GET['event_id'] : ($events[0]['id'] ?? 0);

$participants = [];
if ($selectedEventId) {
    $stmt = $pdo->prepare("
        SELECT s.name, s.email, s.roll_number, r.status, r.registered_at
        FROM registrations r
        JOIN students s ON s.id = r.student_id
        WHERE r.event_id = ?
        ORDER BY r.registered_at ASC
    ");
    $stmt->execute([$selectedEventId]);
    $participants = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Participants</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<header><h1>🎓 Event Portal — Admin</h1></header>
<main>
<h2>Participants</h2>

<form method="GET" class="card">
    <select name="event_id" onchange="this.form.submit()">
        <?php foreach ($events as $e): ?>
            <option value="<?= (int)$e['id'] ?>" <?= $e['id'] == $selectedEventId ? 'selected' : '' ?>>
                <?= htmlspecialchars($e['title']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<p><strong><?= count($participants) ?></strong> registered</p>

<?php foreach ($participants as $p): ?>
    <div class="card">
        <?= htmlspecialchars($p['name']) ?> — <?= htmlspecialchars($p['email']) ?>
        <?php if ($p['roll_number']): ?> — Roll: <?= htmlspecialchars($p['roll_number']) ?><?php endif; ?>
        <br><span class="badge"><?= htmlspecialchars($p['status']) ?></span>
    </div>
<?php endforeach; ?>

<?php if (empty($participants)): ?>
    <p>No participants registered for this event yet.</p>
<?php endif; ?>

</main>
</body>
</html>
