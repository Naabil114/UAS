<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Barang extends BaseController
{
    protected $barang;

    public function __construct()
    {
        $this->barang = new BarangModel();
    }
    public function index()
    {
        $barang = $this->barang->findAll();
        return view('barang/index', ['barang' => $barang]);
    }

    public function create()
    {
        return view('barang/create');
    }

    public function store()
    {
        try {
            $data = $this->request->getPost();
            $file = $this->request->getFile('gambar');

            if ($file && $file->isValid()) {

                if (!$file->isValid() || $file->hasMoved()) {
                    throw new \Exception('File gambar tidak valid');
                }

                $namaFile = $file->getRandomName();

                if (!$file->move('uploads/barang', $namaFile)) {
                    throw new \Exception('Gagal mengupload gambar');
                }

                $data['gambar'] = $namaFile;
            }

            if (!$this->barang->save($data)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->barang->errors());
            }

            return redirect()->to('/')
                ->with('success', 'Data berhasil disimpan');

        } catch (\Throwable $e) {

            echo $e->getMessage();

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    public function edit($id)
    {
        $barang = $this->barang->find($id);
        if (!$barang) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
        }
        return view('barang/edit', ['barang' => $barang]);

    }
    public function update($id)
    {
        try {
            $data = $this->request->getPost();
            $file = $this->request->getFile('gambar');

            $barangLama = $this->barang->find($id);
            if (!$barangLama) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
            }

            if ($file && $file->isValid() && !$file->hasMoved()) {

                $namaFile = $file->getRandomName();

                if (!$file->move('uploads/barang', $namaFile)) {
                    throw new \Exception('Gagal mengupload gambar');
                }

                if (!empty($barangLama['gambar']) && file_exists('uploads/barang/' . $barangLama['gambar'])) {
                    unlink('uploads/barang/' . $barangLama['gambar']);
                }

                $data['gambar'] = $namaFile;
            } else {
                $data['gambar'] = $barangLama['gambar'];
            }

            $data['id'] = $id;

            if (!$this->barang->save($data)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->barang->errors());
            }

            return redirect()->to('/')
                ->with('success', 'Data berhasil diperbarui');

        } catch (\Throwable $e) {

            echo $e->getMessage();
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $barang = $this->barang->find($id);
            if (!$barang) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan');
            }

            if (!empty($barang['gambar']) && file_exists('uploads/barang/' . $barang['gambar'])) {
                if (!unlink('uploads/barang/' . $barang['gambar'])) {
                    throw new \Exception('Gagal menghapus file gambar lama');
                }
            }

            $this->barang->delete($id);
            return redirect()->to('/')->with('success', 'Data berhasil dihapus');

        } catch (\Throwable $e) {

            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }


    public function all()
    {
        return view('barang/all');
    }

}
