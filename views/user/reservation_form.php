<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Reservation - SVT's 5 Star Hotel</title>
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",sans-serif;
}

body {
    overflow-x:hidden;
    background:#f4f4f4;
}

.navbar {
    position:fixed;
    top:0;
    width:100%;
    height:80px;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 50px;
    z-index:1000;
}

.logo {
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:bold;
    font-size:18px;
}

.logo img {
    width:28px;
}

.nav-links a {
    margin:0 25px;
    text-decoration:none;
    color:black;
    font-weight:500;
}

.contact-btn {
    padding:10px 28px;
    border-radius:30px;
    background:linear-gradient(to right,#f7c6d0,#a8b4e4);
    text-decoration:none;
    color:black;
    font-weight:bold;
}

.gradient-line {
    position:fixed;
    top:80px;
    width:100%;
    height:6px;
    background:linear-gradient(to right,#f7c6d0,#a8b4e4);
    z-index:999;
}

.reservation-wrapper {
    padding-top:120px;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:flex-start;
}

.container {
    width:700px;
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    margin:20px;
}

h2 {
    text-align:center;
    color:#333;
    margin-bottom:10px;
}

table {
    width:100%;
}

td {
    padding:10px 5px;
}

input[type="text"], input[type="date"] {
    width:100%;
    padding:8px;
    border:1px solid #ddd;
    border-radius:5px;
}

input[type="radio"] {
    margin-right:5px;
    margin-left:15px;
}

input[type="submit"], input[type="reset"] {
    padding:12px 30px;
    margin:10px 5px;
    border:none;
    border-radius:25px;
    background:linear-gradient(to right,#f7c6d0,#a8b4e4);
    color:black;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

input[type="submit"]:hover, input[type="reset"]:hover {
    transform:scale(1.05);
}

.error {
    color:red;
    text-align:center;
    background:#ffe6e6;
    padding:10px;
    border-radius:5px;
    margin-bottom:20px;
}

a {
    color:black;
    text-decoration:none;
}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <img src="/HotelReservationSystemMidorikawaTucker/assets/arcticons_bejeweled-stars.png" alt="Logo">
        <a href="/HotelReservationSystemMidorikawaTucker/index.php">SVT's 5 Star Hotel</a>
    </div>
    <div class="nav-links">
        <a href="/HotelReservationSystemMidorikawaTucker/index.php">Home</a>
        <a href="/HotelReservationSystemMidorikawaTucker/index.php?page=company">Company's Profile</a>
        <a href="/HotelReservationSystemMidorikawaTucker/index.php?page=reservation">Reservation</a>
    </div>
    <a href="/HotelReservationSystemMidorikawaTucker/index.php?page=contact" class="contact-btn">Contact Us</a>
</div>

<div class="gradient-line"></div>

<div class="reservation-wrapper">
    <div class="container">
        <h2>ONLINE RESERVATION</h2>

        <?php if (!empty($errors)): ?>
            <p class="error"><?= htmlspecialchars($errors) ?></p>
        <?php endif; ?>

        <form method="post" action="/HotelReservationSystemMidorikawaTucker/index.php?page=reservation">
            <table>
                <tr>
                    <td>Customer Name:</td>
                    <td><input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></td>
                </tr>
                <tr>
                    <td>Contact Number:</td>
                    <td><input type="text" name="contact" value="<?= htmlspecialchars($_POST['contact'] ?? '') ?>"></td>
                </tr>
                <tr>
                    <td>Date of Reservation:</td>
                    <td>
                        From: <input type="date" name="from" value="<?= htmlspecialchars($_POST['from'] ?? '') ?>">
                        To:   <input type="date" name="to"   value="<?= htmlspecialchars($_POST['to']   ?? '') ?>">
                    </td>
                </tr>
                <tr>
                    <td>Room Capacity:</td>
                    <td>
                        <?php foreach (['Single','Double','Family'] as $v): ?>
                            <input type="radio" name="room_capacity" value="<?= $v ?>"
                                <?= (($_POST['room_capacity'] ?? '') === $v) ? 'checked' : '' ?>>
                            <?= $v ?>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <tr>
                    <td>Room Type:</td>
                    <td>
                        <?php foreach (['Regular','De Luxe','Suite'] as $v): ?>
                            <input type="radio" name="room_type" value="<?= $v ?>"
                                <?= (($_POST['room_type'] ?? '') === $v) ? 'checked' : '' ?>>
                            <?= $v ?>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <tr>
                    <td>Payment Type:</td>
                    <td>
                        <?php foreach (['Cash','Check','Credit Card'] as $v): ?>
                            <input type="radio" name="payment" value="<?= $v ?>"
                                <?= (($_POST['payment'] ?? '') === $v) ? 'checked' : '' ?>>
                            <?= $v ?>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="submit" value="Submit Reservation">
                        <input type="reset"  value="Clear Entry">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
