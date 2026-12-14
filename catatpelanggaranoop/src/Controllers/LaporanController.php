<?php
namespace App\Controllers;
use App\Models\Catatan;
class LaporanController {
 private $db;
 public function __construct($db){$this->db=$db;}
 private function data($mode){
  \requireStaff();$now=date('Y-m-d');$from=$to=$now;$value=$_GET['periode']??$now;
  if($mode==='bulanan'){$value=preg_match('/^\d{4}-\d{2}$/',$value)?$value:date('Y-m');$from=$value.'-01';$to=date('Y-m-t',strtotime($from));}
  elseif($mode==='tahunan'){$value=preg_match('/^\d{4}$/',$value)?$value:date('Y');$from=$value.'-01-01';$to=$value.'-12-31';}
  else {$value=preg_match('/^\d{4}-\d{2}-\d{2}$/',$value)?$value:$now;$from=$to=$value;}
  $rows=(new Catatan($this->db))->report($from,$to);$total=0;foreach($rows as $r)$total+=(int)$r['poin'];
  \render('Laporan/index',['mode'=>$mode,'periode'=>$value,'rows'=>$rows,'total'=>$total,'jumlah'=>count($rows)]);
 }
 public function harian(){$this->data('harian');}
 public function bulanan(){$this->data('bulanan');}
 public function tahunan(){$this->data('tahunan');}
}
