<?php
include_once 'm_koneksi.php';

class m_nilai
{

    function tampil_data()
    {

        $koneksi = new m_koneksi();
        $sql = "SELECT 
                nilai.id_nilai,
                siswa.nama_siswa,     -- ambil nama siswa dari tabel siswa
                siswa.kelas,          -- ambil nama kelas dari tabel siswa
                mapel.mapel,          -- ambil nama mapel dari tabel mapel
                nilai.nilai           -- ambil nilai dari tabel nilai
                FROM nilai
                JOIN siswa ON nilai.id_siswa = siswa.id_siswa  -- hubungkan nilai ke siswa
                JOIN mapel ON nilai.id_mapel = mapel.id_mapel  -- hubungkan nilai ke mapel
        ";
        $query = mysqli_query($koneksi->koneksi, $sql);

        if ($query->num_rows > 0) {
            while ($data = mysqli_fetch_object($query)) {
                $result[] = $data;
            }
            return $result;
        }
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

    function tampil_mapel()
    {

        $koneksi = new m_koneksi();
        $hasil = "";
        $sql = "SELECT * FROM mapel";
        $result = mysqli_query($koneksi->koneksi, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $hasil .= "<option value='" . $row['id_mapel'] . "'>" . $row['mapel'] . "</option>";
        }
        return $hasil;
    }

    function tampil_data_by_id($id)
    {
        $koneksi = new m_koneksi();
        $sql = "SELECT * FROM nilai WHERE id_nilai = $id";
        $query = mysqli_query($koneksi->koneksi, $sql);

        //ubah data menjadi data single data 
        return mysqli_fetch_object($query);
    }
    function tambah_nilai($id_siswa, $id_mapel, $nilai)
    {

        $koneksi = new m_koneksi();
        $sql = "INSERT INTO nilai (id_siswa, id_mapel, nilai) VALUES ('$id_siswa', '$id_mapel', '$nilai')";
        $result = mysqli_query($koneksi->koneksi, $sql);

        return $result;
    }
    function ubah_data($id_nilai, $id_siswa, $id_mapel, $nilai)
    {
        $koneksi = new m_koneksi();

        $sql = "UPDATE nilai SET id_siswa ='$id_siswa' , id_mapel = '$id_mapel', nilai = '$nilai' WHERE id_nilai = '$id_nilai' ";
        $result = mysqli_query($koneksi->koneksi, $sql);
        return $result;
    }
    function hapus_data($id_nilai)
    {
        $koneksi = new m_koneksi();
        $sql = "DELETE FROM nilai WHERE id_nilai = '$id_nilai'";

        return mysqli_query($koneksi->koneksi, $sql);
    }

    function tampil_data_siswa()
    {
        //membuat objek dari kelas m_koneksi
        $koneksi = new m_koneksi();

        //query untuk menmpilkan semua data dari tabel user
        $sql = "SELECT * FROM siswa";

        // perintah untuk menjalankan sql tampil data 
        $query = mysqli_query($koneksi->koneksi, $sql);

        // mengecek apakah data yang ada ditabel user ada isinya atau tidak 
        if ($query->num_rows > 0) {

            // merubah data menjadi data berbentuk objek dan dimasukan kedalam variabel array
            while ($data = mysqli_fetch_object($query)) {
                // menyimpan data objek kedalam variabel array 
                $result[] = $data;
            }

            //kemablikan nilai array yang didalamnya terdapat data objek
            return $result;
        } else {
            echo "tidak ada data";
        }
    }
    function tampil_data_mapel()
    {
        //membuat objek dari kelas m_koneksi
        $koneksi = new m_koneksi();

        //query untuk menmpilkan semua data dari tabel user
        $sql = "SELECT * FROM mapel";

        // perintah untuk menjalankan sql tampil data 
        $query = mysqli_query($koneksi->koneksi, $sql);

        // mengecek apakah data yang ada ditabel user ada isinya atau tidak 
        if ($query->num_rows > 0) {

            // merubah data menjadi data berbentuk objek dan dimasukan kedalam variabel array
            while ($data = mysqli_fetch_object($query)) {
                // menyimpan data objek kedalam variabel array 
                $result[] = $data;
            }

            //kemablikan nilai array yang didalamnya terdapat data objek
            return $result;
        } else {
            echo "tidak ada data";
        }
    }
}
