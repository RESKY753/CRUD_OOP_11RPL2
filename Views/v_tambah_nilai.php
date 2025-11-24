<?php
include_once '../Controllers/c_user.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"> <!-- biar teks kebaca normal -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- biar tampilan rapih di HP -->
  <title>Tambah Nilai</title> <!-- judul halaman -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- styling dari bootstrap -->
</head>

<!-- ubah warna latar jadi biru muda -->
<body class="bg-primary bg-opacity-10">

  <!-- navbar atas warna biru -->
  <nav class="navbar navbar-dark bg-primary">
    <div class="container">
      <a href="v_tampil_user.php" class="navbar-brand fw-bold">← Kembali ke Data Nilai</a>
    </div>
  </nav>

  <!-- isi halaman -->
  <div class="container mt-5">
    <div class="card shadow-lg border-0">
      
      <!-- judul form -->
      <div class="card-header bg-primary text-white text-center">
        <h4 class="mb-0">Tambah Data Nilai</h4>
      </div>

      <!-- form tambah -->
      <div class="card-body">
        <form method="POST" action="../Controllers/c_nilai.php?aksi=tambah"> <!-- kirim data ke file proses -->

          <!-- pilih siswa -->
          <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <select name="id_siswa" class="form-select" required>
              <?= $nilai->tampil_nama();?>
            </select>
          </div>

          <!-- pilih kelas -->
          <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="id_kelas" class="form-select" required>
              <option value="">-- Pilih Kelas --</option>
              <option value="1">X RPL 1</option>
              <option value="2">X RPL 2</option>
              <option value="3">XI RPL 1</option>
              <option value="4">XI RPL 2</option>
              <option value="5">XII RPL 1</option>
              <option value="6">XII RPL 2</option>
            </select>
          </div>

          <!-- pilih mapel -->
          <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <select name="id_mapel" class="form-select" required>
              <?= $nilai->tampil_mapel();?>
            </select>
          </div>

          <!-- isi nilai -->
          <div class="mb-3">
            <label class="form-label">Nilai</label>
            <input type="number" name="nilai" max="100" min="0" class="form-control" placeholder="Masukkan nilai siswa (0-100)" required>
          </div>

          <!-- tombol simpan -->
          <div class="d-grid">
            <button type="submit" class="btn btn-primary" name="tambah">Simpan Nilai</button>
          </div>

        </form>
      </div>

      <!-- footer bawah -->
      <div class="card-footer text-center text-muted">
        <small>© 2025 Sistem Penilaian Siswa</small>
      </div>
    </div>
  </div>

</body>
</html>
