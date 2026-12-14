<?php require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; ?>
<div class="app-layout"><?php require __DIR__.'/../component/user/sidebar.php'; ?><main class="app-main">
<div class="page-heading"><div><span class="eyebrow blue">PENGELOLAAN DATA</span><h1><?= e($title) ?></h1><p>Kelola informasi <?= e(strtolower($title)) ?> pada aplikasi.</p></div><?php if(empty($readonly)): ?><a class="btn btn-primary" href="<?= e(url($page.'create')) ?>">＋ Tambah <?= e($singular) ?></a><?php endif; ?></div>
<?php if(!empty($readonly)): ?><div class="guide-note" style="margin:0 0 18px">Kamu masuk sebagai Petugas. Daftar siswa dapat dilihat untuk pencatatan, sedangkan perubahan data siswa dikelola oleh Admin.</div><?php endif; ?><?php $f=getFlash(); if($f): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endif; ?>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>No.</th>
<?php foreach($fields as $field): if($field['name']==='password')continue; ?><th><?= e($field['label']) ?></th><?php endforeach; ?><?php if(empty($readonly)): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody>
<?php if($rows): foreach($rows as $i=>$row): ?><tr><td><?= $i+1 ?></td>
<?php foreach($fields as $field): if($field['name']==='password')continue; $key=$field['name']; $value=$row[$key]??''; if($key==='kategoriid')$value=$row['namakategori']??$value; if($key==='siswaid')$value=($row['namasiswa']??'').' ('.($row['nis']??'').')'; if($key==='pelanggaranid')$value=$row['namapelanggaran']??$value; if($key==='tanggal')$value=moneyDate($value); if($key==='jk')$value=$value==='L'?'Laki-laki':'Perempuan'; if($key==='role')$value=ucfirst($value); if($key==='poin')$value=$value.' poin'; ?>
<td><?= e($value ?: '-') ?></td><?php endforeach; ?>
<?php if(empty($readonly)): ?><td class="actions"><a class="action edit" href="<?= e(url($page.'edit',['id'=>$row['id']])) ?>">Edit</a><form method="post" action="<?= e(url($page.'delete')) ?>" onsubmit="return confirm('Yakin ingin menghapus data ini?')"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="action delete" type="submit">Hapus</button></form></td><?php endif; ?></tr>
<?php endforeach; else: ?><tr><td colspan="<?= count($fields)+(empty($readonly)?2:1) ?>" class="empty">Belum ada data. Klik tombol Tambah untuk memasukkan data pertama.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/../component/user/footer.php'; ?></main></div><?php require __DIR__.'/../component/footerjs.php'; ?>
