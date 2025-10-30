<?php
// Mulai session
session_start();
 
// Hapus semua variabel session
$_SESSION = array();
 
// Hancurkan session
session_destroy();
 
// Arahkan kembali ke halaman utama (index.php)
header("location: index.php");
exit;
?>