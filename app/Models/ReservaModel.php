<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservaModel extends Model
{
    protected $table      = 'reservas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre', 'apellidos', 'telefono', 'correo', 'destino', 'estado'];

    public function getReservasWithDestino()
    {
        return $this->select('reservas.*, paquetes.nombre_paquete as nombre_paquete, paquetes.tiempo_estadia, paquetes.cant_personas, paquetes.costo as paquete_costo, paquetes.descripcion as paquete_descripcion, destino.nombre as nombre_ciudad')
                    ->join('paquetes', 'reservas.destino = paquetes.id', 'left')
                    ->join('destino', 'paquetes.ciudad_id = destino.id', 'left')
                    ->orderBy('reservas.id', 'DESC')
                    ->findAll();
    }
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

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
}
