<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Tambah Siswa</title>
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
        <h4 class="text">Tambah siswa</h4>
      </div>

      <div class="form-container">
        <form method="post" action="../Controllers/c_siswa.php">

          <label>Nama Siswa:</label>
          <input type="text" id="nama" name="nama" required>

          <label>Kelas:</label>
          <select id="kelas" name="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="X PPLG 2">X PPLG 2</option>
          </select>

          <label>Alamat:</label>
          <textarea id="alamat" rows="3" required name="alamat"></textarea>


          <button type="submit" name="tambah">SIMPAN</button>
        </form>
      </div>

</body>

</html>