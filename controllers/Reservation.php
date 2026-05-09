<?php
date_default_timezone_set("Asia/Manila");
require '../config/db.php';

$errors = "";

if (isset($_POST['clear'])) {
    header("Location: Reservation.php");
    exit();
}

if (isset($_POST['submit'])) {
    if (
        empty($_POST['name']) || empty($_POST['contact']) ||
        empty($_POST['room_capacity']) || empty($_POST['room_type']) ||
        empty($_POST['payment']) || empty($_POST['from']) || empty($_POST['to'])
    ) {
        $errors = "Please complete all required fields.";
    } else {
        $sql = "INSERT INTO reservations (name, contact, room_capacity, room_type, payment, date_from, date_to, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['name'],
            $_POST['contact'],
            $_POST['room_capacity'],
            $_POST['room_type'],
            $_POST['payment'],
            $_POST['from'],
            $_POST['to'],
        ]);
        $newId = $pdo->lastInsertId();
        header("Location: billing.php?id=" . $newId);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Reservation - SVT's 5 Star Hotel</title>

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

.reservation-wrapper {
    padding-top: 120px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.container {
    width: 700px;
    background: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin: 20px;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 10px;
}

table {
    width: 100%;
}

td {
    padding: 10px 5px;
}

input[type="text"],
input[type="date"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

input[type="radio"] {
    margin-right: 5px;
    margin-left: 15px;
}

input[type="submit"], input[type="reset"] {
    padding: 12px 30px;
    margin: 10px 5px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    color: black;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

input[type="submit"]:hover, input[type="reset"]:hover {
    transform: scale(1.05);
}

.error {
    color: red;
    text-align: center;
    background: #ffe6e6;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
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

<div class="reservation-wrapper">
    <div class="container">
        <h2>ONLINE RESERVATION</h2>

        <?php if ($errors) echo "<p class='error'>$errors</p>"; ?>

        <form method="post">
            <table>
                <tr>
                    <td>Customer Name:</td>
                    <td><input type="text" name="name"></td>
                </tr>
                <tr>
                    <td>Contact Number:</td>
                    <td><input type="text" name="contact"></td>
                </tr>
                <tr>
                    <td>Date of Reservation:</td>
                    <td>
                        From: <input type="date" name="from">
                        To: <input type="date" name="to">
                    </td>
                </tr>
                <tr>
                    <td>Room Capacity:</td>
                    <td>
                        <input type="radio" name="room_capacity" value="Single">Single
                        <input type="radio" name="room_capacity" value="Double">Double
                        <input type="radio" name="room_capacity" value="Family">Family
                    </td>
                </tr>
                <tr>
                    <td>Room Type:</td>
                    <td>
                        <input type="radio" name="room_type" value="Regular">Regular
                        <input type="radio" name="room_type" value="De Luxe">De Luxe
                        <input type="radio" name="room_type" value="Suite">Suite
                    </td>
                </tr>
                <tr>
                    <td>Payment Type:</td>
                    <td>
                        <input type="radio" name="payment" value="Cash">Cash
                        <input type="radio" name="payment" value="Check">Check
                        <input type="radio" name="payment" value="Credit Card">Credit Card
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="submit" value="Submit Reservation">
                        <input type="reset" name="clear" value="Clear Entry">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
