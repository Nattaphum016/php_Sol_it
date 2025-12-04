<?php
session_start();
require 'connect.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบว่าเป็น admin เท่านั้น
if ($_SESSION['position'] != 'admin') {
    header("Location: main.php?error=คุณไม่มีสิทธิ์แก้ไขรายการ");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $reporter_name = mysqli_real_escape_string($con, trim($_POST['reporter_name']));
    $device_name = mysqli_real_escape_string($con, trim($_POST['device_name']));
    $description = mysqli_real_escape_string($con, trim($_POST['description']));
    $status = mysqli_real_escape_string($con, $_POST['status']);
    
    // Validation
    if (empty($reporter_name) || empty($device_name) || empty($description)) {
        header("Location: main.php?error=กรุณากรอกข้อมูลให้ครบทุกช่อง");
        exit();
    }
    
    // ตรวจสอบว่า status ถูกต้อง
    $allowed_status = ['Pending', 'In Progress', 'Resolved'];
    if (!in_array($status, $allowed_status)) {
        header("Location: main.php?error=สถานะไม่ถูกต้อง");
        exit();
    }
    
    // อัพเดตข้อมูล
    $sql = "UPDATE tickets SET 
            reporter_name = '$reporter_name',
            device_name = '$device_name',
            description = '$description',
            status = '$status'
            WHERE id = $id";
    
    if (mysqli_query($con, $sql)) {
        header("Location: main.php?success=แก้ไขข้อมูลสำเร็จ");
    } else {
        header("Location: main.php?error=เกิดข้อผิดพลาด: " . mysqli_error($con));
    }
} else {
    // ถ้าไม่ใช่ POST ให้กลับไปหน้า main
    header("Location: main.php");
    exit();
}
?>