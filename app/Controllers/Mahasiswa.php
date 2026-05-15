<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        return view('mahasiswa/index', [
            'title' => 'CRUD Mahasiswa AJAX'
        ]);
    }

    public function getData()
    {
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $this->mahasiswaModel->findAll()
        ]);
    }

    public function store()
    {
        $data = $this->request->getJSON(true);

        $this->mahasiswaModel->insert($data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data berhasil disimpan'
        ]);
    }

    public function getById($id)
    {
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $this->mahasiswaModel->find($id)
        ]);
    }

    public function update($id)
    {
        $data = $this->request->getJSON(true);

        $this->mahasiswaModel->update($id, $data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data berhasil diupdate'
        ]);
    }

    public function delete($id)
    {
        $this->mahasiswaModel->delete($id);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}