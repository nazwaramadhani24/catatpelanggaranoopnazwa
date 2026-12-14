<footer class="site-footer">
    <div class="footer-inner">
        <div>
            <h3>✦ RuangTertib</h3>
            <p>Aplikasi pencatatan dan pemantauan kedisiplinan siswa melalui data pelanggaran dan poin.</p>
        </div>
        <div>
            <h4>Informasi Aplikasi</h4>
            <a href="<?= e(url('tentang')) ?>">Tentang aplikasi</a>
            <a href="<?= e(url('fitur')) ?>">Fitur aplikasi</a>
            <a href="<?= e(url('cara-kerja')) ?>">Cara kerja</a>
            <a href="<?= e(url('kontak')) ?>">Kontak</a>
        </div>
        <div>
            <h4>Masuk Aplikasi</h4>
            <a href="<?= e(url('loginuser')) ?>">Admin / Petugas</a>
            <a href="<?= e(url('loginsiswa')) ?>">Siswa</a>
        </div>
    </div>
    <div class="copyright">© <?= date('Y') ?> RuangTertib · Student Discipline System</div>
</footer>
<script src="<?= e($basePath ?? '') ?>/assets/js/app.js"></script>
</body>
</html>
