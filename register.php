<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rollNumber = trim($_POST['roll_number'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'All fields except roll number are required.';
    } else {
        $check = $pdo->prepare("SELECT id FROM students WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO students (name, email, password, roll_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashed, $rollNumber]);

            $_SESSION['student_id'] = $pdo->lastInsertId();
            $_SESSION['student_name'] = $name;
            header('Location: /index.php');
            exit;
        }
    }
}

require_once 'includes/header.php';
?>

<div class="card" style="max-width:420px;">
    <h2>Student Registration</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="roll_number" placeholder="Roll number (optional)">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="primary">Create account</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
