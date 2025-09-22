<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// للمواقع المستضافة على GitHub Pages أو المواقع الثابتة
// نعيد استجابة وهمية ناجحة لأن الحفظ سيتم من جانب العميل
if (!is_writable('.')) {
    echo json_encode([
        'success' => true,
        'message' => 'تم حفظ الموقع محلياً',
        'static_hosting' => true
    ]);
    exit;
}

session_start();

// قراءة البيانات الحالية
$file = 'locations.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// استقبال البيانات الجديدة
$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['lat']) && isset($input['lon']) && isset($input['role'])) {
    $user_id = $input['user_id'] ?? uniqid();
    $timestamp = time();

    // إزالة المواقع القديمة لنفس المستخدم
    $data = array_filter($data, function($item) use ($user_id) {
        return !isset($item['user_id']) || $item['user_id'] !== $user_id;
    });

    $location_data = [
        'user_id' => $user_id,
        'lat' => $input['lat'],
        'lon' => $input['lon'],
        'role' => $input['role'],
        'timestamp' => $timestamp
    ];

    // إضافة معلومات المندوب إذا كان مندوباً
    if ($input['role'] === 'driver' && isset($input['driver_info'])) {
        $location_data['driver_info'] = $input['driver_info'];
    }

    $data[] = $location_data;

    // إزالة المواقع القديمة (أكثر من 30 دقيقة)
    $current_time = time();
    $data = array_filter($data, function($item) use ($current_time) {
        return ($current_time - $item['timestamp']) < 1800; // 30 دقيقة
    });

    file_put_contents($file, json_encode(array_values($data), JSON_PRETTY_PRINT));

    echo json_encode(['success' => true, 'user_id' => $user_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
}
?>

