<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM peminjaman WHERE id = ?";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?status=sukses_hapus");
        exit();
    } else {
        echo "Error saat menghapus data: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
} else {
    header("Location: index.php");
    exit();
}
?>