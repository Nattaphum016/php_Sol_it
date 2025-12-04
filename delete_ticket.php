<?php
session_start();
require 'connect.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    // ตรวจสอบว่า ticket มีอยู่จริง
    $check_sql = "SELECT id FROM tickets WHERE id = $id";
    $check_result = mysqli_query($con, $check_sql);
    
    if (mysqli_num_rows($check_result) == 0) {
        header("Location: main.php?error=ไม่พบรายการที่ต้องการลบ");
        exit();
    }
    
    // ลบข้อมูล
    $sql = "DELETE FROM tickets WHERE id = $id";
    
    if (mysqli_query($con, $sql)) {
        header("Location: main.php?success=ลบรายการสำเร็จ");
    } else {
        header("Location: main.php?error=เกิดข้อผิดพลาด: " . mysqli_error($con));
    }
} else {
    // ถ้าไม่มี id ให้กลับไปหน้า main
    header("Location: main.php");
    exit();
}
?>