<?php $activePage='fitur'; require __DIR__ . '/../component/landing/navbar.php'; ?>
<main>
    <section class="info-hero">
        <span class="eyebrow">FITUR APLIKASI</span>
        <h1>Fitur Pengelolaan Pelanggaran</h1>
        <p>Kenali fungsi setiap menu yang tersedia di dalam aplikasi Catatan Pelanggaran Siswa.</p>
    </section>
    <section class="section soft">
        <div class="feature-grid">
            <article class="feature"><span>👥</span><h3>Manajemen Pengguna</h3><p>Admin mengelola akun admin dan petugas beserta hak aksesnya.</p></article>
            <article class="feature"><span>🎓</span><h3>Data Siswa</h3><p>Menyimpan NIS, nama, kelas, jenis kelamin, dan akun siswa.</p></article>
            <article class="feature"><span>🗂️</span><h3>Kategori Pelanggaran</h3><p>Mengelompokkan jenis pelanggaran agar data lebih mudah dikelola.</p></article>
            <article class="feature"><span>⚠️</span><h3>Jenis Pelanggaran</h3><p>Mengatur nama pelanggaran, kategori, deskripsi, dan poin.</p></article>
            <article class="feature"><span>📝</span><h3>Catatan Pelanggaran</h3><p>Mencatat siswa, jenis pelanggaran, tanggal kejadian, keterangan, dan poin.</p></article>
            <article class="feature"><span>📈</span><h3>Laporan dan Rekap Poin</h3><p>Melihat catatan harian, bulanan, tahunan, serta jumlah poin pelanggaran.</p></article>
        </div>
    </section>
    <section class="section"><div class="section-head"><span class="eyebrow blue">HAK AKSES</span><h2>Fitur sesuai peran pengguna</h2><p>Setiap pengguna masuk melalui halaman login masing-masing.</p></div>
        <div class="info-columns">
            <article><span>🛡️</span><h3>Admin</h3><p>Mengelola akun pengguna, data siswa, kategori, jenis pelanggaran, catatan, dan laporan.</p></article>
            <article><span>🧑‍💼</span><h3>Petugas</h3><p>Mengelola data operasional dan mencatat pelanggaran siswa sesuai kewenangannya.</p></article>
            <article><span>🎓</span><h3>Siswa</h3><p>Melihat riwayat pelanggaran dan jumlah poin yang tercatat pada akunnya.</p></article>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../component/landing/footer.php'; ?>
