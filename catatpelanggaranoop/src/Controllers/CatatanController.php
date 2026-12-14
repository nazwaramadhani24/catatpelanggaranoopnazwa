<?php
namespace App\Controllers;
use App\Models\Catatan;
class CatatanController extends BaseCrudController {
 public function __construct($db){$this->db=$db;$this->model=new Catatan($db);$this->title='Catatan Pelanggaran';$this->singular='Catatan';$this->fields=[['name'=>'siswaid','label'=>'Siswa','type'=>'select','required'=>true,'options_key'=>'students'],['name'=>'pelanggaranid','label'=>'Jenis pelanggaran','type'=>'select','required'=>true,'options_key'=>'violations'],['name'=>'tanggal','label'=>'Tanggal kejadian','type'=>'date','required'=>true],['name'=>'keterangan','label'=>'Keterangan','type'=>'textarea']];}
 protected function pageKey(){return 'catatan';}
 protected function extraData(){return ['students'=>$this->model->students(),'violations'=>$this->model->violations()];}
 public function create(){ $this->staff(); \render('Catatan/create',['title'=>'Tambah Catatan Pelanggaran','extra'=>$this->extraData()]); }
 public function storeAction(){ $this->staff(); $d=[]; foreach(['nama_siswa','nis_baru','kelas_baru','jk_baru','pelanggaranid','tanggal','keterangan'] as $k){$d[$k]=trim($_POST[$k]??'');} try { foreach(['nama_siswa'=>'Nama siswa','nis_baru'=>'NIS','kelas_baru'=>'Kelas','jk_baru'=>'Jenis kelamin','pelanggaranid'=>'Jenis pelanggaran','tanggal'=>'Tanggal kejadian'] as $k=>$label){if($d[$k]==='') throw new \Exception($label.' wajib diisi.');} if(!in_array($d['jk_baru'],['L','P'],true)) throw new \Exception('Jenis kelamin tidak valid.'); $this->model->createWithStudent($d, (int)\currentUser()['id']); \flash('success','Data siswa dan catatan pelanggaran berhasil disimpan.'); } catch(\Throwable $e){ \flash('danger','Gagal menyimpan catatan: '.$e->getMessage()); } \redirect($this->pageKey()); }
 protected function store(){ $this->staff();$d=$this->input();try{$this->validate($d);$this->model->create($d,\currentUser()['id']);\flash('success','Catatan pelanggaran berhasil ditambahkan.');}catch(\Throwable $e){\flash('danger','Gagal menyimpan catatan: '.$e->getMessage());}\redirect($this->pageKey());}
 protected function update(){ $this->staff();$id=(int)($_POST['id']??0);$d=$this->input();try{$this->validate($d,true);$this->model->update($id,$d);\flash('success','Catatan berhasil diperbarui.');}catch(\Throwable $e){\flash('danger','Gagal memperbarui catatan: '.$e->getMessage());}redirect($this->pageKey());}
 public function index(){
   if(\currentStudent()){ $sid=(int)\currentStudent()['id']; $rows=$sid>0?$this->model->byStudent($sid):[]; $aturan=(new \App\Models\Pelanggaran($this->db))->all(); \render('Catatan/student',['rows'=>$rows,'aturan'=>$aturan]); return; }
   $this->staff();$rows=$this->model->all();\render('Crud/index',['title'=>$this->title,'singular'=>$this->singular,'rows'=>$rows,'fields'=>$this->fields,'page'=>$this->pageKey()]);
 }
}
