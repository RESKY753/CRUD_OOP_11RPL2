<?php

session_start();

//hancurkan data sesi saat inii
session_unset();
session_destroy();

//variable untuk menyimpan pesan
$pesan_logout = "Anda berhasil keluar dari akun.Anda akan diarahakan ke halaman login";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Logout!',
                text: '<?php echo $pesan_logout; ?>',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                //setelah pop up di tutup 'alihkan penggguna ke halaman index
                window.location.href = "v_login_user.php";

            });
        });
    </script>
</body>

</html>