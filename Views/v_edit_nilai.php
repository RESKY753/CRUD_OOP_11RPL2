<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8"> <!-- supaya huruf normal -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- biar responsif di HP -->
  <title>Edit Nilai</title> <!-- judul halaman -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- link bootstrap -->
</head>

<body class="bg-primary bg-opacity-10"> <!-- latar biru muda -->

  <!-- navbar biru -->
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
        <h4 class="mb-0">Edit Data Nilai</h4>
      </div>

      <!-- form edit -->
      <div class="card-body">
        <form method="POST" action="../Controllers/c_nilai.php?aksi=update"> <!-- nanti dikirim ke file proses edit -->

          <!-- hidden id nilai biar tahu nilai mana yang diedit -->
          <input type="hidden" name="id_nilai" value="<?= $nilais->id_nilai ?>">

          <!-- pilih siswa -->
          <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <select name="id_siswa" class="form-select" required>
              <?php foreach ($siswas as $data): ?>
                <option value="<?= $data->id_siswa ?>"
                  <?= $data->id_siswa == $nilais->id_siswa ? 'selected' : '' ?>>
                  <?= $data->nama_siswa ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- pilih kelas -->
          <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="id_kelas" class="form-select" required>
              <option value="">-- Pilih Kelas --</option>
              <option value="1" selected>XI RPL 2</option>
              <option value="2">X RPL 1</option>
              <option value="3">X RPL 2</option>
              <option value="4">XI RPL 1</option>
              <option value="5">XII RPL 1</option>
              <option value="6">XII RPL 2</option>
            </select>
          </div>

          <!-- pilih mapel -->
          <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <select name="id_mapel" class="form-select" required>
              <?php foreach ($mapels as $data): ?>
                <option value="<?= $data->id_mapel ?>"
                  <?= $data->id_mapel == $nilais->id_mapel ? 'selected' : '' ?>>
                  <?= $data->mapel ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- isi nilai -->
          <div class="mb-3">
            <label class="form-label">Nilai</label>
            <input type="number" name="nilai" class="form-control" value="<?= $nilais->nilai?>" required>
          </div>

          <!-- tombol simpan -->
          <div class="d-grid">
            <button type="submit" class="btn btn-primary" name="update">Update Nilai</button>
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