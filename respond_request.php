<?php
header('Content-Type: application/json');

// استقبال البيانات
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['request_id']) || !isset($input['response'])) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
    exit;
}

$request_id = $input['request_id'];
$response = $input['response']; // 'accepted' or 'rejected'

// قراءة الطلبات
$file = 'ride_requests.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// البحث عن الطلب وتحديث حالته
$requestFound = false;
for ($i = 0; $i < count($data); $i++) {
    if ($data[$i]['id'] === $request_id) {
        $data[$i]['status'] = $response;
        $data[$i]['response_time'] = time();
        $data[$i]['responded_at'] = date('Y-m-d H:i:s');
        $requestFound = true;
        break;
    }
}

if (!$requestFound) {
    echo json_encode(['success' => false, 'message' => 'الطلب غير موجود']);
    exit;
}

// حفظ البيانات
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

$message = $response === 'accepted' ? 'تم قبول الطلب' : 'تم رفض الطلب';
echo json_encode(['success' => true, 'message' => $message]);
?>
