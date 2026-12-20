<?php

namespace App\Models;

use CodeIgniter\Model;

class AplicacionModel extends Model
{
    protected $table = 'aplicaciones';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'vacante_id',
        'nombre',
        'apellidos',
        'telefono',
        'direccion',
        'correo',
        'estudio',
        'profesion',
        'anio_inicio',
        'anio_final',
        'fecha_nacimiento',
        'ciudad',
        'otros_estudios',
        'idiomas',
        'curriculum',
        'curriculum_data',
        'curriculum_mime',
        'estado'
    ];

    public function asegurarColumnasCurriculum(): void
    {
        try {
            $db = \Config\Database::connect();
            $c1 = $db->query("SHOW COLUMNS FROM `aplicaciones` LIKE 'curriculum_data'")->getResultArray();
            if (empty($c1)) {
                $db->query("ALTER TABLE `aplicaciones` ADD COLUMN `curriculum_data` LONGTEXT NULL AFTER `curriculum`");
            }
            $c2 = $db->query("SHOW COLUMNS FROM `aplicaciones` LIKE 'curriculum_mime'")->getResultArray();
            if (empty($c2)) {
                $db->query("ALTER TABLE `aplicaciones` ADD COLUMN `curriculum_mime` VARCHAR(120) NULL AFTER `curriculum_data`");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando columnas de curriculum en aplicaciones: ' . $e->getMessage());
        }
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