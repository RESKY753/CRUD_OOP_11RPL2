<?php
include_once 'm_koneksi.php';

class m_user
{

    function tambah_user($username, $password, $role, $id_siswa)
    {
        $koneksi = new m_koneksi();
        $sql = "INSERT INTO users (username, password, role, id_siswa) VALUES ('$username', '$password', '$role', $id_siswa)";
        $result = mysqli_query($koneksi->koneksi, $sql);

        return $result;
    }
    function tampil_nama()
    {

        $koneksi = new m_koneksi();
        $hasil = "";
        $sql = "SELECT * FROM siswa";
        $result = mysqli_query($koneksi->koneksi, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $hasil .= "<option value='" . $row['id_siswa'] . "'>" . $row['nama_siswa'] . "</option>";
        }
        return $hasil;
    }
    function login($username, $password)
    {
        $koneksi = new m_koneksi();
        $query = mysqli_query($koneksi->koneksi, "SELECT * FROM users WHERE username='$username'");
        $result = mysqli_fetch_assoc($query);

        return $result;
    }

}
