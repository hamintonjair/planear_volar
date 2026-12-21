<?php

namespace App\Controllers;

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Models\VuelosModel;
use App\Models\DetallespermisosModel;
use App\Models\VuelosReservadosModel;
use App\Models\ConfiguracionModel;

use App\Libraries\NotificacionService;

class AdminVuelos extends BaseController
{
    protected $vueloModel, $permisos, $v_reservas, $ReservaModel;

    public function __construct()
    {
        $this->vueloModel = new VuelosModel();
        $this->permisos = new DetallespermisosModel();
        $this->v_reservas = new VuelosReservadosModel();

    }

    // Mostrar todos los vuelos / promociones y control de visibilidad
    public function flights()
    {
        $session = session();
        if (!$session->get('activo')) {
            return redirect()->to(base_url('login'));
        }

        $data['vuelos'] = $this->vueloModel->orderBy('id', 'DESC')->findAll();
        $data['mostrar_vuelos'] = ConfiguracionModel::mostrarVuelosHabilitado();

        $userId = $session->get('idUsuario');
        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['permissions'] = array_column($permissions, 'id_permisos');

        if (in_array(15, $data['permissions']) || strtolower((string) $session->get('rol')) === 'administrador') {
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/vuelo/vuelo', $data);
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }

    // Mostrar u ocultar el botón/sección de Vuelos en el sitio público
    public function toggleVisibilidad()
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }
        $visible = $this->request->getPost('mostrar_vuelos') === '1';
        $cfgModel = new ConfiguracionModel();
        $ok = $cfgModel->actualizarMostrarVuelos($visible);

        return $this->response->setJSON([
            'ok' => $ok,
            'mostrar_vuelos' => $visible ? 1 : 0,
            'message' => $visible
                ? 'La sección "Vuelos" ahora es VISIBLE en el menú del sitio web.'
                : 'La sección "Vuelos" ha sido OCULTADA del menú del sitio web.',
        ]);
    }

    // Crear o editar una promoción/ruta de vuelo (imagen guardada en Base64 en BD)
    public function save()
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }

        $id = (int) $this->request->getPost('id');
        $aerolinea = trim((string) $this->request->getPost('aerolinea'));
        $origen = trim((string) $this->request->getPost('origen'));
        $destino = trim((string) $this->request->getPost('destino'));
        $precio = (float) $this->request->getPost('precio_desde');
        $etiqueta = trim((string) $this->request->getPost('etiqueta'));
        $descripcion = trim((string) $this->request->getPost('descripcion'));
        $estado = $this->request->getPost('estado') === '0' ? 0 : 1;

        if ($origen === '' || $destino === '') {
            return $this->response->setJSON(['ok' => false, 'message' => 'Ingresa al menos la ciudad de origen y destino.']);
        }

        $data = [
            'aerolinea'    => $aerolinea !== '' ? $aerolinea : 'Aerolínea Aliada',
            'origen'       => $origen,
            'destino'      => $destino,
            'precio_desde' => max(0, $precio),
            'etiqueta'     => $etiqueta !== '' ? $etiqueta : 'Vuelo Destacado',
            'descripcion'  => $descripcion,
            'estado'       => $estado,
        ];

        $file = $this->request->getFile('imagen');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower((string) $file->getExtension());
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                return $this->response->setJSON(['ok' => false, 'message' => 'Formato de imagen no permitido. Usa JPG, PNG o WEBP.']);
            }
            if ($file->getSize() > 4 * 1024 * 1024) {
                return $this->response->setJSON(['ok' => false, 'message' => 'La imagen no debe superar 4 MB.']);
            }
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $bytes = file_get_contents($file->getTempName());
            if ($bytes !== false) {
                $data['imagen_data'] = 'data:' . $mime . ';base64,' . base64_encode($bytes);
                $data['nombre'] = $file->getRandomName();
            }
        } elseif ($id <= 0) {
            $data['nombre'] = 'promo_vuelo_' . time();
        }

        if ($id > 0) {
            $this->vueloModel->update($id, $data);
            return $this->response->setJSON(['ok' => true, 'message' => 'Promoción de vuelo actualizada correctamente.']);
        }

        $this->vueloModel->insert($data);
        return $this->response->setJSON(['ok' => true, 'message' => 'Promoción de vuelo creada correctamente.']);
    }

    // Activar o desactivar una promoción individual
    public function toggleEstado($id)
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }
        $vuelo = $this->vueloModel->find((int) $id);
        if (!$vuelo) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Vuelo no encontrado.']);
        }
        $nuevo = ((int) ($vuelo['estado'] ?? 1) === 1) ? 0 : 1;
        $this->vueloModel->update((int) $id, ['estado' => $nuevo]);
        return $this->response->setJSON([
            'ok' => true,
            'estado' => $nuevo,
            'message' => $nuevo === 1 ? 'Promoción activada.' : 'Promoción pausada.',
        ]);
    }
    //  listar peticiones de vuelos
    public function listar_solicitudes()
    {
        $session = session();
        $userId = $session->get('idUsuario'); // Obtener el ID del usuario desde la sesión

        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['permissions'] = array_column($permissions, 'id_permisos');

        if (in_array(12, $data['permissions'])) {
            $data['solicitudes'] = $this->v_reservas->findAll();
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/vuelo/solicitudes', $data);
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }
    // obtener mas detalles de la solicitud de velos
    public function getSolicitudDetails($id)
    {
        $solicitud = $this->v_reservas->find($id);
    
        if ($solicitud) {
            // Devuelve un array con los datos de la solicitud
            return $this->response->setJSON([
                'desde' => $solicitud['desde'],
                'fecha_ida' => $solicitud['fecha_ida'],
                'hacia' => $solicitud['hacia'],
                'fecha_regreso' => $solicitud['fecha_regreso'],
                'cantidad_pasajeros' => $solicitud['cantidad_pasajeros'],
                'estado' => $solicitud['estado']
            ]);
        } else {
            return $this->response->setJSON(['error' => 'Solicitud no encontrada']);
        }
    }
    

    // actualizar estado
    public function updateEstado()
    {
        $id = (int) $this->request->getPost('id');
        $estado = trim((string) $this->request->getPost('estado'));
        $asuntoPersonalizado = trim((string) $this->request->getPost('asunto'));
        $mensajePersonalizado = trim((string) $this->request->getPost('mensaje'));
        $enviarCorreo = $this->request->getPost('enviar_correo') !== '0';

        $solicitud = $this->v_reservas->find($id);
        if (!$solicitud) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Solicitud no encontrada.'
            ]);
        }

        $result = $this->v_reservas->update($id, ['estado' => $estado]);
        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al actualizar el estado de la solicitud.'
            ]);
        }

        $emailSent = false;
        $emailMsg = '';
        if ($enviarCorreo && !empty($solicitud['correo'])) {
            $notif = new NotificacionService();
            $nombre = trim(($solicitud['nombre'] ?? '') . ' ' . ($solicitud['apellido'] ?? ''));
            $asunto = $asuntoPersonalizado !== ''
                ? $asuntoPersonalizado
                : 'Actualización de tu solicitud de vuelo — Brisa & Destino';

            $regreso = (!empty($solicitud['fecha_regreso']) && $solicitud['fecha_regreso'] !== '0000-00-00')
                ? $solicitud['fecha_regreso']
                : 'Solo ida';

            $resumenRuta = '<div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:12px 16px;margin-bottom:14px;">'
                . '<div style="font-size:15px;font-weight:700;color:#0B4F6C;">'
                . htmlspecialchars(strtoupper((string) $solicitud['desde']), ENT_QUOTES, 'UTF-8')
                . ' &#9992; '
                . htmlspecialchars(strtoupper((string) $solicitud['hacia']), ENT_QUOTES, 'UTF-8')
                . '</div>'
                . '<div style="font-size:12.5px;color:#334155;margin-top:4px;">'
                . '<strong>Ida:</strong> ' . htmlspecialchars((string) $solicitud['fecha_ida'], ENT_QUOTES, 'UTF-8')
                . ' &bull; <strong>Regreso:</strong> ' . htmlspecialchars($regreso, ENT_QUOTES, 'UTF-8')
                . ' &bull; <strong>Pasajeros:</strong> ' . htmlspecialchars((string) $solicitud['cantidad_pasajeros'], ENT_QUOTES, 'UTF-8')
                . ' &bull; <strong>Estado:</strong> ' . htmlspecialchars($estado, ENT_QUOTES, 'UTF-8')
                . '</div></div>';

            if ($mensajePersonalizado !== '') {
                $cuerpoHtml = $resumenRuta . '<div style="white-space:pre-line;line-height:1.7;">' . nl2br(htmlspecialchars($mensajePersonalizado, ENT_QUOTES, 'UTF-8')) . '</div>';
            } else {
                $cuerpoHtml = $resumenRuta . '<p>Hola <strong>' . htmlspecialchars($nombre ?: 'Viajero', ENT_QUOTES, 'UTF-8') . '</strong>, el estado de tu solicitud de vuelo en <strong>Brisa &amp; Destino</strong> ahora es: <strong>' . htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') . '</strong>.</p>';
            }

            $resEmail = $notif->enviarCorreo($solicitud['correo'], $asunto, $cuerpoHtml);
            $emailSent = !empty($resEmail['ok']);
            $emailMsg = (string) ($resEmail['message'] ?? '');
        }

        return $this->response->setJSON([
            'success' => true,
            'email_sent' => $emailSent,
            'message' => $emailSent
                ? 'Estado actualizado a "' . $estado . '" y correo enviado a ' . $solicitud['correo'] . '.'
                : 'Estado actualizado a "' . $estado . '". ' . ($emailMsg ?: ''),
        ]);
    }
    // Mostrar el formulario para agregar un nuevo vuelo
    public function create()
    {
        echo view('layout/admin/head');
        echo view('layout/admin/nabvar');
        echo view('layout/admin/aside');
        echo view('layout/vuelo/create');
        echo view('layout/admin/footer');
    }

    // Guardar un nuevo vuelo
    public function store()
    {
        $file = $this->request->getFile('imagen');
        if ($file->isValid() && !$file->hasMoved()) {
            $nombre = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $nombre);

            $data = ['nombre' => $nombre];
            $this->vueloModel->insert($data);

            return redirect()->to(base_url('/vuelo'))->with('success', 'Imagen subida correctamente');
        }
        return redirect()->back()->with('error', 'Error al subir la imagen');
    }

    public function delete($id)
    {
        $vuelo = $this->vueloModel->find($id);
        if ($vuelo) {
            $filePath = FCPATH . 'uploads/' . $vuelo['nombre'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $this->vueloModel->delete($id);
            return redirect()->to(base_url('/vuelo'))->with('success', 'Imagen eliminada correctamente');
        }
        return redirect()->back()->with('error', 'Error al eliminar la imagen');
    }

    // Mostrar el formulario para editar un vuelo
    // public function edit($id)
    // {
    //     $data['vuelo'] = $this->vueloModel->find($id);
    //     echo view('layout/admin/head');
    //     echo view('layout/admin/nabvar');
    //     echo view('layout/admin/aside');
    //     echo view('layout/vuelo/edit', $data);
    //     echo view('layout/admin/footer');
    // }

    // // Actualizar un vuelo
    // public function update($id)
    // {
    //     $data = [
    //         'origen' => $this->request->getPost('origen'),
    //         'destino' => $this->request->getPost('destino'),
    //         'fecha_salida' => $this->request->getPost('fecha_salida'),
    //         'hora_salida' => $this->request->getPost('hora_salida'),
    //         'duracion' => $this->request->getPost('duracion'),
    //         'precio' => $this->request->getPost('precio'),
    //     ];
    //     $this->vueloModel->update($id, $data);
    //     return redirect()->to('/vuelo')->with('success', 'Vuelo actualizado correctamente');
    // }

    // ver vuelos

    // creaer solicitud de vuelo
    public function guardarReserva()
    {
        // Verificar si la petición es AJAX
        if ($this->request->isAJAX()) {
            // Recibir los datos del formulario
            $desde = $this->request->getPost('desde');
            $fechaIda = $this->request->getPost('fecha_ida');
            $fechaRegreso = $this->request->getPost('fecha_regreso');
            $cantidad_pasajeros = $this->request->getPost('cantidad_pasajeros');
            $hacia = $this->request->getPost('hacia');
            $nombre = $this->request->getPost('nombre');
            $apellido = $this->request->getPost('apellido');
            $cedula = $this->request->getPost('cedula');
            $correo = $this->request->getPost('correo');
            $telefono = $this->request->getPost('telefono');

            $data = [
                'desde' =>  $desde,
                'fecha_ida' => $fechaIda,
                'fecha_regreso' => $fechaRegreso,
                'cantidad_pasajeros' => $cantidad_pasajeros,
                'hacia' => $hacia,
                'nombre' => $nombre,
                'apellido' => $apellido,
                'cedula' => $cedula,
                'correo' => $correo,
                'telefono' => $telefono
            ];

            $result = $this->v_reservas->insert($data);
            // Verificar si la consulta se ejecutó correctamente
            if ($result) {
                if (!empty($correo)) {
                    $notif = new NotificacionService();
                    $notif->enviarCorreo(
                        (string) $correo,
                        'Solicitud de vuelo recibida — Brisa & Destino',
                        '<p>Hola <strong>' . htmlspecialchars(trim($nombre . ' ' . $apellido), ENT_QUOTES, 'UTF-8') . '</strong>,</p>' .
                        '<p>Hemos recibido tu solicitud de vuelo con los siguientes datos:</p>' .
                        '<ul><li><strong>Origen:</strong> ' . htmlspecialchars((string) $desde, ENT_QUOTES, 'UTF-8') . '</li>' .
                        '<li><strong>Destino:</strong> ' . htmlspecialchars((string) $hacia, ENT_QUOTES, 'UTF-8') . '</li>' .
                        '<li><strong>Fecha de ida:</strong> ' . htmlspecialchars((string) $fechaIda, ENT_QUOTES, 'UTF-8') . '</li>' .
                        '<li><strong>Pasajeros:</strong> ' . htmlspecialchars((string) $cantidad_pasajeros, ENT_QUOTES, 'UTF-8') . '</li></ul>' .
                        '<p>Un asesor de <strong>Brisa &amp; Destino</strong> se comunicará contigo muy pronto.</p>'
                    );
                }
                return $this->response->setJSON([
                    'success' => true
                ]);
            } else {
                // Si hubo un error al insertar los datos
                return $this->response->setJSON(['success' => false, 'error' => 'Error al guardar la reserva en la base de datos']);
            }
        } else {
            // Si no es una petición AJAX, redirigir o devolver un error
            return $this->response->setJSON(['success' => false, 'error' => 'Acceso no autorizado']);
        }
    }
}
