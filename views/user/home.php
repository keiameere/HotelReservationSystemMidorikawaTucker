<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SVT's 5 Star Hotel</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body {
    overflow-x: hidden;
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

.hero {
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 80px;
}

.hero-content {
    position: relative;
    text-align: center;
    width: 100%;
}

a {
    color: black;
    text-decoration: none;
}

.bg {
    display: block;
    width: 100%;
    height: auto;
}

.seventeen-logo {
    position: absolute;
    top: 35%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 800px;
    z-index: 10;
}

.reserve-btn {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    padding: 20px 60px;
    border-radius: 50px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    text-decoration: none;
    color: black;
    font-size: 22px;
    font-weight: bold;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
    transition: .3s;
    z-index: 10;
}

.reserve-btn:hover {
    transform: translate(-50%, -50%) scale(1.05);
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

<div class="hero">
    <div class="hero-content">
        <img src="/HotelReservationSystemMidorikawaTucker/assets/Group_1.png" alt="Hotel Image" class="bg">
        <img src="/HotelReservationSystemMidorikawaTucker/assets/image_3.png" alt="Seventeen" class="seventeen-logo">
        <a href="/HotelReservationSystemMidorikawaTucker/index.php?page=reservation" class="reserve-btn">RESERVE NOW!</a>
    </div>
</div>

</body>
</html>
