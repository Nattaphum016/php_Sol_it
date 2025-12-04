<?php
session_start();
require '../connect.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['id']) || $_SESSION['position'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($con, trim($_POST['username']));
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $password = $_POST['password'];
    $position = mysqli_real_escape_string($con, $_POST['position']);
    
    // Validation
    if (strlen($username) < 4) {
        header("Location: main.php?error=ชื่อผู้ใช้ต้องมีความยาวอย่างน้อย 4 ตัวอักษร");
        exit();
    }
    
    if (strlen($password) < 6) {
        header("Location: main.php?error=รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร");
        exit();
    }
    
    // ตรวจสอบ username ซ้ำ
    $check_sql = "SELECT id FROM users WHERE username = '$username'";
    $check_result = mysqli_query($con, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        header("Location: main.php?error=ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว");
        exit();
    }
    
    // เข้ารหัสรหัสผ่าน
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // บันทึกข้อมูล
    $sql = "INSERT INTO users (username, password, name, position) 
            VALUES ('$username', '$hashed_password', '$name', '$position')";
    
    if (mysqli_query($con, $sql)) {
        header("Location: main.php?success=เพิ่มสมาชิกสำเร็จ");
    } else {
        header("Location: main.php?error=เกิดข้อผิดพลาด: " . mysqli_error($con));
    }
}
?>