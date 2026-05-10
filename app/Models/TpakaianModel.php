<?php

namespace App\Models;

use CodeIgniter\Model;

class TpakaianModel extends Model
{
  protected $table = 'tpakaian';
  protected $primaryKey = "kode_pakaian";
  protected $useAutoIncrement = false;
  protected $allowedFields = ['kode_pakaian', 'nama_pakaian', 'jenis_pakaian', 'harga_pakaian'];
  public function getPakaian($kode_pakaian = false)
  {
    if ($kode_pakaian == false) {
      return $this->findAll();
    }
    return $this->where(['kode_pakaian' =>
    $kode_pakaian])->first();
  }
  public function laprelasi()
  {
      $query = $this->db->table('tpakaian')
          ->join('transaksi', 'tpakaian.kode_pakaian=transaksi.kode_pakaian')
          ->get();

      return $query;
  }
}
