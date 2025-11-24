<?php
session_start();

include_once '../Models/m_user.php';

$username = $_POST['username'];
$password = $_POST['password'];

$user = new m_user();

try {
    if (isset($_POST['login'])) {
        $result = $user->login($username, $password);
        if ($result) {
            if ($password == $result['password']) {
                $_SESSION['username'] = $result['username'];
                $_SESSION['role'] = $result['role'];

                if ($result['role'] === 'admin') {
                    $_SESSION['result'] = $result;
                    header("location:/CRUD_OOP_11RPL2/Views/v_tampil_user.php");
                    exit;
                } elseif ($result['role'] === 'siswa') {
                    $_SESSION['result'] = $result;
                    header("location:/CRUD_OOP_11RPL2/Views/v_tampil_nilai.php");
                    exit;
                } else {
                    echo "<script>alert('akun tidak terdaftar');window.location='../index.php';</script>";
                }
            } else {
                echo "<script>alert('username atau password salah');window.location='../index.php';</script>";
            }
        } else {
            echo "<script>alert('username atau password salah');window.location='../index.php';</script>";
        }
    }
} catch (Exception $te) {
    echo $te->getMessage();
}
