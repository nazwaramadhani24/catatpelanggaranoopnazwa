<?php
namespace App\Models;
class Pelanggaran extends BaseModel {
    public function all(){return parent::fetchAll("SELECT p.*,k.nama namakategori FROM pelanggaran p JOIN kategori k ON k.id=p.kategoriid ORDER BY k.nama,p.nama");}
    public function find($id){return parent::fetchOne("SELECT * FROM pelanggaran WHERE id=?","i",[(int)$id]);}
    public function findWithCategory($id){return parent::fetchOne("SELECT p.*,k.nama namakategori FROM pelanggaran p JOIN kategori k ON k.id=p.kategoriid WHERE p.id=?","i",[(int)$id]);}
    public function categories(){return parent::fetchAll("SELECT * FROM kategori ORDER BY nama");}
    public function create($d){return parent::execute("INSERT INTO pelanggaran(kategoriid,nama,poin,deskripsi) VALUES(?,?,?,?)","isis",[(int)$d['kategoriid'],$d['nama'],(int)$d['poin'],$d['deskripsi']]);}
    public function update($id,$d){return parent::execute("UPDATE pelanggaran SET kategoriid=?,nama=?,poin=?,deskripsi=? WHERE id=?","isisi",[(int)$d['kategoriid'],$d['nama'],(int)$d['poin'],$d['deskripsi'],(int)$id]);}
    public function delete($id){return parent::execute("DELETE FROM pelanggaran WHERE id=?","i",[(int)$id]);}
}
