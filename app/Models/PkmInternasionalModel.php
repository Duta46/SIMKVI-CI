<?php

namespace App\Models;

use CodeIgniter\Model;

class PkmInternasionalModel extends Model
{
    protected $table            = 'pkm_internasional';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['dosen_id', 'judul', 'nama_jurnal', 'volume', 'nomor', 'tahun'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'dosen_id'    => 'required|numeric',
        'judul'       => 'required|min_length[3]|max_length[255]',
        'nama_jurnal' => 'required|min_length[3]|max_length[255]',
        'volume'      => 'permit_empty|max_length[50]',
        'nomor'       => 'permit_empty|max_length[50]',
        'tahun'       => 'permit_empty|exact_length[4]',
    ];
}
