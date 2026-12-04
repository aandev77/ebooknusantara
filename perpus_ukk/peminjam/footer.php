<!-- FOOTER UTAMA -->
<div class="footer-main text-dark py-4 mt-5" style="background-color: #D3D3D3; min-height: 300px; overflow: hidden;">
  <div class="container-fluid px-0">
    <div class="row g-0 d-flex align-items-stretch text-center text-md-start">

      <!-- Logo dan Deskripsi -->
      <div class="col-lg-4 col-md-6 p-4 d-flex flex-column h-100">
        <div class="footer-inner h-100 d-flex flex-column justify-content-between">
          <img src="../../img/logo.png" alt="Logo" style="max-width: 100%; height: auto; max-height: 150px;" class="mb-3 mx-auto d-block">
          <p class="text-dark text-start px-3">
            "Dari tanah para pujangga, kami hadirkan cerita, ilmu, dan budaya semua dalam satu sentuhan: Ebook Nusantara."
          </p>
        </div>
      </div>

      <!-- Kontak Admin & Petugas -->
      <div class="col-lg-4 col-md-6 p-4 d-flex flex-column h-100">
        <div class="footer-inner h-100 d-flex flex-column justify-content-between">
          <h4><i>CONTACT PERSON</i></h4><br>

          <?php
          require_once "../koneksi.php";

          // Admin
          $sql_admin = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'admin'") or die (mysqli_error($koneksi));
          if (mysqli_num_rows($sql_admin) > 0) {
            while ($data = mysqli_fetch_assoc($sql_admin)) {
              $no = $data['no_hp'];
          ?>
            <b>Admin E-book Nusantara</b><br>
            <a href="https://api.whatsapp.com/send?phone=62<?= $no; ?>&text=Halo kak, dengan admin E-book Nusantara ya? Saya mengalami kendala, mohon bantuannya ya..." 
                target="_blank" class="d-block mt-2 text-success">
                <img src="../../img/Logo WA Vector.png" width="40" height="30" alt="WA"> <b><?= $no; ?></b>
            </a><br>
          <?php }} ?>

          <?php
          // Petugas
          $sql_petugas = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'petugas'") or die (mysqli_error($koneksi));
          if (mysqli_num_rows($sql_petugas) > 0) {
            while ($data = mysqli_fetch_assoc($sql_petugas)) {
              $no = $data['no_hp'];
          ?>
            <b>Petugas E-book Nusantara</b><br>
            <a href="https://api.whatsapp.com/send?phone=62<?= $no; ?>&text=Halo kak, dengan petugas E-book Nusantara ya? Saya mengalami kendala, mohon bantuannya ya..." 
                target="_blank" class="d-block mt-2 text-success">
                <img src="../../img/Logo WA Vector.png" width="40" height="30" alt="WA"> <b><?= $no; ?></b>
            </a>
          <?php }} ?>
        </div>
      </div>

      <!-- Alamat & Sosial Media -->
      <div class="col-lg-4 col-md-12 p-4 d-flex flex-column h-100">
        <div class="footer-inner h-100 d-flex flex-column justify-content-between">
          <h4><i>ADDRESS AND SOSMED</i></h4><br>
          <p class="text-dark px-3 text-start">
            Jl. Pangeran no. 111 RT. 002 RW. 002, Kecamatan Salem, Kabupaten Brebes, Jawa Tengah<br>
            Brebes, Jawa Tengah, Indonesia<br>
          </p>
          <div class="d-flex justify-content-center justify-content-md-start align-items-center mt-2">
            <a href="https://www.facebook.com/pena.persada.75" target="_blank"><img src="../../img/facebook.png" width="36" height="36" alt="Facebook" class="mx-2"></a>
            <a href="https://www.instagram.com/penapersada/" target="_blank"><img src="../../img/instagram.png" width="36" height="36" alt="Instagram" class="mx-2"></a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Footer Bawah -->
<div class="container-fluid px-0">
  <div class="text-center text-white py-3" style="background-color: #00ACEE;">
    &copy; <strong>E-book Nusantara | Jawa Tengah</strong>. All Rights Reserved
  </div>
</div>

<!-- Floating WA Button -->
<?php
$sql_floating = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'admin'") or die (mysqli_error($koneksi));
if (mysqli_num_rows($sql_floating) > 0) {
  while ($data = mysqli_fetch_assoc($sql_floating)) {
    $no = $data['no_hp'];
?>
<div id="mybutton" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
  <a class="btn btn-success rounded-pill px-3 py-2 d-flex align-items-center gap-2" target="_blank"
     href="https://api.whatsapp.com/send?phone=62<?= $no; ?>&text=Halo kak, dengan admin E-BOOK NUSANTARA ya? saya mengalami kendala, mohon bantuannya yaa...">
    <img src="../../img/wa.png" style="width:20px; height:20px;" alt="WA">
    &nbsp;Chat
  </a>
</div>
<?php }} ?>
