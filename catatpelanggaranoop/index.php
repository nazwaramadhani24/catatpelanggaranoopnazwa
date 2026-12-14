<?php
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) require_once $file;
    });
}
require_once __DIR__ . '/src/Support/helpers.php';
require_once __DIR__ . '/koneksi.php';
verifyCsrf();

use App\Controllers\LandingController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;
use App\Controllers\SiswaController;
use App\Controllers\KategoriController;
use App\Controllers\PelanggaranController;
use App\Controllers\CatatanController;
use App\Controllers\LaporanController;

$page = $_GET['page'] ?? 'home';
$auth = new AuthController($koneksi);
$routes = [
 'home' => [new LandingController(),'index'],
 'tentang' => [new LandingController(),'tentang'],
 'fitur' => [new LandingController(),'fitur'],
 'cara-kerja' => [new LandingController(),'caraKerja'],
 'kontak' => [new LandingController(),'kontak'],
 'tatib' => [new LandingController(),'tataTertib'],
 'peraturan' => [new PelanggaranController($koneksi),'aturan'],
 'detailperaturan' => [new PelanggaranController($koneksi),'detailAturan'],
 'daftarkategori' => [new KategoriController($koneksi),'katalog'],
 'loginuser' => [$auth,'loginUser'], 'loginsiswa' => [$auth,'loginSiswa'], 'logout' => [$auth,'logout'],
 'dashboard' => [new DashboardController($koneksi),'index'],
 'user' => [new UserController($koneksi),'index'], 'usercreate' => [new UserController($koneksi),'create'],
 'userstore' => [new UserController($koneksi),'storeAction'], 'useredit' => [new UserController($koneksi),'edit'],
 'userupdate' => [new UserController($koneksi),'updateAction'], 'userdelete' => [new UserController($koneksi),'deleteAction'],
 'siswa' => [new SiswaController($koneksi),'index'], 'siswacreate' => [new SiswaController($koneksi),'create'],
 'siswastore' => [new SiswaController($koneksi),'storeAction'], 'siswaedit' => [new SiswaController($koneksi),'edit'],
 'siswaupdate' => [new SiswaController($koneksi),'updateAction'], 'siswadelete' => [new SiswaController($koneksi),'deleteAction'],
 'kategori' => [new KategoriController($koneksi),'index'], 'kategoricreate' => [new KategoriController($koneksi),'create'],
 'kategoristore' => [new KategoriController($koneksi),'storeAction'], 'kategoriedit' => [new KategoriController($koneksi),'edit'],
 'kategoriupdate' => [new KategoriController($koneksi),'updateAction'], 'kategoridelete' => [new KategoriController($koneksi),'deleteAction'],
 'aturan' => [new PelanggaranController($koneksi),'aturan'],
 'pelanggaran' => [new PelanggaranController($koneksi),'index'], 'pelanggarancreate' => [new PelanggaranController($koneksi),'create'],
 'pelanggaranstore' => [new PelanggaranController($koneksi),'storeAction'], 'pelanggaranedit' => [new PelanggaranController($koneksi),'edit'],
 'pelanggaranupdate' => [new PelanggaranController($koneksi),'updateAction'], 'pelanggarandelete' => [new PelanggaranController($koneksi),'deleteAction'],
 'catatan' => [new CatatanController($koneksi),'index'], 'catatancreate' => [new CatatanController($koneksi),'create'],
 'catatanstore' => [new CatatanController($koneksi),'storeAction'], 'catatanedit' => [new CatatanController($koneksi),'edit'],
 'catatanupdate' => [new CatatanController($koneksi),'updateAction'], 'catatandelete' => [new CatatanController($koneksi),'deleteAction'],
 'laporanharian' => [new LaporanController($koneksi),'harian'], 'laporanbulanan' => [new LaporanController($koneksi),'bulanan'],
 'laporantahunan' => [new LaporanController($koneksi),'tahunan']
];
$routes['kategoridelete']=[new KategoriController($koneksi),'deleteAction'];

if (isset($routes[$page]) && is_array($routes[$page])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !in_array($page,['loginuser','loginsiswa'],true)) {
        // CSRF sudah diperiksa di awal.
    }
    call_user_func($routes[$page]);
} else {
    http_response_code(404);
    render('errors/404');
}
