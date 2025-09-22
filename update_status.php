<?php
$data = json_decode(file_get_contents('drivers_requests.json'), true);
$input = json_decode(file_get_contents('php://input'), true);

$idx = $input['idx'] ?? -1;
$status = $input['status'] ?? '';

if($idx >= 0 && isset($data[$idx])){
    $data[$idx]['status'] = $status;
    file_put_contents('drivers_requests.json', json_encode($data, JSON_PRETTY_PRINT));
}
?>
