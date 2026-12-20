<?php

namespace App\Controllers;
use App\Models\ConfiguracionModel;
use App\Models\MensajeModel;
use App\Libraries\NotificacionService;

class Contacto extends BaseController
{
    public function contacto()
    {
        $configuracionModel = new ConfiguracionModel();
        $configuracion = $configuracionModel->findAll();
        echo view('layout/sitio/principal/header',compact('configuracion'));
        echo view('layout/sitio/contacto/contacto');
        echo view('layout/sitio/principal/footer',compact('configuracion'));
    }
    public function mensaje()
    {
        $mensajeModel = new MensajeModel();

        $data = $this->request->getPost();

        $result = $mensajeModel->insert($data);
        if ($result && !empty($data['correo'])) {
            try {
                $notif = new NotificacionService();
                $nombre = htmlspecialchars((string) ($data['nombre'] ?? 'Cliente'), ENT_QUOTES, 'UTF-8');
                $asunto = htmlspecialchars((string) ($data['asunto'] ?? 'Consulta'), ENT_QUOTES, 'UTF-8');
                $notif->enviarCorreo(
                    (string) $data['correo'],
                    'Hemos recibido tu mensaje — Brisa & Destino',
                    '<p>Hola <strong>' . $nombre . '</strong>,</p>' .
                    '<p>Gracias por escribirnos sobre <strong>' . $asunto . '</strong>. Hemos recibido tu mensaje correctamente y uno de nuestros asesores te responderá muy pronto.</p>'
                );
            } catch (\Throwable $e) {
                log_message('error', 'Error enviando correo en Contacto: ' . $e->getMessage());
            }
        }
        $message = $result ? 'Mensaje enviado con éxito. A tu correo se enviará la respuesta a tu información solicitada.' : 'Error al enviar el mensaje.';
        $response = [
            'ok' => $result,
            'message' => $message
        ];
        return $this->response->setJSON($response, JSON_UNESCAPED_UNICODE);
    }
}
