<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdiModel extends Model
{
    protected $table            = 'prodi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = ['nama_prodi'];

    protected $useTimestamps = true;

    // Relasi ke User (Kaprodi)
    public function getKaprodi($kaprodi_id)
    {
        if (!$kaprodi_id) return null;
        $userModel = new UserModel();
        return $userModel->find($kaprodi_id);
    }
}
