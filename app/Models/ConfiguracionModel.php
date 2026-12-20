<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfiguracionModel extends Model
{
    protected $table      = 'configuracion';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_empresa','nit', 'correo','telefono','ciudad','direccion','facebook','instagram','twitter','linkedin','youtube','logo'];

    public function asegurarColumnaLogo(): void
    {
        try {
            $db = \Config\Database::connect();
            $exists = $db->query("SHOW COLUMNS FROM `configuracion` LIKE 'logo'")->getResultArray();
            if (empty($exists)) {
                $db->query("ALTER TABLE `configuracion` ADD COLUMN `logo` LONGTEXT NULL");
            }
        } catch (\Throwable $e) {
            log_message('error', 'No se pudo asegurar columna logo en configuracion: ' . $e->getMessage());
        }
    }

    public static function obtenerLogoUrl(): string
    {
        $fallback = base_url('assets/img/logo.png?v=20261220');
        try {
            $model = new self();
            $model->asegurarColumnaLogo();
            $row = $model->first();
            if (!empty($row['logo'])) {
                $logo = trim((string) $row['logo']);
                if (strpos($logo, 'data:image/') === 0 || strpos($logo, 'http://') === 0 || strpos($logo, 'https://') === 0) {
                    return $logo;
                }
                return base_url('assets/img/' . ltrim($logo, '/'));
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error leyendo logo de configuracion: ' . $e->getMessage());
        }
        return $fallback;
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