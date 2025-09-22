<?php
$file = 'drivers_requests.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$response = ['success'=>false, 'message'=>'اسم المستخدم أو كلمة المرور غير صحيحة'];

foreach($data as $d){
    if($d['username']===$username && $d['password']===$password){
        if($d['status']==='approved'){
            $response = [
                'success'=>true,
                'driver_info' => [
                    'username' => $d['username'],
                    'phone' => $d['phone'],
                    'car_image' => $d['car_image']
                ]
            ];
        } elseif($d['status']==='pending'){
            $response['message'] = 'طلبك قيد الموافقة';
        } else{
            $response['message'] = 'تم رفض طلبك';
        }
        break;
    }
}

echo json_encode($response);
?>
