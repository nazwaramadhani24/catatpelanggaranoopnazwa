<?php
namespace App\Controllers;
abstract class BaseCrudController {
    protected $db,$model,$title,$singular,$fields=[];
    protected function staff(){ \requireStaff(); }
    protected function listPage(){ $this->staff(); $rows=$this->model->all(); \render('Crud/index',['title'=>$this->title,'singular'=>$this->singular,'rows'=>$rows,'fields'=>$this->fields,'page'=>$this->pageKey()]); }
    protected function createPage(){ $this->staff(); $row=[]; $extra=$this->extraData(); \render('Crud/form',['title'=>'Tambah '.$this->singular,'row'=>$row,'fields'=>$this->fields,'page'=>$this->pageKey(),'extra'=>$extra,'action'=>'store']); }
    protected function store(){ $this->staff(); $d=$this->input(); try{$this->validate($d); $this->model->create($d); \flash('success',$this->singular.' berhasil ditambahkan.');}catch(\Throwable $e){\flash('danger','Gagal menyimpan data: '.$e->getMessage());} \redirect($this->pageKey()); }
    protected function editPage(){ $this->staff(); $id=(int)($_GET['id']??0); $row=$this->model->find($id); if(!$row) \redirect($this->pageKey()); \render('Crud/form',['title'=>'Edit '.$this->singular,'row'=>$row,'fields'=>$this->fields,'page'=>$this->pageKey(),'extra'=>$this->extraData(),'action'=>'update','id'=>$id]); }
    protected function update(){ $this->staff(); $id=(int)($_POST['id']??0); $d=$this->input(); try{$this->validate($d,true); $this->model->update($id,$d); \flash('success',$this->singular.' berhasil diperbarui.');}catch(\Throwable $e){\flash('danger','Gagal memperbarui data: '.$e->getMessage());} \redirect($this->pageKey()); }
    protected function delete(){ $this->staff(); try{$this->model->delete((int)($_POST['id']??0)); \flash('success',$this->singular.' berhasil dihapus.');}catch(\Throwable $e){\flash('danger','Data tidak dapat dihapus karena masih digunakan atau terjadi kesalahan.');} \redirect($this->pageKey()); }
    protected function input(){ $d=[]; foreach($this->fields as $f){$k=$f['name']; $d[$k]=trim($_POST[$k]??'');} return $d; }
    protected function validate($d,$edit=false){foreach($this->fields as $f){if(!empty($f['required']) && empty($d[$f['name']]) && !($edit && !empty($f['optional_edit']))) throw new \Exception($f['label'].' wajib diisi.');}}
    protected function extraData(){return [];}
    abstract protected function pageKey();
    public function index(){ $this->listPage(); }
    public function create(){ $this->createPage(); }
    public function storeAction(){ $this->store(); }
    public function edit(){ $this->editPage(); }
    public function updateAction(){ $this->update(); }
    public function deleteAction(){ $this->delete(); }
}
