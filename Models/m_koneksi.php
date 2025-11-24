<?php

class m_koneksi
{
    private $host = "localhost";
    private $username = "root";
    private $pass = "";
    private $db = "manajemen_nilai1";

    public $koneksi;
    //membuat konstark yang dimana fungsi ini akan otomatis di jalankan ketika objek dari kelas dibuat
    function __construct()
    {
        //untuk menghungkan file php dengan database yang kita gunakan
        $this->koneksi =
            mysqli_connect(
                $this->host,
                $this->username,
                $this->pass,
                $this->db
            );
        //mengecek properti koneksi berhasil atau tidak
        if ($this->koneksi) {
            // echo "Koneksi ke database " . $this->db . " berhasil";
            //mengembalikan nilai koneksi jika koneksinya berhasil
            return $this->koneksi;
        } else {
            //memunculkan pesan error jika koneksi gagal
            die("Koneksi ke database gagal !" . mysqli_connect_error());
        }
    }
}

$koneksi = new m_koneksi();
