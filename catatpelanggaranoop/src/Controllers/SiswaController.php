<?php
namespace App\Controllers;
use App\Models\Siswa;
class SiswaController extends BaseCrudController {
 public function __construct($db){$this->db=$db;$this->model=new Siswa($db);$this->title='Data Siswa';$this->singular='Siswa';$this->fields=[['name'=>'nis','label'=>'NIS','type'=>'text','required'=>true],['name'=>'nama','label'=>'Nama siswa','type'=>'text','required'=>true],['name'=>'kelas','label'=>'Kelas','type'=>'text','required'=>true],['name'=>'jk','label'=>'Jenis kelamin','type'=>'select','required'=>true,'options'=>['L'=>'Laki-laki','P'=>'Perempuan']]];}
 protected function pageKey(){return 'siswa';}
 protected function staff(){\requireStaff();}
 public function index(){ $this->staff(); $rows=$this->model->all(); $readonly=(currentUser()['role']??'')!=='admin'; \render('Crud/index',['title'=>$this->title,'singular'=>$this->singular,'rows'=>$rows,'fields'=>$this->fields,'page'=>$this->pageKey(),'readonly'=>$readonly]); }
 public function create(){\requireAdmin(); parent::create();}
 public function storeAction(){\requireAdmin(); parent::storeAction();}
 public function edit(){\requireAdmin(); parent::edit();}
 public function updateAction(){\requireAdmin(); parent::updateAction();}
 public function deleteAction(){\requireAdmin(); parent::deleteAction();}
}
