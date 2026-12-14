<?php
require_once __DIR__ . '/src/Support/helpers.php';
require_once __DIR__ . '/koneksi.php';
if (!currentUser() || (currentUser()['role'] ?? '') !== 'admin') { redirect('loginuser'); }
$done = false;
$count = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $result = $koneksi->query("SELECT id, nis FROM siswa");
    $stmt = $koneksi->prepare("UPDATE siswa SET password = ? WHERE id = ?");
    while ($row = $result->fetch_assoc()) {
        $hash = password_hash($row['nis'], PASSWORD_DEFAULT);
        $id = (int) $row['id'];
        $stmt->bind_param('si', $hash, $id);
        $stmt->execute();
        $count++;
    }
    $stmt->close();
    $done = true;
}
$total = (int) $koneksi->query("SELECT COUNT(*) n FROM siswa")->fetch_assoc()['n'];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Atur Password Siswa</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="internal-body"><main class="auth-wrap"><section class="auth-card"><a class="back-link" href="index.php">← Kembali ke aplikasi</a><div class="auth-logo">♧</div><h1>Atur Password Siswa</h1><?php if ($done): ?><div class="alert success">Berhasil! Password <?= $count ?> siswa sekarang sama dengan NIS masing-masing.</div><p>Contoh: NIS 1001, password 1001. Demi keamanan, hapus file <b>reset_password_siswa.php</b> dari folder aplikasi sekarang.</p><?php else: ?><p>Fitur ini akan mengatur ulang password seluruh siswa menjadi NIS masing-masing. Siswa yang sudah memiliki password khusus juga akan diubah.</p><div class="alert danger">Jumlah akun siswa yang akan diubah: <b><?= $total ?></b></div><form method="post"><?= csrfField() ?><button class="btn btn-primary full" type="submit" onclick="return confirm('Yakin mengubah password seluruh siswa menjadi NIS?')">Atur password seluruh siswa</button></form><?php endif; ?></section></main></body></html>
