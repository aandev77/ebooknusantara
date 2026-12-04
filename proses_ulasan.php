<?php
session_start();
include 'perpus_ukk/koneksi.php';

if (isset($_POST['kirim_ulasan']) && isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    $id_buku = $_POST['id_buku'];
    $ulasan = $_POST['ulasan'];
    $rating = $_POST['rating'];

    $stmt = $koneksi->prepare("INSERT INTO ulasanbuku (id_user, id_buku, ulasan, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $id_user, $id_buku, $ulasan, $rating);

    if ($stmt->execute()) {
        header("Location: ulasan_success.html"); // langsung redirect ke animasi sukses
        exit();
    } else {
        echo "<script>alert('Gagal menyimpan ulasan.'); window.history.back();</script>";
    }
}
?>
