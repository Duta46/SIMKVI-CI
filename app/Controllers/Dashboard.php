<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\AlumniModel;
use App\Models\PkmMasyarakatModel;
use App\Models\PkmInternasionalModel;
use App\Models\MbkmModel;
use App\Models\PrestasiModel;
use App\Models\SertifikatIdukaModel;
use App\Models\TridarmaModel;
use App\Models\UserModel;
use App\Models\ProdiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $dosenModel = new DosenModel();
        $mahasiswaModel = new MahasiswaModel();
        $alumniModel = new AlumniModel();
        $pkmMasyarakatModel = new PkmMasyarakatModel();
        $pkmInternasionalModel = new PkmInternasionalModel();
        $mbkmModel = new MbkmModel();
        $prestasiModel = new PrestasiModel();
        $idukaModel = new SertifikatIdukaModel();
        $tridarmaModel = new TridarmaModel();
        $userModel = new UserModel();
        $prodiModel = new ProdiModel();

        $data = [
            'count' => [
                'dosen'         => $dosenModel->countAllResults(),
                'mahasiswa'     => $mahasiswaModel->countAllResults(),
                'alumni'        => $alumniModel->countAllResults(),
                'pkm_masyarakat'=> $pkmMasyarakatModel->countAllResults(),
                'pkm_inter'     => $pkmInternasionalModel->countAllResults(),
                'mbkm'          => $mbkmModel->countAllResults(),
                'prestasi'      => $prestasiModel->countAllResults(),
                'iduka'         => $idukaModel->countAllResults(),
                'tridarma'      => $tridarmaModel->countAllResults(),
                'users'         => $userModel->countAllResults(),
                'prodi'         => $prodiModel->countAllResults(),
            ],
            // Data for charts or breakdown (Optional: Group by Prodi)
            'prodi_breakdown' => $prodiModel->select('prodi.nama_prodi, COUNT(mahasiswa.id) as total_mhs')
                                           ->join('mahasiswa', 'mahasiswa.prodi_id = prodi.id', 'left')
                                           ->groupBy('prodi.id')
                                           ->findAll(),
        ];

        return view('dashboard/index', $data);
    }
}
