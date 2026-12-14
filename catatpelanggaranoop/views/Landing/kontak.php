<?php $activePage='kontak'; require __DIR__ . '/../component/landing/navbar.php'; ?>
<main>
    <section class="info-hero">
        <span class="eyebrow">KONTAK & BANTUAN</span>
        <h1>Butuh Bantuan Menggunakan Aplikasi?</h1>
        <p>Temukan pihak yang tepat untuk membantu masalah akun, data siswa, atau pencatatan pelanggaran.</p>
    </section>
    <section class="section">
        <div class="info-columns contact-cards">
            <article><span>🛡️</span><h3>Admin Aplikasi</h3><p>Hubungi admin sekolah untuk bantuan akun pengguna, hak akses, dan pengelolaan data aplikasi.</p><a href="<?= e(url('loginuser')) ?>">Login Admin →</a></article>
            <article><span>🧑‍💼</span><h3>Petugas Kesiswaan</h3><p>Hubungi petugas kesiswaan untuk informasi pencatatan, koreksi, atau penjelasan pelanggaran.</p><a href="<?= e(url('loginuser')) ?>">Login Petugas →</a></article>
            <article><span>🎓</span><h3>Siswa</h3><p>Jika ada pertanyaan tentang riwayat atau poin pelanggaran, hubungi petugas sekolah yang bertanggung jawab.</p><a href="<?= e(url('loginsiswa')) ?>">Login Siswa →</a></article>
        </div>
        <p class="contact-disclaimer">Informasi kontak langsung seperti nomor telepon dan alamat sekolah dapat ditambahkan oleh pengelola aplikasi.</p>
    </section>
</main>
<?php require __DIR__ . '/../component/landing/footer.php'; ?>
