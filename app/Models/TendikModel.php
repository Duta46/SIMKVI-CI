<?php

namespace App\Models;

use CodeIgniter\Model;

class TendikModel extends Model
{
    protected $table            = 'tendik';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'nip', 'pangkat', 'golongan', 'tmt', 
        'jabatan_fungsional', 'tugas', 'tambahan', 
        'tmt_vokasi', 'pendidikan', 'tempat_lahir', 
        'tgl_lahir', 'tmt_pensiun', 'nomer_tlp'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'name'       => 'required|min_length[3]|max_length[255]',
        'nip'        => 'permit_empty|max_length[50]',
        'nomer_tlp'  => 'permit_empty|max_length[20]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
