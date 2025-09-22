<?php
header('Content-Type: application/json');

// قراءة البيانات الحالية
$file = 'ride_requests.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// استقبال البيانات الجديدة
$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['client_id']) && isset($input['driver_id'])) {
    
    // التحقق من عدم وجود طلب مفتوح بين نفس العميل والمندوب
    $existingRequest = false;
    foreach ($data as $request) {
        if ($request['client_id'] === $input['client_id'] && 
            $request['driver_id'] === $input['driver_id'] && 
            $request['status'] === 'pending') {
            $existingRequest = true;
            break;
        }
    }
    
    if ($existingRequest) {
        echo json_encode(['success' => false, 'message' => 'لديك طلب مفتوح بالفعل مع هذا المندوب']);
        exit;
    }
    
    // الحصول على موقع العميل
    $locations = json_decode(file_get_contents('locations.json'), true);
    $clientLocation = null;
    
    foreach ($locations as $location) {
        if ($location['user_id'] === $input['client_id'] && $location['role'] === 'client') {
            $clientLocation = $location;
            break;
        }
    }
    
    // إنشاء طلب جديد
    $request = [
        'id' => uniqid(),
        'client_id' => $input['client_id'],
        'driver_id' => $input['driver_id'],
        'driver_name' => $input['driver_name'] ?? 'مندوب',
        'client_location' => $clientLocation,
        'status' => 'pending', // pending, accepted, rejected, completed
        'timestamp' => time(),
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $data[] = $request;
    
    // حفظ البيانات
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    
    echo json_encode(['success' => true, 'request_id' => $request['id']]);
} else {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
}
?>
