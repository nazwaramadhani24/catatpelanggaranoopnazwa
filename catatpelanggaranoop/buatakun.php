<?php
require_once __DIR__ . '/koneksi.php';
$akun = [
    ['nama' => 'Administrator', 'username' => 'admin', 'password' => 'admin1234', 'role' => 'admin'],
    ['nama' => 'Petugas Sekolah', 'username' => 'petugas', 'password' => 'petugas1234', 'role' => 'petugas']
];
$stmt = $koneksi->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE nama=VALUES(nama), password=VALUES(password), role=VALUES(role)");
foreach ($akun as $data) {
    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt->bind_param('ssss', $data['nama'], $data['username'], $hash, $data['role']);
    $stmt->execute();
    echo 'Akun ' . htmlspecialchars($data['username'], ENT_QUOTES, 'UTF-8') . ' siap digunakan.<br>';
}
$stmt->close();
$koneksi->close();
echo '<br>Login Admin: admin / admin1234<br>Login Petugas: petugas / petugas1234<br><b>Hapus file buatakun.php setelah selesai.</b>';
