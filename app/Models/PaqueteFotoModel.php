<?php

namespace App\Models;

use CodeIgniter\Model;

class PaqueteFotoModel extends Model
{
    protected $table            = 'paquete_fotos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['paquete_id', 'imagen', 'orden'];
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->asegurarEstructura();
    }

    public function asegurarEstructura(): void
    {
        try {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `paquete_fotos` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `paquete_id` INT(11) NOT NULL,
                    `imagen` LONGTEXT NOT NULL,
                    `orden` INT(11) NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_paquete_fotos_paquete` (`paquete_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            // Asegurar que paquetes.foto acepte data URLs en Base64 (LONGTEXT)
            $col = $this->db->query("SHOW COLUMNS FROM `paquetes` LIKE 'foto'")->getRowArray();
            if ($col && stripos((string) ($col['Type'] ?? ''), 'longtext') === false) {
                $this->db->query("ALTER TABLE `paquetes` MODIFY `foto` LONGTEXT NOT NULL");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando tabla paquete_fotos: ' . $e->getMessage());
        }
    }

    public static function resolverUrlFoto(?string $foto, ?string $defaultUpload = null): string
    {
        $foto = trim((string) $foto);
        if ($foto === '') {
            return $defaultUpload ? base_url('uploads/' . ltrim($defaultUpload, '/')) : base_url('assets/img/logo.png?v=20261220');
        }
        if (strpos($foto, 'data:image/') === 0 || strpos($foto, 'http://') === 0 || strpos($foto, 'https://') === 0) {
            return $foto;
        }
        $rel = ltrim($foto, '/');
        if (defined('FCPATH') && !file_exists(FCPATH . 'uploads/' . $rel)) {
            if ($defaultUpload && file_exists(FCPATH . 'uploads/' . ltrim($defaultUpload, '/'))) {
                return base_url('uploads/' . ltrim($defaultUpload, '/'));
            }
            return base_url('assets/img/logo.png?v=20261220');
        }
        return base_url('uploads/' . $rel);
    }

    public function listarPorPaquete(int $paqueteId): array
    {
        $rows = $this->db->table('paquete_fotos')
            ->where('paquete_id', $paqueteId)
            ->orderBy('orden', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $r['url'] = self::resolverUrlFoto($r['imagen'] ?? '');
        }
        return $rows;
    }

    public function contarPorPaquete(int $paqueteId): int
    {
        return (int) $this->db->table('paquete_fotos')
            ->where('paquete_id', $paqueteId)
            ->countAllResults();
    }

    public function agregarFoto(int $paqueteId, string $imagenData, int $orden = 0): int
    {
        $this->db->table('paquete_fotos')->insert([
            'paquete_id' => $paqueteId,
            'imagen'     => $imagenData,
            'orden'      => $orden,
        ]);
        return (int) $this->db->insertID();
    }

    public function eliminarFoto(int $fotoId): bool
    {
        return (bool) $this->db->table('paquete_fotos')->where('id', $fotoId)->delete();
    }

    public function eliminarPorPaquete(int $paqueteId): bool
    {
        return (bool) $this->db->table('paquete_fotos')->where('paquete_id', $paqueteId)->delete();
    }
}
