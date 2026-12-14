<aside class="sidebar">
<div class="sidebar-brand"><span class="sidebar-brand-icon">✦</span><div><b>RuangTertib</b><small>Student discipline system</small></div></div>
<div class="side-label">MENU UTAMA</div>
<a href="<?= e(url('dashboard')) ?>">◫ <span>Dashboard</span></a>
<?php if(currentUser()): ?>
<?php if(currentUser()['role']==='admin'): ?>
<a href="<?= e(url('user')) ?>">♙ <span>Data Pengguna</span></a>
<a href="<?= e(url('siswa')) ?>">♧ <span>Data Siswa</span></a>
<a href="<?= e(url('kategori')) ?>">▦ <span>Kategori</span></a>
<a href="<?= e(url('pelanggaran')) ?>">⚑ <span>Jenis Pelanggaran</span></a>
<a href="<?= e(url('catatan')) ?>">▤ <span>Catatan Pelanggaran</span></a>
<?php else: ?>
<a href="<?= e(url('siswa')) ?>">♧ <span>Data Siswa</span></a>
<a href="<?= e(url('catatan')) ?>">▤ <span>Catat Pelanggaran</span></a>
<?php endif; ?>
<div class="side-label">LAPORAN</div>
<a href="<?= e(url('laporanharian')) ?>">◷ <span>Laporan Harian</span></a>
<a href="<?= e(url('laporanbulanan')) ?>">▥ <span>Laporan Bulanan</span></a>
<a href="<?= e(url('laporantahunan')) ?>">▧ <span>Laporan Tahunan</span></a>
<?php else: ?>
<a href="<?= e(url('aturan')) ?>">⚑ <span>Daftar Tata Tertib</span></a>
<a href="<?= e(url('catatan')) ?>">▤ <span>Riwayat Pelanggaran</span></a>
<?php endif; ?>
<div class="sidebar-bottom"><span class="sidebar-dot"></span><span><?= currentStudent()?'Portal Siswa':(currentUser()['role']==='admin'?'Administrator':'Petugas Sekolah') ?></span></div>
</aside>
