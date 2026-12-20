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
            'curriculum' => [
                'rules' => 'uploaded[curriculum]|max_size[curriculum,6144]|ext_in[curriculum,pdf,doc,docx]',
                'errors' => [
                    'uploaded' => 'Debes adjuntar tu currículum (PDF, DOC o DOCX).',
                    'max_size' => 'El currículum supera el peso máximo permitido de 6 MB.',
                    'ext_in'   => 'Formato no permitido. Solo se aceptan archivos PDF, DOC o DOCX.',
                ],
            ],
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $firstErr = !empty($errors) ? reset($errors) : 'Revisa los campos obligatorios del formulario.';
            return $this->response->setJSON([
                'success' => false,
                'message' => $firstErr,
                'errors'  => $errors,
            ]);
        }

        $otrosPost = $request->getPost('otros_estudios');
        $idiomasPost = $request->getPost('idiomas');
        $otrosLimpios = is_array($otrosPost) ? array_values(array_filter(array_map('trim', $otrosPost))) : [];
        $idiomasLimpios = is_array($idiomasPost) ? array_values(array_filter(array_map('trim', $idiomasPost))) : [];

        // Guardar los datos de la solicitud
        $aplicacionModel = new \App\Models\AplicacionModel();
        $aplicacionData = [
            'vacante_id' => $request->getPost('vacante_id'),
            'nombre' => trim((string) $request->getPost('nombre')),
            'apellidos' => trim((string) $request->getPost('apellidos')),
            'telefono' => trim((string) $request->getPost('codigo_pais')) . trim((string) $request->getPost('telefono')),
            'direccion' => trim((string) $request->getPost('direccion')),
            'correo' => trim((string) $request->getPost('correo')),
            'estudio' => trim((string) $request->getPost('estudio')),
            'profesion' => trim((string) $request->getPost('profesion')),
            'anio_inicio' => $request->getPost('anio_inicio'),
            'anio_final' => $request->getPost('anio_final'),
            'fecha_nacimiento' => $request->getPost('fecha_nacimiento'),
            'ciudad' => trim((string) $request->getPost('ciudad')),
            'otros_estudios' => implode(', ', $otrosLimpios),
            'idiomas' => implode(', ', $idiomasLimpios),
        ];

        // Guardar el archivo del curriculum
        $curriculum = $this->request->getFile('curriculum');
        $uploadedPath = null;
        if ($curriculum && $curriculum->isValid() && !$curriculum->hasMoved()) {
            $newName = $curriculum->getRandomName();
            if ($curriculum->move(FCPATH . 'uploads', $newName)) {
                $aplicacionData['curriculum'] = $newName;
                $uploadedPath = FCPATH . 'uploads/' . $newName;
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al subir el archivo del currículum.',
                    'error' => $curriculum->getErrorString()
                ]);
            }
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'El archivo del currículum no es válido o supera el límite de 6 MB.',
            ]);
        }

        // Insertar la aplicación en la base de datos; si falla, eliminar archivo subido
        try {
            $inserted = $aplicacionModel->insert($aplicacionData);
            if (!$inserted) {
                if ($uploadedPath && file_exists($uploadedPath)) {
                    @unlink($uploadedPath);
                }
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No se pudo registrar tu postulación. El archivo cargado fue eliminado.',
                ]);
            }
        } catch (\Throwable $e) {
            if ($uploadedPath && file_exists($uploadedPath)) {
                @unlink($uploadedPath);
            }
            log_message('error', 'Error insertando aplicacion vacante: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ocurrió un error al guardar tu postulación. El archivo cargado fue eliminado.',
            ]);
        }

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
