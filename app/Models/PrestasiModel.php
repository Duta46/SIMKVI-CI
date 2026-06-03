<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{
    protected $table            = 'prestasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['dosen_id', 'nama_prestasi', 'tempat', 'tanggal'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'dosen_id'      => 'required|numeric',
        'nama_prestasi' => 'required|min_length[3]|max_length[255]',
        'tempat'        => 'required|max_length[255]',
        'tanggal'       => 'required',
    ];

    /**
     * Get students associated with a specific achievement
     */
    public function getMahasiswa($prestasiId)
    {
        return $this->db->table('prestasi_mahasiswa')
            ->select('mahasiswa.*')
            ->join('mahasiswa', 'mahasiswa.id = prestasi_mahasiswa.mahasiswa_id')
            ->where('prestasi_id', $prestasiId)
            ->get()
            ->getResult();
    }

    /**
     * Get students associated with multiple achievements (Cegah N+1)
     */
    public function getMahasiswaBatch(array $prestasiIds)
    {
        if (empty($prestasiIds)) return [];

        return $this->db->table('prestasi_mahasiswa')
            ->select('prestasi_mahasiswa.prestasi_id, mahasiswa.*')
            ->join('mahasiswa', 'mahasiswa.id = prestasi_mahasiswa.mahasiswa_id')
            ->whereIn('prestasi_id', $prestasiIds)
            ->get()
            ->getResult();
    }

    /**
     * Sync students for an achievement
     */
    public function syncMahasiswa($prestasiId, array $mahasiswaIds)
    {
        // Remove old associations
        $this->db->table('prestasi_mahasiswa')->where('prestasi_id', $prestasiId)->delete();

        // Add new associations
        if (!empty($mahasiswaIds)) {
            $data = [];
            foreach ($mahasiswaIds as $mId) {
                $data[] = [
                    'prestasi_id'  => $prestasiId,
                    'mahasiswa_id' => $mId
                ];
            }
            $this->db->table('prestasi_mahasiswa')->insertBatch($data);
        }
    }
}
