<?php

namespace App\Models;

use CodeIgniter\Model;

class PkmMasyarakatModel extends Model
{
    protected $table            = 'pkm_masyarakat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['dosen_id', 'nama_jurnal', 'penelitian', 'mitra', 'tempat'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'dosen_id'    => 'required|numeric',
        'nama_jurnal' => 'required|min_length[3]|max_length[255]',
        'penelitian'  => 'required|min_length[3]|max_length[255]',
        'mitra'       => 'required|max_length[255]',
        'tempat'      => 'required|max_length[255]',
    ];
}
