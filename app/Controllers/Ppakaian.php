<?php

namespace App\Controllers;

use App\Models\TpakaianModel;
use App\Models\TransaksiModel;


class Ppakaian extends BaseController
{
  protected $Pakaian, $Trans;
  public function __construct()
  {
    $this->Pakaian = new TpakaianModel();
    $this->Trans = new TransaksiModel();
  }
  public function index()
  {
    echo view('Layout/header');
    echo view('ppakaian/index');
    echo view('Layout/footer');
  }
  public function isipakaian()
  {
    $Pakaian = $this->Pakaian->findAll();
    $data = [
      'title' => 'Data Pakaian',
      'pakaian' => $Pakaian
    ];
    echo view('Layout/header', $data);
    echo view('ppakaian/pakaian');
    echo view('Layout/footer');
  }
  public function tambahpakaian()
  {
    session(); //boleh di letakan pada BaseController
    $data = [
      'title' => 'Formulir Tambah Data Pakaian',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('ppakaian/tambahpakaian');
    echo view('Layout/footer');
  }
  public function savepakaian()
  {
    if (!$this->validate([
      'kode_pakaian' => [
        'rules' => 'required|is_unique[tpakaian.kode_pakaian]',
        'errors' => [
          'required' => 'Kode Pakaian Harus diisi',
          'is_unique' => '{field} Kode Pakaian Sudah Terdaftar'
        ]
      ],
      'nama_pakaian' => [
        'rules' => 'required[tpakaian.nama_pakaian]',
        'errors' => [
          'required' => 'Nama Pakaian Harus diisi',
        ]
      ],
      'jenis_pakaian' => [
        'rules' => 'required[tpakaian.jenis_pakaian]',
        'errors' => [
          'required' => 'jenis_pakaian Harus diisi',
        ]
      ],
      'harga_pakaian' => [
        'rules' => 'required[tpakaian.harga_pakaian]',
        'errors' => [
          'required' => 'Harga Pakaian Harus diisi'
        ]
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Ppakaian/tambahpakaian')->withInput()->with('validation', $validation);
    }
    $this->Pakaian->save([
      'kode_pakaian' => $this->request->getVar('kode_pakaian'),
      'nama_pakaian' => $this->request->getVar('nama_pakaian'),
      'jenis_pakaian' => $this->request->getVar('jenis_pakaian'),
      'harga_pakaian' => $this->request->getVar('harga_pakaian')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
    return redirect()->to('/Ppakaian/isipakaian');
  }
  public function detail($kode_pakaian)
  {
    $Pakaian = $this->Pakaian->getPakaian($kode_pakaian);
    $data['title'] = 'Detail Pakaian ' . $kode_pakaian;
    $data2['pakaian'] = $Pakaian;
    echo view('Layout/header', $data);
    echo view('ppakaian/detailpakaian', $data2);
    echo view('Layout/footer');
  }
  public function delete($kode_pakaian)
  {
    $this->Pakaian->delete($kode_pakaian);
    session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
    return redirect()->to('/Ppakaian/isipakaian');
  }
  public function edit($kode_pakaian)
  {
    $Pakaian = $this->Pakaian->getPakaian($kode_pakaian);
    $data = [
      'title' => 'Edit Data Pakaian ' . $Pakaian['kode_pakaian'],
      'pakaian' => $Pakaian,
    ];
    echo view('Layout/header', $data);
    echo view('ppakaian/editpakaian');
    echo view('Layout/footer');
  }
  public function editpakaian($kode_pakaian)
  {
    $this->Pakaian->save([
      'kode_pakaian' => $this->request->getVar('kode_pakaian'),
      'nama_pakaian' => $this->request->getVar('nama_pakaian'),
      'jenis_pakaian' => $this->request->getVar('jenis_pakaian'),
      'harga_pakaian' => $this->request->getVar('harga_pakaian')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
    return redirect()->to('/Ppakaian/isipakaian');
  }
  public function tlaptrans()
  {
    $Pakaian = $this->Pakaian->laprelasi()->getResult();
    $data = [
      'title' => 'Tampil Transaksi',
      'pakaian' => $Pakaian,
    ];
    echo view('Layout/header', $data);
    echo view('ppakaian/transaksi');
    echo view('Layout/footer');
  }
  public function tambahtrans()
  {
    session(); //boleh di letakan pada BaseController
    $data = [
      'title' => 'Formulir Tambah Transaksi Pembelian',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('ppakaian/tambahtransaksi');
    echo view('Layout/footer');
  }
  public function savetransaksi()
  {
    if (!$this->validate([
      'kode_pembeli' => [
        'rules' => 'required|is_unique[transaksi.kode_pembeli]',
        'errors' => [
          'required' => 'Kode Pembeli Harus diisi',
          'is_unique' => '{field} Kode Pembeli Sudah Terdaftar'
        ]
      ],
      'kode_pakaian' => [
        'rules' => 'required[transaksi.kode_pakaian]',
        'errors' => [
          'required' => 'Kode Pakaian Harus diisi',
        ]
      ],
      'nama' => [
        'rules' => 'required[transaksi.nama]',
        'errors' => [
          'required' => 'Nama Pembeli Harus diisi',
        ]
      ],
      'qty' => [
        'rules' => 'required[transaksi.qty]',
        'errors' => [
          'required' => 'Jumlah Pembelian Harus diisi',
        ]
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Ppakaian/tambahtrans')->withInput()->with('validation', $validation);
    }
    $this->Trans->save([
      'kode_pembeli' => $this->request->getVar('kode_pembeli'),
      'kode_pakaian' => $this->request->getVar('kode_pakaian'),
      'nama' => $this->request->getVar('nama'),
      'qty' => $this->request->getVar('qty')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
    return redirect()->to('/Ppakaian/tlaptrans');
  }
  public function detailtrans($kode_pembeli)
  {
    $Trans = $this->Trans->gettrans($kode_pembeli);
    $data['title'] = 'Detail Transaksi Pembelian ' . $kode_pembeli;
    $data2['trans'] = $Trans;
    echo view('Layout/header', $data);
    echo view('ppakaian/detailtransaksi', $data2);
    echo view('Layout/footer');
  }
  public function deletetrans($kode_pembeli)
  {
    $this->Trans->delete($kode_pembeli);
    session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
    return redirect()->to('/Ppakaian/tlaptrans');
  }
  public function edittransaksi($kode_pembeli)
  {
    $Trans = $this->Trans->gettrans($kode_pembeli);
    $data = [
      'title' => 'Edit Data Pembelian ' . $Trans['kode_pembeli'],
      'trans' => $Trans,
    ];
    echo view('Layout/header', $data);
    echo view('Ppakaian/editdatatransaksi');
    echo view('Layout/footer');
  }
  public function editdatatransaksi($kode_pembeli)
  {
    $this->Trans->save([
      'kode_pembeli' => $this->request->getVar('kode_pembeli'),
      'kode_pakaian' => $this->request->getVar('kode_pakaian'),
      'nama' => $this->request->getVar('nama'),
      'qty' => $this->request->getVar('qty')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
    return redirect()->to('/Ppakaian/tlaptrans');
  }
}
