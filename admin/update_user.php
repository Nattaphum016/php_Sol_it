<?php
session_start();
require '../connect.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['id']) || $_SESSION['position'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $username = mysqli_real_escape_string($con, trim($_POST['username']));
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $position = mysqli_real_escape_string($con, $_POST['position']);
    $password = $_POST['password'];
    
    // Validation
    if (strlen($username) < 4) {
        header("Location: main.php?error=ชื่อผู้ใช้ต้องมีความยาวอย่างน้อย 4 ตัวอักษร");
        exit();
    }
    
    // ตรวจสอบ username ซ้ำ (ยกเว้นตัวเอง)
    $check_sql = "SELECT id FROM users WHERE username = '$username' AND id != $id";
    $check_result = mysqli_query($con, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        header("Location: main.php?error=ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว");
        exit();
    }
    
    // ถ้ามีการเปลี่ยนรหัสผ่าน
    if (!empty($password)) {
        if (strlen($password) < 6) {
            header("Location: main.php?error=รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร");
            exit();
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET 
                username = '$username',
                name = '$name',
                position = '$position',
                password = '$hashed_password'
                WHERE id = $id";
    } else {
        // ไม่เปลี่ยนรหัสผ่าน
        $sql = "UPDATE users SET 
                username = '$username',
                name = '$name',
                position = '$position'
                WHERE id = $id";
    }
    
    if (mysqli_query($con, $sql)) {
        header("Location: main.php?success=แก้ไขข้อมูลสำเร็จ");
    } else {
        header("Location: main.php?error=เกิดข้อผิดพลาด: " . mysqli_error($con));
    }
}
?>