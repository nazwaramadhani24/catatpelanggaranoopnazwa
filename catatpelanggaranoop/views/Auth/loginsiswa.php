<?php require __DIR__.'/../component/header.php'; ?>
<div class="auth-shell">
 <div class="auth-visual">
  <a class="auth-brand" href="<?= e(url('home')) ?>"><span class="brand-mark">✦</span> RuangTertib</a>
  <div class="auth-visual-copy">
   <span class="auth-kicker">PORTAL SISWA</span>
   <h2>Pantau tata tertib.<br><em>Kenali catatanmu.</em></h2>
   <p>Lihat aturan sekolah dan periksa apakah ada catatan pelanggaran yang dibuat oleh Petugas.</p>
   <div class="auth-orbit"><span>✦</span><b>RUANG<br>SISWA</b><small>Informasi jelas, akses mudah.</small></div>
  </div>
  <div class="auth-visual-foot">Sistem Informasi Kedisiplinan Siswa</div>
 </div>
 <div class="auth-side">
  <form class="auth-card auth-card-modern" method="post" action="<?= e(url('loginsiswa')) ?>">
   <a class="back-link" href="<?= e(url('home')) ?>">← Kembali ke beranda</a>
   <div class="auth-logo">♧</div>
   <span class="auth-kicker dark">AKSES SISWA</span>
   <h1>Masuk sebagai Siswa</h1>
   <p>Tidak perlu password atau membuat akun. Isi nama lengkap dan kelas untuk masuk.</p>
   <?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
   <?= csrfField() ?>
   <label>Nama lengkap</label>
   <input type="text" name="nama" placeholder="Contoh: Andi Pratama" autocomplete="name" required autofocus>
   <label>Kelas</label>
   <input type="text" name="kelas" placeholder="Contoh: X RPL 1" required>
   <button class="btn btn-primary full" type="submit">Lihat Catatan Saya <span>→</span></button>
   <div class="auth-foot">Semua siswa dapat melihat tata tertib. Riwayat pribadi muncul jika identitas sudah terhubung dengan data Petugas.</div>
   <a class="btn btn-light full" style="margin-top:10px" href="<?= e(url('aturan')) ?>">Lihat Semua Tata Tertib</a>
  </form>
 </div>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
