<?php
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'db.php';
$result = $conn->query('SELECT id, customer_name, email, mobile, room_type, checkin, checkout, guests, special_requests, status, payment_method, payment_status, amount, transaction_id, payment_date, created_at FROM bookings ORDER BY created_at DESC');
$total = $conn->query('SELECT COUNT(*) AS n FROM bookings')->fetch_assoc()['n'];
$pending = $conn->query("SELECT COUNT(*) AS n FROM bookings WHERE status = 'Pending'")->fetch_assoc()['n'];
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Bookings Dashboard | Grand Royale</title><link rel="stylesheet" href="style.css"></head>
<body class="dashboard-page">
<header class="dashboard-header"><a class="brand" href="index.php"><span class="brand-mark">GR</span><span>GRAND ROYALE<small>BOOKING DASHBOARD</small></span></a><div>Signed in as <b><?= h($_SESSION['admin_username']) ?></b> &nbsp; <a href="logout.php">Log out</a></div></header>
<main class="dashboard-main"><div class="dashboard-title"><div><p class="eyebrow">HOTEL MANAGEMENT</p><h1>Booking requests</h1><p>Booking, payment method and payment status submitted through the website.</p></div><a class="btn btn-gold" href="index.php">View website ↗</a></div>
<div class="dashboard-stats"><div><small>Total requests</small><b><?= (int)$total ?></b></div><div><small>Pending requests</small><b><?= (int)$pending ?></b></div></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Customer</th><th>Contact</th><th>Room</th><th>Stay dates</th><th>Guests</th><th>Request</th><th>Payment method</th><th>Amount</th><th>Payment status</th><th>Transaction ID</th><th>Payment date</th><th>Booking status</th><th>Received</th></tr></thead><tbody>
<?php if ($result->num_rows === 0): ?><tr><td colspan="14" class="empty-row">No booking requests yet.</td></tr><?php else: while ($row = $result->fetch_assoc()): ?>
<tr><td>#<?= (int)$row['id'] ?></td><td><b><?= h($row['customer_name']) ?></b></td><td><?= h($row['email']) ?><br><?= h($row['mobile']) ?></td><td><?= h($row['room_type']) ?></td><td><?= h($row['checkin']) ?><br>to <?= h($row['checkout']) ?></td><td><?= (int)$row['guests'] ?></td><td><?= h($row['special_requests'] ?: '—') ?></td><td><?= h($row['payment_method']) ?></td><td>₹<?= number_format((float)$row['amount'], 2) ?></td><td><?= h($row['payment_status']) ?></td><td><?= h($row['transaction_id'] ?: '—') ?></td><td><?= h($row['payment_date'] ?: '—') ?></td><td><span class="status"><?= h($row['status']) ?></span></td><td><?= h($row['created_at']) ?></td></tr>
<?php endwhile; endif; ?>
</tbody></table></div><p class="dashboard-warning">Privacy reminder: customer contact details are personal information. Keep this dashboard private, use a strong admin password and HTTPS before publishing online.</p></main></body></html>
