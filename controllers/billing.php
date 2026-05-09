<?php
date_default_timezone_set("Asia/Manila");
require '../config/db.php';

if (empty($_GET['id'])) {
    header("Location: Reservation.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->execute([$_GET['id']]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$r) {
    header("Location: Reservation.php");
    exit();
}

$date_from = new DateTime($r['date_from']);
$date_to   = new DateTime($r['date_to']);
$days      = max(1, $date_from->diff($date_to)->days);

$rates = ['Regular' => 800, 'De Luxe' => 1000, 'Suite' => 1200];
$rate_per_day = $rates[$r['room_type']] ?? 1000;
$subtotal = $rate_per_day * $days;

if ($days >= 6) {
    $discount_rate = 0.15;
} elseif ($days >= 3) {
    $discount_rate = 0.10;
} else {
    $discount_rate = 0;
}

$discount   = $subtotal * $discount_rate;
$total_bill = $subtotal - $discount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Billing Information - SVT's 5 Star Hotel</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body {
    overflow-x: hidden;
    background: #f4f4f4;
}

.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    height: 80px;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 50px;
    z-index: 1000;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
    font-size: 18px;
}

.logo img {
    width: 28px;
}

.nav-links a {
    margin: 0 25px;
    text-decoration: none;
    color: black;
    font-weight: 500;
}

.contact-btn {
    padding: 10px 28px;
    border-radius: 30px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    text-decoration: none;
    color: black;
    font-weight: bold;
}

.gradient-line {
    position: fixed;
    top: 80px;
    width: 100%;
    height: 6px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    z-index: 999;
}

.wrapper {
    padding-top: 120px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-bottom: 50px;
}

.bill {
    width: 680px;
    margin: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
}

.bill-title {
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    padding: 14px 30px;
    font-weight: bold;
    font-size: 16px;
    color: #333;
}

.discount-notice {
    text-align: center;
    padding: 12px 20px;
    font-size: 13px;
    color: #555;
    background: #fafafa;
    border-bottom: 1px solid #eee;
    line-height: 1.8;
}

.bill-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-bottom: 1px solid #eee;
}

.left-col {
    padding: 24px 28px;
    border-right: 1px solid #eee;
}

.right-col {
    padding: 24px 28px;
}

.field-row {
    display: flex;
    margin-bottom: 12px;
    font-size: 14px;
}

.field-label {
    min-width: 135px;
    color: #666;
}

.field-value {
    font-weight: 600;
    color: #222;
}

.section-label {
    font-size: 13px;
    color: #999;
    margin-bottom: 6px;
}

.date-range-row {
    display: flex;
    gap: 24px;
    font-size: 14px;
}

.date-range-row span {
    color: #666;
}

.date-range-row strong {
    color: #222;
}

.stmt-title {
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 14px;
    color: #333;
}

.stmt-row {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    padding: 7px 0;
    border-bottom: 1px dashed #eee;
}

.stmt-row:last-child {
    border-bottom: none;
}

.stmt-label {
    color: #555;
}

.stmt-value {
    font-weight: 600;
    color: #222;
}

.total-row .stmt-label,
.total-row .stmt-value {
    font-weight: bold;
    font-size: 15px;
    color: #333;
}

.bill-footer {
    padding: 16px 28px;
    display: flex;
    gap: 10px;
    background: #fafafa;
    border-top: 1px solid #eee;
}

.btn-footer {
    padding: 8px 22px;
    border-radius: 20px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    border: none;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    color: black;
    font-family: "Segoe UI", sans-serif;
    transition: .2s;
}

.btn-footer:hover {
    opacity: .85;
}

a {
    color: black;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <img src="../assets/arcticons_bejeweled-stars.png" alt="Logo">
        <a href="../views/user/home.html">SVT's 5 Star Hotel</a>
    </div>
    <div class="nav-links">
        <a href="../views/user/home.html">Home</a>
        <a href="../views/user/Company.html">Company's Profile</a>
        <a href="Reservation.php">Reservation</a>
    </div>
    <a href="../views/user/Contact.html" class="contact-btn">Contact Us</a>
</div>

<div class="gradient-line"></div>

<div class="wrapper">
    <div class="bill">

        <div class="bill-title">RESERVATION: BILLING INFORMATION</div>

        <div class="discount-notice">
            Enjoy our 10% discount for 3-5 days of reservation or<br>
            Enjoy our 15% discount for 6 days or above of reservation
        </div>

        <div class="bill-body">
            <div class="left-col">
                <div class="field-row">
                    <span class="field-label">Customer Name:</span>
                    <span class="field-value"><?= htmlspecialchars($r['name']) ?></span>
                </div>
                <div class="field-row">
                    <span class="field-label">Contact Number:</span>
                    <span class="field-value"><?= htmlspecialchars($r['contact']) ?></span>
                </div>
                <div class="field-row">
                    <span class="field-label">Date Reserved:</span>
                    <span class="field-value"><?= date('F d, Y', strtotime($r['date_from'])) ?></span>
                </div>

                <div style="margin-bottom:12px;">
                    <div class="section-label">Date of Reservation</div>
                    <div class="date-range-row">
                        <span>From: <strong><?= date('F d, Y', strtotime($r['date_from'])) ?></strong></span>
                        <span>To: <strong><?= date('F d, Y', strtotime($r['date_to'])) ?></strong></span>
                    </div>
                </div>

                <div class="field-row">
                    <span class="field-label">Room Type:</span>
                    <span class="field-value"><?= $r['room_type'] ?></span>
                </div>
                <div class="field-row">
                    <span class="field-label">Room Capacity:</span>
                    <span class="field-value"><?= $r['room_capacity'] ?></span>
                </div>
                <div class="field-row">
                    <span class="field-label">Payment Type:</span>
                    <span class="field-value"><?= $r['payment'] ?></span>
                </div>
            </div>

            <div class="right-col">
                <div class="stmt-title">BILLING STATEMENTS:</div>
                <div class="stmt-row">
                    <span class="stmt-label">No. of Days:</span>
                    <span class="stmt-value"><?= $days ?></span>
                </div>
                <div class="stmt-row">
                    <span class="stmt-label">Sub-Total:</span>
                    <span class="stmt-value"><?= number_format($subtotal, 2) ?></span>
                </div>
                <div class="stmt-row">
                    <span class="stmt-label">Discount:</span>
                    <span class="stmt-value"><?= number_format($discount, 2) ?></span>
                </div>
                <div class="stmt-row total-row">
                    <span class="stmt-label">Total Bill:</span>
                    <span class="stmt-value"><?= number_format($total_bill, 2) ?></span>
                </div>
            </div>
        </div>

        <div class="bill-footer">
            <a href="../views/user/home.html" class="btn-footer">Home</a>
            <a href="javascript:history.back()" class="btn-footer">Back</a>
        </div>

    </div>
</div>

</body>
</html>
