<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table      = 'mahasiswa'; // Nama tabel di database
    protected $primaryKey = 'nim';       // Primary key tabel

    // Kolom yang diizinkan untuk diisi
    protected $allowedFields = ['nama', 'umur'];

    public function getMahasiswa($nim = false)
    {
        if ($nim === false) {
            return $this->findAll();
        }

        return $this->where(['nim' => $nim])->first();
    }
}