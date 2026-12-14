<?php
namespace App\Models;
class Siswa extends BaseModel {
    public function all(){return parent::fetchAll("SELECT id,nis,nama,kelas,jk,foto,dibuat FROM siswa ORDER BY kelas,nama");}
    public function find($id){return parent::fetchOne("SELECT * FROM siswa WHERE id=?","i",[(int)$id]);}
    public function byNis($nis){return parent::fetchOne("SELECT * FROM siswa WHERE nis=?","s",[$nis]);}
    public function byNamaKelas($nama, $kelas){
        return parent::fetchOne(
            "SELECT id, nis, nama, kelas, jk, foto FROM siswa WHERE LOWER(TRIM(nama)) = LOWER(TRIM(?)) AND LOWER(TRIM(kelas)) = LOWER(TRIM(?)) LIMIT 1",
            "ss",
            [$nama, $kelas]
        );
    }
    public function create($d){$password=password_hash($d['nis'],PASSWORD_DEFAULT);return parent::execute("INSERT INTO siswa(nis,nama,kelas,jk,password) VALUES(?,?,?,?,?)","sssss",[$d['nis'],$d['nama'],$d['kelas'],$d['jk'],$password]);}
    public function update($id,$d){parent::execute("UPDATE siswa SET nis=?,nama=?,kelas=?,jk=? WHERE id=?","ssssi",[$d['nis'],$d['nama'],$d['kelas'],$d['jk'],(int)$id]); if(!empty($d['password'])) parent::execute("UPDATE siswa SET password=? WHERE id=?","si",[password_hash($d['password'],PASSWORD_DEFAULT),(int)$id]);}
    public function delete($id){return parent::execute("DELETE FROM siswa WHERE id=?","i",[(int)$id]);}
}
