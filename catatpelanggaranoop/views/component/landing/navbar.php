<?php
$activePage = $activePage ?? 'home';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($basePath === '/') $basePath = '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RuangTertib - Sistem informasi kedisiplinan siswa.">
    <title>RuangTertib — Sistem Kedisiplinan Siswa</title>
    <link rel="stylesheet" href="<?= e($basePath) ?>/assets/css/style.css?v=23">
</head>
<body>
<header class="site-nav">
    <a class="brand" href="<?= e(url('home')) ?>"><span class="brand-mark">✦</span> RuangTertib</a>
    <nav aria-label="Navigasi utama">
        <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(url('home')) ?>">Beranda</a>
        <a class="<?= $activePage === 'peraturan' ? 'active' : '' ?>" href="<?= e(url('peraturan')) ?>">Peraturan</a>
        <a class="<?= $activePage === 'kategori' ? 'active' : '' ?>" href="<?= e(url('daftarkategori')) ?>">Kategori</a>
        <a class="<?= $activePage === 'tata-tertib' ? 'active' : '' ?>" href="<?= e(url('tatib')) ?>">Tata Tertib</a>
        <a class="<?= $activePage === 'tentang' ? 'active' : '' ?>" href="<?= e(url('tentang')) ?>">Tentang</a>
        <a class="<?= $activePage === 'kontak' ? 'active' : '' ?>" href="<?= e(url('kontak')) ?>">Kontak</a>
        <a class="nav-login" href="<?= e(url('loginuser')) ?>">Login Admin / Petugas</a>
        <a class="nav-student" href="<?= e(url('loginsiswa')) ?>">Login Siswa</a>
    </nav>
</header>
