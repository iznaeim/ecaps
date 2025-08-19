<?php
include 'functions.php';
require_user();


if ($_SESSION['role'] !== 'user') {
    header("Location: admin_dashboard.php"); // sekat kalau bukan user
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>User Dashboard</title>
<style>
/* copy style sama macam dashboard asal */
body {font-family: Arial, sans-serif; background: #f9f9f9; margin: 0;}
.navbar {background-color: #333; overflow: hidden;}
.navbar a {float: left; display: block; color: white; text-align: center; padding: 14px 20px; text-decoration: none;}
.navbar a:hover {background-color: #575757;}
.navbar a.right {float: right;}
.container {padding: 20px;}
</style>
</head>
<body>

<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="calendar.php">📅 Kalendar</a>
  <a href="booking_form.php">📝 Tempah Event</a>
  <a href="my_bookings.php">📂 Tempahan Saya</a>
  <a href="logout.php" class="right">🚪 Logout</a>
</div>

<div class="container">
  <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
  <p>Anda login sebagai <b>User</b>. Gunakan menu di atas untuk membuat tempahan atau semak status.</p>
</div>

</body>
</html>
