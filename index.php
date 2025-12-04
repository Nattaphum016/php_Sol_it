<?php 
	session_start(); // ตรวจสอบการล็อกอิน 
	if (!isset($_SESSION['id'])) { echo "กรุณาล็อกอินก่อนครับ<br>"; 	
	echo "<a href='login.php'>ไปหน้าล็อกอิน</a>"; 
	exit(); 
	} 
	require 'connect.php'; 
?>