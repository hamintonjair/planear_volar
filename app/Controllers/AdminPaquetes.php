<?php

namespace App\Controllers;

use App\Models\PaqueteModel;
use App\Models\PaqueteFotoModel;
use App\Models\DetallespermisosModel;
use App\Models\DestinoModel;

class AdminPaquetes extends BaseController
{
    protected $paqueteModel, $fotoModel, $permisos, $destinoModel;

    public function __construct()
    {
        $this->paqueteModel = new PaqueteModel();
        $this->fotoModel = new PaqueteFotoModel();
        $this->permisos = new DetallespermisosModel();
        $this->destinoModel = new DestinoModel();
    }

    private function convertirImagenBase64($file): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }
        $mime = $file->getMimeType();
        $permitidos = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/gif'];
        if (!in_array($mime, $permitidos, true)) {
            return null;
        }
        if ($file->getSize() > 3 * 1024 * 1024) {
            return null;
        }
        $bin = file_get_contents($file->getTempName());
        if ($bin === false) {
            return null;
        }
        return 'data:' . $mime . ';base64,' . base64_encode($bin);
    }

    private function guardarFotosAdicionales(int $paqueteId): void
    {
        $files = $this->request->getFileMultiple('fotos');
        if (empty($files)) {
            return;
        }
        $orden = $this->fotoModel->contarPorPaquete($paqueteId);
        foreach ($files as $file) {
            $b64 = $this->convertirImagenBase64($file);
            if ($b64 !== null) {
                $orden++;
                $this->fotoModel->agregarFoto($paqueteId, $b64, $orden);
            }
        }
    }

    public function packages()
    {
        $session = session();
        if (!$session->get('activo')) {
            return redirect()->to(base_url('login'));
        }
        $userId = $session->get('idUsuario');

        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['destinos'] = $this->destinoModel->findAll();

        $data['permissions'] = array_column($permissions, 'id_permisos');
        if (in_array(10, $data['permissions']) || strtolower((string) $session->get('rol')) === 'administrador') {
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/paquetes_turistico/paquetes_turistico', $data);
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }

    // listar paquetes
    public function listar()
    {
        $paquetes = $this->paqueteModel->where('estado', 1)->findAll();

        foreach ($paquetes as &$item) {
            $item['descripcion'] = implode(' ', array_slice(explode(' ', $item['descripcion']), 0, 20)) . '...';
            $dest = $this->destinoModel->find($item['ciudad_id']);
            $item['nombre_ciudad'] = $dest ? $dest['nombre'] : 'Sin destino';

            if ($item['estado'] == 1) {
                $item['estado'] = '<span class="badge badge-success">Activo</span>';
            }

            $session = session();
            if ($session->get('rol') == 'Administrador') {
                $item['accion'] = '<button class="btn btn-danger btn-sm eliminar" onclick="eliminarPaquete(' . $item['id'] . ')"><i class="fas fa-trash-alt"></i></button> ';
                $item['accion'] .= '<button class="btn btn-primary btn-sm editar" onclick="editarPaquete(' . $item['id'] . ')"><i class="fas fa-edit"></i></button> ';
            } else {
                $item['accion'] = '<button class="btn btn-danger btn-sm eliminar" onclick="eliminarPaquete(' . $item['id'] . ')" disabled><i class="fas fa-trash-alt"></i></button> ';
                $item['accion'] .= '<button class="btn btn-primary btn-sm editar" onclick="editarPaquete(' . $item['id'] . ')"><i class="fas fa-edit"></i></button> ';
            }

            $extras = $this->fotoModel->contarPorPaquete((int) $item['id']);
            $badgeExtras = $extras > 0
                ? '<div class="mt-1"><span class="badge bg-info text-dark">+' . $extras . ' foto' . ($extras > 1 ? 's' : '') . '</span></div>'
                : '';

            if (!empty($item['foto'])) {
                $urlFoto = PaqueteFotoModel::resolverUrlFoto($item['foto']);
                $item['foto'] = '<img src="' . $urlFoto . '" class="img-thumbnail" style="width: 140px; height: 80px; object-fit: cover;">' . $badgeExtras;
            } else {
                $item['foto'] = $badgeExtras;
            }
        }

        echo json_encode($paquetes, JSON_UNESCAPED_UNICODE);
    }

    // registrar paquetes
    public function registrar()
    {
        $post = $this->request->getPost();
        $data = [
            'nombre_paquete' => $post['nombre_paquete'] ?? '',
            'ciudad_id'      => $post['ciudad_id'] ?? 0,
            'tiempo_estadia' => $post['tiempo_estadia'] ?? '',
            'cant_personas'  => $post['cant_personas'] ?? '',
            'descripcion'    => $post['descripcion'] ?? '',
            'costo'          => $post['costo'] ?? 0,
            'foto'           => '',
        ];

        $file = $this->request->getFile('foto');
        $b64 = $this->convertirImagenBase64($file);
        if ($b64 !== null) {
            $data['foto'] = $b64;
        }

        $newId = $this->paqueteModel->insert($data);
        if ($newId) {
            $this->guardarFotosAdicionales((int) $newId);
            return $this->response->setJSON([
                'ok'      => true,
                'message' => 'Paquete registrado correctamente.',
            ]);
        }

        return $this->response->setJSON([
            'ok'      => false,
            'message' => 'Error al registrar el paquete.',
        ]);
    }

    // obtener los paquetes
    public function obtener($id)
    {
        $builder = $this->paqueteModel->table('paquetes');
        $builder->select('paquetes.*, destino.nombre as ciudad_nombre');
        $builder->join('destino', 'paquetes.ciudad_id = destino.id', 'left');
        $builder->where('paquetes.id', $id);
        $paquete = $builder->get()->getRowArray();

        if ($paquete) {
            $paquete['foto_url'] = PaqueteFotoModel::resolverUrlFoto($paquete['foto'] ?? '');
            $galeria = $this->fotoModel->listarPorPaquete((int) $id);
            $paquete['galeria'] = array_map(static function ($f) {
                return ['id' => (int) $f['id'], 'url' => $f['url']];
            }, $galeria);
            return $this->response->setJSON(['ok' => true, 'data' => $paquete]);
        } else {
            return $this->response->setJSON(['ok' => false, 'message' => 'Paquete no encontrado.']);
        }
    }

    // actualizar
    public function actualizar()
    {
        $post = $this->request->getPost();
        $id = (int) ($post['idPaquetes'] ?? 0);

        $data = [
            'nombre_paquete' => $post['nombre_paquete'] ?? '',
            'ciudad_id'      => $post['ciudad_id'] ?? 0,
            'tiempo_estadia' => $post['tiempo_estadia'] ?? '',
            'cant_personas'  => $post['cant_personas'] ?? '',
            'descripcion'    => $post['descripcion'] ?? '',
            'costo'          => $post['costo'] ?? 0,
        ];

        $file = $this->request->getFile('foto');
        $b64 = $this->convertirImagenBase64($file);
        if ($b64 !== null) {
            $data['foto'] = $b64;
        }

        $result = $this->paqueteModel->update($id, $data);
        $this->guardarFotosAdicionales($id);

        return $this->response->setJSON([
            'ok'      => (bool) $result,
            'message' => $result ? 'Paquete actualizado correctamente.' : 'Error al actualizar el paquete.',
        ]);
    }

    public function eliminarFoto($fotoId)
    {
        $ok = $this->fotoModel->eliminarFoto((int) $fotoId);
        return $this->response->setJSON([
            'ok'      => $ok,
            'message' => $ok ? 'Foto eliminada de la galería.' : 'No se pudo eliminar la foto.',
        ]);
    }

    public function eliminar($id)
    {
        $this->fotoModel->eliminarPorPaquete((int) $id);
        $result = $this->paqueteModel->delete($id);
        return $this->response->setJSON([
            'ok'      => (bool) $result,
            'message' => $result ? 'Paquete eliminado correctamente.' : 'Error al eliminar el paquete.',
        ]);
    }

    public function getPaqueteDescripcion($id)
    {
        $paquete = $this->paqueteModel->find($id);

        return $this->response->setJSON([
            'success'     => true,
            'descripcion' => $paquete['descripcion'],
            'costo'       => $paquete['costo'],
        ]);
    }
}
