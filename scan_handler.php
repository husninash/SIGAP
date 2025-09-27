<?php
header('Content-Type: application/json');
$response = array();
$file_path = 'latest_scan.txt';

if (isset($_REQUEST['uid_rfid'])) {
    $uid_rfid = $_REQUEST['uid_rfid'];
    if (file_put_contents($file_path, $uid_rfid) !== false) {
        $response['status'] = 'success';
        $response['message'] = 'UID berhasil dicatat.';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Gagal menulis ke file log.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Parameter uid_rfid tidak ditemukan.';
}
echo json_encode($response);
?>