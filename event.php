<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT e.*, COUNT(r.id) AS registered_count
    FROM events e
    LEFT JOIN registrations r ON r.event_id = e.id AND r.status = 'confirmed'
    WHERE e.id = ?
    GROUP BY e.id
");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    echo '<p>Event not found.</p>';
    require_once 'includes/footer.php';
    exit;
}

$isFull = $event['registered_count'] >= $event['capacity'];
$closed = $event['is_closed'] || $isFull;

$message = '';
$alreadyRegistered = false;

if (isStudentLoggedIn()) {
    $check = $pdo->prepare("SELECT id FROM registrations WHERE student_id = ? AND event_id = ? AND status = 'confirmed'");
    $check->execute([$_SESSION['student_id'], $eventId]);
    $alreadyRegistered = (bool) $check->fetch();
}

// Handle registration submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    requireStudentLogin();

    // Re-check capacity right before inserting to avoid a race condition
    // between two students registering for the last open seat at once.
    $pdo->beginTransaction();
    try {
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = 'confirmed' FOR UPDATE");
        $countStmt->execute([$eventId]);
        $currentCount = (int) $countStmt->fetchColumn();

        $eventStmt = $pdo->prepare("SELECT capacity, is_closed FROM events WHERE id = ? FOR UPDATE");
        $eventStmt->execute([$eventId]);
        $eventRow = $eventStmt->fetch();

        if ($eventRow['is_closed'] || $currentCount >= $eventRow['capacity']) {
            $pdo->rollBack();
            $message = 'Sorry, this event just reached capacity.';
        } else {
            $insert = $pdo->prepare("INSERT INTO registrations (student_id, event_id) VALUES (?, ?)");
            $insert->execute([$_SESSION['student_id'], $eventId]);

            // Auto-close the event once capacity is reached
            if ($currentCount + 1 >= $eventRow['capacity']) {
                $pdo->prepare("UPDATE events SET is_closed = 1 WHERE id = ?")->execute([$eventId]);
            }

            $pdo->commit();
            $message = 'You are registered! Confirmation status: confirmed.';
            $alreadyRegistered = true;
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = 'Something went wrong. Please try again.';
    }
}
?>

<h2><?= htmlspecialchars($event['title']) ?></h2>
<p><?= htmlspecialchars($event['description']) ?></p>
<p>
    📅 <?= htmlspecialchars($event['event_date']) ?>
    &nbsp;|&nbsp; 📍 <?= htmlspecialchars($event['venue']) ?>
</p>
<p><span class="badge"><?= (int)$event['registered_count'] ?> / <?= (int)$event['capacity'] ?> registered</span></p>

<?php if ($message): ?>
    <p class="notice"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if (!isStudentLoggedIn()): ?>
    <p><a href="/login.php">Log in</a> to register for this event.</p>
<?php elseif ($alreadyRegistered): ?>
    <p class="badge">You're already registered for this event.</p>
<?php elseif ($closed): ?>
    <p class="badge badge-closed">Registration is closed for this event.</p>
<?php else: ?>
    <form method="POST">
        <button type="submit" name="register" class="primary">Register for this event</button>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
