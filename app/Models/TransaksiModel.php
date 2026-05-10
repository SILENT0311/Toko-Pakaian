<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = "kode_pembeli";
    protected $useAutoIncrement = false;
    protected $allowedFields = ['kode_pembeli', 'kode_pakaian', 'nama', 'qty'];
    public function getTrans($kode_pembeli = false)
    {
        if ($kode_pembeli == false) {
            return $this->findAll();
        }
        return $this->where(['kode_pembeli' => $kode_pembeli])->first();
    }
}
