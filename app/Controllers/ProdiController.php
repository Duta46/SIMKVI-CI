<?php

namespace App\Controllers;

use App\Models\ProdiModel;
use App\Models\UserModel;

class ProdiController extends BaseController
{
    protected $prodiModel;
    protected $userModel;

    public function __construct()
    {
        $this->prodiModel = new ProdiModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $prodi = $this->prodiModel->findAll();
        
        $data = [
            'prodi' => $prodi,
        ];

        return view('dashboard/prodi/index', $data);
    }

    public function create()
    {
        return view('dashboard/prodi/create');
    }

    public function store()
    {
        $rules = [
            'nama_prodi' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->prodiModel->save($this->request->getPost());

        return redirect()->to('/prodi')->with('message', 'Program Studi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $prodi = $this->prodiModel->find($id);

        if (! $prodi) {
            return redirect()->to('/prodi')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'prodi'    => $prodi,
        ];

        return view('dashboard/prodi/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_prodi' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->prodiModel->update($id, $this->request->getPost());

        return redirect()->to('/prodi')->with('message', 'Program Studi berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ($this->prodiModel->delete($id)) {
            return redirect()->to('/prodi')->with('message', 'Program Studi berhasil dihapus.');
        }

        return redirect()->to('/prodi')->with('error', 'Gagal menghapus data.');
    }
}
