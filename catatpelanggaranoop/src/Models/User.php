<?php
namespace App\Models;
class User extends BaseModel {
    public function all(){return $this->allRows();}
    private function allRows(){return parent::fetchAll("SELECT id,nama,username,role,foto,dibuat FROM users ORDER BY id DESC");}
    public function find($id){return parent::fetchOne("SELECT * FROM users WHERE id=?","i",[(int)$id]);}
    public function byUsername($u){return parent::fetchOne("SELECT * FROM users WHERE username=?","s",[$u]);}
    public function create($d){return parent::execute("INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)","ssss",[$d['nama'],$d['username'],password_hash($d['password'],PASSWORD_DEFAULT),$d['role']]);}
    public function update($id,$d){$this->execute("UPDATE users SET nama=?,username=?,role=? WHERE id=?","sssi",[$d['nama'],$d['username'],$d['role'],(int)$id]); if(!empty($d['password'])) $this->execute("UPDATE users SET password=? WHERE id=?","si",[password_hash($d['password'],PASSWORD_DEFAULT),(int)$id]);}
    public function delete($id){return parent::execute("DELETE FROM users WHERE id=?","i",[(int)$id]);}
}
