<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url($page, $params = []) { return 'index.php?' . http_build_query(array_merge(['page'=>$page], $params)); }
function redirect($page, $params = []) { header('Location: ' . url($page, $params)); exit; }
function flash($type, $message) { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function getFlash() { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function csrfToken() { if (empty($_SESSION['_token'])) $_SESSION['_token'] = bin2hex(random_bytes(32)); return $_SESSION['_token']; }
function csrfField() { return '<input type="hidden" name="_token" value="'.e(csrfToken()).'">'; }
function verifyCsrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['_token'] ?? '', $_POST['_token'] ?? '')) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}
function currentUser() { return $_SESSION['user'] ?? null; }
function currentStudent() { return $_SESSION['siswa'] ?? null; }
function requireStaff() { if (!currentUser()) redirect('loginuser'); }
function requireAdmin() { requireStaff(); if ((currentUser()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Akses hanya untuk admin.'); } }
function requireStudent() { if (!currentStudent()) redirect('loginsiswa'); }
function canManage() { return (bool)currentUser(); }
function render($view, $data = []) {
    extract($data);
    require __DIR__ . '/../../views/' . $view . '.php';
}
function moneyDate($date) { return $date ? date('d-m-Y', strtotime($date)) : '-'; }
