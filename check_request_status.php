<?php
header('Content-Type: application/json');

$client_id = $_GET['client_id'] ?? '';

if (empty($client_id)) {
    echo json_encode(['success' => false, 'message' => 'معرف العميل مطلوب']);
    exit;
}

// قراءة الطلبات
$file = 'ride_requests.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// البحث عن آخر طلب للعميل
$clientRequest = null;
foreach (array_reverse($data) as $request) {
    if ($request['client_id'] === $client_id) {
        $clientRequest = $request;
        break;
    }
}

if ($clientRequest) {
    echo json_encode([
        'success' => true,
        'request' => $clientRequest
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'لا توجد طلبات'
    ]);
}
?>
