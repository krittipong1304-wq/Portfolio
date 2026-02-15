<?php
// Disable output buffering and errors to ensure clean JSON
error_reporting(0);
ini_set('display_errors', 0);
while (ob_get_level()) ob_end_clean();

header('Content-Type: application/json; charset=utf-8');

try {
    // Get JSON input
    $input = file_get_contents('php://input');
    
    $data = json_decode($input, true);
    if (!$data) $data = $_POST;

    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $message = $data['message'] ?? '';
    $subject = $data['subject'] ?? '';

    if (empty($name) || empty($email) || empty($message)) {
        throw new Exception('กรุณากรอกข้อมูลให้ครบถ้วน');
    }

    $file = __DIR__ . '/messages.csv';
    $isNew = !file_exists($file);

    // Try to open file
    $fp = @fopen($file, 'a');
    if (!$fp) {
        throw new Exception("ไม่สามารถบันทึกไฟล์ได้ (ไฟล์อาจจะถูกเปิดค้างไว้)");
    }

    if ($isNew) {
        fwrite($fp, "\xEF\xBB\xBF"); // BOM
        fputcsv($fp, ['Date', 'Name', 'Email', 'Subject', 'Message']);
    }

    $date = date('Y-m-d H:i:s');
    // Ensure properly escaped CSV
    if (fputcsv($fp, [$date, $name, $email, $subject, $message]) === false) {
        fclose($fp);
        throw new Exception("เกิดข้อผิดพลาดในการเขียนข้อมูลลงไฟล์");
    }
    
    fclose($fp);

    echo json_encode(['success' => true, 'message' => 'บันทึกข้อมูลเรียบร้อยแล้ว']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
exit;
