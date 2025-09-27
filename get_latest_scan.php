<?php
header('Content-Type: application/json');
$response = array();
$file_path = 'latest_scan.txt';

if (file_exists($file_path)) {
    $latest_uid = file_get_contents($file_path);
    $response['status'] = 'success';
    $response['uid'] = trim($latest_uid);
    if (!empty($latest_uid)) {
        file_put_contents($file_path, '');
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'File log tidak ditemukan.';
    $response['uid'] = '';
}
echo json_encode($response);
?>