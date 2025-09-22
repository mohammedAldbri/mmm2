<?php
$file = 'drivers_requests.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$phone = $_POST['phone'] ?? '';
$car_image = '';

if(isset($_FILES['car_image'])){
    $target_dir = "uploads/";
    if(!is_dir($target_dir)) mkdir($target_dir);
    $target_file = $target_dir . basename($_FILES['car_image']['name']);
    move_uploaded_file($_FILES['car_image']['tmp_name'], $target_file);
    $car_image = $target_file;
}

// التحقق من عدم تكرار اسم المستخدم
foreach($data as $d){
    if($d['username'] === $username){
        echo "اسم المستخدم موجود بالفعل";
        exit;
    }
}

$data[] = [
    'username'=>$username,
    'password'=>$password,
    'phone'=>$phone,
    'car_image'=>$car_image,
    'status'=>'pending'
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
echo "تم استقبال طلبك، سوف نرسل لك رسالة عند الموافقة";
?>
