<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณเส้นรอบวงวงกลม</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Sarabun:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #fcf8f2; /* สีครีมอุ่นๆ */
            background-image: radial-gradient(#e5c158 0.5px, transparent 0.5px), radial-gradient(#e5c158 0.5px, #fcf8f2 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px; /* ลายจุดพื้นหลังสไตล์ผ้าอินเดีย */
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
            max-width: 450px;
            width: 100%;
            box-sizing: border-box;
        }

        /* ลายตกแต่งศิลปะอินเดียจำลอง */
        .india-card::before {
            content: "❖ ❖ ❖";
            color: #d4af37; /* สีทอง */
            font-size: 18px;
            letter-spacing: 5px;
            display: block;
            margin-bottom: 10px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            color: #b53737;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 25px;
            border-bottom: 2px dashed #d4af37;
            padding-bottom: 15px;
        }

        form {
            text-align: left;
        }

        label {
            display: block;
            font-weight: 500;
            color: #4a3b32;
            margin-bottom: 8px;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #d4af37; /* ขอบสีทอง */
            border-radius: 4px;
            background-color: #fff9e6; /* กล่องอินพุตเหลืองนวล */
            font-size: 16px;
            color: #4a3b32;
            box-sizing: border-box;
            transition: all 0.3s;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #b53737;
            box-shadow: 0 0 5px rgba(181, 55, 55, 0.3);
        }

        .btn-submit {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, #b53737, #e67e22); /* ปุ่มไล่เฉดสีอินเดีย */
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 25px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 10px rgba(230, 126, 34, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(230, 126, 34, 0.5);
        }
    </style>
</head>
<body>
    
    <div class="india-card">
        <h1>งานที่ 2 ภาสกวี BIT.2/4 เลขที่ 09</h1>
        
        <form action="result.php" method="post">
            <label for="radius">ความยาวรัศมีของวงกลม (r):</label>
            <input type="number" step="any" name="radius" id="radius" required placeholder="กรอกตัวเลขรัศมี..."> 
           
            <input type="submit" class="btn-submit" value="คํานวณเส้นรอบวง">
        </form>
    </div>
        
</body>
</html>