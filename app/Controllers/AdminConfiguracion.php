<?php

namespace App\Controllers;
use App\Models\ConfiguracionModel;
use App\Models\DetallespermisosModel;

class AdminConfiguracion extends BaseController
{
    protected $configModel, $permisos; 

    public function __construct() {
        $this->configModel = new ConfiguracionModel();
        $this->configModel->asegurarColumnaLogo();
        $this->permisos = new DetallespermisosModel();
    }
    //   vista
    public function config()
    {      
        $session = session();
        $userId = $session->get('idUsuario'); // Obtener el ID del usuario desde la sesión
    
        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
    
        $data['permissions'] = array_column($permissions, 'id_permisos');
        if(in_array(3, $data['permissions'])){
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/configuracion/configuracion');
            echo view('layout/admin/footer');
        }else{
            echo view('layout/usuario/no_permisos');

        }
       
    }

    // obtenemos los datos de la empresa
    public function obtener()
    {
        $config = $this->configModel->first(); 

        if ($config) {
            $config['logo_url'] = ConfiguracionModel::obtenerLogoUrl();
            return $this->response->setJSON(['ok' => true, 'data' => $config]);
        } else {
            return $this->response->setJSON(['ok' => false, 'message' => 'No hay información de la configuración']);
        }
    }

    public function actualizar()
    {
        $idempresa = $this->request->getPost('idempresa');
        $nombre_empresa = $this->request->getPost('nombre_empresa');
        $nit = $this->request->getPost('nit');
        $correo = $this->request->getPost('correo');
        $telefono = $this->request->getPost('telefono');
        $ciudad = $this->request->getPost('ciudad');
        $direccion = $this->request->getPost('direccion');
        $normalizarUrl = static function ($url): string {
            $u = trim((string) $url);
            if ($u === '') {
                return '';
            }
            if (!preg_match('#^https?://#i', $u)) {
                $u = 'https://' . ltrim($u, '/');
            }
            return $u;
        };

        $facebook = $normalizarUrl($this->request->getPost('facebook'));
        $instagram = $normalizarUrl($this->request->getPost('instagram'));
        $twitter = $normalizarUrl($this->request->getPost('twitter'));
        $linkedin = $normalizarUrl($this->request->getPost('linkedin'));
        $youtube = $normalizarUrl($this->request->getPost('youtube'));

        $data = [
            'nombre_empresa' => $nombre_empresa,
            'nit' => $nit,
            'correo' => $correo,
            'telefono' => $telefono,
            'ciudad' => $ciudad,
            'direccion' => $direccion,
            'facebook' => $facebook,
            'instagram' => $instagram,
            'twitter' => $twitter,
            'linkedin' => $linkedin,
            'youtube' => $youtube,
        ];

        $logoFile = $this->request->getFile('logo');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            $mime = $logoFile->getMimeType();
            $permitidos = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/svg+xml'];
            if (!in_array($mime, $permitidos, true)) {
                return $this->response->setJSON(['ok' => false, 'message' => 'Formato de logo no válido. Usa PNG, JPG, WEBP o SVG.']);
            }
            if ($logoFile->getSize() > 2 * 1024 * 1024) {
                return $this->response->setJSON(['ok' => false, 'message' => 'El logo no debe superar 2 MB.']);
            }
            $bin = file_get_contents($logoFile->getTempName());
            if ($bin !== false) {
                $data['logo'] = 'data:' . $mime . ';base64,' . base64_encode($bin);
            }
        } elseif ($this->request->getPost('restaurar_logo') === '1') {
            $data['logo'] = null;
        }
        
        if(empty($idempresa)){
             $this->configModel->insert($data);
             return $this->response->setJSON([
                 'ok' => true,
                 'message' => 'Configuración insertada correctamente',
                 'logo_url' => ConfiguracionModel::obtenerLogoUrl(),
             ]);

        }else{
            if ($this->configModel->update($idempresa, $data)) { 
                return $this->response->setJSON([
                    'ok' => true,
                    'message' => 'Configuración actualizada correctamente',
                    'logo_url' => ConfiguracionModel::obtenerLogoUrl(),
                ]);
             } else {
                return $this->response->setJSON(['ok' => false, 'message' => 'No se pudo actualizar la configuración']);
             }
        }
       
    }
}

