<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AlumniModel;
use CodeIgniter\HTTP\ResponseInterface;

class AlumniController extends BaseController
{
    protected $alumniModel;

    public function __construct()
    {
        $this->alumniModel = new AlumniModel();
    }

    public function index()
    {
        $data = [
            'alumni' => $this->alumniModel->findAll(),
        ];

        return view('dashboard/alumni/index', $data);
    }

    public function create()
    {
        return view('dashboard/alumni/create');
    }

    public function store()
    {
        $data = [
            'name'        => $this->request->getPost('name'),
            'tahun_lulus' => $this->request->getPost('tahun_lulus'),
            'status'      => $this->request->getPost('status'),
        ];

        if (!$this->alumniModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->alumniModel->errors());
        }

        return redirect()->to('alumni')->with('message', 'Data alumni berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $alumni = $this->alumniModel->find($id);

        if (!$alumni) {
            return redirect()->to('alumni')->with('error', 'Data alumni tidak ditemukan.');
        }

        $data = [
            'alumni' => $alumni,
        ];

        return view('dashboard/alumni/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id'          => $id,
            'name'        => $this->request->getPost('name'),
            'tahun_lulus' => $this->request->getPost('tahun_lulus'),
            'status'      => $this->request->getPost('status'),
        ];

        if (!$this->alumniModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->alumniModel->errors());
        }

        return redirect()->to('alumni')->with('message', 'Data alumni berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ($this->alumniModel->delete($id)) {
            return redirect()->to('alumni')->with('message', 'Data alumni berhasil dihapus.');
        }

        return redirect()->to('alumni')->with('error', 'Gagal menghapus data alumni.');
    }
}
