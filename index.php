<?php
include 'db.php';
include 'functions.php';
require_login();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tempahan Event</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f8f9fa;
    margin: 0;
}


.navbar {
    background-color: #333;
    overflow: hidden;
}
.navbar a {
    float: left;
    display: block;
    color: white;
    text-align: center;
    padding: 14px 20px;
    text-decoration: none;
}
.navbar a:hover {
    background-color: #575757;
}
.navbar .right {
    float: right;
}

/* Page container */
.container {
    padding: 30px;
    max-width: 900px;
    margin: auto;
}

/* Card Style */
.card {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}
.card h1 {
    color: #343a40;
    margin-bottom: 15px;
}
.card p {
    font-size: 16px;
    color: #555;
}
</style>
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar">
    <a href="booking_form.php">📅 Tempah Event</a>
    <a href="my_bookings.php">📄 Tempahan Saya</a>
    <?php if (is_admin()) echo '<a href="admin/admin_dashboard.php">📊 Admin</a>'; ?>
    <a href="#" style="pointer-events:none; background-color:#444;">👤 <?php echo htmlspecialchars($_SESSION['name']); ?></a>
    <a href="logout.php" class="right">🚪 Keluar</a>
</div>

<!-- Content -->
<div class="container">
    <div class="card">
        <h1>Selamat datang ke Sistem Tempahan Event</h1>
        <p>Pilih <strong>Tempah Event</strong> untuk mula membuat tempahan.</p>
    </div>
</div>

</body>
</html>
