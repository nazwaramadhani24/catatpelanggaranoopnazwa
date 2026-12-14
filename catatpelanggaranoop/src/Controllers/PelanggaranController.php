<?php
namespace App\Controllers;
use App\Models\Pelanggaran;
class PelanggaranController extends BaseCrudController {
 public function __construct($db){$this->db=$db;$this->model=new Pelanggaran($db);$this->title='Jenis Pelanggaran';$this->singular='Jenis pelanggaran';$this->fields=[['name'=>'kategoriid','label'=>'Kategori','type'=>'select','required'=>true,'options_key'=>'categories'],['name'=>'nama','label'=>'Nama pelanggaran','type'=>'text','required'=>true],['name'=>'poin','label'=>'Poin','type'=>'number','required'=>true],['name'=>'deskripsi','label'=>'Deskripsi','type'=>'textarea']];}
 protected function staff(){\requireAdmin();}
 public function aturan(){
  $q=trim($_GET['q']??'');
  $rows=$this->model->all();
  if($q!==''){
   $needle=function_exists('mb_strtolower')?mb_strtolower($q):strtolower($q);
   $rows=array_values(array_filter($rows,function($r)use($needle){
    $hay=(function_exists('mb_strtolower')?mb_strtolower(($r['nama']??'').' '.($r['namakategori']??'').' '.($r['deskripsi']??'')):strtolower(($r['nama']??'').' '.($r['namakategori']??'').' '.($r['deskripsi']??'')));
    return strpos($hay,$needle)!==false;
   }));
  }
  \render('Pelanggaran/aturan',['rows'=>$rows,'q'=>$q]);
 }
 public function detailAturan(){
  $id=(int)($_GET['id']??0);
  $row=$this->model->findWithCategory($id);
  if(!$row){http_response_code(404); \render('errors/404'); return;}
  \render('Pelanggaran/detail-aturan',['row'=>$row]);
 }

 protected function pageKey(){return 'pelanggaran';}
 protected function extraData(){return ['categories'=>$this->model->categories()];}
}
