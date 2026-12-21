<?php
namespace App\Models;

use CodeIgniter\Model;

class VuelosModel extends Model
{
    protected $table = 'vuelos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nombre',
        'aerolinea',
        'origen',
        'destino',
        'precio_desde',
        'etiqueta',
        'descripcion',
        'imagen_data',
        'estado',
    ];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = false;

    public function __construct()
    {
        parent::__construct();
        $this->asegurarColumnas();
    }

    public function asegurarColumnas(): void
    {
        try {
            $db = \Config\Database::connect();
            $cols = [
                'aerolinea'    => "VARCHAR(120) NULL",
                'origen'       => "VARCHAR(100) NULL",
                'destino'      => "VARCHAR(100) NULL",
                'precio_desde' => "DECIMAL(12,2) NULL DEFAULT 0",
                'etiqueta'     => "VARCHAR(60) NULL",
                'descripcion'  => "TEXT NULL",
                'imagen_data'  => "LONGTEXT NULL",
                'estado'       => "TINYINT(1) NOT NULL DEFAULT 1",
            ];
            foreach ($cols as $col => $def) {
                $exists = $db->query("SHOW COLUMNS FROM `vuelos` LIKE '{$col}'")->getResultArray();
                if (empty($exists)) {
                    $db->query("ALTER TABLE `vuelos` ADD COLUMN `{$col}` {$def}");
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'No se pudieron asegurar columnas en vuelos: ' . $e->getMessage());
        }
    }

    public static function obtenerImagenSrc(array $vuelo): string
    {
        if (!empty($vuelo['imagen_data']) && strpos((string) $vuelo['imagen_data'], 'data:image/') === 0) {
            return (string) $vuelo['imagen_data'];
        }
        if (!empty($vuelo['nombre']) && file_exists(FCPATH . 'uploads/' . $vuelo['nombre'])) {
            return base_url('uploads/' . $vuelo['nombre']);
        }
        return base_url('assets/img/carousel-2.jpg');
    }
}
