<!-- FOOTER UTAMA -->
<div class="footer-main text-dark py-2 mt-5" style="background-color: #D3D3D3; min-height: 300px; overflow: hidden;">

  <div class="container">
    <div class="row">

      <!-- Logo dan Deskripsi -->
      <div class="col-lg-4 col-md-6 mb-4 footer-contact text-center">
      <img src="../../img/logo.png" alt="Logo" style="max-width: 100%; height: auto; max-height: 150px;" class="mb-3">
        <p class="text-justify text-dark">
          "Dari tanah para pujangga, kami hadirkan cerita, ilmu, dan budaya semua dalam satu sentuhan: Ebook Nusantara."
        </p>
      </div>

      <!-- Kontak Admin -->
      <div class="col-lg-4 col-md-6 mb-4 footer-links text-center" style="padding-top: 30px;">
        <h4><i>CONTACT PERSON</i></h4><br>
        <?php   
        require_once "../koneksi.php";
        $sql_layanan = mysqli_query($koneksi, "SELECT * FROM user WHERE level = 'admin'") or die (mysqli_error($koneksi));

        if (mysqli_num_rows($sql_layanan) > 0) {
            while ($data_layanan = mysqli_fetch_assoc($sql_layanan)) {
            $noTelp = $data_layanan['no_hp'];
        ?>
          <b>Admin E-book Nusantara</b><br>
          <a href="https://api.whatsapp.com/send?phone=62<?= $noTelp; ?>&text=Halo kak, dengan admin E-book Nusantara ya? Saya mengalami kendala, mohon bantuannya ya..." 
              target="_blank" 
              class="d-block mt-2 text-success">
              <img src="../../img/Logo WA Vector.png" width="40" height="30" alt="WA"> 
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
              <img src="../../img/Logo WA Vector.png" width="40" height="30" alt="WA"> 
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
          <a href="https://www.facebook.com/pena.persada.75" target="_blank"><img src="../../img/facebook.png" width="36" height="36" alt="Facebook" class="mx-2"></a>
          <a href="https://www.instagram.com/penapersada/" target="_blank"><img src="../../img/instagram.png" width="36" height="36" alt="Instagram" class="mx-2"></a>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Footer Bawah Tetap Biru -->
<div class="container-fluid py-3" style="background-color: #00ACEE;">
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
    <img src="../../img/wa.png" style="width:20px; height:20px;" alt="WA">
    &nbsp;Chat
  </a>
</div>
<?php }} ?>