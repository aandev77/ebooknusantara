<?php
session_start();
include 'perpus_ukk/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_peminjaman = $_POST['id_peminjaman'];
    $tanggal_kembali = date('Y-m-d');

    // Update status dan tanggal pengembalian
    $sql = "UPDATE peminjaman SET tanggal_pengembalian = ?, status_peminjaman = 'Dikembalikan' WHERE id_peminjaman = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("si", $tanggal_kembali, $id_peminjaman);

    if ($stmt->execute()) {
        $_SESSION['notif'] = 'success'; // Notif berhasil
    } else {
        $_SESSION['notif'] = 'error';   // Notif gagal
    }

    $stmt->close();
    $koneksi->close();

    // Redirect ke koleksi.php
    header("Location: koleksi.php");
    exit();
} else {
    // Akses langsung, redirect aja
    header("Location: koleksi.php");
    exit();
}
