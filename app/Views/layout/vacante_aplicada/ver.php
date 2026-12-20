<?php
$appId = (int) ($aplicacion['id'] ?? 0);
$cvFile = trim((string) ($aplicacion['curriculum'] ?? ''));
$cvEnBd = !empty($aplicacion['curriculum_data']);
$cvEnDisco = ($cvFile !== '' && defined('FCPATH') && file_exists(FCPATH . 'uploads/' . ltrim($cvFile, '/')));
$cvExiste = ($cvEnBd || $cvEnDisco);
$cvUrl = ($appId > 0 && $cvExiste) ? base_url('vacantes/curriculum/' . $appId) : '';
$cvDownloadUrl = ($appId > 0 && $cvExiste) ? base_url('vacantes/curriculum/' . $appId . '?download=1') : '';
$cvExt = strtolower(pathinfo($cvFile, PATHINFO_EXTENSION));
$cvMime = strtolower((string) ($aplicacion['curriculum_mime'] ?? ''));
$esPdf = ($cvExt === 'pdf' || strpos($cvMime, 'pdf') !== false);

$formatearDescripcion = static function (?string $raw): string {
    $texto = str_replace(["\r\n", "\r"], "\n", (string) $raw);
    $texto = preg_replace('/<br\s*\/?>/i', "\n", $texto);
    $lineas = explode("\n", $texto);
    $html = '';
    $enLista = false;

    foreach ($lineas as $linea) {
        $t = trim($linea);
        if ($t === '') {
            if ($enLista) {
                $html .= '</ul>';
                $enLista = false;
            }
            continue;
        }
        if (preg_match('/^[-•*]\s+(.+)$/u', $t, $m)) {
            if (!$enLista) {
                $html .= '<ul class="mb-3 ps-4">';
                $enLista = true;
            }
            $html .= '<li class="mb-1">' . htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') . '</li>';
        } elseif (preg_match('/^[A-Za-zÁÉÍÓÚÑáéíóúñ\s]{3,40}:$/u', $t)) {
            if ($enLista) {
                $html .= '</ul>';
                $enLista = false;
            }
            $html .= '<h6 class="fw-bold mt-3 mb-2" style="color:#0B4F6C;">' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</h6>';
        } else {
            if ($enLista) {
                $html .= '</ul>';
                $enLista = false;
            }
            $html .= '<p class="mb-2">' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</p>';
        }
    }
    if ($enLista) {
        $html .= '</ul>';
    }
    return $html;
};
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h1 class="text-white mb-1"><i class="fas fa-user-check me-2"></i>Detalle de Postulación</h1>
                    <h6 class="text-white-50 mb-0">Información del postulante, hoja de vida y vacante aplicada</h6>
                </div>
                <a class="btn btn-light fw-semibold" href="<?php echo base_url('vacantes/aplicados'); ?>">
                    <i class="fas fa-arrow-left me-1"></i> Volver a Aplicados
                </a>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4 mb-5">
            <!-- Tarjeta 1: Datos del postulante -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header pv-card-header text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="fas fa-id-card me-2"></i>Postulante: <?= esc(($aplicacion['nombre'] ?? '') . ' ' . ($aplicacion['apellidos'] ?? '')); ?></span>
                    <?php if (!empty($aplicacion['estado'])): ?>
                        <span class="badge bg-light text-dark px-3 py-2"><?= esc($aplicacion['estado']); ?></span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Nombre completo:</strong> <?= esc(($aplicacion['nombre'] ?? '') . ' ' . ($aplicacion['apellidos'] ?? '')); ?></p>
                            <p class="mb-2"><strong>Correo electrónico:</strong> <a href="mailto:<?= esc($aplicacion['correo'] ?? ''); ?>"><?= esc($aplicacion['correo'] ?? ''); ?></a></p>
                            <p class="mb-2"><strong>Teléfono:</strong> <?= esc($aplicacion['telefono'] ?? ''); ?></p>
                            <p class="mb-2"><strong>Dirección:</strong> <?= esc($aplicacion['direccion'] ?? ''); ?></p>
                            <p class="mb-2"><strong>Ciudad:</strong> <?= esc($aplicacion['ciudad'] ?? ''); ?></p>
                            <p class="mb-0"><strong>Fecha de nacimiento:</strong> <?= esc($aplicacion['fecha_nacimiento'] ?? ''); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Nivel de estudio:</strong> <?= esc($aplicacion['estudio'] ?? ''); ?></p>
                            <p class="mb-2"><strong>Profesión / Título:</strong> <?= esc($aplicacion['profesion'] ?? ''); ?></p>
                            <p class="mb-2"><strong>Periodo académico:</strong> <?= esc($aplicacion['anio_inicio'] ?? ''); ?> &mdash; <?= esc($aplicacion['anio_final'] ?? ''); ?></p>
                            <p class="mb-2"><strong>Idiomas:</strong> <?= esc(($aplicacion['idiomas'] ?? '') ?: 'No especificado'); ?></p>
                            <p class="mb-0"><strong>Otros estudios:</strong> <?= esc(($aplicacion['otros_estudios'] ?? '') ?: 'No especificado'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2: Visor de Hoja de Vida / Currículum -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header pv-card-header text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="fas fa-file-pdf me-2"></i>Hoja de Vida / Currículum</span>
                    <?php if ($cvExiste): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= esc($cvUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light">
                                <i class="fas fa-external-link-alt me-1"></i> Abrir en pestaña nueva
                            </a>
                            <a href="<?= esc($cvDownloadUrl); ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-download me-1"></i> Descargar
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if ($cvFile === ''): ?>
                        <div class="alert alert-warning mb-0">No se adjuntó ningún currículum en esta postulación.</div>
                    <?php elseif (!$cvExiste): ?>
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Este currículum anterior (<code><?= esc($cvFile); ?></code>) fue subido antes de activar el almacenamiento en base de datos. Las nuevas postulaciones se guardan permanentemente en la base de datos.
                        </div>
                    <?php elseif ($esPdf): ?>
                        <div class="border rounded overflow-hidden bg-light">
                            <iframe src="<?= esc($cvUrl); ?>#toolbar=1&navpanes=0" width="100%" height="620" style="border:0;display:block;" title="Vista previa del Currículum"></iframe>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2 mb-0">
                            <span><i class="fas fa-file-word me-2"></i>Archivo Word adjunto (<code><?= esc($cvFile); ?></code>). Puedes descargarlo para verlo en tu equipo.</span>
                            <a href="<?= esc($cvDownloadUrl); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-download me-1"></i> Descargar archivo
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tarjeta 3: Información de la Vacante formateada -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header pv-card-header text-white">
                    <i class="fas fa-briefcase me-2"></i>Información de la Vacante
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:13px;">
                            <i class="fas fa-briefcase me-1"></i> <?= esc($aplicacion['nombre_vacante'] ?? ''); ?>
                        </span>
                        <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:13px;">
                            <i class="fas fa-building me-1"></i> <?= esc($aplicacion['nombre_empresa'] ?? ''); ?>
                        </span>
                        <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:13px;">
                            <i class="fas fa-map-marker-alt me-1"></i> <?= esc($aplicacion['nombre_ubicacion'] ?? ''); ?>
                        </span>
                    </div>
                    <div class="p-4 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;line-height:1.7;color:#334155;">
                        <?= $formatearDescripcion($aplicacion['nombre_descripcion'] ?? ''); ?>
                    </div>
                </div>
            </div>

            <a class="btn btn-primary" href="<?php echo base_url('vacantes/aplicados'); ?>" role="button">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </main>

    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; <?= date('Y') ?> Brisa &amp; Destino — Todos los derechos reservados</div>
                <div>
                    <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="text-muted fw-semibold">Developer Jojama — Visite mi página web</a>
                </div>
            </div>
        </div>
    </footer>
</div>
