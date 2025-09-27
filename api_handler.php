<?php
header('Content-Type: application/json');
include 'koneksi.php';

$response = array();
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

// ---- BAGIAN UNTUK PEMINJAMAN INTERAKTIF ----
if ($action == 'verifikasi_kadet') {
    $uid = isset($_REQUEST['uid_rfid']) ? $_REQUEST['uid_rfid'] : '';
    $query = "SELECT nama_kadet FROM kadet WHERE uid_rfid = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $uid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($data = mysqli_fetch_assoc($result)) {
        $response['status'] = 'success';
        $response['data'] = ['nama' => $data['nama_kadet'], 'uid' => $uid];
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Kadet tidak terdaftar.';
    }
} elseif ($action == 'verifikasi_senjata') {
    $uid_senjata = isset($_REQUEST['uid_rfid_senjata']) ? $_REQUEST['uid_rfid_senjata'] : '';
    $query_senjata = "SELECT id, nomor_senjata FROM senjata WHERE uid_rfid_senjata = ?";
    $stmt_senjata = mysqli_prepare($koneksi, $query_senjata);
    mysqli_stmt_bind_param($stmt_senjata, "s", $uid_senjata);
    mysqli_stmt_execute($stmt_senjata);
    $result_senjata = mysqli_stmt_get_result($stmt_senjata);
    if ($data_senjata = mysqli_fetch_assoc($result_senjata)) {
        $query_pinjam = "SELECT id FROM peminjaman WHERE senjata_id = ? AND tanggal_pengembalian IS NULL";
        $stmt_pinjam = mysqli_prepare($koneksi, $query_pinjam);
        mysqli_stmt_bind_param($stmt_pinjam, "i", $data_senjata['id']);
        mysqli_stmt_execute($stmt_pinjam);
        if (mysqli_stmt_get_result($stmt_pinjam)->num_rows > 0) {
            $response['status'] = 'error';
            $response['message'] = 'Senjata ini sedang dipinjam.';
        } else {
            $response['status'] = 'success';
            $response['data'] = ['nomor_senjata' => $data_senjata['nomor_senjata'], 'uid' => $uid_senjata];
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Tag RFID senjata tidak terdaftar.';
    }
} elseif ($action == 'proses_peminjaman') {
    $uid_kadet = isset($_REQUEST['uid_rfid_kadet']) ? $_REQUEST['uid_rfid_kadet'] : '';
    $uid_senjata = isset($_REQUEST['uid_rfid_senjata']) ? $_REQUEST['uid_rfid_senjata'] : '';
    $query_ids = "SELECT (SELECT id FROM kadet WHERE uid_rfid = ?) as kadet_id, (SELECT id FROM senjata WHERE uid_rfid_senjata = ?) as senjata_id";
    $stmt_ids = mysqli_prepare($koneksi, $query_ids);
    mysqli_stmt_bind_param($stmt_ids, "ss", $uid_kadet, $uid_senjata);
    mysqli_stmt_execute($stmt_ids);
    $data_ids = mysqli_stmt_get_result($stmt_ids)->fetch_assoc();
    if ($data_ids && $data_ids['kadet_id'] && $data_ids['senjata_id']) {
        $tanggal = date('Y-m-d H:i:s');
        $query_insert = "INSERT INTO peminjaman (senjata_id, kadet_id, tanggal_peminjaman) VALUES (?, ?, ?)";
        $stmt_insert = mysqli_prepare($koneksi, $query_insert);
        mysqli_stmt_bind_param($stmt_insert, "iis", $data_ids['senjata_id'], $data_ids['kadet_id'], $tanggal);
        if(mysqli_stmt_execute($stmt_insert)){
            $response['status'] = 'success';
            $response['message'] = 'Peminjaman berhasil dicatat!';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Gagal menyimpan data peminjaman.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Data kadet atau senjata tidak valid.';
    }
} 
// ---- BAGIAN UNTUK PENGEMBALIAN ----
elseif ($action == 'kembali') {
    $uid_senjata = isset($_REQUEST['uid_rfid_senjata']) ? $_REQUEST['uid_rfid_senjata'] : '';
    $query_cari_senjata = "SELECT id FROM senjata WHERE uid_rfid_senjata = ?";
    $stmt_cari = mysqli_prepare($koneksi, $query_cari_senjata);
    mysqli_stmt_bind_param($stmt_cari, "s", $uid_senjata);
    mysqli_stmt_execute($stmt_cari);
    $result_senjata = mysqli_stmt_get_result($stmt_cari);
    if(mysqli_num_rows($result_senjata) > 0){
        $senjata_id = mysqli_fetch_assoc($result_senjata)['id'];
        $tanggal_kembali = date('Y-m-d H:i:s');
        $query_update = "UPDATE peminjaman SET tanggal_pengembalian = ? WHERE senjata_id = ? AND tanggal_pengembalian IS NULL";
        $stmt_update = mysqli_prepare($koneksi, $query_update);
        mysqli_stmt_bind_param($stmt_update, "si", $tanggal_kembali, $senjata_id);
        mysqli_stmt_execute($stmt_update);
        if(mysqli_stmt_affected_rows($stmt_update) > 0){
            $response['status'] = 'success';
            $response['message'] = 'Senjata berhasil dikembalikan.';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Senjata ini tidak sedang dalam status dipinjam.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Tag RFID senjata tidak terdaftar.';
    }
}
else {
    $response['status'] = 'error';
    $response['message'] = 'Aksi tidak valid atau parameter tidak lengkap.';
}

echo json_encode($response);
?>
