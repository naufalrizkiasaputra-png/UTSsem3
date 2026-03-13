<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | PlayAndGo Admin</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1a1a1a, #3a0000);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid #c20000;
      border-radius: 15px;
      padding: 40px;
      width: 350px;
      box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
      text-align: center;
      color: white;
    }

    .login-container h2 {
      margin-bottom: 25px;
      font-weight: 600;
      color: #ff3b3b;
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.1);
      color: white;
      font-size: 14px;
    }

    .login-container input::placeholder {
      color: #bbb;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      border: none;
      background: #c20000;
      color: white;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 600;
      margin-top: 10px;
    }

    .login-container button:hover {
      background: #ff3333;
      transition: 0.3s;
    }

    .error {
      color: #ff6666;
      background: rgba(255,0,0,0.1);
      border: 1px solid #ff3333;
      padding: 8px;
      border-radius: 8px;
      margin-bottom: 10px;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>PlayAndGo Admin</h2>
    <?php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "gagal") {
            echo "<div class='error'>Username atau password salah!</div>";
        } elseif ($_GET['pesan'] == "logout") {
            echo "<div class='error' style='color:#00ff99;'>Berhasil logout!</div>";
        } elseif ($_GET['pesan'] == "belum_login") {
            echo "<div class='error'>Silakan login terlebih dahulu!</div>";
        }
    }
    ?>
    <form action="proses/cek_login.php" method="post">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>