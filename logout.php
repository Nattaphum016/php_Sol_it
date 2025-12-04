<?php
session_start();

// ล้าง SESSION ทั้งหมด
$_SESSION = array();

// ลบ Session Cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// ทำลาย Session
session_destroy();

// Redirect ไปหน้า login
header("Location: login.php");
exit();
?>