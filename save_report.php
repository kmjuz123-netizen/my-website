<?php
// ขั้นตอนที่ 1: เรียกไฟล์เชื่อมต่อฐานข้อมูลมาใช้งาน
require_once 'db_connect.php';

// ขั้นตอนที่ 2: ตรวจสอบว่าข้อมูลถูกส่งมาจากฟอร์มด้วย method POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ขั้นตอนที่ 3: รับค่าจากฟอร์มและทำความสะอาดเพื่อป้องกัน SQL Injection
    // การใช้ real_escape_string ช่วยป้องกันการโจมตี
    $reporter_name = $conn->real_escape_string($_POST['reporter_name']);
    $location = $conn->real_escape_string($_POST['location']);
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $description = $conn->real_escape_string($_POST['description']);
    
    // ขั้นตอนที่ 4: สร้างคำสั่ง SQL เพื่อ INSERT ข้อมูล
    // report_date และ status จะถูกกำหนดค่าเริ่มต้นอัตโนมัติโดย MySQL
    $sql = "INSERT INTO reports (reporter_name, location, item_name, description)
            VALUES ('$reporter_name', '$location', '$item_name', '$description')";
    
    // ขั้นตอนที่ 5: ประมวลผลคำสั่ง SQL
    if ($conn->query($sql) === TRUE) {
        // บันทึกสำเร็จ
        echo "<!DOCTYPE html><html lang='th'><head><meta charset='UTF-8'><title>แจ้งซ่อมสำเร็จ</title><style>body {text-align: center; padding-top: 50px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px;}</style></head><body><h1>✅ แจ้งซ่อมสำเร็จ!</h1><p>ระบบได้รับคำร้องของคุณแล้ว และจะดำเนินการต่อไป</p><a href='report_form.php'>คลิกที่นี่เพื่อกลับไปหน้าแจ้งซ่อม</a></body></html>";
    } else {
        // บันทึกไม่สำเร็จ
        echo "<!DOCTYPE html><html lang='th'><head><meta charset='UTF-8'><title>แจ้งซ่อมล้มเหลว</title><style>body {text-align: center; padding-top: 50px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px;}</style></head><body><h1>❌ แจ้งซ่อมล้มเหลว!</h1><p>เกิดข้อผิดพลาด: " . $conn->error . "</p><p>โปรดตรวจสอบการตั้งค่าฐานข้อมูลของคุณ</p><a href='report_form.php'>กลับไปลองใหม่</a></body></html>";
    }
} else {
    // ถ้าไม่มีข้อมูล POST เข้ามา ให้ redirect กลับไปหน้าฟอร์ม
    header('Location: report_form.php');
    exit();
}

// ขั้นตอนที่ 6: ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>