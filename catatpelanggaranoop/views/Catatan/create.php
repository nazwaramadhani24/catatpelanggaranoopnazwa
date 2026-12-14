<?php require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; $f=getFlash(); ?>
<div class="app-layout"><?php require __DIR__.'/../component/user/sidebar.php'; ?><main class="app-main">
<div class="page-heading"><div><span class="eyebrow blue">FORMULIR PENCATATAN</span><h1>Tambah Pelanggaran Siswa</h1><p>Petugas dapat memasukkan siswa yang belum terdaftar sekaligus mencatat pelanggarannya.</p></div><a class="btn btn-light" href="<?= e(url('catatan')) ?>">← Kembali</a></div>
<?php if($f): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endif; ?>
<div class="guide-note" style="margin:0 0 18px">Isi identitas siswa di bawah ini. Jika NIS sudah terdaftar dengan nama yang sama, catatan akan ditambahkan ke data siswa tersebut. Jika NIS belum terdaftar, data siswa baru otomatis dibuat.</div>
<div class="panel form-panel"><form method="post" action="<?= e(url('catatanstore')) ?>"><?= csrfField() ?>
<h3 style="margin:0 0 16px">Identitas Siswa</h3><div class="form-grid">
<div class="field"><label for="nama_siswa">Nama siswa *</label><input id="nama_siswa" name="nama_siswa" type="text" required maxlength="100" placeholder="Ketik nama siswa"></div>
<div class="field"><label for="nis_baru">NIS *</label><input id="nis_baru" name="nis_baru" type="text" required maxlength="20" placeholder="Masukkan NIS siswa"></div>
<div class="field"><label for="kelas_baru">Kelas *</label><input id="kelas_baru" name="kelas_baru" type="text" required maxlength="30" placeholder="Contoh: XI RPL 1"></div>
<div class="field"><label for="jk_baru">Jenis kelamin *</label><select id="jk_baru" name="jk_baru" required><option value="">-- Pilih --</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
</div><hr style="margin:24px 0;border:0;border-top:1px solid #e5eaf2"><h3 style="margin:0 0 16px">Detail Pelanggaran</h3><div class="form-grid">
<div class="field wide"><label for="pelanggaranid">Jenis pelanggaran *</label><select id="pelanggaranid" name="pelanggaranid" required><option value="">-- Pilih jenis pelanggaran --</option><?php foreach(($extra['violations']??[]) as $v): ?><option value="<?= (int)$v['id'] ?>"><?= e($v['namakategori'].' - '.$v['nama'].' ('.$v['poin'].' poin)') ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="tanggal">Tanggal kejadian *</label><input id="tanggal" name="tanggal" type="date" required value="<?= date('Y-m-d') ?>"></div>
<div class="field wide"><label for="keterangan">Keterangan</label><textarea id="keterangan" name="keterangan" rows="4" placeholder="Tambahkan keterangan jika diperlukan"></textarea></div>
</div><div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Data Pelanggaran</button><a class="btn btn-light" href="<?= e(url('catatan')) ?>">Batal</a></div></form></div>
<?php require __DIR__.'/../component/user/footer.php'; ?></main></div><?php require __DIR__.'/../component/footerjs.php'; ?>
