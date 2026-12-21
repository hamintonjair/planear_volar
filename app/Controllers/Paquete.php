<?php

namespace App\Controllers;

use App\Models\PaqueteModel;
use App\Models\PaqueteFotoModel;
use App\Models\DestinoModel;
use App\Models\ConfiguracionModel;
use App\Models\OfertaModel;

class Paquete extends BaseController
{
    protected $paqueteModel;
    protected $fotoModel;

    public function __construct()
    {
        $this->paqueteModel = new PaqueteModel();
        $this->fotoModel = new PaqueteFotoModel();
    }

    public function paquete()
    {
        $destinoModel = new DestinoModel();
        $configuracionModel = new ConfiguracionModel();
        $oferta_model = new OfertaModel();

        $data['destinos'] = $destinoModel->findAll();
        $data['paquetes'] = $this->paqueteModel->findAll();
        $data['ofertas'] = $oferta_model->where('estado', 'Aplicado')->findAll();
        $data['paqueteSeleccionadoId'] = (int) $this->request->getGet('paquete');

        $destinosMap = [];
        foreach ($data['destinos'] as $d) {
            $destinosMap[(int) $d['id']] = (string) ($d['nombre'] ?? '');
        }
        $paquetesInfo = [];
        foreach ($data['paquetes'] as $p) {
            $pid = (int) $p['id'];
            $paquetesInfo[$pid] = [
                'id' => $pid,
                'nombre' => (string) ($p['nombre_paquete'] ?? ''),
                'ciudad' => $destinosMap[(int) ($p['ciudad_id'] ?? 0)] ?? '',
                'estadia' => (string) ($p['tiempo_estadia'] ?? ''),
                'personas' => (string) ($p['cant_personas'] ?? ''),
                'costo' => (float) ($p['costo'] ?? 0),
                'descripcion' => (string) ($p['descripcion'] ?? ''),
                'foto' => !empty($p['foto']) ? PaqueteFotoModel::resolverUrlFoto($p['foto']) : base_url('assets/img/carousel-1.jpg'),
            ];
        }
        $data['paquetesInfo'] = $paquetesInfo;

        $configuracion = $configuracionModel->findAll();

        echo view('layout/sitio/principal/header', compact('configuracion'));
        echo view('layout/sitio/paquetes/paquetes', $data);
        echo view('layout/sitio/principal/footer', compact('configuracion'));
    }

    public function descripcion($id)
    {
        $paquete = $this->paqueteModel->find($id);
        if (!$paquete) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Paquete no encontrado']);
        }

        $destinoModel = new DestinoModel();
        $dest = $destinoModel->find($paquete['ciudad_id']);
        $ciudad = $dest ? $dest['nombre'] : '';

        // Armar lista completa de imágenes (portada + galería adicional)
        $imagenes = [];
        if (!empty($paquete['foto'])) {
            $imagenes[] = PaqueteFotoModel::resolverUrlFoto($paquete['foto']);
        }
        $extras = $this->fotoModel->listarPorPaquete((int) $id);
        foreach ($extras as $f) {
            if (!empty($f['url'])) {
                $imagenes[] = $f['url'];
            }
        }

        $totalFotos = count($imagenes);
        $galeriaHtml = '';
        if ($totalFotos > 0) {
            $galeriaHtml .= '<div class="pv-pkg-gallery mb-4" data-total="' . $totalFotos . '">';
            $galeriaHtml .= '<div class="pv-pkg-stage">';
            $galeriaHtml .= '<img id="pvPkgMainImg" src="' . htmlspecialchars($imagenes[0], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($paquete['nombre_paquete'], ENT_QUOTES, 'UTF-8') . '">';
            if ($totalFotos > 1) {
                $galeriaHtml .= '<button type="button" class="pv-pkg-nav pv-pkg-prev" aria-label="Anterior"><i class="fa fa-chevron-left"></i></button>';
                $galeriaHtml .= '<button type="button" class="pv-pkg-nav pv-pkg-next" aria-label="Siguiente"><i class="fa fa-chevron-right"></i></button>';
                $galeriaHtml .= '<span class="pv-pkg-counter" id="pvPkgCounter">1 / ' . $totalFotos . '</span>';
            }
            $galeriaHtml .= '</div>';

            if ($totalFotos > 1) {
                $galeriaHtml .= '<div class="pv-pkg-thumbs">';
                foreach ($imagenes as $idx => $imgUrl) {
                    $activeClass = $idx === 0 ? ' active' : '';
                    $galeriaHtml .= '<button type="button" class="pv-pkg-thumb' . $activeClass . '" data-index="' . $idx . '" data-src="' . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '">'
                        . '<img src="' . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '" alt="Foto ' . ($idx + 1) . '">'
                        . '</button>';
                }
                $galeriaHtml .= '</div>';
            }
            $galeriaHtml .= '</div>';
        }

        $precioFmt = '$' . number_format((float) $paquete['costo'], 2, ',', '.');
        $metaHtml = '<div class="pv-pkg-meta mb-3">'
            . ($ciudad !== '' ? '<span class="pv-pkg-pill"><i class="fa fa-map-marker-alt mr-1"></i>' . htmlspecialchars($ciudad, ENT_QUOTES, 'UTF-8') . '</span>' : '')
            . '<span class="pv-pkg-pill"><i class="fa fa-calendar-alt mr-1"></i>' . htmlspecialchars((string) $paquete['tiempo_estadia'], ENT_QUOTES, 'UTF-8') . '</span>'
            . '<span class="pv-pkg-pill"><i class="fa fa-user mr-1"></i>' . htmlspecialchars((string) $paquete['cant_personas'], ENT_QUOTES, 'UTF-8') . '</span>'
            . '<span class="pv-pkg-price">' . $precioFmt . '</span>'
            . '</div>';

        $descHtml = '<div class="pv-pkg-desc">'
            . '<h6 class="pv-pkg-desc-title"><i class="fa fa-info-circle mr-2"></i>Detalles del paquete</h6>'
            . '<div>' . nl2br(htmlspecialchars((string) $paquete['descripcion'], ENT_QUOTES, 'UTF-8')) . '</div>'
            . '</div>';

        return $this->response->setJSON([
            'ok'     => true,
            'titulo' => $paquete['nombre_paquete'] . ($ciudad !== '' ? ' — ' . $ciudad : ''),
            'data'   => $galeriaHtml . $metaHtml . $descHtml,
            'fotos'  => $imagenes,
        ]);
    }
}
