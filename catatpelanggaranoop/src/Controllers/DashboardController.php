<?php
namespace App\Controllers;
use App\Models\Catatan;
use App\Models\Pelanggaran;
class DashboardController {
 private $db;
 public function __construct($db){$this->db=$db;}
 public function index(){
  if(!\currentUser() && !\currentStudent()) \redirect('home');
  $m=new Catatan($this->db);$student=\currentStudent();
  $rows=$student?((int)$student['id']>0?$m->byStudent($student['id']):[]):$m->all();
  $latest=array_slice($rows,0,7);
  $data=['student'=>$student,'latest'=>$latest,'totalPoin'=>$student?((int)$student['id']>0?$m->totalPoin($student['id']):0):$m->totalPoin(),'totalCatatan'=>$student?count($rows):$m->countAll()];
  if($student) $data['aturan']=(new Pelanggaran($this->db))->all();
  if(!$student){
   $data['totalSiswa']=(int)$this->db->query("SELECT COUNT(*) n FROM siswa")->fetch_assoc()['n'];
   $data['totalKategori']=(int)$this->db->query("SELECT COUNT(*) n FROM kategori")->fetch_assoc()['n'];
   $data['totalJenis']=(int)$this->db->query("SELECT COUNT(*) n FROM pelanggaran")->fetch_assoc()['n'];
  }
  \render('Dashboard/index',$data);
 }
}
