<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'harga', 'stok', 'gambar'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

   

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];


     protected $validationRules = [
        'nama' => 'required|min_length[3]',
        'harga' => 'required|numeric|greater_than[0]',
        'stok' => 'required|integer|greater_than_equal_to[0]',
        'gambar' => 'permit_empty'
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama barang wajib diisi',
            'min_length' => 'Nama barang minimal 3 karakter'
        ],
        'harga' => [
            'required' => 'Harga wajib diisi',
            'numeric'  => 'Harga harus berupa angka',
            'greater_than' => 'Harga harus lebih dari 0'
        ],
        'stok' => [
            'required' => 'Stok wajib diisi',
            'integer'  => 'Stok harus berupa angka',
            'greater_than_equal_to' => 'Stok tidak boleh minus'
        ]
    ];

    protected $skipValidation = false;
}
