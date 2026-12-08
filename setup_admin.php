<?php
require_once 'db.php';
$count = (int)$conn->query('SELECT COUNT(*) AS n FROM admin_users')->fetch_assoc()['n'];
$message = '';
if ($count > 0) {
    http_response_code(403);
    exit('An admin account already exists. For security, delete setup_admin.php now.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{4,40}$/', $username)) {
        $message = 'Username must be 4–40 characters and use letters, numbers or underscores.';
    } elseif (strlen($password) < 12) {
        $message = 'Use a password with at least 12 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
        $stmt->bind_param('ss', $username, $hash);
        $stmt->execute();
        $stmt->close();
        exit('Admin account created. IMPORTANT: delete setup_admin.php from your project folder now, then open login.php.');
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create Hotel Admin</title><link rel="stylesheet" href="style.css"></head><body class="login-page"><form class="login-card" method="POST"><h1>Create first admin</h1><p>This setup page works only while no admin account exists. Delete this file after creating the account.</p><?php if ($message): ?><div class="login-error"><?= htmlspecialchars($message) ?></div><?php endif; ?><label>Username<input name="username" required minlength="4" maxlength="40"></label><label>Password (minimum 12 characters)<input type="password" name="password" required minlength="12"></label><button class="btn btn-gold" type="submit">Create admin account</button></form></body></html>
