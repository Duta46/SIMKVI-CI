<?php

namespace App\Controllers;

use App\Models\PkmMasyarakatModel;
use App\Models\PkmInternasionalModel;
use App\Models\DosenModel;

class PkmController extends BaseController
{
    protected $masyarakatModel;
    protected $internasionalModel;
    protected $dosenModel;

    public function __construct()
    {
        $this->masyarakatModel = new PkmMasyarakatModel();
        $this->internasionalModel = new PkmInternasionalModel();
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        if (! auth()->user()->can('data.view')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki izin.');
        }

        $activeTab = $this->request->getGet('tab') ?? 'masyarakat';

        $data = [
            'activeTab' => $activeTab,
            'masyarakat' => $this->masyarakatModel
                ->select('pkm_masyarakat.*, dosen.nama as nama_dosen')
                ->join('dosen', 'dosen.id = pkm_masyarakat.dosen_id')
                ->findAll(),
            'internasional' => $this->internasionalModel
                ->select('pkm_internasional.*, dosen.nama as nama_dosen')
                ->join('dosen', 'dosen.id = pkm_internasional.dosen_id')
                ->findAll(),
        ];

        return view('dashboard/pkm/index', $data);
    }

    // --- MASYARAKAT ---
    public function createMasyarakat()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'dosen' => $this->dosenModel->findAll(),
        ];

        return view('dashboard/pkm/masyarakat/create', $data);
    }

    public function storeMasyarakat()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->masyarakatModel->save($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->masyarakatModel->errors());
        }

        return redirect()->to('/pkm?tab=masyarakat')->with('message', 'Data PKM Masyarakat berhasil ditambahkan.');
    }

    public function editMasyarakat($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm')->with('error', 'Anda tidak memiliki izin.');
        }

        $pkm = $this->masyarakatModel->find($id);
        if (!$pkm) return redirect()->to('/pkm')->with('error', 'Data tidak ditemukan.');

        $data = [
            'pkm' => $pkm,
            'dosen' => $this->dosenModel->findAll(),
        ];

        return view('dashboard/pkm/masyarakat/edit', $data);
    }

    public function updateMasyarakat($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->masyarakatModel->update($id, $this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->masyarakatModel->errors());
        }

        return redirect()->to('/pkm?tab=masyarakat')->with('message', 'Data PKM Masyarakat berhasil diperbarui.');
    }

    public function deleteMasyarakat($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm')->with('error', 'Anda tidak memiliki izin.');
        }

        $this->masyarakatModel->delete($id);
        return redirect()->to('/pkm?tab=masyarakat')->with('message', 'Data PKM Masyarakat berhasil dihapus.');
    }

    // --- INTERNASIONAL ---
    public function createInternasional()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm?tab=internasional')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'dosen' => $this->dosenModel->findAll(),
        ];

        return view('dashboard/pkm/internasional/create', $data);
    }

    public function storeInternasional()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm?tab=internasional')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->internasionalModel->save($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->internasionalModel->errors());
        }

        return redirect()->to('/pkm?tab=internasional')->with('message', 'Data PKM Internasional berhasil ditambahkan.');
    }

    public function editInternasional($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm?tab=internasional')->with('error', 'Anda tidak memiliki izin.');
        }

        $pkm = $this->internasionalModel->find($id);
        if (!$pkm) return redirect()->to('/pkm?tab=internasional')->with('error', 'Data tidak ditemukan.');

        $data = [
            'pkm' => $pkm,
            'dosen' => $this->dosenModel->findAll(),
        ];

        return view('dashboard/pkm/internasional/edit', $data);
    }

    public function updateInternasional($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm?tab=internasional')->with('error', 'Anda tidak memiliki izin.');
        }

        if (!$this->internasionalModel->update($id, $this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->internasionalModel->errors());
        }

        return redirect()->to('/pkm?tab=internasional')->with('message', 'Data PKM Internasional berhasil diperbarui.');
    }

    public function deleteInternasional($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/pkm?tab=internasional')->with('error', 'Anda tidak memiliki izin.');
        }

        $this->internasionalModel->delete($id);
        return redirect()->to('/pkm?tab=internasional')->with('message', 'Data PKM Internasional berhasil dihapus.');
    }
}
