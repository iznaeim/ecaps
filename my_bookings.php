<?php
include 'db.php';
include 'functions.php';
require_login(); // hanya user berdaftar boleh akses

$user_id = $_SESSION['user_id'];

// Ambil data tempahan user
$stmt = $conn->prepare("
    SELECT id, program_name, tarikh, masa_mula, masa_tamat, tempat, urusetia, status
    FROM bookings
    WHERE user_id = ?
    ORDER BY tarikh ASC, masa_mula ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tempahan Saya</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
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
.container {
    padding: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
th {
    background: #f4f4f4;
}
.status-pending { color: orange; font-weight: bold; }
.status-approved { color: green; font-weight: bold; }
.status-rejected { color: red; font-weight: bold; }
</style>
</head>
<body>

<!-- Navigation -->
<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="calendar.php">📅 Kalendar</a>
  <a href="booking_form.php">📝 Tempah Event</a>
  <a href="my_bookings.php">📅 Tempahan Saya</a>
  <a href="logout.php" style="float:right;">🚪 Logout</a>
</div>

<div class="container">
<h2>Tempahan Saya</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Nama Program</th>
    <th>Tarikh</th>
    <th>Masa</th>
    <th>Tempat</th>
    <th>Urusetia</th>
    <th>Status</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['program_name']) ?></td>
    <td><?= htmlspecialchars($row['tarikh']) ?></td>
    <td><?= htmlspecialchars($row['masa_mula']) ?> - <?= htmlspecialchars($row['masa_tamat']) ?></td>
    <td><?= htmlspecialchars($row['tempat']) ?></td>
    <td><?= htmlspecialchars($row['urusetia']) ?></td>
    <td class="status-<?= htmlspecialchars($row['status']) ?>"><?= ucfirst($row['status']) ?></td>
  </tr>
  <?php } ?>
</table>
</div>

</body>
</html>
