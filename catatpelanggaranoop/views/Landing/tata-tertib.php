<?php $activePage='tata-tertib'; require __DIR__.'/../component/landing/navbar.php'; ?>
<main class="catalog-page"><section class="catalog-heading"><span class="eyebrow blue">PEDOMAN KEDISIPLINAN</span><h1>Tata Tertib &amp; Tingkatan Sanksi</h1><p>Setiap pelanggaran memiliki nilai poin. Poin diakumulasikan sebagai bahan pembinaan dan evaluasi kedisiplinan siswa.</p></section>
<section class="sanction-list">
 <article class="sanction-item"><span class="sanction-status safe">Aman</span><strong>0 poin</strong><p>Tidak ada pelanggaran.</p></article>
 <article class="sanction-item"><span class="sanction-status attention">Perhatian</span><strong>1–24 poin</strong><p>Teguran lisan oleh wali kelas.</p></article>
 <article class="sanction-item"><span class="sanction-status warning">Peringatan</span><strong>25–49 poin</strong><p>Surat peringatan dan pemanggilan siswa.</p></article>
 <article class="sanction-item"><span class="sanction-status coaching">Pembinaan</span><strong>50–74 poin</strong><p>Pembinaan oleh BK dan pemanggilan orang tua.</p></article>
 <article class="sanction-item"><span class="sanction-status serious">Sanksi Berat</span><strong>75+ poin</strong><p>Penanganan lanjutan sesuai kebijakan sekolah.</p></article>
</section><p class="sanction-note">Catatan: Tingkatan poin dan tindak lanjut di atas merupakan contoh acuan dari aplikasi referensi. Sekolah dapat menyesuaikannya dengan kebijakan tata tertib yang berlaku.</p><div class="catalog-cta"><a class="btn btn-primary" href="<?= e(url('peraturan')) ?>">Lihat Daftar Peraturan</a></div></main>
<?php require __DIR__.'/../component/landing/footer.php'; ?>
