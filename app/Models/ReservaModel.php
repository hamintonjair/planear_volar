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

    protected $allowedFields = ['nombre', 'apellidos', 'cedula', 'telefono', 'correo', 'destino', 'estado'];

    public function asegurarColumnas(): void
    {
        try {
            $db = \Config\Database::connect();
            $c = $db->query("SHOW COLUMNS FROM `reservas` LIKE 'cedula'")->getResultArray();
            if (empty($c)) {
                $db->query("ALTER TABLE `reservas` ADD COLUMN `cedula` VARCHAR(25) NULL AFTER `apellidos`");
            }
            $t = $db->query("SHOW COLUMNS FROM `reservas` LIKE 'telefono'")->getRowArray();
            if ($t && stripos((string) ($t['Type'] ?? ''), 'varchar') === false) {
                $db->query("ALTER TABLE `reservas` MODIFY `telefono` VARCHAR(25) NOT NULL");
            }
            $cc = $db->query("SHOW COLUMNS FROM `clientes` LIKE 'cedula'")->getRowArray();
            if ($cc && stripos((string) ($cc['Type'] ?? ''), 'varchar') === false) {
                $db->query("ALTER TABLE `clientes` MODIFY `cedula` VARCHAR(25) NOT NULL");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando columnas de reservas/clientes: ' . $e->getMessage());
        }
    }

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
