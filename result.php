<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณเส้นรอบวง</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Sarabun:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #fcf8f2; /* สีครีมอุ่นๆ */
            background-image: radial-gradient(#e5c158 0.5px, transparent 0.5px), radial-gradient(#e5c158 0.5px, #fcf8f2 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px; /* ลายจุดพื้นหลังเบาๆ สไตล์ผ้าอินเดีย */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .india-card {
            background: #ffffff;
            border-top: 8px solid #b53737; /* สีแดงมารูนอินเดีย */
            border-bottom: 8px solid #e67e22; /* สีส้มแซฟฟรอน */
            box-shadow: 0 10px 25px rgba(181, 55, 55, 0.15);
            padding: 40px;
            border-radius: 4px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            position: relative;
        }

        /* ขอบลายศิลปะอินเดียจำลอง */
        .india-card::before {
            content: "❖ ❖ ❖";
            color: #d4af37; /* สีทอง */
            font-size: 18px;
            letter-spacing: 5px;
            display: block;
            margin-bottom: 15px;
        }

        h3 {
            font-family: 'Cinzel', serif; /* ฟอนต์หัวข้อสไตล์คลาสสิก */
            color: #b53737;
            margin-top: 0;
            font-size: 24px;
            letter-spacing: 1px;
            border-bottom: 2px dashed #d4af37;
            padding-bottom: 15px;
        }

        .result-box {
            background-color: #fff9e6; /* กล่องผลลัพธ์สีเหลืองนวล */
            border: 1px solid #f3e1b6;
            padding: 20px;
            border-radius: 5px;
            margin: 25px 0;
            text-align: left;
            font-size: 16px;
            line-height: 1.8;
            color: #4a3b32;
        }

        .result-box strong {
            color: #b53737;
        }

        .btn-back {
            display: inline-block;
            background: linear-gradient(135deg, #b53737, #e67e22);
            color: #ffffff;
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 10px rgba(230, 126, 34, 0.3);
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(230, 126, 34, 0.5);
            color: #fff;
        }
    </style>
</head>
<body>
    
    <div class="india-card">
        <?php
            $radius = $_POST["radius"];
            $circumference = 2 * M_PI * $radius;

            echo "<h3>ผลการคำนวณวงกลม</h3>";
            
            echo "<div class='result-box'>";
            echo " ความยาวรัศมี (r) : <strong>" . htmlspecialchars($radius) . "</strong> หน่วย<br>";
            echo " เส้นรอบวงวงกลม : <strong>" . number_format($circumference, 2) . "</strong> หน่วย";
            echo "</div>";
        ?>

        <a href="index.php" class="btn-back">กลับหน้าแรก</a>
    </div>

</body>
</html>