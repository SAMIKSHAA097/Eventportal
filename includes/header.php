<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>College Event Registration Portal</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header>
    <h1><a href="/index.php" style="color:inherit;text-decoration:none;">🎓 Event Portal</a></h1>
    <nav>
        <a href="/index.php">Events</a>
        <?php if (isStudentLoggedIn()): ?>
            <a href="/dashboard.php">My Registrations</a>
            <a href="/logout.php">Logout</a>
        <?php else: ?>
            <a href="/login.php">Login</a>
            <a href="/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main>
