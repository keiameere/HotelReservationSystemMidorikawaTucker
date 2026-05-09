<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

require '../config/db.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'] ?? '';
    $contact  = $_POST['contact'] ?? '';
    $capacity = $_POST['room_capacity'] ?? '';
    $type     = $_POST['room_type'] ?? '';
    $payment  = $_POST['payment'] ?? '';
    $from     = $_POST['date_from'] ?? '';
    $to       = $_POST['date_to'] ?? '';
    $status   = $_POST['status'] ?? 'Pending';
    $id       = $_POST['id'] ?? '';

    if ($id) {
        $stmt = $pdo->prepare("UPDATE reservations SET name=?, contact=?, room_capacity=?, room_type=?, payment=?, date_from=?, date_to=?, status=? WHERE id=?");
        $stmt->execute([$name, $contact, $capacity, $type, $payment, $from, $to, $status, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO reservations (name, contact, room_capacity, room_type, payment, date_from, date_to, status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$name, $contact, $capacity, $type, $payment, $from, $to, $status]);
    }

    header("Location: admin_dashboard.php");
    exit();
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE name LIKE ? OR room_type LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM reservations ORDER BY id DESC");
}
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total     = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$pending   = $pdo->query("SELECT COUNT(*) FROM reservations WHERE status='Pending'")->fetchColumn();
$confirmed = $pdo->query("SELECT COUNT(*) FROM reservations WHERE status='Confirmed'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - SVT's 5 Star Hotel</title>
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",sans-serif;
}

body {
    background:#f4f4f4;
}

.header {
    background: white;
    padding: 16px 32px;
    display: flex;
    justify-content:space-between;
    align-items:center;
    border-bottom: 4px solid transparent;
    border-image: linear-gradient(to right,#f7c6d0,#a8b4e4) 1;
    position: sticky;
    top: 0;
    z-index: 100;
}

.header h1 {
    font-size:20px;
    color:#333;
}

.header a {
    text-decoration:none;
    color:#c0392b;
    font-weight:bold;
    font-size:14px;
}

.stats {
    display:flex;
    gap:20px;
    padding:24px 32px 0;
}

.stat-card {
    flex:1;
    background:white;
    border-radius:10px;
    padding:20px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.07);
}

.stat-card .num {
    font-size:36px;
    font-weight:bold;
    color:#a8b4e4;
}

.stat-card .lbl {
    color:#888;
    font-size:13px;
    margin-top:4px;
}

.main {
    padding:24px 32px;
}

.form-card {
    background:white;
    border-radius:10px;
    padding:24px;
    box-shadow:0 2px 8px rgba(0,0,0,0.07);
    margin-bottom:24px;
}

.form-card h3 {
    margin-bottom:16px;
    color:#333;
}

.form-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(200px,1fr));
    gap:12px;
}

.form-grid input, .form-grid select {
    width:100%;
    padding:9px 12px;
    border:1px solid #ddd;
    border-radius:7px;
    font-size:14px;
}

.form-actions {
    margin-top:14px;
    display:flex;
    gap:10px;
}

.btn {
    padding:9px 22px;
    border:none;
    border-radius:20px;
    cursor:pointer;
    font-weight:bold;
    font-size:14px;
}

.btn-save {
    background:linear-gradient(to right,#f7c6d0,#a8b4e4);
}

.btn-cancel {
    background:#eee;
    color:#555;
    text-decoration:none;
    display:inline-block;
}

.btn-save:hover,.btn-cancel:hover {
    opacity:.85;
}

.table-card {
    background:white;
    border-radius:10px;
    padding:24px;
    box-shadow:0 2px 8px rgba(0,0,0,0.07);
}

.table-top {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:16px;
    flex-wrap:wrap;
    gap:10px;
}

.table-top h3 {
    color:#333;
}

.search-bar {
    display:flex;
    gap:8px;
}

.search-bar input {
    padding:8px 12px;
    border:1px solid #ddd;
    border-radius:20px;
    font-size:14px;
    width:220px;
}

.search-bar button {
    padding:8px 18px;
    border:none;
    border-radius:20px;
    background:linear-gradient(to right,#f7c6d0,#a8b4e4);
    cursor:pointer;
    font-weight:bold;
}

table {
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}

th {
    background:#f9f9f9;
    padding:11px 12px;
    text-align:left;
    border-bottom:2px solid #eee;
    color:#555;
}

td {
    padding:10px 12px;
    border-bottom:1px solid #f0f0f0;
    color:#333;
}

tr:hover td {
    background:#fafafa;
}

.badge {
    display:inline-block;
    padding:3px 10px;
    border-radius:12px;
    font-size:12px;
    font-weight:bold;
}

.badge-pending {
    background:#fff3cd;
    color:#856404;
}

.badge-confirmed {
    background:#d4edda;
    color:#155724;
}

.badge-cancelled {
    background:#f8d7da;
    color:#721c24;
}

.act-btn {
    padding:5px 12px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:12px;
    font-weight:bold;
    text-decoration:none;
    display:inline-block;
}

.act-edit {
    background:#d6eaf8;
    color:#1a5276;
}

.act-delete {
    background:#fde8e8;
    color:#c0392b;
}

.act-edit:hover,.act-delete:hover {
    opacity:.8;
}

.no-data {
    text-align:center;
    color:#aaa;
    padding:30px;
}
</style>
</head>
<body>

<div class="header">
    <h1>SVT's 5 Star Hotel — Admin Dashboard</h1>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="stats">
    <div class="stat-card"><div class="num"><?= $total ?></div><div class="lbl">Total Reservations</div></div>
    <div class="stat-card"><div class="num"><?= $pending ?></div><div class="lbl">Pending</div></div>
    <div class="stat-card"><div class="num"><?= $confirmed ?></div><div class="lbl">Confirmed</div></div>
</div>

<div class="main">

    <div class="form-card">
        <h3><?= $edit ? 'Edit Reservation' : 'Add New Reservation' ?></h3>
        <form method="post" action="admin_dashboard.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars($edit['id'] ?? '') ?>">
            <div class="form-grid">
                <input type="text" name="name" placeholder="Customer Name" required
                    value="<?= htmlspecialchars($edit['name'] ?? '') ?>">
                <input type="text" name="contact" placeholder="Contact Number" required
                    value="<?= htmlspecialchars($edit['contact'] ?? '') ?>">
                <select name="room_capacity" required>
                    <option value="">-- Room Capacity --</option>
                    <?php foreach (['Single','Double','Family'] as $v): ?>
                        <option <?= ($edit['room_capacity'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="room_type" required>
                    <option value="">-- Room Type --</option>
                    <?php foreach (['Regular','De Luxe','Suite'] as $v): ?>
                        <option <?= ($edit['room_type'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="payment" required>
                    <option value="">-- Payment Type --</option>
                    <?php foreach (['Cash','Check','Credit Card'] as $v): ?>
                        <option <?= ($edit['payment'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="date_from" required value="<?= htmlspecialchars($edit['date_from'] ?? '') ?>">
                <input type="date" name="date_to"   required value="<?= htmlspecialchars($edit['date_to']   ?? '') ?>">
                <select name="status">
                    <?php foreach (['Pending','Confirmed','Cancelled'] as $v): ?>
                        <option <?= ($edit['status'] ?? 'Pending') === $v ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button class="btn btn-save" type="submit"><?= $edit ? 'Update' : 'Save' ?></button>
                <?php if ($edit): ?>
                    <a class="btn btn-cancel" href="admin_dashboard.php">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-card">
        <div class="table-top">
            <h3>Reservation Records</h3>
            <form class="search-bar" method="get">
                <input type="text" name="search" placeholder="Search name or room type…"
                    value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Search</button>
                <?php if ($search): ?>
                    <a href="admin_dashboard.php" class="btn btn-cancel" style="padding:8px 14px;">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Contact</th><th>Capacity</th>
                    <th>Room Type</th><th>Payment</th><th>From</th><th>To</th>
                    <th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($reservations): foreach ($reservations as $r): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= htmlspecialchars($r['contact']) ?></td>
                    <td><?= $r['room_capacity'] ?></td>
                    <td><?= $r['room_type'] ?></td>
                    <td><?= $r['payment'] ?></td>
                    <td><?= $r['date_from'] ?></td>
                    <td><?= $r['date_to'] ?></td>
                    <td>
                        <?php
                        $cls = match($r['status']) {
                            'Confirmed' => 'badge-confirmed',
                            'Cancelled' => 'badge-cancelled',
                            default     => 'badge-pending',
                        };
                        ?>
                        <span class="badge <?= $cls ?>"><?= $r['status'] ?></span>
                    </td>
                    <td>
                        <a class="act-btn act-edit" href="?edit=<?= $r['id'] ?>">Edit</a>
                        <a class="act-btn act-delete"
                           href="?delete=<?= $r['id'] ?>"
                           onclick="return confirm('Delete this reservation?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td class="no-data" colspan="10">No reservations found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
