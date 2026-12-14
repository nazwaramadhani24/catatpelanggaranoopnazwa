<?php
namespace App\Models;
class Kategori extends BaseModel {
    public function all(){return parent::fetchAll("SELECT k.*, (SELECT COUNT(*) FROM pelanggaran p WHERE p.kategoriid=k.id) jumlah_pelanggaran FROM kategori k ORDER BY nama");}
    public function find($id){return parent::fetchOne("SELECT * FROM kategori WHERE id=?","i",[(int)$id]);}
    public function create($d){return parent::execute("INSERT INTO kategori(nama,deskripsi) VALUES(?,?)","ss",[$d['nama'],$d['deskripsi']]);}
    public function update($id,$d){return parent::execute("UPDATE kategori SET nama=?,deskripsi=? WHERE id=?","ssi",[$d['nama'],$d['deskripsi'],(int)$id]);}
    public function delete($id){return parent::execute("DELETE FROM kategori WHERE id=?","i",[(int)$id]);}
}
