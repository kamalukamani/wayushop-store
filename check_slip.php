<?php
header('Content-Type: application/json');
// อนุญาตให้เข้าถึงจาก localhost (แก้ไขปัญหา CORS หากจำเป็น)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

if (!isset($_FILES['slip'])) {
    echo json_encode(['status' => 'error', 'message' => 'ไม่พบไฟล์สลิป']);
    exit;
}

// API Key ของคุณจากระบบ EasySlip
$api_key = "7a89b31d-d3ad-430a-bbb6-4cdaadcc8bce"; 
$file_path = $_FILES['slip']['tmp_name'];
$file_name = $_FILES['slip']['name'];
$file_type = $_FILES['slip']['type'];

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://developer.easyslip.com/api/v1/verify',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
        // สร้าง CURLFile พร้อมระบุประเภทไฟล์ให้ชัดเจน
        'file' => new CURLFile($file_path, $file_type, $file_name)
    ),
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $api_key,
        'Accept: application/json'
    ),
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    // กรณีที่ cURL เชื่อมต่อไปยังเซิร์ฟเวอร์ไม่ได้เลย
    echo json_encode(['status' => 'error', 'message' => 'cURL Error: ' . $err]);
} else {
    // ส่งผลลัพธ์ที่ได้จาก EasySlip กลับไป
    echo $response;
}
?>