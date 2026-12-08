<?php
session_start();
require_once 'db.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: admin.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Staff Login | Grand Royale</title><link rel="stylesheet" href="style.css"></head>
<body class="login-page"><form class="login-card" method="POST"><a class="brand" href="index.php"><span class="brand-mark">GR</span><span>GRAND ROYALE<small>STAFF PORTAL</small></span></a><h1>Staff sign in</h1><p>Sign in to view customer booking requests.</p><?php if ($error): ?><div class="login-error"><?= htmlspecialchars($error) ?></div><?php endif; ?><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-gold" type="submit">Sign in →</button><a class="back-home" href="index.php">← Back to website</a></form></body></html>
