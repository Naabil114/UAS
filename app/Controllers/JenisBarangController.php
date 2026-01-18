<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JenisBarangModel;
use CodeIgniter\HTTP\ResponseInterface;

class JenisBarangController extends BaseController
{
    protected $jenis_barang;

    public function __construct()
    {
        $this->jenis_barang = new JenisBarangModel();
    }
    public function index()
    {
        $data = $this->jenis_barang->findAll();
        return view('jenis_barang/index', ['data' => $data]);
    }

    public function create()
    {
        return view('jenis_barang/create');
    }

    public function store()
    {
        try {
            $data = $this->request->getPost();

            if (!$this->jenis_barang->save($data)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->jenis_barang->errors());
            }

            return redirect()->to('/jenisbarang')
                ->with('success', 'Data berhasil disimpan');

        } catch (\Throwable $e) {

            echo $e->getMessage();

        }
    }

    public function edit($id)
    {
        $jenis_barang = $this->jenis_barang->find($id);
        return view('jenis_barang/edit', ['jenis_barang' => $jenis_barang]);
    }

    public function update($id)
    {
        try {
            $data = $this->request->getPost();
            $data['id'] = $id;

            if (!$this->jenis_barang->save($data)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->jenis_barang->errors());
            }

            return redirect()->to('/jenisbarang')
                ->with('success', 'Data berhasil diupdate');

        } catch (\Throwable $e) {

            echo $e->getMessage();

        }
    }

    public function delete($id)
    {
        try {
            $this->jenis_barang->delete($id);
            return redirect()->to('/jenisbarang')
                ->with('success', 'Data berhasil dihapus');
        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }
}
