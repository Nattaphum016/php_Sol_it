<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
$user_position = $_SESSION['position'];

$id = $_GET['id'];

// ถ้าเป็น admin ลบได้หมด
if ($user_position == 'admin') {
    $sql = "DELETE FROM tickets WHERE id = '$id'";
}
// ถ้าเป็น user ลบได้เฉพาะของตัวเอง
else {
    $sql = "DELETE FROM tickets WHERE id = '$id' AND user_id = '$user_id'";
}

mysqli_query($con, $sql);

// ถ้าลบไม่สำเร็จ = ไม่มีสิทธิ์ หรือ ticket ไม่ใช่ของ user
if (mysqli_affected_rows($con) == 0) {
    echo "<script>alert('ไม่สามารถลบได้ — คุณไม่มีสิทธิ์ หรือรายการนี้ไม่ใช่ของคุณ'); window.location='main.php';</script>";
    exit();
}

header("Location: main.php");
exit();
?>
