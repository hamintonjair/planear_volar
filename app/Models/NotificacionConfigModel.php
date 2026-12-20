<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificacionConfigModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->asegurarTablas();
    }

    public function asegurarTablas(): void
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `configuracion_correo` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `etiqueta` VARCHAR(100) NOT NULL DEFAULT 'Principal',
                `proveedor` VARCHAR(20) NOT NULL DEFAULT 'brevo',
                `api_key` TEXT NULL,
                `smtp_host` VARCHAR(150) NULL,
                `smtp_port` INT(11) NULL DEFAULT 587,
                `smtp_user` VARCHAR(150) NULL,
                `smtp_pass` TEXT NULL,
                `smtp_crypto` VARCHAR(10) NULL DEFAULT 'tls',
                `remitente_correo` VARCHAR(150) NOT NULL,
                `remitente_nombre` VARCHAR(120) NOT NULL DEFAULT 'BRISA & DESTINO',
                `es_predeterminada` TINYINT(1) NOT NULL DEFAULT 0,
                `activo` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `configuracion_sms` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `proveedor` VARCHAR(30) NOT NULL DEFAULT 'twilio',
                `account_sid` VARCHAR(150) NULL,
                `auth_token` TEXT NULL,
                `from_number` VARCHAR(40) NULL,
                `codigo_pais_default` VARCHAR(10) NOT NULL DEFAULT '+57',
                `activo` TINYINT(1) NOT NULL DEFAULT 0,
                `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
    }

    // ==================== CORREO ====================

    public function listarCorreos(): array
    {
        return $this->db->table('configuracion_correo')
            ->orderBy('es_predeterminada', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function obtenerCorreo(int $id): ?array
    {
        $row = $this->db->table('configuracion_correo')->where('id', $id)->get()->getRowArray();
        return $row ?: null;
    }

    public function obtenerCorreoPredeterminado(): ?array
    {
        $row = $this->db->table('configuracion_correo')
            ->where('activo', 1)
            ->orderBy('es_predeterminada', 'DESC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getRowArray();
        return $row ?: null;
    }

    public function guardarCorreo(array $data, ?int $id = null): int
    {
        $table = $this->db->table('configuracion_correo');
        $esPredet = !empty($data['es_predeterminada']) ? 1 : 0;

        if ($esPredet === 1) {
            $this->db->table('configuracion_correo')->update(['es_predeterminada' => 0]);
        }

        if ($id) {
            $existing = $this->obtenerCorreo($id);
            if ($existing) {
                if (isset($data['api_key']) && $data['api_key'] === '') {
                    unset($data['api_key']);
                }
                if (isset($data['smtp_pass']) && $data['smtp_pass'] === '') {
                    unset($data['smtp_pass']);
                }
                $table->where('id', $id)->update($data);
                $this->asegurarAlgunaPredeterminada();
                return $id;
            }
        }

        $total = $this->db->table('configuracion_correo')->countAllResults();
        if ($total === 0) {
            $data['es_predeterminada'] = 1;
        }
        $table->insert($data);
        $newId = (int) $this->db->insertID();
        $this->asegurarAlgunaPredeterminada();
        return $newId;
    }

    public function marcarPredeterminada(int $id): bool
    {
        $existing = $this->obtenerCorreo($id);
        if (!$existing) {
            return false;
        }
        $this->db->table('configuracion_correo')->update(['es_predeterminada' => 0]);
        return (bool) $this->db->table('configuracion_correo')
            ->where('id', $id)
            ->update(['es_predeterminada' => 1, 'activo' => 1]);
    }

    public function eliminarCorreo(int $id): bool
    {
        $ok = (bool) $this->db->table('configuracion_correo')->where('id', $id)->delete();
        $this->asegurarAlgunaPredeterminada();
        return $ok;
    }

    private function asegurarAlgunaPredeterminada(): void
    {
        $hay = $this->db->table('configuracion_correo')->where('es_predeterminada', 1)->countAllResults();
        if ($hay === 0) {
            $primero = $this->db->table('configuracion_correo')->orderBy('id', 'ASC')->get()->getRowArray();
            if ($primero) {
                $this->db->table('configuracion_correo')
                    ->where('id', $primero['id'])
                    ->update(['es_predeterminada' => 1]);
            }
        }
    }

    // ==================== SMS (TWILIO) ====================

    public function obtenerSms(): array
    {
        $row = $this->db->table('configuracion_sms')->orderBy('id', 'ASC')->get()->getRowArray();
        if (!$row) {
            return [
                'id' => null,
                'proveedor' => 'twilio',
                'account_sid' => '',
                'auth_token' => '',
                'from_number' => '',
                'codigo_pais_default' => '+57',
                'activo' => 0,
            ];
        }
        return $row;
    }

    public function guardarSms(array $data): bool
    {
        $existing = $this->db->table('configuracion_sms')->orderBy('id', 'ASC')->get()->getRowArray();
        if ($existing) {
            if (isset($data['auth_token']) && $data['auth_token'] === '') {
                unset($data['auth_token']);
            }
            return (bool) $this->db->table('configuracion_sms')
                ->where('id', $existing['id'])
                ->update($data);
        }
        return (bool) $this->db->table('configuracion_sms')->insert($data);
    }
}
