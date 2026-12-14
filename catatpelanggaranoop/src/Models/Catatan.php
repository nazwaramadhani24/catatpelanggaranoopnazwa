<?php
namespace App\Models;
class Catatan extends BaseModel {
    private $select="SELECT c.*,s.nis,s.nama namasiswa,s.kelas,p.nama namapelanggaran,k.nama namakategori,u.nama namapetugas FROM catatan c JOIN siswa s ON s.id=c.siswaid JOIN pelanggaran p ON p.id=c.pelanggaranid JOIN kategori k ON k.id=p.kategoriid LEFT JOIN users u ON u.id=c.userid";
    public function all(){return parent::fetchAll($this->select." ORDER BY c.tanggal DESC,c.id DESC");}
    public function find($id){return parent::fetchOne($this->select." WHERE c.id=?","i",[(int)$id]);}
    public function byStudent($id){return parent::fetchAll($this->select." WHERE c.siswaid=? ORDER BY c.tanggal DESC,c.id DESC","i",[(int)$id]);}
    public function students(){return parent::fetchAll("SELECT id,nis,nama,kelas FROM siswa ORDER BY nama");}
    public function violations(){return parent::fetchAll("SELECT p.id,p.nama,p.poin,k.nama namakategori FROM pelanggaran p JOIN kategori k ON k.id=p.kategoriid ORDER BY k.nama,p.nama");}
    public function createWithStudent($d,$uid){
        $this->db->begin_transaction();
        try {
            $existing = parent::fetchOne("SELECT id,nama FROM siswa WHERE nis=? LIMIT 1", "s", [$d['nis_baru']]);
            if ($existing) {
                if (mb_strtolower(trim($existing['nama'])) !== mb_strtolower(trim($d['nama_siswa']))) {
                    throw new \Exception("NIS tersebut sudah terdaftar atas nama ".$existing['nama'].". Periksa kembali NIS atau nama siswa.");
                }
                $siswaId = (int)$existing['id'];
            } else {
                $password = password_hash($d['nis_baru'], PASSWORD_DEFAULT);
                $siswaId = (int)parent::execute(
                    "INSERT INTO siswa(nis,nama,kelas,jk,password) VALUES(?,?,?,?,?)",
                    "sssss", [$d['nis_baru'],$d['nama_siswa'],$d['kelas_baru'],$d['jk_baru'],$password]
                );
            }
            $p = parent::fetchOne("SELECT poin FROM pelanggaran WHERE id=?", "i", [(int)$d['pelanggaranid']]);
            if (!$p) throw new \Exception("Jenis pelanggaran tidak ditemukan.");
            parent::execute(
                "INSERT INTO catatan(siswaid,pelanggaranid,userid,tanggal,keterangan,poin) VALUES(?,?,?,?,?,?)",
                "iiissi", [$siswaId,(int)$d['pelanggaranid'],(int)$uid,$d['tanggal'],$d['keterangan'],(int)$p['poin']]
            );
            $this->db->commit();
            return $siswaId;
        } catch (\Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    public function create($d,$uid){$p=parent::fetchOne("SELECT poin FROM pelanggaran WHERE id=?","i",[(int)$d['pelanggaranid']]); if(!$p) throw new \Exception("Jenis pelanggaran tidak ditemukan."); return parent::execute("INSERT INTO catatan(siswaid,pelanggaranid,userid,tanggal,keterangan,poin) VALUES(?,?,?,?,?,?)","iiissi",[(int)$d['siswaid'],(int)$d['pelanggaranid'],(int)$uid,$d['tanggal'],$d['keterangan'],(int)$p['poin']]);}
    public function update($id,$d){$p=parent::fetchOne("SELECT poin FROM pelanggaran WHERE id=?","i",[(int)$d['pelanggaranid']]); if(!$p) throw new \Exception("Jenis pelanggaran tidak ditemukan."); return parent::execute("UPDATE catatan SET siswaid=?,pelanggaranid=?,tanggal=?,keterangan=?,poin=? WHERE id=?","iissii",[(int)$d['siswaid'],(int)$d['pelanggaranid'],$d['tanggal'],$d['keterangan'],(int)$p['poin'],(int)$id]);}
    public function delete($id){return parent::execute("DELETE FROM catatan WHERE id=?","i",[(int)$id]);}
    public function totalPoin($studentId=null){if($studentId) $r=parent::fetchOne("SELECT COALESCE(SUM(poin),0) total FROM catatan WHERE siswaid=?","i",[(int)$studentId]); else $r=parent::fetchOne("SELECT COALESCE(SUM(poin),0) total FROM catatan"); return (int)$r['total'];}
    public function countAll(){return (int)parent::fetchOne("SELECT COUNT(*) n FROM catatan")['n'];}
    public function report($from,$to){return parent::fetchAll($this->select." WHERE c.tanggal BETWEEN ? AND ? ORDER BY c.tanggal,c.id","ss",[$from,$to]);}
}
