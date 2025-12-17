<?php
// ===== Function คำนวณ BMI =====
function calculateBMI($weight, $height_cm) {
    // แปลงส่วนสูงจากซม. เป็นเมตร
    $height_m = $height_cm / 100;
    // สูตร BMI: น้ำหนัก (กก.) / (ส่วนสูง (ม.) * ส่วนสูง (ม.))
    return $weight / ($height_m * $height_m);
}

// ===== Function แปลผล BMI + คำแนะนำ =====
function bmiInterpretation($bmi) {
    if ($bmi < 18.5) {
        $baseColor = "yellow";
        $status = "น้ำหนักต่ำกว่าเกณฑ์";
        $advice = "เพิ่มพลังงานจากอาหารให้ครบ 5 หมู่ และออกกำลังกายสม่ำเสมอ";
    } elseif ($bmi < 24) { // ใช้เกณฑ์คนเอเชีย
        $baseColor = "green";
        $status = "น้ำหนักปกติ";
        $advice = "รักษาพฤติกรรมการกินที่ดี และ ออกกำลังกายสม่ำเสมอ";
    } elseif ($bmi < 25) {
        $baseColor = "orange";
        $status = "น้ำหนักเกิน";
        $advice = "ลดหวาน มัน เค็ม และเพิ่มการออกกำลังกายอย่างน้อย 1-2 ชั่วโมง/ต่อสัปดาห์";
    } elseif ($bmi < 30) {
        $baseColor = "red";
        $status = "อ้วนระดับ 1";
        $advice = "ควบคุมอาหารจริงจัง เพิ่มการเผาผลาญ และออกกำลังกายอย่างสม่ำเสมอ";
    } else {
        $baseColor = "purple";
        $status = "อ้วนระดับ 2";
        $advice = "มีความเสี่ยงโรคเรื้อรัง ควรปรึกษาแพทย์/นักโภชนาการเพื่อวางแผน";
    }
    return [$status, $advice, $baseColor]; // คืนค่า baseColor แทน class เต็ม
}

// ===== รับค่าจาก POST =====
$fullname = trim($_POST['fullname'] ?? '');
$birthday = $_POST['birthday'] ?? '';
$weight   = floatval($_POST['weight'] ?? 0);
$height   = floatval($_POST['height'] ?? 0);

$errorMessage = null;

// ===== ตรวจข้อมูลพื้นฐาน =====
if ($fullname === '' || $birthday === '' || $weight <= 0 || $height <= 0) {
    $errorMessage = "ข้อมูลไม่ครบหรือไม่ถูกต้อง (ชื่อ, วันเกิด, น้ำหนัก, ส่วนสูง ต้องไม่ว่างและมีค่ามากกว่า 0)";
}

// ===== คำนวณอายุ (ปี/เดือน/วัน) =====
if (!$errorMessage) {
    try {
        $birthDate = new DateTime($birthday);
        $today = new DateTime();

        if ($birthDate > $today) {
            $errorMessage = "วันเกิดไม่ถูกต้อง (เป็นวันในอนาคต)";
        } else {
            $diff = $today->diff($birthDate);
            $ageYears  = $diff->y;
            $ageMonths = $diff->m;
            $ageDays   = $diff->d;

            // ===== คำนวณ BMI และแปลผล =====
            $bmi = calculateBMI($weight, $height);
            // รับค่า baseColor กลับมาแทน class สี
            list($bmiStatus, $bmiAdvice, $bmiBaseColor) = bmiInterpretation($bmi);
        }
    } catch (Exception $e) {
        $errorMessage = "รูปแบบวันเกิดไม่ถูกต้อง: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ BMI</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* กำหนดฟอนต์ Inter สำหรับภาษาไทย */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white shadow-2xl rounded-xl p-8 max-w-lg w-full transform transition duration-500 hover:scale-[1.01] border-t-8 border-indigo-600">
        
        <div class="flex items-center space-x-3 mb-6">
            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l2-2m-2 2h5.5l2 2m-7.5 0h7.5M8 7H6m2 0V5m8 14H6m1 0h6m4 0h-4m-1-4h3m-3 0V5"></path>
            </svg>
            <h1 class="text-3xl font-extrabold text-gray-800">
                ผลการประมวลผล BMI
            </h1>
        </div>

        <?php if ($errorMessage): ?>
            <!-- ส่วนแสดงข้อผิดพลาด -->
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md" role="alert">
                <p class="font-bold">เกิดข้อผิดพลาด</p>
                <p><?= htmlspecialchars($errorMessage) ?></p>
            </div>
        <?php else: ?>
            <!-- ส่วนแสดงผลสำเร็จ -->
            <div class="space-y-4 text-gray-600">
                
                <div class="bg-indigo-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-indigo-800 mb-2">ข้อมูลส่วนตัว</h3>
                    <p>
                        <span class="font-medium text-gray-700">ชื่อ - สกุล:</span> <?= htmlspecialchars($fullname) ?><br>
                        <span class="font-medium text-gray-700">วันเกิด:</span> <?= htmlspecialchars($birthday) ?><br>
                        <span class="font-medium text-gray-700">อายุ:</span> <?= $ageYears ?> ปี <?= $ageMonths ?> เดือน <?= $ageDays ?> วัน
                    </p>
                </div>

                <div class="bg-blue-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">ข้อมูลสุขภาพ</h3>
                    <p>
                        <span class="font-medium text-gray-700">น้ำหนัก:</span> <?= $weight ?> กก.<br>
                        <span class="font-medium text-gray-700">ส่วนสูง:</span> <?= $height ?> ซม.
                    </p>
                </div>
                
                <!-- ส่วนผลลัพธ์ BMI หลัก -->
                <div class="mt-6 p-6 bg-gray-100 rounded-xl shadow-inner">
                    <div class="flex items-end justify-between mb-4">
                        <span class="text-xl font-medium text-gray-700">ค่า BMI ของคุณ:</span>
                        <span class="text-5xl font-extrabold text-<?= $bmiBaseColor ?>-700 leading-none">
                            <?= number_format($bmi, 2) ?>
                        </span>
                    </div>

                    <div class="border-t pt-4">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">
                            แปลผลค่า BMI:
                            <span class="inline-block px-3 py-1 text-sm rounded-full font-semibold text-<?= $bmiBaseColor ?>-700 bg-<?= $bmiBaseColor ?>-200">
                                <?= htmlspecialchars($bmiStatus) ?>
                            </span>
                        </h4>
                        <p class="text-base italic text-gray-700 mt-2 p-3 bg-white rounded-lg border-l-4 border-indigo-400">
                            <span class="font-bold">คำแนะนำ:</span> <?= htmlspecialchars($bmiAdvice) ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ปุ่มกลับไปหน้าคำนวณ -->
        <a href="form.php" class="mt-8 w-full block text-center py-3 px-6 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50 transition duration-150 ease-in-out">
            <span class="flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>กลับไปหน้าคำนวณ</span>
            </span>
        </a>

    </div>

</body>
</html>