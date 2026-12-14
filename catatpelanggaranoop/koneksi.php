<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli("localhost", "root", "", "catatanpelanggaranoop");
    $koneksi->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Koneksi database gagal. Pastikan MySQL aktif dan database catatanpelanggaranoop sudah dibuat. Periksa koneksi.php.");
}
