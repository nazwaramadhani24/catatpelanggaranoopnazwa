<?php
namespace App\Controllers;
use App\Models\User;
class UserController extends BaseCrudController {
 public function __construct($db){$this->db=$db;$this->model=new User($db);$this->title='Manajemen Pengguna';$this->singular='Pengguna';$this->fields=[['name'=>'nama','label'=>'Nama lengkap','type'=>'text','required'=>true],['name'=>'username','label'=>'Username','type'=>'text','required'=>true],['name'=>'password','label'=>'Password','type'=>'password','required'=>true,'optional_edit'=>true],['name'=>'role','label'=>'Hak akses','type'=>'select','required'=>true,'options'=>['admin'=>'Admin','petugas'=>'Petugas']]];}
 protected function pageKey(){return 'user';}
 protected function staff(){\requireAdmin();}
 protected function input(){ $d=parent::input(); if($d['role']!=='admin' && $d['role']!=='petugas') throw new \Exception('Hak akses tidak valid.'); return $d;}
}
