<?php
session_start();

// Destroy semua session
session_destroy();

// Redirect ke halaman utama
header("Location: index.php");
exit;
?>