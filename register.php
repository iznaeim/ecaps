<?php
include 'db.php';
include 'functions.php';
redirect_if_logged_in();


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = 'user';

    // if logged-in admin is creating account, allow choosing role
    if (is_admin() && isset($_POST['role'])) {
        $role = ($_POST['role'] === 'admin') ? 'admin' : 'user';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Emel tidak sah.';
    if (strlen($password) < 6) $errors[] = 'Kata laluan mestilah 6 aksara atau lebih.';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssss', $name, $email, $hash, $role);
        if ($stmt->execute()) {
            header('Location: login.php?registered=1'); exit;
        } else {
            if ($conn->errno === 1062) $errors[] = 'Emel sudah digunakan.';
            else $errors[] = 'Ralat: ' . $conn->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      background: rgba(255, 255, 255, 0.15);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.2);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      color: #fff;
      width: 350px;
      text-align: center;
      animation: fadeIn 0.5s ease-in-out;
    }
    h2 {
      margin-bottom: 20px;
      font-weight: 600;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: none;
      border-radius: 8px;
      outline: none;
      background: rgba(255,255,255,0.9);
      font-size: 14px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #ff6f61;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: #ff3b2e;
    }
    .err {
      background: rgba(255,0,0,0.1);
      color: #ffbbbb;
      padding: 5px;
      margin-bottom: 5px;
      border-radius: 5px;
      font-size: 13px;
    }
    a {
      color: #ffdf91;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<div class="card">
  <h2>Daftar Akaun</h2>
  <?php if (!empty($errors)) { foreach ($errors as $e) echo '<p class="err">'.htmlspecialchars($e).'</p>'; } ?>
  <form method="post">
    <input name="name" placeholder="Nama" required>
    <input name="email" placeholder="Emel" type="email" required>
    <input name="password" placeholder="Kata Laluan" type="password" required>
    <?php if (is_admin()) { ?>
      <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    <?php } ?>
    <button type="submit">Daftar</button>
  </form>
  <p>Sudah ada akaun? <a href="login.php">Log masuk</a></p>
</div>
</body>
</html>
