<?php
session_start();

include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutExterno.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/View/layouts/LayoutInterno.php';

$usuarioActivo = $_SESSION['usuario'] ?? null;
$usarLayoutInterno = $usuarioActivo !== null;

if (($_SESSION['usuario']['requiereCambioContrasenna'] ?? 0) == 1) {
    header('Location: /ProyectoLenguajesBaseDeDatos/View/auth/cambiar-contrasenna.php');
    exit;
}

if ($usarLayoutInterno) {
    MostrarHeader([
        'titulo' => 'GameZone | Nosotros',
        'extraHead' => '
    <style>
    .about-hero {
        background: linear-gradient(135deg, #198754 0%, #0f172a 100%);
    }

    .about-card {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.08);
    }

    .about-icon {
        width: 72px;
        height: 72px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(25, 135, 84, 0.12);
        color: #198754;
        font-size: 1.6rem;
    }
    </style>',
    ]);
} else {
    MostrarHeaderExterno([
        'titulo' => 'GameZone | Nosotros',
        'navActivo' => 'nosotros',
        'extraHead' => '
    <style>
    .about-hero {
        background: linear-gradient(135deg, #198754 0%, #0f172a 100%);
    }

    .about-card {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.08);
    }

    .about-icon {
        width: 72px;
        height: 72px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(25, 135, 84, 0.12);
        color: #198754;
        font-size: 1.6rem;
    }
    </style>',
    ]);
}
?>

<section class="about-hero py-5 text-white">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">Nosotros somos GameZone</h1>
                <p class="lead mb-4">Construimos una tienda pensada para jugadores que buscan consolas, accesorios y videojuegos con criterio técnico, atención rápida y una experiencia clara de compra.</p>
                <p class="mb-0">GameZone nace para conectar a la comunidad gamer con productos confiables, asesoría útil y un catálogo seleccionado para jugar mejor, competir mejor y disfrutar más.</p>
            </div>
            <div class="col-lg-5 text-center">
                <img src="/ProyectoLenguajesBaseDeDatos/public/assets/img/about-hero.svg" alt="GameZone Nosotros" class="img-fluid" style="max-height: 320px;">
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row text-center pt-4 pb-3">
        <div class="col-lg-7 m-auto">
            <h2 class="h1">Qué nos mueve</h2>
            <p class="text-muted">Nos enfocamos en una mezcla simple: catálogo relevante, soporte humano y una plataforma que no estorbe cuando el usuario solo quiere encontrar y comprar bien.</p>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="about-card h-100 p-4 text-center bg-white">
                <div class="about-icon mx-auto mb-3"><i class="fa fa-gamepad"></i></div>
                <h3 class="h5">Catálogo gamer</h3>
                <p class="text-muted mb-0">Seleccionamos videojuegos, periféricos y consolas alineados con lo que realmente busca la comunidad.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="about-card h-100 p-4 text-center bg-white">
                <div class="about-icon mx-auto mb-3"><i class="fa fa-headset"></i></div>
                <h3 class="h5">Soporte cercano</h3>
                <p class="text-muted mb-0">Respondemos dudas de productos, pedidos y disponibilidad con un canal de contacto directo y claro.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="about-card h-100 p-4 text-center bg-white">
                <div class="about-icon mx-auto mb-3"><i class="fa fa-truck"></i></div>
                <h3 class="h5">Entrega y seguimiento</h3>
                <p class="text-muted mb-0">La experiencia no termina al comprar. Buscamos visibilidad sobre stock, pedidos y movimiento de inventario.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="about-card h-100 p-4 text-center bg-white">
                <div class="about-icon mx-auto mb-3"><i class="fa fa-shield-alt"></i></div>
                <h3 class="h5">Confianza</h3>
                <p class="text-muted mb-0">Autenticación, recuperación de acceso y una estructura clara del proyecto para operar con más seguridad.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="h1 mb-3">Nuestra propuesta</h2>
                <p class="text-muted">GameZone combina la vitrina comercial con una base operativa que permite administrar productos, usuarios e inventario desde el mismo proyecto. Eso hace que la tienda no sea solo visualmente consistente, sino también mantenible.</p>
                <p class="text-muted mb-0">La meta es simple: ofrecer una experiencia moderna para el cliente y un flujo práctico para la gestión interna.</p>
            </div>
            <div class="col-lg-6">
                <div class="about-card p-4 bg-white">
                    <h3 class="h4 mb-3">Lo que encuentras en GameZone</h3>
                    <ul class="list-unstyled text-muted mb-0">
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Videojuegos de distintas plataformas y géneros.</li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Accesorios y periféricos para mejorar el setup.</li>
                        <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Consolas y productos de merchandising para la comunidad gamer.</li>
                        <li><i class="fas fa-check text-success me-2"></i>Canales de contacto y soporte integrados directamente en la plataforma.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row text-center">
        <div class="col-lg-8 m-auto">
            <h2 class="h1 mb-3">Seguimos construyendo</h2>
            <p class="text-muted mb-4">Esta tienda todavía puede crecer en catálogo, logística y experiencia de compra, pero la dirección ya está clara: una plataforma enfocada en gamers, con una identidad consistente y un backend que soporte esa experiencia.</p>
            <a class="btn btn-success btn-lg px-4" href="/ProyectoLenguajesBaseDeDatos/View/shop/contact.php">Hablar con GameZone</a>
        </div>
    </div>
</section>

<?php
if ($usarLayoutInterno) {
    MostrarFooter();
} else {
    MostrarFooterExterno();
}
?>