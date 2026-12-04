<?php
session_start();
include 'perpus_ukk/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil username dari session
    $username = $_SESSION['username'];

    // Cek dan ambil id_user berdasarkan username
    $queryUser = "SELECT id_user FROM user WHERE username = ?";
    $stmtUser = $koneksi->prepare($queryUser);
    $stmtUser->bind_param("s", $username);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();

    if ($resultUser->num_rows === 1) {
        $row = $resultUser->fetch_assoc();
        $id_user = $row['id_user'];

        // Ambil data dari form
        $id_buku = $_POST['id_buku'];
        $tanggal_pinjam = $_POST['tanggal_pinjam'];
        $status = 'dipinjam';

        // Masukkan ke tabel peminjaman
        $sql = "INSERT INTO peminjaman (id_user, id_buku, tanggal_peminjaman, status_peminjaman)
                VALUES (?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("iiss", $id_user, $id_buku, $tanggal_pinjam, $status);

        if ($stmt->execute()) {
            $_SESSION['notif'] = 'success';
        } else {
            $_SESSION['notif'] = 'error';
        }

        $stmt->close();
        header("Location: buku.php");
        exit();
    } else {
        $_SESSION['notif'] = 'user_not_found';
        header("Location: buku.php");
        exit();
    }

    $stmtUser->close();
    $koneksi->close();
} else {
    header("Location: buku.php");
    exit();
}
