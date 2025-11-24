<?php
include_once 'm_koneksi.php';

class m_siswa
{

    function tambah_siswa($nama_siswa, $kelas, $alamat)
    {
        $koneksi = new m_koneksi;

        $sql = "INSERT INTO siswa (nama_siswa, kelas, alamat) VALUES ('$nama_siswa', '$kelas' , '$alamat') ";
        $result = mysqli_query($koneksi->koneksi, $sql);

        return $result;
    }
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
}
