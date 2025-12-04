<?php
session_start();
require '../connect.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['id']) || $_SESSION['position'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    // ป้องกันการลบตัวเอง
    if ($id == $_SESSION['id']) {
        header("Location: main.php?error=ไม่สามารถลบบัญชีของตัวเองได้");
        exit();
    }
    
    $sql = "DELETE FROM users WHERE id = $id";
    
    if (mysqli_query($con, $sql)) {
        header("Location: main.php?success=ลบสมาชิกสำเร็จ");
    } else {
        header("Location: main.php?error=เกิดข้อผิดพลาด: " . mysqli_error($con));
    }
}
?>