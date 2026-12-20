<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="BRISA & DESTINO — Panel Administrativo" />
    <meta name="author" content="Developer Jojama" />
    <link href="<?php echo base_url(); ?>assets/img/favicon.ico" rel="icon">

    <title>Iniciar Sesión — Brisa &amp; Destino</title>
    <link href="<?php echo base_url(); ?>assets/admin/css/styles.css" rel="stylesheet" />
    <script src="<?php echo base_url(); ?>assets/admin/js/all.min.js" crossorigin="anonymous"></script>
    <style>
        * { box-sizing: border-box; }
        body.pv-login-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #06283D 0%, #0B4F6C 48%, #0E7490 100%);
            color: #0f172a;
        }
        .pv-login-main {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        .pv-login-card {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(4, 24, 38, 0.42);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }
        .pv-brand-col {
            background: linear-gradient(155deg, #083344 0%, #0B4F6C 55%, #0891B2 100%);
            color: #ffffff;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .pv-brand-col::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
            bottom: -90px;
            right: -70px;
            pointer-events: none;
        }
        .pv-logo-wrap {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 14px;
            padding: 12px 18px;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
            margin-bottom: 24px;
        }
        .pv-logo-wrap img {
            max-height: 62px;
            max-width: 210px;
            object-fit: contain;
            display: block;
        }
        .pv-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(56, 189, 248, 0.16);
            border: 1px solid rgba(125, 211, 252, 0.32);
            color: #e0f2fe;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.4px;
            margin-bottom: 16px;
        }
        .pv-brand-title {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0 0 12px;
        }
        .pv-brand-desc {
            font-size: 14.5px;
            line-height: 1.6;
            color: rgba(224, 242, 254, 0.88);
            margin: 0 0 24px;
        }
        .pv-features {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 10px;
        }
        .pv-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: #e0f2fe;
        }
        .pv-features i {
            color: #38bdf8;
            width: 18px;
            text-align: center;
        }
        .pv-form-col {
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .pv-form-title {
            font-size: 24px;
            font-weight: 700;
            color: #083344;
            margin: 0 0 6px;
        }
        .pv-form-sub {
            font-size: 14px;
            color: #64748b;
            margin: 0 0 22px;
        }
        .pv-demo-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 20px;
        }
        .pv-demo-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0B4F6C;
            margin-bottom: 8px;
            display: block;
        }
        .pv-role-btns {
            display: flex;
            gap: 8px;
        }
        .pv-role-btn {
            flex: 1;
            border: 1px solid #7dd3fc;
            background: #ffffff;
            color: #0B4F6C;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .pv-role-btn.active,
        .pv-role-btn:hover {
            background: #0E7490;
            border-color: #0E7490;
            color: #ffffff;
        }
        .pv-field-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            display: block;
        }
        .pv-input-wrap {
            position: relative;
            margin-bottom: 16px;
        }
        .pv-input-wrap input {
            width: 100%;
            height: 46px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 0 42px 0 40px;
            font-size: 14.5px;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .pv-input-wrap input:focus {
            outline: none;
            border-color: #0E7490;
            box-shadow: 0 0 0 3px rgba(14, 116, 144, 0.15);
        }
        .pv-input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 14px;
        }
        .pv-eye-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            padding: 6px;
        }
        .pv-eye-btn:hover { color: #0B4F6C; }
        .pv-submit-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #0B4F6C 0%, #0E7490 100%);
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            margin-top: 6px;
        }
        .pv-submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(11, 79, 108, 0.32);
        }
        .pv-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 18px;
            font-size: 13px;
            color: #0E7490;
            text-decoration: none;
            font-weight: 600;
        }
        .pv-back-link:hover { text-decoration: underline; color: #083344; }
        .pv-login-footer {
            flex-shrink: 0;
            background: rgba(6, 40, 61, 0.85);
            border-top: 1px solid rgba(125, 211, 252, 0.16);
            padding: 14px 24px;
            color: rgba(224, 242, 254, 0.85);
            font-size: 12.5px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .pv-login-footer a {
            color: #7dd3fc;
            text-decoration: none;
            font-weight: 600;
        }
        .pv-login-footer a:hover { text-decoration: underline; }
        @media (max-width: 780px) {
            .pv-login-card { grid-template-columns: 1fr; }
            .pv-brand-col { padding: 30px 24px; }
            .pv-form-col { padding: 30px 24px; }
        }
    </style>
</head>

<body class="pv-login-body">
    <main class="pv-login-main">
        <div class="pv-login-card">
            <div class="pv-brand-col">
                <div>
                    <div class="pv-logo-wrap">
                        <img src="<?php echo \App\Models\ConfiguracionModel::obtenerLogoUrl(); ?>" alt="Brisa & Destino">
                    </div>
                    <div class="pv-brand-badge">
                        <i class="fas fa-plane-departure"></i> Plataforma de Agencia de Viajes
                    </div>
                    <h1 class="pv-brand-title">Brisa &amp; Destino</h1>
                    <p class="pv-brand-desc">
                        Gestiona paquetes turísticos, destinos, solicitudes de vuelos, reservas con facturación PDF y notificaciones automáticas por correo electrónico desde un solo lugar.
                    </p>
                </div>
                <ul class="pv-features">
                    <li><i class="fas fa-check-circle"></i> Control de reservas, abonos y facturas PDF</li>
                    <li><i class="fas fa-check-circle"></i> Gestión de vuelos, guías, ofertas y vacantes</li>
                    <li><i class="fas fa-check-circle"></i> Notificaciones por Correo (Brevo / Resend / SMTP)</li>
                </ul>
            </div>

            <div class="pv-form-col">
                <h2 class="pv-form-title">Bienvenido de nuevo</h2>
                <p class="pv-form-sub">Ingresa tus credenciales para acceder al panel administrativo.</p>

                <div class="pv-demo-box">
                    <span class="pv-demo-label"><i class="fas fa-bolt me-1"></i> Acceso rápido Demo</span>
                    <div class="pv-role-btns">
                        <button type="button" class="pv-role-btn active" data-email="admin@gmail.com" data-pass="1234">
                            <i class="fas fa-user-shield me-1"></i> Administrador
                        </button>
                        <button type="button" class="pv-role-btn" data-email="operador@gmail.com" data-pass="1234">
                            <i class="fas fa-user-tie me-1"></i> Operador
                        </button>
                    </div>
                </div>

                <form id="loginForm">
                    <label class="pv-field-label" for="correo">Correo electrónico</label>
                    <div class="pv-input-wrap">
                        <i class="fas fa-envelope pv-input-icon"></i>
                        <input name="correo" id="correo" type="email" value="admin@gmail.com" placeholder="admin@gmail.com" required />
                    </div>

                    <label class="pv-field-label" for="password">Contraseña</label>
                    <div class="pv-input-wrap">
                        <i class="fas fa-lock pv-input-icon"></i>
                        <input name="password" id="password" type="password" value="1234" placeholder="Ingresa tu contraseña" required />
                        <button type="button" class="pv-eye-btn" id="togglePassword" title="Mostrar/ocultar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <button class="pv-submit-btn" type="submit">
                        <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                    </button>
                </form>

                <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-top:18px;gap:10px;">
                    <a href="<?php echo base_url(); ?>" class="pv-back-link" style="margin-top:0;">
                        <i class="fas fa-arrow-left"></i> Volver al sitio web
                    </a>
                    <a href="#" class="pv-back-link" style="margin-top:0;" data-bs-toggle="modal" data-bs-target="#modalRecuperar">
                        <i class="fas fa-key"></i> ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Restaurar Contraseña -->
    <div class="modal fade" id="modalRecuperar" tabindex="-1" aria-labelledby="modalRecuperarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold" id="modalRecuperarLabel">
                        <i class="fas fa-key me-2"></i>Restaurar Contraseña
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">
                        Ingresa el correo electrónico registrado en tu cuenta y te enviaremos una nueva contraseña temporal para volver a acceder.
                    </p>
                    <form id="frmRecuperar">
                        <label class="pv-field-label" for="correoRecuperar">Correo electrónico</label>
                        <div class="pv-input-wrap mb-3">
                            <i class="fas fa-envelope pv-input-icon"></i>
                            <input type="email" id="correoRecuperar" name="correo" placeholder="usuario@correo.com" required />
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary px-4" id="btnEnviarRecuperar" style="background:#0E7490;border-color:#0E7490;">
                                <i class="fas fa-paper-plane me-1"></i> Enviar nueva contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="pv-login-footer">
        <div>Copyright &copy; <?php echo date('Y'); ?> Brisa &amp; Destino — Todos los derechos reservados.</div>
        <div>Desarrollado por <a href="https://dev-jojama.onrender.com/" target="_blank">Developer Jojama — Visite mi página web</a></div>
    </footer>

    <script src="<?php echo base_url(); ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/admin/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="<?php echo base_url(); ?>assets/admin/js/scripts.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/admin/function_admin.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/admin/function_login.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            var input = document.getElementById('password');
            var icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        document.querySelectorAll('.pv-role-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.pv-role-btn').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                document.getElementById('correo').value = this.getAttribute('data-email');
                document.getElementById('password').value = this.getAttribute('data-pass');
            });
        });

        document.getElementById('frmRecuperar').addEventListener('submit', function(e) {
            e.preventDefault();
            var btn = document.getElementById('btnEnviarRecuperar');
            var origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Enviando...';

            var fd = new FormData(this);
            fetch('<?php echo base_url('login/recuperar'); ?>', {
                method: 'POST',
                body: fd
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.ok) {
                    swal('¡Contraseña restaurada!', res.message, 'success');
                    document.getElementById('frmRecuperar').reset();
                    var modalEl = document.getElementById('modalRecuperar');
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                } else {
                    swal('No se pudo restaurar', res.message || 'Verifica el correo ingresado.', 'warning');
                }
            })
            .catch(function() {
                swal('Error', 'No se pudo conectar con el servidor.', 'error');
            })
            .finally(function() {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            });
        });
    </script>
</body>

</html>
