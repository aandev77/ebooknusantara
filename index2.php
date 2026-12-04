<?php
session_start();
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
  background-image: url('img/hero.jpg'); /* Ganti dengan path gambar kamu */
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
    .book-slider {
      display: flex;
      overflow-x: auto;
      gap: 1.5rem;
      scroll-snap-type: x mandatory;
      scroll-behavior: smooth;
      padding-bottom: 1rem;
    }
    .book {
      flex: 0 0 calc(100% / 5 - 1.2rem);
      min-width: 180px;
      background: #f9f9f9;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      scroll-snap-align: start;
      transition: transform 0.3s ease;
    }
    .book:hover {
      transform: translateY(-5px);
    }
    .book img {
      width: 100%;
      height: 240px;
      object-fit: cover;
    }
    .book p {
      padding: 0.5rem;
      font-weight: 500;
      font-size: 0.9rem;
      text-align: center;
    }
    .premium {
      background-color: var(--light);
      padding: 4rem 2rem;
      animation: fadeInUp 1.2s ease-in-out;
    }
    .premium-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2rem;
      max-width: 1000px;
      margin: 0 auto;
    }
    .premium-text {
      max-width: 500px;
      text-align: center;
    }
    .price-box {
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      text-align: center;
      min-width: 280px;
      animation: fadeIn 1.4s ease-in-out;
    }
    .price-box h4 {
      margin: 0;
      color: var(--primary);
      font-size: 1.2rem;
    }
    .price {
      font-size: 1.5rem;
      font-weight: bold;
      margin: 1rem 0 1.5rem;
      color: #222;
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

    @media(min-width: 768px) {
      .premium-content {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
      }
      .premium-text {
        text-align: left;
      }
      .price-box {
        text-align: left;
      }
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
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Rekomendasi Buku</h3>
      <div>
        <button class="btn btn-outline-primary btn-sm me-2" id="prevBtn">←</button>
        <button class="btn btn-outline-primary btn-sm" id="nextBtn">→</button>
      </div>
    </div>
    <div class="book-slider">
  <?php
  include 'perpus_ukk/koneksi.php';
  $query = mysqli_query($koneksi, "SELECT * FROM buku LIMIT 10");
  while ($data = mysqli_fetch_assoc($query)) {
    $link = isset($_SESSION['username']) ? "detail_buku.php?id=" . $data['id_buku'] : "perpus_ukk/index.php";
  ?>
    <div class="book">
      <a href="<?= $link ?>" class="book-link">
        <img src="perpus_ukk/assets/img/<?= $data['gambar'] ?>" alt="<?= $data['judul'] ?>">
        <p><?= $data['judul'] ?></p>
      </a>
    </div>
  <?php } ?>
</div>
    </section>

    <section class="premium">
      <div class="premium-content">
        <div class="premium-text">
          <h3>Layanan Premium</h3>
          <p>Dapatkan akses tak terbatas ke ratusan e-book eksklusif Nusantara, fitur pembacaan offline, tanpa iklan, dan koleksi langka hanya untuk pelanggan premium.</p>
        </div>
        <div class="price-box">
          <h4>Harga Langganan</h4>
          <p class="price">Rp 29.000 / bulan</p>
          <button class="btn-subscribe" onclick="window.location.href='https://wa.me/6281234567890?text=Halo%20saya%20ingin%20berlangganan%20E-Book%20Nusantara%20Premium'">Pesan Sekarang</button>
        </div>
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
  const bookSlider = document.querySelector('.book-slider');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  const bookWidth = bookSlider.querySelector('.book').offsetWidth + 24; // 24 = gap (1.5rem)
  const scrollBooks = 5;

  nextBtn.addEventListener('click', () => {
    bookSlider.scrollBy({ left: bookWidth * scrollBooks, behavior: 'smooth' });
  });

  prevBtn.addEventListener('click', () => {
    bookSlider.scrollBy({ left: -bookWidth * scrollBooks, behavior: 'smooth' });
  });
</script>
  <script>
  const premiumSection = document.querySelector('.premium-content');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        premiumSection.classList.add('visible');
        observer.unobserve(entry.target); // hanya sekali animasi
      }
    });
  }, { threshold: 0.4 });

  observer.observe(premiumSection);
</script>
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
</body>
</html>
