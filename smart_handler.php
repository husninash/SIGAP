<?php
header('Content-Type: application/json');
include 'koneksi.php';

$response = ['status' => 'error', 'message' => 'Aksi tidak diketahui.'];
$uid = isset($_REQUEST['uid']) ? $_REQUEST['uid'] : '';

if (empty($uid)) {
    $response['message'] = 'UID tidak diterima.';
    echo json_encode($response);
    exit();
}

// LOGIKA UTAMA: Cek apakah UID ini milik senjata yang sedang dipinjam
$query_cek_pengembalian = "
    SELECT p.id as peminjaman_id 
    FROM peminjaman p
    JOIN senjata s ON p.senjata_id = s.id
    WHERE s.uid_rfid_senjata = ? AND p.tanggal_pengembalian IS NULL
";

$stmt_cek = mysqli_prepare($koneksi, $query_cek_pengembalian);
mysqli_stmt_bind_param($stmt_cek, "s", $uid);
mysqli_stmt_execute($stmt_cek);
$result_cek = mysqli_stmt_get_result($stmt_cek);

if (mysqli_num_rows($result_cek) > 0) {
    // --- AKSI PENGEMBALIAN ---
    $data_pinjam = mysqli_fetch_assoc($result_cek);
    $peminjaman_id = $data_pinjam['peminjaman_id'];
    $tanggal_kembali = date('Y-m-d H:i:s');
    
    $query_update = "UPDATE peminjaman SET tanggal_pengembalian = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt_update, "si", $tanggal_kembali, $peminjaman_id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        $response['status'] = 'success';
        $response['message'] = 'PENGEMBALIAN: Senjata berhasil dikembalikan.';
    } else {
        $response['message'] = 'PENGEMBALIAN: Gagal memperbarui database.';
    }

} else {
    // --- AKSI INTERAKTIF (UNTUK FORM WEB) ---
    // Jika bukan pengembalian, maka ini adalah scan untuk mengisi form.
    // Simpan UID ke file sementara agar bisa diambil oleh JavaScript.
    if (file_put_contents('latest_scan.txt', $uid) !== false) {
        $response['status'] = 'success';
        $response['message'] = 'INTERAKTIF: UID dicatat untuk ditampilkan di formulir web.';
    } else {
        $response['message'] = 'INTERAKTIF: Gagal menulis UID ke file log.';
    }
}

echo json_encode($response);
?>