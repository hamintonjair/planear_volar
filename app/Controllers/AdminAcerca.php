<?php

namespace App\Controllers;

use App\Models\DetallespermisosModel;
use App\Models\AcercaModel;
use App\Models\PaqueteFotoModel;

class AdminAcerca extends BaseController
{
    protected $acercaModel, $permisos;

    public function __construct()
    {
        $this->acercaModel = new AcercaModel();
        $this->permisos = new DetallespermisosModel();
        $this->asegurarColumnaImagen();
    }

    private function asegurarColumnaImagen(): void
    {
        try {
            $db = \Config\Database::connect();
            $col = $db->query("SHOW COLUMNS FROM `acercade` LIKE 'imagen'")->getRowArray();
            if ($col && stripos((string) ($col['Type'] ?? ''), 'longtext') === false) {
                $db->query("ALTER TABLE `acercade` MODIFY `imagen` LONGTEXT NOT NULL");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando columna imagen en acercade: ' . $e->getMessage());
        }
    }

    public function about()
    {
        $session = session();
        if (!$session->get('activo')) {
            return redirect()->to(base_url('login'));
        }
        $userId = $session->get('idUsuario');

        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['permissions'] = array_column($permissions, 'id_permisos');

        if (in_array(1, $data['permissions']) || strtolower((string) $session->get('rol')) === 'administrador') {
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/empresa/nosotros/acerca_de');
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }

    public function obtener()
    {
        $acerca = $this->acercaModel->first();

        if ($acerca) {
            $acerca['imagen_url'] = PaqueteFotoModel::resolverUrlFoto($acerca['imagen'] ?? '', '1727302558_a4fa1fab84ead56ea857.jpg');
            return $this->response->setJSON(['ok' => true, 'data' => $acerca]);
        } else {
            return $this->response->setJSON(['ok' => false, 'message' => 'No se pudo obtener la información']);
        }
    }

    // insertar y actualizar
    public function actualizar()
    {
        $idacerca = $this->request->getPost('idacerca');
        $nombre = $this->request->getPost('nombre');
        $descripcion = $this->request->getPost('descripcion');

        $data = [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
        ];

        $file = $this->request->getFile('imagen');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $mime = $file->getMimeType();
            $permitidos = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/gif'];
            if (!in_array($mime, $permitidos, true)) {
                return $this->response->setJSON(['ok' => false, 'message' => 'Formato de imagen no válido. Usa PNG, JPG o WEBP.']);
            }
            if ($file->getSize() > 3 * 1024 * 1024) {
                return $this->response->setJSON(['ok' => false, 'message' => 'La imagen no debe superar 3 MB.']);
            }
            $bin = file_get_contents($file->getTempName());
            if ($bin !== false) {
                $data['imagen'] = 'data:' . $mime . ';base64,' . base64_encode($bin);
            }
        }

        if ($idacerca) {
            $result = $this->acercaModel->update($idacerca, $data);
            $message = $result ? 'Información actualizada correctamente.' : 'Error al actualizar la información.';
        } else {
            if (!isset($data['imagen'])) {
                $data['imagen'] = '1727302558_a4fa1fab84ead56ea857.jpg';
            }
            $result = $this->acercaModel->insert($data);
            $message = $result ? 'Información insertada correctamente.' : 'Error al insertar la información.';
        }

        $actual = $this->acercaModel->first();
        return $this->response->setJSON([
            'ok' => (bool) $result,
            'message' => $message,
            'post' => $message,
            'imagen_url' => PaqueteFotoModel::resolverUrlFoto($actual['imagen'] ?? '', '1727302558_a4fa1fab84ead56ea857.jpg'),
        ]);
    }
}
