<?php require __DIR__ . '/../component/landing/navbar.php'; ?>
<main>
    <section class="hero home-only-hero">
        <div class="hero-copy">
            <span class="eyebrow blue">SISTEM INFORMASI KEDISIPLINAN SISWA</span>
            <h1>Selamat Datang di <span>RuangTertib</span></h1>
            <p>Aplikasi berbasis web untuk membantu sekolah mencatat, mengelola, dan memantau pelanggaran siswa beserta poinnya secara terstruktur.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('tentang')) ?>">Kenali Aplikasi</a>
                <a class="btn btn-light" href="<?= e(url('loginsiswa')) ?>">Login Siswa</a>
                <a class="btn btn-light" href="<?= e(url('aturan')) ?>">Lihat Tata Tertib</a>
            </div>
            <div class="hero-note">Data siswa • Catatan pelanggaran • Poin • Laporan</div>
        </div>
        <div class="hero-art" aria-label="Ilustrasi fitur aplikasi">
            <div class="mock-window">
                <div class="mock-top"><i></i><i></i><i></i><b>RuangTertib</b></div>
                <div class="mock-stats">
                    <div><small>Data siswa</small><strong>🎓</strong></div>
                    <div><small>Catatan</small><strong>📝</strong></div>
                </div>
                <div class="mock-row"><span class="mock-icon">🎓</span><div><b>Data siswa</b><small>Data siswa tersimpan rapi</small></div><em>✓</em></div>
                <div class="mock-row"><span class="mock-icon">⚠️</span><div><b>Jenis pelanggaran</b><small>Kategori dan poin</small></div><em>✓</em></div>
                <div class="mock-row"><span class="mock-icon">📊</span><div><b>Laporan</b><small>Rekap catatan pelanggaran</small></div><em>✓</em></div>
            </div>
            <div class="hero-float">✓ Pencatatan lebih terstruktur</div>
        </div>
    </section>

    <section class="home-shortcuts">
        <div class="section-head">
            <span class="eyebrow blue">JELAJAHI APLIKASI</span>
            <h2>Kenali Sistem RuangTertib</h2>
            <p>Pilih informasi yang ingin kamu ketahui. Setiap menu akan membuka halaman penjelasannya sendiri.</p>
        </div>
        <div class="shortcut-grid">
            <a class="shortcut-card" href="<?= e(url('tentang')) ?>"><span>📘</span><b>Tentang Aplikasi</b><small>Penjelasan dan tujuan aplikasi</small><em>Pelajari →</em></a>
            <a class="shortcut-card" href="<?= e(url('fitur')) ?>"><span>🧩</span><b>Fitur Aplikasi</b><small>Kenali menu dan fungsi yang tersedia</small><em>Lihat fitur →</em></a>
            <a class="shortcut-card" href="<?= e(url('cara-kerja')) ?>"><span>📝</span><b>Cara Penggunaan</b><small>Panduan penggunaan aplikasi</small><em>Baca panduan →</em></a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../component/landing/footer.php'; ?>
