<?php
include 'db.php';
include 'functions.php';
require_login();

$user_id      = $_SESSION['user_id'];
$program_name = $_POST['program_name'] ?? '';
$tarikh       = $_POST['tarikh'] ?? '';
$masa_mula    = $_POST['masa_mula'] ?? '';
$masa_tamat   = $_POST['masa_tamat'] ?? '';
$tempat       = $_POST['tempat'] ?? '';
$penglibatan  = isset($_POST['penglibatan']) ? implode(", ", $_POST['penglibatan']) : '';
$urusetia     = $_POST['urusetia'] ?? '';
$pic          = $_POST['pic'] ?? '';
$jumlah       = $_POST['jumlah_peserta'] ?? 0;
$jamuan       = $_POST['jamuan'] ?? '';
$status       = 'pending'; // default bila user submit

// Tentukan slot pagi
$time_mula = strtotime($masa_mula);
$slot_pagi_start = strtotime("08:00");
$slot_pagi_end   = strtotime("12:00");

if ($time_mula >= $slot_pagi_start && $time_mula <= $slot_pagi_end) {
    // Kira jumlah tempahan pada tarikh ini dalam slot pagi
    $stmt_check = $conn->prepare("SELECT COUNT(*) as total 
                                  FROM bookings 
                                  WHERE tarikh = ? 
                                  AND masa_mula BETWEEN '08:00:00' AND '12:00:00'");
    $stmt_check->bind_param("s", $tarikh);
    $stmt_check->execute();
    $result = $stmt_check->get_result()->fetch_assoc();
    $total = $result['total'] ?? 0;

    if ($total >= 3) {
        $status = 'rejected'; // Auto reject jika sudah capai limit
    }
}

// Insert data
$stmt = $conn->prepare("INSERT INTO bookings 
    (user_id, program_name, tarikh, masa_mula, masa_tamat, tempat, penglibatan, urusetia, pic, jumlah_peserta, jamuan, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("issssssssiss",
    $user_id, $program_name, $tarikh, $masa_mula, $masa_tamat,
    $tempat, $penglibatan, $urusetia, $pic, $jumlah, $jamuan, $status
);

if ($stmt->execute()) {
    if ($status == 'rejected') {
        echo "<script>alert('❌ Maaf, slot pagi (8am - 12pm) sudah penuh (limit 3). Tempahan anda ditolak.'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('✅ Tempahan berjaya dihantar. Status: $status'); window.location.href='my_bookings.php';</script>";
    }
    exit;
} else {
    die("Query gagal: " . $stmt->error);
}
?>
