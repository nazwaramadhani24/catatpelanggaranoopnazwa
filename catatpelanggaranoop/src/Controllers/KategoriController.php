<?php
namespace App\Controllers;
use App\Models\Kategori;
class KategoriController extends BaseCrudController {
 public function __construct($db){$this->db=$db;$this->model=new Kategori($db);$this->title='Kategori Pelanggaran';$this->singular='Kategori';$this->fields=[['name'=>'nama','label'=>'Nama kategori','type'=>'text','required'=>true],['name'=>'deskripsi','label'=>'Deskripsi','type'=>'textarea']];}
 public function katalog(){\render('Kategori/katalog',['rows'=>$this->model->all()]);}
 protected function staff(){\requireAdmin();}
 protected function pageKey(){return 'kategori';}
}
