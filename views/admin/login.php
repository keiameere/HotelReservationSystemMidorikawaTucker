<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - SVT's 5 Star Hotel</title>
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",sans-serif;
}

body {
    min-height:100vh;
    background:linear-gradient(135deg,#f7c6d0,#a8b4e4);
    display:flex;
    justify-content:center;
    align-items:center;
}

.card {
    background:white;
    padding:40px;
    border-radius:12px;
    box-shadow:0 8px 30px rgba(0,0,0,0.15);
    width:360px;
}

h2 {
    text-align:center;
    margin-bottom:24px;
    color:#333;
}

label {
    display:block;
    margin-bottom:6px;
    font-weight:600;
    color:#555;
}

input[type="text"], input[type="password"] {
    width:100%;
    padding:10px 14px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-bottom:18px;
    font-size:14px;
}

button {
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:linear-gradient(to right,#f7c6d0,#a8b4e4);
    font-weight:bold;
    font-size:15px;
    cursor:pointer;
}

button:hover {
    opacity:0.85;
}

.error {
    color:red;
    text-align:center;
    margin-bottom:14px;
    font-size:13px;
}
</style>
</head>
<body>
<div class="card">
    <h2>Admin Login</h2>
    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="/HotelReservationSystemMidorikawaTucker/index.php?page=admin_login">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
