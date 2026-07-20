<?php
session_start();

$usuarioActivo = $_SESSION['usuario'] ?? null;
$usarLayoutInterno = $usuarioActivo !== null;

if ($usuarioActivo && !empty($usuarioActivo['requiereCambioContrasenna'])) {
    header('Location: /AvanzadaWebProyecto/View/auth/cambiar-contrasenna.php');
    exit;
}

$nombreUsuario = $usuarioActivo['nombre'] ?? null;
$contactStatus = $_SESSION['contact_form_status'] ?? null;
$contactErrors = $_SESSION['contact_form_errors'] ?? [];
$contactOld = $_SESSION['contact_form_old'] ?? [];

unset($_SESSION['contact_form_status'], $_SESSION['contact_form_errors'], $_SESSION['contact_form_old']);

include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/View/layouts/LayoutExterno.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/View/layouts/LayoutInterno.php';

function oldContactValue(array $oldValues, string $key): string
{
    return htmlspecialchars((string) ($oldValues[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($usarLayoutInterno) {
    MostrarHeader([
        'titulo' => 'GameZone | Contacto',
        'navActivo' => 'contacto',
        'extraHead' => '
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
    .contact-hero {
        background: linear-gradient(135deg, rgba(25, 135, 84, 0.95), rgba(9, 26, 43, 0.98));
    }

    .contact-map {
        width: 100%;
        height: 360px;
    }

    .contact-card {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.08);
    }
    </style>',
    ]);
} else {
    MostrarHeaderExterno([
        'titulo' => 'GameZone | Contacto',
        'navActivo' => 'contacto',
        'extraHead' => '
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
    .contact-hero {
        background: linear-gradient(135deg, rgba(25, 135, 84, 0.95), rgba(9, 26, 43, 0.98));
    }

    .contact-map {
        width: 100%;
        height: 360px;
    }

    .contact-card {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.08);
    }
    </style>',
    ]);
}
?>

    <section class="contact-hero py-5 text-white">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="display-5 fw-bold mb-3">Hablemos de tu próxima experiencia GameZone</h1>
                    <p class="lead mb-4">Escríbenos para soporte, consultas de productos, compras o alianzas. Te
                        respondemos directamente al correo que nos dejes en el formulario.</p>
                    <div class="d-flex flex-wrap gap-4 small text-uppercase fw-semibold">
                        <span><i class="fas fa-gamepad me-2"></i>Soporte gamer</span>
                        <span><i class="fas fa-shipping-fast me-2"></i>Consultas de pedidos</span>
                        <span><i class="fas fa-headset me-2"></i>Atención personalizada</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card contact-card bg-white text-dark p-4">
                        <h2 class="h4 mb-3">Datos de contacto</h2>
                        <p class="mb-2"><i class="fas fa-map-marker-alt text-success me-2"></i>San José, Costa Rica</p>
                        <p class="mb-2"><i class="fas fa-envelope text-success me-2"></i>gamezonewebsite1@gmail.com</p>
                        <p class="mb-0"><i class="fas fa-phone text-success me-2"></i>+506 7000-1234</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="gamezone-map" class="contact-map"></div>

    <section class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <div class="card contact-card h-100 p-4">
                    <h2 class="h4 mb-3">Visítanos o escríbenos</h2>
                    <p class="text-muted mb-4">Usa el formulario para enviarnos un mensaje. El correo llega al buzón
                        oficial de GameZone y tomará tu email como respuesta de contacto.</p>
                    <ul class="list-unstyled mb-0 text-muted">
                        <li class="mb-3"><strong class="text-dark d-block">Horario</strong>Lunes a sábado, 9:00 a.m. -
                            7:00 p.m.</li>
                        <li class="mb-3"><strong class="text-dark d-block">Correo</strong>gamezonewebsite1@gmail.com
                        </li>
                        <li><strong class="text-dark d-block">Ubicación</strong>San José centro, Costa Rica</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card contact-card p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                        <div>
                            <h2 class="h3 mb-1">Formulario de contacto</h2>
                            <p class="text-muted mb-0">Completa tus datos y te responderemos pronto.</p>
                        </div>
                    </div>

                    <?php if ($contactStatus === 'success'): ?>
                    <div class="alert alert-success">Tu mensaje fue enviado correctamente. Revisa tu correo si deseas
                        confirmar la dirección desde la que nos escribiste.</div>
                    <?php elseif ($contactStatus === 'error'): ?>
                    <div class="alert alert-danger">No fue posible enviar tu mensaje en este momento. Inténtalo de
                        nuevo.</div>
                    <?php elseif ($contactStatus === 'validation'): ?>
                    <div class="alert alert-warning">
                        <strong>Revisa el formulario.</strong>
                        <?php if (!empty($contactErrors)): ?>
                        <ul class="mb-0 mt-2 ps-3">
                            <?php foreach ($contactErrors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <form action="/AvanzadaWebProyecto/Controller/Shop/ContactController.php" method="post" role="form">
                        <div class="row">
                            <div class="form-group col-md-6 mb-3">
                                <label for="contact-name">Nombre</label>
                                <input type="text" class="form-control mt-1" id="contact-name" name="name"
                                    placeholder="Tu nombre" value="<?php echo oldContactValue($contactOld, 'name'); ?>">
                            </div>
                            <div class="form-group col-md-6 mb-3">
                                <label for="contact-email">Correo electrónico</label>
                                <input type="email" class="form-control mt-1" id="contact-email" name="email"
                                    placeholder="tucorreo@ejemplo.com"
                                    value="<?php echo oldContactValue($contactOld, 'email'); ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="contact-subject">Asunto</label>
                            <input type="text" class="form-control mt-1" id="contact-subject" name="subject"
                                placeholder="¿En qué te ayudamos?"
                                value="<?php echo oldContactValue($contactOld, 'subject'); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="contact-message">Mensaje</label>
                            <textarea class="form-control mt-1" id="contact-message" name="message"
                                placeholder="Cuéntanos tu consulta"
                                rows="8"><?php echo oldContactValue($contactOld, 'message'); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col text-end mt-2">
                                <button type="submit" class="btn btn-success btn-lg px-4">Enviar mensaje</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php if (!$usarLayoutInterno): ?>
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-success border-bottom pb-3 border-light logo">GameZone</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><i class="fas fa-map-marker-alt fa-fw"></i> San José, Costa Rica</li>
                        <li><i class="fa fa-phone fa-fw"></i>
                            <a class="text-decoration-none" href="tel:50670001234">+506 7000-1234</a>
                        </li>
                        <li><i class="fa fa-envelope fa-fw"></i>
                            <a class="text-decoration-none"
                                href="mailto:gamezonewebsite1@gmail.com">gamezonewebsite1@gmail.com</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Secciones</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="index.php">Inicio</a></li>
                        <li><a class="text-decoration-none" href="about.php">Nosotros</a></li>
                        <li><a class="text-decoration-none" href="shop.php">Tienda</a></li>
                        <li><a class="text-decoration-none" href="contact.php">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Atención</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li>Consultas de productos</li>
                        <li>Soporte de compras</li>
                        <li>Seguimiento de pedidos</li>
                        <li>Alianzas comerciales</li>
                    </ul>
                </div>
            </div>
            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" rel="noreferrer"
                                href="https://www.facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" rel="noreferrer"
                                href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" rel="noreferrer"
                                href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="w-100 bg-black py-3">
            <div class="container">
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-left text-light mb-0">Copyright &copy; 2026 GameZone</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

<?php endif; ?>

<?php
$contactMapScripts = <<<'HTML'
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
    const gameZoneCoords = [9.932542, -84.079578];
    const gameZoneMap = L.map('gamezone-map').setView(gameZoneCoords, 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(gameZoneMap);

    L.marker(gameZoneCoords)
        .addTo(gameZoneMap)
        .bindPopup('<strong>GameZone</strong><br>San José, Costa Rica')
        .openPopup();

    gameZoneMap.scrollWheelZoom.disable();
    </script>
HTML;

if ($usarLayoutInterno) {
    MostrarFooter($contactMapScripts);
} else {
    MostrarFooterExterno($contactMapScripts);
}
?>