<?php
session_start();
require 'connect.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['id']; // <<< สำคัญมาก!!

    $reporter_name = mysqli_real_escape_string($con, trim($_POST['reporter_name']));
    $device_name = mysqli_real_escape_string($con, trim($_POST['device_name']));
    $description = mysqli_real_escape_string($con, trim($_POST['description']));
    
    // Validation
    if (empty($reporter_name) || empty($device_name) || empty($description)) {
        header("Location: main.php?error=กรุณากรอกข้อมูลให้ครบทุกช่อง");
        exit();
    }
    
    // บันทึกข้อมูล โดย status เริ่มต้นเป็น Pending
    $sql = "INSERT INTO tickets (user_id, reporter_name, device_name, description, status) 
            VALUES ('$user_id', '$reporter_name', '$device_name', '$description', 'Pending')";
    
    if (mysqli_query($con, $sql)) {
        header("Location: main.php?success=แจ้งซ่อมสำเร็จ");
    } else {
        header("Location: main.php?error=เกิดข้อผิดพลาด: " . mysqli_error($con));
    }
} else {
    // ถ้าไม่ใช่ POST ให้กลับไปหน้า main
    header("Location: main.php");
    exit();
}
?>
