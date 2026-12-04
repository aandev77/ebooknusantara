<?php
session_start();
include 'perpus_ukk/koneksi.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

if (!empty($keyword)) {
    $sql = "SELECT buku.*, kategoribuku.nama_kategori 
            FROM buku 
            JOIN kategoribuku ON buku.id_kategori = kategoribuku.id_kategori 
            WHERE buku.judul LIKE ? OR kategoribuku.nama_kategori LIKE ?";
    $stmt = $koneksi->prepare($sql);
    $searchTerm = "%$keyword%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Tampilkan semua buku jika tidak ada keyword
    $sql = "SELECT buku.*, kategoribuku.nama_kategori 
            FROM buku 
            JOIN kategoribuku ON buku.id_kategori = kategoribuku.id_kategori";
    $result = $koneksi->query($sql);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beranda | E-Book Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        html,
        body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            background-color: #f5f5f5;
        }

        body>main {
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

        .card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .hero {
            background-image: url('img/hero2.jpg');
            background-size: cover;
            background-position: center;
            height: 400px;
            position: relative;
            color: white;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.4);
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

        /* Button Clear (Tombol Silang) */
        .clear-btn {
            position: absolute;
            right: 10px;
            top: 10px;
            cursor: pointer;
            font-size: 1.2rem;
            color: #333;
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
                <p>"Semakin banyak membaca, semakin luas dunia yang kamu pahami."</p>
            </div>
        </section><br><br>

        <!-- Form Pencarian -->
        <form class="d-flex mb-4 container" method="GET" action="">
            <input class="form-control me-2" type="search" name="keyword" placeholder="Cari buku..." aria-label="Search" value="<?= htmlspecialchars($keyword); ?>" required>
            <button class="btn btn-outline-success" type="submit">Cari</button>
            <?php if (!empty($keyword)): ?>
            <!-- Tombol Clear -->
            
            <?php endif; ?>
        </form>

        <!-- Daftar Buku -->
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2">
        <?php while ($buku = mysqli_fetch_assoc($result)) : 
    $id_buku = $buku['id_buku'];

    // Hitung rata-rata rating
    $queryRating = "SELECT rating FROM ulasanbuku WHERE id_buku = $id_buku";
    $resultRating = mysqli_query($koneksi, $queryRating);
    $totalRating = 0;
    $jumlahRating = 0;

    while ($rating = mysqli_fetch_assoc($resultRating)) {
        $totalRating += $rating['rating'];
        $jumlahRating++;
    }

    $rataRata = $jumlahRating > 0 ? $totalRating / $jumlahRating : 0;
?>
<!-- Kartu Buku -->
<div class="col">
    <div class="card m-2"  style="width: 20rem; font-size: 0.85rem;">
        <img src="perpus_ukk/assets/img/<?= $buku['gambar']; ?>" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">
                <a href="detail.php?id_buku=<?= $id_buku; ?>">
                    <?= $buku['judul']; ?>
                </a>
            </h5>
            <p class="fw-semibold">
                Rating:
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    echo $i <= round($rataRata)
                        ? '<span class="bi bi-star-fill text-warning"></span>'
                        : '<span class="bi bi-star text-secondary"></span>';
                }
                ?>
            </p>
            <h6>Tahun terbit: <?= $buku['tahun_terbit']; ?></h6>
            <a class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $id_buku; ?>">Detail</a>
            <a class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#pinjamModal<?= $id_buku; ?>">Pinjam</a>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal<?= $id_buku; ?>" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel"><?= $buku['judul']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <img src="perpus_ukk/assets/img/<?php echo $buku['gambar']; ?>" alt="Gambar Buku" class="img-fluid mb-3" style="max-height: 200px;">
                <p><strong>Penulis:</strong> <?= $buku['penulis']; ?></p>
                <p><strong>Penerbit:</strong> <?= $buku['penerbit']; ?></p>
                <p><strong>Tahun Terbit:</strong> <?= $buku['tahun_terbit']; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Pinjam -->
<div class="modal fade" id="pinjamModal<?php echo $id_buku; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="proses_pinjam.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin meminjam buku <strong><?php echo $buku['judul']; ?></strong>?</p>

                    <!-- Input tersembunyi -->
                    <input type="hidden" name="id_buku" value="<?php echo $id_buku; ?>">
                    <input type="hidden" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Ya, Pinjam</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
        // Hapus loader setelah 2 detik
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelector('.loader_bg').classList.add('hidden');
            }, 2000); // 2000ms = 2 detik
        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                        text: 'Buku berhasil dipinjam.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else if (notif === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat meminjam buku.',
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