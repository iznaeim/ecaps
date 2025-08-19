<?php
include 'db.php';
include 'functions.php';
require_login(); // Pastikan hanya user login boleh akses

// Semak role user
$isAdmin = ($_SESSION['role'] === 'admin');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Borang Tempahan</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}

/* Navigation bar */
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
.navbar a.right {
    float: right;
}

/* Container */
.container {
    padding: 30px;
    background: #fff;
    margin: 40px auto;
    max-width: 800px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Form styling */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

form label {
    display: block;
    margin: 12px 0 6px;
    font-weight: bold;
    color: #444;
}

form input[type="text"],
form input[type="time"],
form input[type="date"],
form input[type="number"],
form select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
    transition: border 0.3s;
}

form input[type="text"]:focus,
form input[type="time"]:focus,
form input[type="date"]:focus,
form input[type="number"]:focus,
form select:focus {
    border-color: #007bff;
    outline: none;
}

.checkbox-group {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
    margin-top: 6px;
    margin-bottom: 12px;
}
.checkbox-group label {
    font-weight: normal;
    color: #333;
}

button {
    width: 100%;
    background: #007bff;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
    transition: background 0.3s;
}
button:hover {
    background: #0056b3;
}

.note {
    color: red;
    font-weight: bold;
    font-size: 13px;
}
</style>
</head>
<body>

<!-- Navigation -->
<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  
  <?php if ($isAdmin): ?>
      <!-- Admin menu -->
      <a href="manage_bookings.php">📅 Urus Tempahan</a>
  <?php else: ?>
      <!-- User menu -->
      <a href="calendar.php">📅 Kalendar</a>
      <a href="booking_form.php">📝 Tempah Event</a>
      <a href="my_bookings.php">📂 Tempahan Saya</a>
  <?php endif; ?>

  <a href="logout.php" class="right">🚪 Logout</a>
</div>

<div class="container">
  <h2>Borang Tempahan Program</h2>
  <form method="post" action="save_booking.php">
    
    <label>Nama Program:</label>
    <input type="text" name="program_name" required>

    <label>Tarikh:</label>
    <input type="date" name="tarikh" value="<?= isset($_GET['date']) ? $_GET['date'] : '' ?>" required>

    <label>Masa Mula:</label>
    <input type="time" name="masa_mula" id="masa_mula" required>
    <small class="note">⚠️ Slot pagi (8:00 AM – 12:00 PM) terhad kepada 3 tempahan sahaja.</small>

    <label>Masa Tamat:</label>
    <input type="time" name="masa_tamat" required>

    <label>Tempat:</label>
    <input type="text" name="tempat" required>

    <label>Penglibatan:</label>
    <div class="checkbox-group">
        <label><input type="checkbox" name="penglibatan[]" value="PPD"> PPD</label>
        <label><input type="checkbox" name="penglibatan[]" value="TPPD"> TPPD</label>
        <label><input type="checkbox" name="penglibatan[]" value="PPPD"> PPPD</label>
        <label><input type="checkbox" name="penglibatan[]" value="Pengetua/PGB"> Pengetua/PGB</label>
        <label><input type="checkbox" name="penglibatan[]" value="Penolong Kanan"> Penolong Kanan</label>
        <label><input type="checkbox" name="penglibatan[]" value="Guru"> Guru</label>
        <label><input type="checkbox" name="penglibatan[]" value="AKP"> AKP</label>
    </div>

    <label>Urusetia:</label>
    <select name="urusetia" required>
      <option value="">-- Pilih Urusetia --</option>
      <option value="Sektor Perancangan">Sektor Perancangan</option>
      <option value="Sektor Pengurusan Sekolah">Sektor Pengurusan Sekolah</option>
      <option value="Sektor Pembelajaran">Sektor Pembelajaran</option>
      <option value="Sektor Pembangunan Murid">Sektor Pembangunan Murid</option>
      <option value="Sektor Psikologi dan Pentaksiran">Sektor Psikologi dan Pentaksiran</option>
      <option value="Sektor Pengurusan">Sektor Pengurusan</option>
      <option value="Sektor Penilaian dan Pentaksiran">Sektor Penilaian dan Pentaksiran</option>
    </select>

    <label>People in Charge:</label>
    <input type="text" name="pic" required>

    <label>Jumlah Peserta:</label>
    <input type="number" name="jumlah_peserta" min="1" required>

    <label>Jamuan:</label>
    <select name="jamuan" required>
      <option value="">-- Pilih --</option>
      <option value="Ada">Ada</option>
      <option value="Tiada">Tiada</option>
    </select>

    <button type="submit">✅ Hantar Tempahan</button>
  </form>
</div>

<!-- Script: amaran bila pilih masa pagi -->
<script>
document.getElementById('masa_mula').addEventListener('change', function() {
    let masa = this.value;
    if (masa >= "08:00" && masa <= "12:00") {
        alert("⚠️ Ingat! Slot pagi (8am - 12pm) hanya terhad kepada 3 tempahan. Jika sudah penuh, tempahan anda akan ditolak secara automatik.");
    }
});
</script>

</body>
</html>
