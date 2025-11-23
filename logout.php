<?php
session_start();                //session mulai
$_SESSION = array();     // menghabpus variabel
session_destroy();           // buat menghapus session
header("Location: login.php");          //kembali ke halaman login
exit;
?>