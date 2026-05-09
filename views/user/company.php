<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Company Profile - SVT's 5 Star Hotel</title>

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

.profile-section {
    position: relative;
    padding-top: 80px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-attachment: fixed;
    padding-top: 80px;
    z-index: 1;
}

.profile-content {
    position: relative;
    z-index: 10;
    max-width: 800px;
    background: rgba(255, 255, 255, 0.95);
    padding: 50px;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    margin: 40px 20px;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 15px;
    font-size: 36px;
}

.tagline {
    text-align: center;
    color: #666;
    font-style: italic;
    margin-bottom: 30px;
    font-size: 18px;
}

.profile-text {
    line-height: 1.8;
    color: #555;
    text-align: justify;
    margin-bottom: 20px;
    font-size: 15.15px;
}

.divider {
    height: 3px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    margin: 30px 0;
    border-radius: 2px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 20px;
}

.stat-box {
    text-align: center;
    padding: 10px;
    background: linear-gradient(135deg, #f7c6d0 0%, #a8b4e4 100%);
    border-radius: 10px;
}

.stat-box h3 {
    font-size: 24px;
    color: white;
    margin-bottom: 5px;
}

.stat-box p {
    color: white;
    font-weight: 500;
    font-size: 14px;
}

@media (max-width: 768px) {

.stats {
    grid-template-columns: 1fr;
}

.profile-content {
    padding: 30px;
}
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

<div class="profile-section">
    <img src="/HotelReservationSystemMidorikawaTucker/assets/Group_1.png" alt="Hotel Background" class="bg">

    <div class="profile-content">
        <h1>SVT's 5 Star Hotel</h1>
        <p class="tagline">"Where Friendship Meets Luxury"</p>

        <div class="divider"></div>

        <p class="profile-text">
            Founded on May 26, 2015, SVT's 5 Star Hotel began as a dream shared among 13 best friends who believed that hospitality should feel like coming home. What started as a vision to create a space where people could experience warmth, comfort, and genuine care has blossomed into one of the most beloved luxury hotels in the region.
        </p>

        <p class="profile-text">
            Today, we continue to honor that founding vision by providing exceptional service, maintaining the highest standards of comfort, and treating every guest like family. Our team of over 200 dedicated staff members works tirelessly to ensure that your stay with us is not just comfortable, but truly unforgettable.
        </p>

        <div class="stats">
            <div class="stat-box">
                <h3>2015</h3>
                <p>Year Founded</p>
            </div>
            <div class="stat-box">
                <h3>13</h3>
                <p>Founders</p>
            </div>
            <div class="stat-box">
                <h3>150+</h3>
                <p>Luxury Rooms</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
