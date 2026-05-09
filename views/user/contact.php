<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us - SVT's 5 Star Hotel</title>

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

.contact-wrapper {
    padding-top: 120px;
    min-height: 100vh;
    padding-bottom: 50px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 15px;
    font-size: 36px;
}

.subtitle {
    text-align: center;
    color: #666;
    margin-bottom: 50px;
    font-size: 18px;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 50px;
}

.contact-form-section,
.contact-info-section {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.contact-form-section h2,
.contact-info-section h2 {
    color: #333;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 3px solid transparent;
    border-image: linear-gradient(to right, #f7c6d0, #a8b4e4) 1;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-family: "Segoe UI", sans-serif;
    font-size: 14px;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    color: black;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: .3s;
}

.submit-btn:hover {
    transform: scale(1.02);
}

.info-item {
    margin-bottom: 30px;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
    border-left: 4px solid #a8b4e4;
}

.info-item h3 {
    color: #333;
    margin-bottom: 10px;
    font-size: 18px;
}

.info-item p {
    color: #666;
    line-height: 1.6;
    margin: 5px 0;
}

.info-item a {
    color: #a8b4e4;
    text-decoration: none;
}

.info-item a:hover {
    text-decoration: underline;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.social-links a {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: linear-gradient(to right, #f7c6d0, #a8b4e4);
    border-radius: 50%;
    text-align: center;
    line-height: 40px;
    color: white;
    font-weight: bold;
    text-decoration: none;
    transition: .3s;
}

.social-links a:hover {
    transform: scale(1.1);
}

.map-section {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.map-section h2 {
    color: #333;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 3px solid transparent;
    border-image: linear-gradient(to right, #f7c6d0, #a8b4e4) 1;
}

.map-placeholder {
    width: 100%;
    height: 400px;
    background: linear-gradient(135deg, #f7c6d0 0%, #a8b4e4 100%);
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 24px;
    font-weight: bold;
}

@media (max-width: 768px) {

.contact-grid {
    grid-template-columns: 1fr;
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

<div class="contact-wrapper">
    <div class="container">
        <h1>Get In Touch</h1>
        <p class="subtitle">We'd love to hear from you. Our team is always here to help!</p>

        <div class="contact-grid">
            <div class="contact-form-section">
                <h2>Send Us a Message</h2>
                <form method="post" action="">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone">
                    </div>

                    <div class="form-group">
                        <label>Subject *</label>
                        <input type="text" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

            <div class="contact-info-section">
                <h2>Contact Information</h2>

                <div class="info-item">
                    <h3>📍 Address</h3>
                    <p>123 Luxury Boulevard</p>
                    <p>Diamond District, Metro City</p>
                    <p>Philippines 1000</p>
                </div>

                <div class="info-item">
                    <h3>📞 Phone</h3>
                    <p>Main: +63 999-999-9999</p>
                    <p>Reservations: +63 999-999-9999</p>
                    <p>Mobile: +63 999-999-9999</p>
                </div>

                <div class="info-item">
                    <h3>✉️ Email</h3>
                    <p>General: <a href="#">info@svthotel.com</a></p>
                    <p>Reservations: <a href="#">reserve@svthotel.com</a></p>
                    <p>Events: <a href="#">events@svthotel.com</a></p>
                </div>

                <div class="info-item">
                    <h3>🕐 Business Hours</h3>
                    <p><strong>Front Desk:</strong> 24/7</p>
                    <p><strong>Reservations:</strong> 8:00 AM - 10:00 PM</p>
                    <p><strong>Restaurant:</strong> 6:00 AM - 11:00 PM</p>
                </div>

                <div class="info-item">
                    <h3>🌐 Follow Us</h3>
                    <div class="social-links">
                        <a href="#" title="Facebook">f</a>
                        <a href="#" title="Instagram">📷</a>
                        <a href="#" title="Twitter">🐦</a>
                        <a href="#" title="LinkedIn">in</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="map-section">
            <h2>Find Us Here</h2>
            <div class="map-placeholder">
                📍 SVT's 5 Star Hotel Location Map
            </div>
        </div>
    </div>
</div>

</body>
</html>
