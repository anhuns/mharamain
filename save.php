<?php
// save.php - บันทึกและอ่านการตั้งค่าหน้าจอตารางละหมาดลงไฟล์ config.json บนเซิร์ฟเวอร์ InfinityFree
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$configFile = __DIR__ . '/config.json';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// กรณี GET: ส่งข้อมูล config.json กลับไปให้หน้าเว็บ
if ($method === 'GET') {
    if (file_exists($configFile)) {
        $content = file_get_contents($configFile);
        if ($content !== false && trim($content) !== '') {
            echo $content;
            exit;
        }
    }
    echo json_encode(['status' => 'empty'], JSON_UNESCAPED_UNICODE);
    exit;
}

// กรณี POST: รับข้อมูล JSON จากหน้าเว็บแล้วบันทึกลงไฟล์ config.json
if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลที่ส่งมา'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $decoded = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'รูปแบบข้อมูล JSON ไม่ถูกต้อง'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $encoded = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (file_put_contents($configFile, $encoded, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถเขียนไฟล์ config.json ได้ กรุณาตรวจสอบสิทธิ์โฟลเดอร์'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode(['status' => 'ok', 'message' => 'บันทึกการตั้งค่าลงเซิร์ฟเวอร์เรียบร้อย'], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method not allowed'], JSON_UNESCAPED_UNICODE);