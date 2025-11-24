<?php
include_once '../Controllers/c_nilai.php';

?>
<!DOCTYPE html>
<html lang="id"> <!-- Bahasa halaman -->

<head>
    <meta charset="UTF-8"> <!-- Set karakter agar bisa menampilkan huruf dengan benar -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Agar tampil responsif di HP -->
    <title>Data Nilai Siswa</title> <!-- Judul halaman -->
    <!-- Import Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- Latar belakang abu -->

<body class="bg-light">

    <!-- Bagian Navbar di atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <!-- Nama aplikasi -->
            <a class="navbar-brand fw-bold" href="#">Sistem Penilaian</a>
            <div class="d-flex">
                <a href="/CRUD_OOP_11RPL2/Views/v_logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Kontainer utama -->
    <div class="container mt-5">
        <!-- Card sebagai wadah tabel -->
        <div class="card shadow-lg border-0">

            <!-- Header Card -->
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0">Data Nilai Siswa</h3>
            </div>

            <!-- Isi Card -->
            <div class="card-body">

                <!-- Bagian atas tabel: form pencarian + tombol tambah -->
                <div class="d-flex justify-content-between mb-3">

                    <!-- Form pencarian -->
                    <form class="d-flex" method="GET" action="">
                        <input type="text" name="cari" class="form-control me-2" placeholder="Cari siswa...">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                    </form>
                </div>

                <!-- Tabel Data Nilai -->
                <table class="table table-bordered table-striped align-middle text-center">

                    <!-- Bagian kepala tabel -->
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>

                    <!-- Isi data tabel -->
                    <tbody>
                        <?php
                        $no = 1; // Inisialisasi nomor urut
                        foreach ($nilais as $data):

                        ?>
                            <tr>
                                <td><?= $no++ ?></td> <!-- Nomor urut -->
                                <td><?= $data->nama_siswa ?></td> <!-- Nama siswa -->
                                <td><?= $data->kelas ?></td> <!-- Nama kelas -->
                                <td><?= $data->mapel ?></td> <!-- Nama mapel -->
                                <td><?= $data->nilai ?></td> <!-- Nilai -->
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="6" class="text-muted">Belum ada data nilai.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Card -->
            <div class="card-footer text-center text-muted">
                <small>© 2025 Sistem Penilaian Siswa</small>
            </div>
        </div>
    </div>

</body>

</html>