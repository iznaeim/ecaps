<?php
include 'db.php';
include 'functions.php'; // dalam file ini kita sudah ada session_start() atau akan start jika belum

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, password, role, name FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['name'] = $row['name'];
            // redirect ikut role
            if ($row['role'] === 'admin') {
    header('Location: admin/admin_dashboard.php');
} else {
    header('Location: user_dashboard.php');
}

            exit;
        } else {
            $err = 'Kata laluan salah.';
        }
    } else {
        $err = 'Emel tidak dijumpai.';
    }
}
?>
<!doctype html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <title>Log Masuk</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #4e73df, #224abe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            width: 350px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.15);
            animation: fadeIn 0.6s ease-in-out;
        }
        .login-card h2 {
            text-align: center;
            color: #224abe;
            margin-bottom: 20px;
        }
        .login-card input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        .login-card button {
            width: 100%;
            padding: 12px;
            background: #4e73df;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-card button:hover {
            background: #224abe;
        }
        .login-card p {
            text-align: center;
            margin-top: 10px;
        }
        .err {
            background: #ffdddd;
            padding: 8px;
            color: #d8000c;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .ok {
            background: #ddffdd;
            padding: 8px;
            color: #4f8a10;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px);}
            to { opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Log Masuk</h2>
        <?php if ($err) echo '<p class="err">'.htmlspecialchars($err).'</p>'; ?>
        <?php if (isset($_GET['registered'])) echo '<p class="ok">Pendaftaran berjaya. Sila log masuk.</p>'; ?>
        <form method="post">
            <input name="email" placeholder="Emel" type="email" required>
            <input name="password" placeholder="Kata Laluan" type="password" required>
            <button type="submit">Log Masuk</button>
        </form>
        <p>Belum daftar? <a href="register.php">Daftar</a></p>
    </div>
</body>
</html>
