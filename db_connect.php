<?php
// กำหนดตัวแปรสำหรับข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost"; // เซิร์ฟเวอร์ฐานข้อมูล (อยู่ในเครื่องเดียวกัน)
$username = "root";      // ชื่อผู้ใช้ (ค่าเริ่มต้นของ XAMPP)
$password = "";          // รหัสผ่าน (ค่าเริ่มต้นของ XAMPP คือไม่มี)
$dbname = "school_repair"; // ชื่อฐานข้อมูลที่เราสร้างไว้

// สร้างการเชื่อมต่อแบบ MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อว่าสำเร็จหรือไม่
if ($conn->connect_error) {
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่าภาษา (Character Set) ให้เป็น UTF-8 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8mb4");

// ไฟล์นี้จะจบลงแค่นี้ ไม่ต้องมีโค้ด HTML หรือการแสดงผลใดๆ
?>