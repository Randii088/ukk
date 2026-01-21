<?php
?>
<!DOCTYPE html>
<html>

<head>
  <title>login</title>
   <link rel="icon" href="Rand.png">

  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="login.css">
</head>

<body>
  <div class="signup-box">
    <h2>Login Akun</h2>
    <form action="aksi_login.php" method="POST">
      <div class="input-group">
        <label for="username">Username</label>
        <input type="text" id="username" placeholder="Masukkan username" required name="username">
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" placeholder="Masukkan password" required name="password">
      </div>

      <button type="submit" class="btn" onclick="return confirm(' Apakah Anda Sudah Yakin?');">Login</button>
      <br>
      <div class="akun-link">
        <p class="d-flex my-2 justify-content-center" style="font-size: 0.9rem;">Apakah anda belum punya akun?<a href="form.php">Daftar</a></p>
        
      </div>
    </form>

  </div>

</body>

</html>