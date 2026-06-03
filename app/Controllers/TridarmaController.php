<?php

namespace App\Controllers;

use App\Models\TridarmaModel;
use App\Models\DosenModel;

class TridarmaController extends BaseController
{
    protected $tridarmaModel;
    protected $dosenModel;

    public function __construct()
    {
        $this->tridarmaModel = new TridarmaModel();
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        $data = [
            'tridarma' => $this->tridarmaModel->select('tridarma.*, dosen.nama as nama_dosen')
                                             ->join('dosen', 'dosen.id = tridarma.dosen_id')
                                             ->findAll(),
        ];

        return view('dashboard/tridarma/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tridarma')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'dosen' => $this->dosenModel->findAll(),
        ];
        return view('dashboard/tridarma/create', $data);
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tridarma')->with('error', 'Anda tidak memiliki izin.');
        }

        $rules = [
            'dosen_id'         => 'required|numeric',
            'perguruan_tinggi' => 'required|max_length[255]',
            'kegiatan_mbkm'    => 'required',
            'waktu_mulai'      => 'required|valid_date',
            'waktu_berakhir'   => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->tridarmaModel->save($this->request->getPost());

        return redirect()->to('/tridarma')->with('message', 'Data Tridarma berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tridarma')->with('error', 'Anda tidak memiliki izin.');
        }

        $tridarma = $this->tridarmaModel->find($id);

        if (! $tridarma) {
            return redirect()->to('/tridarma')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'tridarma' => $tridarma,
            'dosen'    => $this->dosenModel->findAll(),
        ];

        return view('dashboard/tridarma/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tridarma')->with('error', 'Anda tidak memiliki izin.');
        }

        $rules = [
            'dosen_id'         => 'required|numeric',
            'perguruan_tinggi' => 'required|max_length[255]',
            'kegiatan_mbkm'    => 'required',
            'waktu_mulai'      => 'required|valid_date',
            'waktu_berakhir'   => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->tridarmaModel->update($id, $this->request->getPost());

        return redirect()->to('/tridarma')->with('message', 'Data Tridarma berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tridarma')->with('error', 'Anda tidak memiliki izin.');
        }

        if ($this->tridarmaModel->delete($id)) {
            return redirect()->to('/tridarma')->with('message', 'Data Tridarma berhasil dihapus.');
        }

        return redirect()->to('/tridarma')->with('error', 'Gagal menghapus data.');
    }
}
