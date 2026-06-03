<?php

namespace App\Models;

use CodeIgniter\Model;

class MbkmModel extends Model
{
    protected $table            = 'mbkm';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['mahasiswa_id', 'jenis_mbkm', 'tempat', 'start_date', 'end_date'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'mahasiswa_id' => 'required|numeric',
        'jenis_mbkm'   => 'required|min_length[3]|max_length[100]',
        'tempat'       => 'required|max_length[255]',
        'start_date'   => 'required|valid_date',
        'end_date'     => 'required|valid_date',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
