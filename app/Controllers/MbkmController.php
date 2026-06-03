<?php

namespace App\Controllers;

use App\Models\MbkmModel;
use App\Models\MahasiswaModel;

class MbkmController extends BaseController
{
    protected $mbkmModel;
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mbkmModel = new MbkmModel();
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        if (! auth()->user()->can('data.view')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki izin.');
        }

        $mbkm = $this->mbkmModel
            ->select('mbkm.*, mahasiswa.nama as nama_mahasiswa, mahasiswa.npm')
            ->join('mahasiswa', 'mahasiswa.id = mbkm.mahasiswa_id')
            ->findAll();

        $data = [
            'mbkm' => $mbkm,
        ];

        return view('dashboard/mbkm/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mbkm')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'mahasiswa' => $this->mahasiswaModel->findAll(),
        ];

        return view('dashboard/mbkm/create', $data);
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mbkm')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->mbkmModel->save($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->mbkmModel->errors());
        }

        return redirect()->to('/mbkm')->with('message', 'Data MBKM berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mbkm')->with('error', 'Anda tidak memiliki izin.');
        }

        $mbkm = $this->mbkmModel->find($id);

        if (!$mbkm) {
            return redirect()->to('/mbkm')->with('error', 'Data MBKM tidak ditemukan.');
        }

        $data = [
            'mbkm'      => $mbkm,
            'mahasiswa' => $this->mahasiswaModel->findAll(),
        ];

        return view('dashboard/mbkm/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mbkm')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->mbkmModel->update($id, $this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->mbkmModel->errors());
        }

        return redirect()->to('/mbkm')->with('message', 'Data MBKM berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/mbkm')->with('error', 'Anda tidak memiliki izin.');
        }

        if ($this->mbkmModel->delete($id)) {
            return redirect()->to('/mbkm')->with('message', 'Data MBKM berhasil dihapus.');
        }

        return redirect()->to('/mbkm')->with('error', 'Gagal menghapus data MBKM.');
    }
}
