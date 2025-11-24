<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MProduk;

class ProdukController extends ResourceController
{
    protected $format = 'json';

    // Menampilkan semua produk
    public function index()
    {
        $model = new MProduk();
        $produk = $model->findAll(); 
        return $this->respond($produk);
    }

    // Membuat produk baru
    public function create()
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga'       => $this->request->getVar('harga')
        ];

        $model = new MProduk();
        $model->insert($data);
        $produk = $model->find($model->getInsertID());
        return $this->respondCreated($produk);
    }

    // Menampilkan daftar produk
    public function list()
    {
        $model = new MProduk();
        $produk = $model->findAll();
        return $this->respond($produk);
    }

    // Menampilkan detail produk berdasarkan ID
    public function detail($id)
    {
        $model = new MProduk();
        $produk = $model->find($id);

        if ($produk != null) {
            return $this->respond($produk);
        } else {
            return $this->fail("Data Tidak Ditemukan");
        }
    }

    // Mengubah data produk berdasarkan ID
    public function ubah($id)
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga'       => $this->request->getVar('harga')
        ];

        $model = new MProduk();
        $model->update($id, $data);
        $produk = $model->find($id);
        return $this->respond($produk);
    }

    // Menghapus produk berdasarkan ID
    public function hapus($id)
    {
        $model = new MProduk();
        $produk = $model->delete($id);
        return $this->respondDeleted($produk);
    }
}



















