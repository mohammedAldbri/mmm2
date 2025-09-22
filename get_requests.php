<?php
header('Content-Type: application/json');

$driver_id = $_GET['driver_id'] ?? '';

if (empty($driver_id)) {
    echo json_encode(['success' => false, 'message' => 'معرف المندوب مطلوب']);
    exit;
}

// قراءة الطلبات
$file = 'ride_requests.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// فلترة الطلبات الخاصة بالمندوب
$driverRequests = array_filter($data, function($request) use ($driver_id) {
    return $request['driver_id'] === $driver_id && $request['status'] === 'pending';
});

// ترتيب الطلبات حسب الوقت (الأحدث أولاً)
usort($driverRequests, function($a, $b) {
    return $b['timestamp'] - $a['timestamp'];
});

echo json_encode([
    'success' => true, 
    'requests' => array_values($driverRequests)
]);
?>
