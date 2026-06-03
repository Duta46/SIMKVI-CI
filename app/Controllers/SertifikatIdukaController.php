<?php

namespace App\Controllers;

use App\Models\SertifikatIdukaModel;
use App\Models\DosenModel;

class SertifikatIdukaController extends BaseController
{
    protected $sertifikatModel;
    protected $dosenModel;

    public function __construct()
    {
        $this->sertifikatModel = new SertifikatIdukaModel();
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        $data = [
            'sertifikat' => $this->sertifikatModel->select('sertifikat_iduka.*, dosen.nama as nama_dosen')
                                                 ->join('dosen', 'dosen.id = sertifikat_iduka.dosen_id')
                                                 ->findAll(),
        ];

        return view('dashboard/sertifikat_iduka/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/sertifikat-iduka')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'dosen' => $this->dosenModel->findAll(),
        ];
        return view('dashboard/sertifikat_iduka/create', $data);
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/sertifikat-iduka')->with('error', 'Anda tidak memiliki izin.');
        }

        $rules = [
            'dosen_id'     => 'required|numeric',
            'lembaga'      => 'required|max_length[255]',
            'masa_berlaku' => 'permit_empty|valid_date',
            'sertifikat'   => 'uploaded[sertifikat]|max_size[sertifikat,2048]|ext_in[sertifikat,pdf,jpg,jpeg,png]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('sertifikat');
        $fileName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/sertifikat', $fileName);

        $data = [
            'dosen_id'     => $this->request->getPost('dosen_id'),
            'lembaga'      => $this->request->getPost('lembaga'),
            'masa_berlaku' => $this->request->getPost('masa_berlaku'),
            'sertifikat'   => $fileName,
        ];

        $this->sertifikatModel->save($data);

        return redirect()->to('/sertifikat-iduka')->with('message', 'Sertifikat IDUKA berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/sertifikat-iduka')->with('error', 'Anda tidak memiliki izin.');
        }

        $sertifikat = $this->sertifikatModel->find($id);

        if (! $sertifikat) {
            return redirect()->to('/sertifikat-iduka')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'sertifikat' => $sertifikat,
            'dosen'      => $this->dosenModel->findAll(),
        ];

        return view('dashboard/sertifikat_iduka/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/sertifikat-iduka')->with('error', 'Anda tidak memiliki izin.');
        }

        $sertifikat = $this->sertifikatModel->find($id);

        $rules = [
            'dosen_id'     => 'required|numeric',
            'lembaga'      => 'required|max_length[255]',
            'masa_berlaku' => 'permit_empty|valid_date',
            'sertifikat'   => 'permit_empty|max_size[sertifikat,2048]|ext_in[sertifikat,pdf,jpg,jpeg,png]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'dosen_id'     => $this->request->getPost('dosen_id'),
            'lembaga'      => $this->request->getPost('lembaga'),
            'masa_berlaku' => $this->request->getPost('masa_berlaku'),
        ];

        $file = $this->request->getFile('sertifikat');
        if ($file->isValid() && ! $file->hasMoved()) {
            // Delete old file if exists
            if ($sertifikat->sertifikat && file_exists(FCPATH . 'uploads/sertifikat/' . $sertifikat->sertifikat)) {
                unlink(FCPATH . 'uploads/sertifikat/' . $sertifikat->sertifikat);
            }
            
            $fileName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sertifikat', $fileName);
            $data['sertifikat'] = $fileName;
        }

        $this->sertifikatModel->update($id, $data);

        return redirect()->to('/sertifikat-iduka')->with('message', 'Sertifikat IDUKA berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/sertifikat-iduka')->with('error', 'Anda tidak memiliki izin.');
        }

        if ($this->sertifikatModel->delete($id)) {
            return redirect()->to('/sertifikat-iduka')->with('message', 'Sertifikat IDUKA berhasil dihapus.');
        }

        return redirect()->to('/sertifikat-iduka')->with('error', 'Gagal menghapus data.');
    }
}
