<?php
namespace App\Controllers;
use App\Models\User;
use App\Models\Siswa;
class AuthController {
 private $db;
 public function __construct($db){$this->db=$db;}
 public function loginUser(){
  if(\currentUser() || \currentStudent()) \redirect('dashboard');
  $error='';
  if($_SERVER['REQUEST_METHOD']==='POST'){
   $u=trim($_POST['username']??'');$p=$_POST['password']??'';
   $user=(new User($this->db))->byUsername($u);
   if($user && (password_verify($p,$user['password']) || hash_equals((string)$user['password'],$p))){
    if (!password_get_info($user['password'])['algo']) {
     $st=$this->db->prepare("UPDATE users SET password=? WHERE id=?"); $hash=password_hash($p,PASSWORD_DEFAULT); $st->bind_param("si",$hash,$user['id']); $st->execute(); $st->close();
    }
    session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$user['id'],'nama'=>$user['nama'],'username'=>$user['username'],'role'=>$user['role']];
    unset($_SESSION['siswa']);\redirect('dashboard');
   } $error='Username atau password salah.';
  }
  \render('Auth/loginuser',['error'=>$error]);
 }
 public function loginSiswa(){
  if(\currentStudent() || \currentUser()) \redirect('catatan');
  $error='';
  if($_SERVER['REQUEST_METHOD']==='POST'){
   $nama=trim($_POST['nama']??'');
   $kelas=trim($_POST['kelas']??'');
   if($nama==='' || $kelas===''){
    $error='Nama lengkap dan kelas wajib diisi.';
   } else {
    // Login siswa tidak memerlukan akun atau password. Jika belum ada di
    // master siswa, siswa tetap dapat membaca tata tertib; catatan pribadi
    // baru muncul setelah identitasnya terhubung dengan data Petugas.
    $s=(new Siswa($this->db))->byNamaKelas($nama,$kelas);
    session_regenerate_id(true);
    $_SESSION['siswa']=[
     'id'=>$s ? (int)$s['id'] : 0,
     'nis'=>$s['nis'] ?? '',
     'nama'=>$s['nama'] ?? $nama,
     'kelas'=>$s['kelas'] ?? $kelas,
     'terdaftar'=>(bool)$s
    ];
    unset($_SESSION['user']);
    \redirect('catatan');
   }
  }
  \render('Auth/loginsiswa',['error'=>$error]);
 }
 public function logout(){$_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);}session_destroy();header('Location: index.php');exit;}
}
