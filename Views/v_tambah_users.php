<?php
include_once '../Controllers/c_user.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Tambah users</title>
  <link rel="stylesheet" href="../Assets/tambah.css">
</head>

<body class="bg-primary bg-opacity-10">

  <!-- navbar atas warna biru -->
  <nav class="navbar">
    <div class="container">
      <a href="v_tampil_user.php" class="kembali">← Kembali ke Data Nilai</a>
    </div>
  </nav>

  <!-- isi halaman -->
  <div class="container mt-5">
    <div class="card shadow-lg border-0">

      <!-- judul form -->
      <div class="textcontainer">
        <h4 class="text">Tambah users</h4>
      </div>

      <div class="form-container">
        <form method="post" action="../Controllers/c_user.php">
          <label>Username:</label>
          <input type="text" id="nama" name="username" required>

          <label>Password:</label>
          <input type="password" name="password" id="" required>
          <label>Role:</label>
          <select name="role" id="">
            <option value="admin">admin</option>
            <option value="siswa">siswa</option>
          </select>

          <label>Id Siswa</label>
          <select id="id_siswa" name="id_siswa">
            <option value="">-- kalau guru tidak usah di isi--</option>
            <?= $user->tampil_nama(); ?>
          </select>


          <button type="submit" name="tambah">SIMPAN</button>
        </form>
      </div>

</body>

</html>