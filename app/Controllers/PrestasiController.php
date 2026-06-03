<?php

namespace App\Controllers;

use App\Models\PrestasiModel;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;

class PrestasiController extends BaseController
{
    protected $prestasiModel;
    protected $dosenModel;
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->dosenModel    = new DosenModel();
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        if (! auth()->user()->can('data.view')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki izin.');
        }

        $prestasi = $this->prestasiModel
            ->select('prestasi.*, dosen.nama as nama_dosen')
            ->join('dosen', 'dosen.id = prestasi.dosen_id', 'left')
            ->findAll();

        if (!empty($prestasi)) {
            $prestasiIds = array_column($prestasi, 'id');
            $allMahasiswa = $this->prestasiModel->getMahasiswaBatch($prestasiIds);
            
            $mahasiswaByPrestasi = [];
            foreach ($allMahasiswa as $m) {
                $mahasiswaByPrestasi[$m->prestasi_id][] = $m;
            }

            foreach ($prestasi as $p) {
                $p->mahasiswa = $mahasiswaByPrestasi[$p->id] ?? [];
            }
        }

        $data = [
            'prestasi' => $prestasi,
        ];

        return view('dashboard/prestasi/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/prestasi')->with('error', 'Anda tidak memiliki izin.');
        }

        $data = [
            'dosen'     => $this->dosenModel->findAll(),
            'mahasiswa' => $this->mahasiswaModel->findAll(),
        ];

        return view('dashboard/prestasi/create', $data);
    }

    public function store()
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/prestasi')->with('error', 'Anda tidak memiliki izin.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $data = [
            'dosen_id'      => $this->request->getPost('dosen_id'),
            'nama_prestasi' => $this->request->getPost('nama_prestasi'),
            'tempat'        => $this->request->getPost('tempat'),
            'tanggal'       => $this->request->getPost('tanggal'),
        ];

        if (!$this->prestasiModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->prestasiModel->errors());
        }

        $prestasiId = $this->prestasiModel->getInsertID();
        $mahasiswaIds = $this->request->getPost('mahasiswa_ids') ?? [];
        $this->prestasiModel->syncMahasiswa($prestasiId, $mahasiswaIds);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data prestasi.');
        }

        return redirect()->to('prestasi')->with('message', 'Data prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/prestasi')->with('error', 'Anda tidak memiliki izin.');
        }

        $prestasi = $this->prestasiModel->find($id);

        if (!$prestasi) {
            return redirect()->to('prestasi')->with('error', 'Data prestasi tidak ditemukan.');
        }

        $selectedMahasiswa = $this->prestasiModel->getMahasiswa($id);
        $selectedIds = array_column($selectedMahasiswa, 'id');

        $data = [
            'prestasi'     => $prestasi,
            'dosen'        => $this->dosenModel->findAll(),
            'mahasiswa'    => $this->mahasiswaModel->findAll(),
            'selectedIds'  => $selectedIds,
        ];

        return view('dashboard/prestasi/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/prestasi')->with('error', 'Anda tidak memiliki izin.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $data = [
            'dosen_id'      => $this->request->getPost('dosen_id'),
            'nama_prestasi' => $this->request->getPost('nama_prestasi'),
            'tempat'        => $this->request->getPost('tempat'),
            'tanggal'       => $this->request->getPost('tanggal'),
        ];

        if (!$this->prestasiModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->prestasiModel->errors());
        }

        $mahasiswaIds = $this->request->getPost('mahasiswa_ids') ?? [];
        $this->prestasiModel->syncMahasiswa($id, $mahasiswaIds);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data prestasi.');
        }

        return redirect()->to('prestasi')->with('message', 'Data prestasi berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('data.manage')) {
            return redirect()->to('/prestasi')->with('error', 'Anda tidak memiliki izin.');
        }

        if ($this->prestasiModel->delete($id)) {
            return redirect()->to('prestasi')->with('message', 'Data prestasi berhasil dihapus.');
        }

        return redirect()->to('prestasi')->with('error', 'Gagal menghapus data prestasi.');
    }
}
