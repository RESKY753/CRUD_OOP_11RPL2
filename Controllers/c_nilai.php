<?php
session_start();
include_once '../Models/m_nilai.php';

$nilai = new m_nilai();
$nilais = $nilai->tampil_data();
try {
    if (!empty($_GET['aksi'])) {
        if (!($_GET['aksi'] == "hapus")) {

            if ($_GET['aksi'] == 'edit') {

                $id = $_GET['id'];

                $nilais = $nilai->tampil_data_by_id($id);
                $siswas = $nilai->tampil_data_siswa();
                $mapels = $nilai->tampil_data_mapel();
                include_once '../Views/v_edit_nilai.php';
            } else {
                $id=$_POST['id_nilai'];
                $id_siswa = $_POST['id_siswa'];
                $id_mapel = $_POST['id_mapel'];
                $nilai_angka = $_POST['nilai'];

                if ($_GET['aksi'] == "tambah") {
                    
                    $result = $nilai->tambah_nilai($id_siswa, $id_mapel, $nilai_angka);

                    if ($result) {
                        header("location:../Views/v_tampil_user.php");
                    } else {
                        echo "Error: " . mysqli_error($koneksi->koneksi);
                    }
                } else if ($_GET['aksi'] == "update") {

                    $result = $nilai->ubah_data($id, $id_siswa, $id_mapel, $nilai_angka);

        

                    if ($result) {
                        header("location:../Views/v_tampil_user.php");
                    } else {
                        echo "Error: " . mysqli_error($koneksi->koneksi);
                    }
                }
            }
        } else {
            $result = $nilai->hapus_data($_GET['id']);

            if ($result) {
                echo "<script>alert('Data Berhasil Dihapus');window.location='../Views/v_tampil_user.php' </script>";
            } else {
                echo "<script>alert('Data gagal di hapus');window.location='../Views/v_tampil_user.php' </script>";
            }
        }
    }
} catch (Exception $te) {
    echo $te->getMessage();
}
