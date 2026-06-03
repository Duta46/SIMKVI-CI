<?php

namespace App\Controllers;

use App\Models\TendikModel;

class TendikController extends BaseController
{
    protected $tendikModel;

    public function __construct()
    {
        $this->tendikModel = new TendikModel();
    }

    public function index()
    {
        if (! auth()->user()->can('data.view')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'tendik' => $this->tendikModel->findAll(),
        ];

        return view('dashboard/tendik/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tendik')->with('error', 'Anda tidak memiliki izin.');
        }

        return view('dashboard/tendik/create');
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tendik')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->tendikModel->save($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->tendikModel->errors());
        }

        return redirect()->to('/tendik')->with('message', 'Data tendik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tendik')->with('error', 'Anda tidak memiliki izin.');
        }

        $tendik = $this->tendikModel->find($id);

        if (!$tendik) {
            return redirect()->to('/tendik')->with('error', 'Data tendik tidak ditemukan.');
        }

        $data = [
            'tendik' => $tendik,
        ];

        return view('dashboard/tendik/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tendik')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->tendikModel->update($id, $this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->tendikModel->errors());
        }

        return redirect()->to('/tendik')->with('message', 'Data tendik berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/tendik')->with('error', 'Anda tidak memiliki izin.');
        }

        if ($this->tendikModel->delete($id)) {
            return redirect()->to('/tendik')->with('message', 'Data tendik berhasil dihapus.');
        }

        return redirect()->to('/tendik')->with('error', 'Gagal menghapus data tendik.');
    }
}
