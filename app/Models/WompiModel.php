<?php

namespace App\Models;

use CodeIgniter\Model;

class WompiModel extends Model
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
            CREATE TABLE IF NOT EXISTS `configuracion_wompi` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `modo` VARCHAR(20) NOT NULL DEFAULT 'sandbox',
                `public_key` VARCHAR(255) NULL,
                `private_key_enc` TEXT NULL,
                `events_secret_enc` TEXT NULL,
                `integrity_secret_enc` TEXT NULL,
                `activo` TINYINT(1) NOT NULL DEFAULT 0,
                `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pagos_wompi` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `reserva_turistica_id` INT(11) NOT NULL,
                `referencia` VARCHAR(120) NOT NULL,
                `monto_cop` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `monto_centavos` BIGINT(20) NOT NULL DEFAULT 0,
                `moneda` VARCHAR(10) NOT NULL DEFAULT 'COP',
                `estado` VARCHAR(30) NOT NULL DEFAULT 'PENDING',
                `wompi_tx_id` VARCHAR(120) NULL,
                `metodo_pago` VARCHAR(80) NULL,
                `correo_cliente` VARCHAR(150) NULL,
                `aplicado_a_reserva` TINYINT(1) NOT NULL DEFAULT 0,
                `pagado_en` DATETIME NULL,
                `respuesta_raw` LONGTEXT NULL,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uk_pagos_wompi_ref` (`referencia`),
                KEY `idx_pagos_wompi_reserva` (`reserva_turistica_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pagos_reservas` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `reserva_turistica_id` INT(11) NOT NULL,
                `monto` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `tipo` VARCHAR(30) NOT NULL DEFAULT 'abono',
                `canal` VARCHAR(40) NOT NULL DEFAULT 'efectivo',
                `referencia` VARCHAR(120) NULL,
                `nota` VARCHAR(255) NULL,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_pagos_res_reserva` (`reserva_turistica_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
    }

    private function obtenerClaveCifrado(): string
    {
        $seed = (string) (getenv('WOMPI_ENCRYPTION_KEY') ?: getenv('encryption.key') ?: 'BrisaDestino#WompiSecretKey!2026');
        return hash('sha256', $seed, true);
    }

    public function cifrarSecreto(string $plain): string
    {
        $plain = trim($plain);
        if ($plain === '') {
            return '';
        }
        $key = $this->obtenerClaveCifrado();
        $iv = random_bytes(16);
        $cipher = openssl_encrypt($plain, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $cipher);
    }

    public function descifrarSecreto(?string $encoded): string
    {
        $encoded = trim((string) $encoded);
        if ($encoded === '') {
            return '';
        }
        $raw = base64_decode($encoded, true);
        if ($raw === false || strlen($raw) <= 16) {
            return '';
        }
        $iv = substr($raw, 0, 16);
        $cipher = substr($raw, 16);
        $plain = openssl_decrypt($cipher, 'AES-256-CBC', $this->obtenerClaveCifrado(), OPENSSL_RAW_DATA, $iv);
        return $plain !== false ? $plain : '';
    }

    public function obtenerConfig(bool $incluirSecretos = false): array
    {
        $row = $this->db->table('configuracion_wompi')->orderBy('id', 'ASC')->get()->getRowArray();
        if (!$row) {
            return [
                'id' => null,
                'modo' => 'sandbox',
                'public_key' => '',
                'activo' => 0,
                'has_private_key' => false,
                'has_events_secret' => false,
                'has_integrity_secret' => false,
                'private_key' => '',
                'events_secret' => '',
                'integrity_secret' => '',
            ];
        }

        $prefixOf = static function (string $val): string {
            if ($val === '') return '';
            $parts = explode('_', $val);
            if (count($parts) >= 2) {
                return $parts[0] . '_' . $parts[1] . '_****';
            }
            return substr($val, 0, 6) . '****';
        };

        $privDec = $this->descifrarSecreto($row['private_key_enc'] ?? '');
        $evtDec = $this->descifrarSecreto($row['events_secret_enc'] ?? '');
        $intDec = $this->descifrarSecreto($row['integrity_secret_enc'] ?? '');

        $res = [
            'id' => (int) $row['id'],
            'modo' => $row['modo'] ?: 'sandbox',
            'public_key' => (string) ($row['public_key'] ?? ''),
            'activo' => (int) ($row['activo'] ?? 0),
            'has_private_key' => $privDec !== '',
            'has_events_secret' => $evtDec !== '',
            'has_integrity_secret' => $intDec !== '',
            'private_prefix' => $prefixOf($privDec),
            'events_prefix' => $prefixOf($evtDec),
            'integrity_prefix' => $prefixOf($intDec),
        ];

        if ($incluirSecretos) {
            $res['private_key'] = $privDec;
            $res['events_secret'] = $evtDec;
            $res['integrity_secret'] = $intDec;
        }
        return $res;
    }

    public function guardarConfig(array $input): bool
    {
        $existing = $this->db->table('configuracion_wompi')->orderBy('id', 'ASC')->get()->getRowArray();
        $data = [
            'modo' => in_array($input['modo'] ?? 'sandbox', ['sandbox', 'production'], true) ? $input['modo'] : 'sandbox',
            'public_key' => trim((string) ($input['public_key'] ?? '')),
            'activo' => !empty($input['activo']) ? 1 : 0,
        ];

        if (!empty($input['private_key'])) {
            $data['private_key_enc'] = $this->cifrarSecreto((string) $input['private_key']);
        }
        if (!empty($input['events_secret'])) {
            $data['events_secret_enc'] = $this->cifrarSecreto((string) $input['events_secret']);
        }
        if (!empty($input['integrity_secret'])) {
            $data['integrity_secret_enc'] = $this->cifrarSecreto((string) $input['integrity_secret']);
        }

        if ($existing) {
            return (bool) $this->db->table('configuracion_wompi')->where('id', $existing['id'])->update($data);
        }
        return (bool) $this->db->table('configuracion_wompi')->insert($data);
    }

    public function crearIntentoPago(int $reservaId, float $montoCop, string $correoCliente = ''): array
    {
        $referencia = 'BD-RES-' . $reservaId . '-' . time() . '-' . random_int(100, 999);
        $centavos = (int) round($montoCop * 100);
        $data = [
            'reserva_turistica_id' => $reservaId,
            'referencia' => $referencia,
            'monto_cop' => $montoCop,
            'monto_centavos' => $centavos,
            'moneda' => 'COP',
            'estado' => 'PENDING',
            'correo_cliente' => trim($correoCliente),
        ];
        $this->db->table('pagos_wompi')->insert($data);
        $data['id'] = (int) $this->db->insertID();
        return $data;
    }

    public function obtenerPorReferencia(string $referencia): ?array
    {
        $row = $this->db->table('pagos_wompi')->where('referencia', $referencia)->get()->getRowArray();
        return $row ?: null;
    }

    public function obtenerUltimoPagoReserva(int $reservaId): ?array
    {
        $row = $this->db->table('pagos_wompi')
            ->where('reserva_turistica_id', $reservaId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();
        return $row ?: null;
    }

    public function listarPagosPorReservas(): array
    {
        $rows = $this->db->table('pagos_wompi')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
        $map = [];
        foreach ($rows as $r) {
            $rid = (int) $r['reserva_turistica_id'];
            if (!isset($map[$rid])) {
                $map[$rid] = $r;
            } elseif ($r['estado'] === 'APPROVED' && $map[$rid]['estado'] !== 'APPROVED') {
                $map[$rid] = $r;
            }
        }
        return $map;
    }

    public function actualizarPago(int $pagoId, array $data): bool
    {
        return (bool) $this->db->table('pagos_wompi')->where('id', $pagoId)->update($data);
    }

    public function registrarPagoHistorial(int $reservaId, float $monto, string $tipo = 'abono', string $canal = 'efectivo', ?string $referencia = null, ?string $nota = null): int
    {
        $ref = $referencia ?: ('REC-RES-' . $reservaId . '-' . time() . '-' . random_int(10, 99));
        $this->db->table('pagos_reservas')->insert([
            'reserva_turistica_id' => $reservaId,
            'monto' => $monto,
            'tipo' => $tipo,
            'canal' => $canal,
            'referencia' => $ref,
            'nota' => $nota,
        ]);
        return (int) $this->db->insertID();
    }

    public function listarHistorialPagosReserva(int $reservaId): array
    {
        return $this->db->table('pagos_reservas')
            ->where('reserva_turistica_id', $reservaId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
