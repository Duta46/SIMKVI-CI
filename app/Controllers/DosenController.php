<?php

namespace App\Controllers;

use App\Models\DosenModel;

class DosenController extends BaseController
{
    protected $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        $data = [
            'dosen' => $this->dosenModel->select('dosen.*, prodi.nama_prodi')
                                        ->join('prodi', 'prodi.id = dosen.prodi_id', 'left')
                                        ->findAll(),
        ];

        return view('dashboard/dosen/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/dosen')->with('error', 'Anda tidak memiliki izin.');
        }
        $prodiModel = new \App\Models\ProdiModel();
        $data = [
            'prodi' => $prodiModel->findAll(),
        ];
        return view('dashboard/dosen/create', $data);
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/dosen')->with('error', 'Anda tidak memiliki izin.');
        }
        $rules = [
            'nidn'     => 'required|is_unique[dosen.nidn]|max_length[20]',
            'nama'     => 'required|max_length[255]',
            'email'    => 'permit_empty|valid_email|max_length[255]',
            'telepon'  => 'permit_empty|max_length[20]',
            'prodi_id' => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->dosenModel->save($this->request->getPost());

        return redirect()->to('/dosen')->with('message', 'Data dosen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/dosen')->with('error', 'Anda tidak memiliki izin.');
        }
        $dosen = $this->dosenModel->find($id);

        if (! $dosen) {
            return redirect()->to('/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }

        $prodiModel = new \App\Models\ProdiModel();
        $data = [
            'dosen' => $dosen,
            'prodi' => $prodiModel->findAll(),
        ];

        return view('dashboard/dosen/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/dosen')->with('error', 'Anda tidak memiliki izin.');
        }
        $rules = [
            'nidn'     => "required|is_unique[dosen.nidn,id,{$id}]|max_length[20]",
            'nama'     => 'required|max_length[255]',
            'email'    => 'permit_empty|valid_email|max_length[255]',
            'telepon'  => 'permit_empty|max_length[20]',
            'prodi_id' => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->dosenModel->update($id, $this->request->getPost());

        return redirect()->to('/dosen')->with('message', 'Data dosen berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/dosen')->with('error', 'Anda tidak memiliki izin.');
        }
        if ($this->dosenModel->delete($id)) {
            return redirect()->to('/dosen')->with('message', 'Data dosen berhasil dihapus.');
        }

        return redirect()->to('/dosen')->with('error', 'Gagal menghapus data dosen.');
    }
}
