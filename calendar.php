<?php
include 'db.php';
include 'functions.php';
require_login(); // pastikan hanya user login boleh akses
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Kalendar Tempahan</title>
  <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css' rel='stylesheet' />
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
  <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f4f6f9;
    }
    .navbar {
        background-color: #333;
        overflow: hidden;
    }
    .navbar a {
        float: left;
        display: block;
        color: white;
        padding: 14px 20px;
        text-decoration: none;
    }
    .navbar a:hover {
        background-color: #575757;
    }
    .navbar a.right {
        float: right;
    }
    .container {
        padding: 30px;
        max-width: 1000px;
        margin: 30px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    #calendar {
        max-width: 900px;
        margin: 0 auto;
    }
  </style>
</head>
<body>

<div class="navbar">
  <a href="user_dashboard.php">🏠 Dashboard</a>
  <a href="calendar.php">📅 Kalendar</a>
  <a href="booking_form.php">📝 Tempahan</a>
  <a href="my_bookings.php">📂 Tempahan Saya</a>
  <a href="logout.php" class="right">🚪 Logout</a>
</div>

<div class="container">
  <h2 style="text-align:center;">📅 Kalendar</h2>
  <div id='calendar'></div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      selectable: true,
      dateClick: function(info) {
        // bila klik tarikh → redirect ke borang tempahan
        window.location.href = "booking_form.php?date=" + info.dateStr;
      },
      events: [
        <?php
        // ambil data tempahan dari DB untuk paparkan dalam calendar
        $res = $conn->query("SELECT program_name, masa_mula, masa_tamat FROM bookings");
        while($row = $res->fetch_assoc()){
            echo "{
              title: '".addslashes($row['program_name'])."',
              start: '".$row['masa_mula']."',
              end: '".$row['masa_tamat']."'
            },";
        }
        ?>
      ]
    });

    calendar.render();
  });
</script>

</body>
</html>
