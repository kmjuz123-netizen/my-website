<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบแจ้งซ่อมโรงเรียน - แจ้งซ่อม</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 25px;
            font-size: 16px;
        }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔧 แบบฟอร์มแจ้งซ่อมอุปกรณ์ชำรุด</h2>
        <form action="save_report.php" method="POST">
            
            <label for="reporter_name">ชื่อผู้แจ้ง:</label>
            <input type="text" id="reporter_name" name="reporter_name" required>
            
            <label for="location">สถานที่/ห้อง:</label>
            <input type="text" id="location" name="location" required>
            
            <label for="item_name">ชื่ออุปกรณ์ที่ชำรุด:</label>
            <input type="text" id="item_name" name="item_name" required>
            
            <label for="description">รายละเอียดความเสียหาย:</label>
            <textarea id="description" name="description" rows="5" required></textarea>
            
            <button type="submit">ส่งคำร้องแจ้งซ่อม</button>
        </form>
    </div>
</body>
</html>