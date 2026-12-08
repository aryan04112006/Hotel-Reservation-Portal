<?php
session_start();
require_once 'db.php';

function fail_booking($message) {
    $_SESSION['booking_flash'] = ['type' => 'error', 'message' => $message];
    header('Location: index.php#booking');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#booking');
    exit;
}

$name = trim($_POST['customer_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$room = trim($_POST['room_type'] ?? '');
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$guests = filter_var($_POST['guests'] ?? null, FILTER_VALIDATE_INT);
$requests = trim($_POST['special_requests'] ?? '');
$paymentMethod = trim($_POST['payment_method'] ?? '');

$allowedRooms = ['Deluxe Room', 'Executive Room', 'Family Suite'];
$allowedPayments = ['Cash at Hotel', 'UPI', 'Debit/Credit Card'];
if ($name === '' || mb_strlen($name) > 100) fail_booking('Please enter a valid name (maximum 100 characters).');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) fail_booking('Please enter a valid email address.');
if ($mobile === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile)) fail_booking('Please enter a valid mobile number.');
if (!in_array($room, $allowedRooms, true)) fail_booking('Please select a valid room type.');
if (!in_array($paymentMethod, $allowedPayments, true)) fail_booking('Please select a valid payment method.');
if (!$guests || $guests < 1 || $guests > 4) fail_booking('Please select between 1 and 4 guests.');
if (strlen($requests) > 1000) fail_booking('Special requests must be under 1000 characters.');

$in = DateTime::createFromFormat('!Y-m-d', $checkin);
$out = DateTime::createFromFormat('!Y-m-d', $checkout);
$today = new DateTime('today');
if (!$in || $in->format('Y-m-d') !== $checkin || !$out || $out->format('Y-m-d') !== $checkout) {
    fail_booking('Please select valid check-in and check-out dates.');
}
if ($in < $today || $out <= $in) fail_booking('Check-in must be today or later, and check-out must be after check-in.');

// Calculate the estimated room amount on the server; never trust a price sent by the browser.
$roomRates = [
    'Deluxe Room' => 3000,
    'Executive Room' => 4500,
    'Family Suite' => 6000
];
$nights = (int)$in->diff($out)->days;
$amount = $roomRates[$room] * $nights;

// All bookings start as Pending. UPI/card are recorded as selected methods only;
// a payment gateway must verify a real transaction before status can become Paid.
$paymentStatus = 'Pending';
$stmt = $conn->prepare('INSERT INTO bookings
    (customer_name, email, mobile, room_type, checkin, checkout, guests, special_requests,
     payment_method, payment_status, amount)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssssisssd', $name, $email, $mobile, $room, $checkin, $checkout,
    $guests, $requests, $paymentMethod, $paymentStatus, $amount);
$stmt->execute();
$bookingId = $stmt->insert_id;
$stmt->close();

$_SESSION['booking_flash'] = [
    'type' => 'success',
    'message' => "Thank you! Booking request #{$bookingId} received. Estimated room amount: ₹" . number_format($amount, 2) . ". Payment method: {$paymentMethod}. Payment status: Pending. The hotel must confirm availability."
];
header('Location: index.php#booking');
exit;
?>
