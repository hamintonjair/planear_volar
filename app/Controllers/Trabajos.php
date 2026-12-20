<?php

namespace App\Controllers;

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Models\ConfiguracionModel;
use App\Models\VacanteModel;
use App\Libraries\NotificacionService;

class Trabajos extends BaseController
{
    public function trabajos()
    {

        $vacantes = new VacanteModel();
        $data['vacantes'] = $vacantes->findAll();

        $configuracionModel = new ConfiguracionModel();
        $configuracion = $configuracionModel->findAll();
        // Aplicar nl2br a la descripción y formatear la fecha
        foreach ($data['vacantes'] as &$vacante) {
            $vacante['descripcion'] = nl2br($vacante['descripcion']);
            $vacante['dia'] = date('d', strtotime($vacante['fecha_publicacion']));
            $vacante['mes'] = date('M', strtotime($vacante['fecha_publicacion']));
        }

        echo view('layout/sitio/principal/header', compact('configuracion'));
        echo view('layout/sitio/trabajos/trabajos', $data);
        echo view('layout/sitio/principal/footer', compact('configuracion'));
    }
    public function apply()
    {
        $request = \Config\Services::request();

        // Validación de los datos
        $validation = \Config\Services::validation();
        $validation->setRules([
            'vacante_id' => 'required|integer',
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'codigo_pais' => 'required|string',
            'telefono' => 'required|string',
            'direccion' => 'required|string',
            'correo' => 'required|valid_email',
            'estudio' => 'required|string',
            'profesion' => 'required|string',
            'anio_inicio' => 'required|valid_date',
            'anio_final' => 'required|valid_date',
            'fecha_nacimiento' => 'required|valid_date',
            'ciudad' => 'required|string',
            'otros_estudios' => 'permit_empty',
            'idiomas' => 'permit_empty',
            'curriculum' => 'uploaded[curriculum]|max_size[curriculum,4096]|ext_in[curriculum,pdf,doc,docx]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors(),
            ]);
        }

        // Guardar los datos de la solicitud
        $aplicacionModel = new \App\Models\AplicacionModel();
        $aplicacionData = [
            'vacante_id' => $request->getPost('vacante_id'),
            'nombre' => $request->getPost('nombre'),
            'apellidos' => $request->getPost('apellidos'),
            'telefono' => $request->getPost('codigo_pais') . $request->getPost('telefono'),
            'direccion' => $request->getPost('direccion'),
            'correo' => $request->getPost('correo'),
            'estudio' => $request->getPost('estudio'),
            'profesion' => $request->getPost('profesion'),
            'anio_inicio' => $request->getPost('anio_inicio'),
            'anio_final' => $request->getPost('anio_final'),
            'fecha_nacimiento' => $request->getPost('fecha_nacimiento'),
            'ciudad' => $request->getPost('ciudad'),
            'otros_estudios' => implode(", ", $request->getPost('otros_estudios')),
            'idiomas' => implode(", ", $request->getPost('idiomas')),
        ];

        // Guardar el archivo del curriculum
        $curriculum = $this->request->getFile('curriculum');
        if ($curriculum->isValid() && !$curriculum->hasMoved()) {
            $newName = $curriculum->getRandomName();
            if ($curriculum->move(FCPATH . 'uploads', $newName)) {
                $aplicacionData['curriculum'] = $newName;
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al mover el archivo del curriculum.',
                    'error' => $curriculum->getErrorString()
                ]);
            }
        }

        // Insertar la aplicación en la base de datos
        $aplicacionModel->insert($aplicacionData);

        $telefonoDestino = $request->getPost('codigo_pais') . $request->getPost('telefono');
        $this->sendSmsNotification($telefonoDestino, 'Aplicado');

        $correoAspirante = (string) $request->getPost('correo');
        $nombreAspirante = trim((string) $request->getPost('nombre') . ' ' . (string) $request->getPost('apellidos'));
        if ($correoAspirante !== '') {
            $notif = new NotificacionService();
            $notif->enviarCorreo(
                $correoAspirante,
                'Postulación recibida — BRISA & DESTINO',
                '<p>Hola <strong>' . htmlspecialchars($nombreAspirante, ENT_QUOTES, 'UTF-8') . '</strong>,</p>' .
                '<p>Hemos recibido correctamente tu postulación en <strong>Brisa &amp; Destino</strong>.</p>' .
                '<p><strong>Estado actual:</strong> Aplicado</p>' .
                '<p>Te notificaremos por correo y/o SMS cualquier actualización en tu proceso de selección.</p>'
            );
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Solicitud enviada correctamente. Te notificaremos por correo y/o SMS sobre el estado de tu aplicación.',
        ]);
    }
    // enviar notificacion al telefono (configurado desde Administración > Correo y SMS)
    private function sendSmsNotification($to, $estado)
    {
        $notif = new NotificacionService();
        $messageBody = "Estimado/a, hemos recibido tu postulación en BRISA & DESTINO. Estado actual: $estado. Te informaremos de cualquier novedad.";
        $notif->enviarSms((string) $to, $messageBody);
    }
}
