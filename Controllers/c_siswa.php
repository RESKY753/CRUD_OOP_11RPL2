<?php
include_once '../Models/m_siswa.php';

$siswa = new m_siswa();


try {
    if (isset($_POST['tambah'])) { {
            $nama_siswa = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $alamat = $_POST['alamat'];

            $result = $siswa->tambah_siswa($nama_siswa, $kelas, $alamat);

            if ($result) {
                header("location:../Views/v_tampil_user.php");
            } else {
                echo "Error: " . mysqli_error($koneksi->koneksi);
            }
        }
    }
} catch (Exception $te) {
    echo $te->getMessage();
}
