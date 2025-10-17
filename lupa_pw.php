<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lupa Sandi</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      background: #fff;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      width: 320px;
      text-align: center;
    }
    h2 {
      color: #007b5e;
      margin-bottom: 15px;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background: #007b5e;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 10px 15px;
      cursor: pointer;
    }
    button:hover {
      background: #00684f;
    }
    a {
      display: block;
      margin-top: 12px;
      color: #007b5e;
      font-size: 13px;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Lupa Sandi</h2>
    <form action="reset_pw.php" method="POST">
      <input type="email" name="email" placeholder="Masukkan email anda" required>
      <button type="submit">Kirim Permintaan Reset</button>
    </form>
    <a href="login_adm.html">Kembali ke Login</a>
  </div>
</body>
</html>