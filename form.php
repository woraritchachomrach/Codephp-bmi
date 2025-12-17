<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณดัชนีมวลกาย (BMI)</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f39c12;
            --bg-color: #f0f2f5;
            --card-bg: #ffffff;
            --text-color: #333;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background-color: var(--card-bg);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 400;
            color: #555;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box; 
            transition: border-color 0.3s ease;
            font-size: 1rem;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        .button-group {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 10px;
            margin-top: 1.5rem;
        }

        input[type="submit"] {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #357abd;
        }

        input[type="reset"] {
            background-color: #e0e0e0;
            color: #666;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
        }

        input[type="reset"]:hover {
            background-color: #d1d1d1;
        }

        .icon-header {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="icon-header">⚖️</div>
    <h2>คำนวณดัชนีมวลกาย (BMI)</h2>

    <form action="result.php" method="post">
        <div class="form-group">
            <label for="fullname">ชื่อ - สกุล</label>
            <input type="text" id="fullname" name="fullname" placeholder="กรอกชื่อของคุณ" required>
        </div>

        <div class="form-group">
            <label for="birthday">วันเกิด</label>
            <input type="date" id="birthday" name="birthday" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="weight">น้ำหนัก (กก.)</label>
                <input type="number" id="weight" step="0.1" name="weight" placeholder="เช่น 65.5" required>
            </div>

            <div class="form-group">
                <label for="height">ส่วนสูง (ซม.)</label>
                <input type="number" id="height" step="0.1" name="height" placeholder="เช่น 170" required>
            </div>
        </div>

        <div class="button-group">
            <input type="submit" value="คำนวณผลลัพธ์">
            <input type="reset" value="ล้างค่า">
        </div>
    </form>
</div>

</body>
</html>