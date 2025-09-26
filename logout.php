<?php
include 'config.php';

// Hapus session admin
unset($_SESSION['admin_logged_in']);
session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit;
?>