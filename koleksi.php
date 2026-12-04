<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: perpus_ukk/index.php");
    exit;
}

include 'perpus_ukk/koneksi.php';
$id_user = $_SESSION['id_user'];

$sql = "SELECT p.id_peminjaman, p.id_buku, b.judul, b.gambar, b.deskripsi
        FROM peminjaman p
        JOIN buku b ON p.id_buku = b.id_buku
        WHERE p.id_user = ? AND p.status_peminjaman = 'dipinjam'";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Beranda | E-Book Nusantara</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    .loader_bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 1); /* Warna putih */
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader img {
            width: 150px;
            height: 150px;
        }
        .hidden {
    display: none !important;
}
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
      background-color: #f5f5f5;
    }
    body > main {
      flex: 1;
    }
    :root {
      --primary: #005792;
      --light: #e8f4ff;
      --white: #fff;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    header {
      background-color: var(--primary);
      color: var(--white);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      margin: 0;
      font-size: 1.5rem;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin-left: 1.5rem;
    }
    .hero {
  background-image: url('img/hero3.jpg'); /* Ganti dengan path gambar kamu */
  background-size: cover;
  background-position: center;
  height: 400px;
  position: relative;
  color: white;
}

.overlay {
  background: rgba(0, 0, 0, 0.4); /* kasih efek gelap biar teks kelihatan */
  height: 100%;
  width: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
}
    .hero h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }
    .hero p {
      font-size: 1.2rem;
      max-width: 600px;
      margin: 0 auto;
    }
    .section {
      padding: 4rem 2rem;
      background-color: white;
    }
    .section h3 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 2rem;
    }

    .btn-subscribe {
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 0.7rem 1.5rem;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .rating {
  direction: rtl;
  unicode-bidi: bidi-override;
  text-align: center;
}

.rating input[type="radio"] {
  display: none;
}

.rating label {
  font-size: 2rem;
  color: #ccc;
  cursor: pointer;
  transition: color 0.2s;
}

.rating input[type="radio"]:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
  color: gold;
}

  </style>
</head>
<body>
<div class="loader_bg">
        <div class="loader">
            <img src="img/loading.gif" alt="Loading...">
        </div>
    </div>
  <main>
    <header>
      <h1>E-Book Nusantara</h1>
      <nav>
        <?php if (isset($_SESSION['username'])): ?>
        <span class="text-white me-2">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
        <?php endif; ?>
        <a href="index2.php">Beranda</a>
        <a href="buku.php">Buku</a>
        <a href="koleksi.php">Koleksi</a>&nbsp;&nbsp;
        <a href="#" id="user-icon" class="user-icon text-white"><i class="bi bi-person-circle fs-5"></i></a>
      </nav>
    </header>

    <section class="hero">
    <div class="overlay">
      <h2>Jelajahi Kekayaan Nusantara</h2>
      <p>Temukan koleksi e-book terbaik dari budaya, sejarah, dan sastra Nusantara. Semua dalam genggamanmu.</p>
    </div>
    </section>

    <section class="section">
    <h2 class="mb-4">Koleksi Buku Saya</h2>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php while ($row = $result->fetch_assoc()) : ?>
        <div class="col-md-4 mb-3">
            <div class="card m-2"  style="width: 20rem; font-size: 0.85rem;">
            <img src="perpus_ukk/assets/img/<?= $row['gambar']; ?>" class="card-img-top" alt="<?= $row['judul']; ?>">
            <div class="card-body">
                <h5 class="card-title"><?= $row['judul'] ?></h5>

                <!-- Tombol Modal Baca -->
                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalBaca<?= $row['id_peminjaman'] ?>">Baca</button>
                <!-- Tombol Modal Ulasan -->
                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalUlasan"> Beri Ulasan</button>
                <!-- Tombol Modal Kembalikan -->
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalKembali<?= $row['id_peminjaman'] ?>">Kembalikan</button>
            </div>
            </div>
        </div>

        <!-- Modal Baca -->
        <div class="modal fade" id="modalBaca<?= $row['id_peminjaman'] ?>" tabindex="-1" aria-labelledby="labelBaca<?= $row['id_peminjaman'] ?>" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title"><?= $row['judul'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                <p><?= $row['deskripsi'] ?></p>
                </div>
            </div>
            </div>
        </div>

        <!-- Modal Ulasan -->
    <div class="modal fade" id="modalUlasan" tabindex="-1" aria-labelledby="modalUlasanLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form method="post" action="proses_ulasan.php">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalUlasanLabel">Tulis Ulasan</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
              <!-- Kirim ID buku -->
              <input type="hidden" name="id_buku" value="<?php echo $row['id_buku']; ?>">

              <!-- Kolom ulasan -->
              <div class="mb-3">
                <textarea name="ulasan" class="form-control" rows="3" placeholder="Tulis ulasan Anda..." required></textarea>
              </div>

              <!-- Rating bintang -->
              <div class="rating mb-3">
                <input type="radio" name="rating" id="bintang5" value="5"><label for="bintang5">★</label>
                <input type="radio" name="rating" id="bintang4" value="4"><label for="bintang4">★</label>
                <input type="radio" name="rating" id="bintang3" value="3"><label for="bintang3">★</label>
                <input type="radio" name="rating" id="bintang2" value="2"><label for="bintang2">★</label>
                <input type="radio" name="rating" id="bintang1" value="1"><label for="bintang1">★</label>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" name="kirim_ulasan" class="btn btn-success">Kirim</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
          </div>
        </form>
      </div>
    </div>

        <!-- Modal Kembalikan -->
        <div class="modal fade" id="modalKembali<?= $row['id_peminjaman'] ?>" tabindex="-1" aria-labelledby="labelKembali<?= $row['id_peminjaman'] ?>" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <form action="proses_kembali.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pengembalian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Yakin ingin mengembalikan buku <strong><?= $row['judul'] ?></strong>?</p>
                    <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Kembalikan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
                </form>
            </div>
            </div>
        </div>

        <?php endwhile; ?>
        </div>
    </section>
  </main>

  <footer>
  <div class="footer-main text-dark py-2 mt-5" style="background-color: #D3D3D3; min-height: 300px; overflow: hidden;">

<div class="container">
  <div class="row">

    <!-- Logo dan Deskripsi -->
    <div class="col-lg-4 col-md-6 mb-4 footer-contact text-center">
    <img src="img/logo.png" alt="Logo" style="max-width: 100%; height: auto; max-height: 150px;" class="mb-3">
      <p class="text-justify text-dark">
        "Dari tanah para pujangga, kami hadirkan cerita, ilmu, dan budaya semua dalam satu sentuhan: Ebook Nusantara."
      </p>
    </div>

    <!-- Kontak Admin -->
    <div class="col-lg-4 col-md-6 mb-4 footer-links text-center" style="padding-top: 30px;">
      <h4><i>CONTACT PERSON</i></h4><br>
      <?php   
      require_once "perpus_ukk/koneksi.php";
      $sql_layanan = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'admin'") or die (mysqli_error($koneksi));

      if (mysqli_num_rows($sql_layanan) > 0) {
          while ($data_layanan = mysqli_fetch_assoc($sql_layanan)) {
          $noTelp = $data_layanan['no_hp'];
      ?>
        <b>Admin E-book Nusantara</b><br>
        <a href="https://api.whatsapp.com/send?phone=62<?= $noTelp; ?>&text=Halo kak, dengan admin E-book Nusantara ya? Saya mengalami kendala, mohon bantuannya ya..." 
            target="_blank" 
            class="d-block mt-2 text-success">
            <img src="img/Logo WA Vector.png" width="40" height="30" alt="WA"> 
            <b><?= $noTelp; ?></b>
        </a><br>
      <?php }} ?>

      <?php
      $sql_layanan1 = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'petugas'") or die (mysqli_error($koneksi));
      if (mysqli_num_rows($sql_layanan1) > 0) {
          while ($data_layanan1 = mysqli_fetch_assoc($sql_layanan1)) {
          $noTelp = $data_layanan1['no_hp'];
      ?>
        <b>Petugas E-book Nusantara</b><br>
        <a href="https://api.whatsapp.com/send?phone=62<?= $noTelp; ?>&text=Halo kak, dengan petugas E-book Nusantara ya? Saya mengalami kendala, mohon bantuannya ya..." 
            target="_blank" 
            class="d-block mt-2 text-success">
            <img src="img/Logo WA Vector.png" width="40" height="30" alt="WA"> 
            <b><?= $noTelp; ?></b>
        </a>
      <?php }} ?>
    </div>

    <!-- Alamat & Sosmed -->
    <div class="col-lg-4 col-md-6 mb-4 footer-links" style="padding-top: 30px;">
      <h4><i>ADDRESS AND SOSMED</i></h4><br>
      <p class="text-justify text-dark">
        Jl. Pangeran no. 111 RT. 002 RW. 002, Kecamatan Salem, Kabupaten Brebes, Jawa Tengah<br>
        Brebes, Jawa Tengah, Indonesia<br>
      </p>
      <div class="d-flex align-items-center">
        <a href="https://www.facebook.com/pena.persada.75" target="_blank"><img src="img/facebook.png" width="36" height="36" alt="Facebook" class="mx-2"></a>
        <a href="https://www.instagram.com/penapersada/" target="_blank"><img src="img/instagram.png" width="36" height="36" alt="Instagram" class="mx-2"></a>
      </div>
    </div>

  </div>
</div>
</div>

<!-- Footer Bawah Tetap Biru -->
<div class="container-fluid py-3" style="background-color: #00008B;">
<div class="text-center text-white">
  &copy; <strong>E-book Nusantara | Jawa Tengah</strong>. All Rights Reserved
</div>
</div>

<!-- Floating WA Button -->
<?php
$sql_layanan3 = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'admin'") or die (mysqli_error($koneksi));

if (mysqli_num_rows($sql_layanan3) > 0) {
  while ($data_layanan3 = mysqli_fetch_assoc($sql_layanan3)) {
  $noTelp3 = $data_layanan3['no_hp'];
?>
<div id="mybutton" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
<a class="btn btn-success rounded-pill px-3 py-2 d-flex align-items-center gap-2" target="_blank"
   href="https://api.whatsapp.com/send?phone=+62<?= $noTelp3?>&text=Halo kak, dengan admin E-BOOK NUSANTARA ya? saya mengalami kendala, mohon bantuannya yaa...">
  <img src="img/wa.png" style="width:20px; height:20px;" alt="WA">
  &nbsp;Chat
</a>
</div>
<?php }} ?>
  </footer>
  <script>
  document.getElementById('user-icon').addEventListener('click', function (e) {
    e.preventDefault();

    <?php if (isset($_SESSION['username'])) { ?>
      // Jika sudah login → tampilkan konfirmasi logout dengan SweetAlert2
      Swal.fire({
        title: 'Yakin ingin logout?',
        text: "Sesi Anda akan diakhiri.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "logout.php";
        }
      });
    <?php } else { ?>
      // Jika belum login → langsung ke halaman login
      window.location.href = "perpus_ukk/index.php";
    <?php } ?>
  });
</script>
<script>
        // Hapus loader setelah 2 detik
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelector('.loader_bg').classList.add('hidden');
            }, 2000); // 2000ms = 2 detik
        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 CDN -->
<?php if (isset($_SESSION['notif'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notif = '<?= $_SESSION['notif']; ?>';
            <?php unset($_SESSION['notif']); ?>

            // Tunggu sampai loader selesai hilang
            setTimeout(function() {
                // Sembunyikan loader
                document.querySelector('.loader_bg').classList.add('hidden');
                
                // Panggil SweetAlert setelah loader selesai
                if (notif === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Buku berhasil dikembalikan.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else if (notif === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat mengembalikan buku.',
                        showConfirmButton: true
                    });
                } else if (notif === 'user_not_found') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pengguna tidak ditemukan!',
                        text: 'Silakan login ulang.',
                        showConfirmButton: true
                    });
                }
            }, 2000); // Menunggu 2 detik untuk memastikan loader hilang
        });
    </script>
<?php endif; ?>
</body>
</html>