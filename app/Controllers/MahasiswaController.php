<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\ProdiModel;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;
    protected $prodiModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->prodiModel     = new ProdiModel();
    }

    public function index()
    {
        $data = [
            'mahasiswa' => $this->mahasiswaModel->select('mahasiswa.*, prodi.nama_prodi')
                                                ->join('prodi', 'prodi.id = mahasiswa.prodi_id', 'left')
                                                ->findAll(),
        ];

        return view('dashboard/mahasiswa/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mahasiswa')->with('error', 'Anda tidak memiliki izin.');
        }
        $data = [
            'prodi' => $this->prodiModel->findAll(),
        ];
        return view('dashboard/mahasiswa/create', $data);
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mahasiswa')->with('error', 'Anda tidak memiliki izin.');
        }
        $rules = [
            'npm'      => 'required|is_unique[mahasiswa.npm]|max_length[20]',
            'nama'     => 'required|max_length[255]',
            'prodi_id' => 'required|numeric',
            'email'    => 'permit_empty|valid_email|max_length[255]',
            'telepon'  => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->save($this->request->getPost());

        return redirect()->to('/mahasiswa')->with('message', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mahasiswa')->with('error', 'Anda tidak memiliki izin.');
        }
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (! $mahasiswa) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $data = [
            'mahasiswa' => $mahasiswa,
            'prodi'     => $this->prodiModel->findAll(),
        ];

        return view('dashboard/mahasiswa/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mahasiswa')->with('error', 'Anda tidak memiliki izin.');
        }
        $rules = [
            'npm'      => "required|is_unique[mahasiswa.npm,id,{$id}]|max_length[20]",
            'nama'     => 'required|max_length[255]',
            'prodi_id' => 'required|numeric',
            'email'    => 'permit_empty|valid_email|max_length[255]',
            'telepon'  => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->update($id, $this->request->getPost());

        return redirect()->to('/mahasiswa')->with('message', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mahasiswa')->with('error', 'Anda tidak memiliki izin.');
        }
        if ($this->mahasiswaModel->delete($id)) {
            return redirect()->to('/mahasiswa')->with('message', 'Data mahasiswa berhasil dihapus.');
        }

        return redirect()->to('/mahasiswa')->with('error', 'Gagal menghapus data mahasiswa.');
    }
}
