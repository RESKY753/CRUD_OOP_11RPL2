<?php
include_once '../Models/m_nilai.php';
include_once '../Models/m_user.php';
$nilai = new m_nilai();
$nilais = $nilai->tampil_nama();
$mapels = $nilai->tampil_mapel();

$user = new m_user();
$users = $user->tampil_nama();
try {
    if (isset($_POST['tambah'])) { {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role = $_POST['role'];
            $id_siswa = $_POST['id_siswa'];
            if ($id_siswa == "" || $id_siswa === null) {
                $id_siswa = 'NULL';
            }

            $result = $user->tambah_user($username, $password, $role, $id_siswa);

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
