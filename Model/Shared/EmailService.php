<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

define('RUTA_PLANTILLAS_CORREO', $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shared/emails/');


function crearMailer(): PHPMailer
{
    $rutaConfig = 'C:/Oracle/gamezone_email_config.php';

    if (!is_file($rutaConfig)) {
        throw new RuntimeException(
            'No se encontró la configuración del correo.'
        );
    }

    $config = require $rutaConfig;
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['usuario'];
    $mail->Password = str_replace(
        ' ',
        '',
        $config['contrasena']
    );

    $mail->SMTPSecure =
        PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = (int) $config['puerto'];
    $mail->CharSet = 'UTF-8';
    $mail->Timeout = 15;
    $mail->setFrom(
        $config['usuario'],
        $config['nombre']
    );

    $mail->isHTML(true);
    return $mail;
}


function cargarPlantillaCorreo(string $nombreArchivo, array $reemplazos): string
{
    $ruta = RUTA_PLANTILLAS_CORREO . $nombreArchivo;

    if (!file_exists($ruta)) {
        throw new RuntimeException("No se encontró la plantilla de correo: $nombreArchivo");
    }

    $contenido = file_get_contents($ruta);

    foreach ($reemplazos as $clave => $valor) {
        $contenido = str_replace('{{' . $clave . '}}', $valor, $contenido);
    }

    return $contenido;
}

function enviarComprobanteCompra(string $email, string $nombre, int $consVenta, array $lineasVenta, float $montoVentaBrut, float $impuestoVentaTot, float $montoVentaNet): bool
{
    try {
        $mail = crearMailer();
        $mail->addAddress($email, $nombre);

        $numeroOrden = str_pad((string) $consVenta, 6, '0', STR_PAD_LEFT);
        $mail->Subject = "GameZone - Comprobante de compra #$numeroOrden";

        $safeName = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');

        $filasHtml = '';
        foreach ($lineasVenta as $linea) {
            $filasHtml .= cargarPlantillaCorreo('comprobante-linea.html', [
                'NOMBRE_PRODUCTO' => htmlspecialchars($linea['nombre_producto'], ENT_QUOTES, 'UTF-8'),
                'CANTIDAD' => (int) $linea['cantidad'],
                'MONTO_LINEA' => number_format($linea['monto_linea'], 2),
                'IMPUESTO_LINEA' => number_format($linea['impuesto_linea'], 2),
                'NETO_LINEA' => number_format($linea['monto_neto_linea'], 2),
            ]);
        }

        $mail->Body = cargarPlantillaCorreo('comprobante-compra.html', [
            'NOMBRE' => $safeName,
            'NUMERO_ORDEN' => $numeroOrden,
            'FILAS_PRODUCTOS' => $filasHtml,
            'SUBTOTAL' => number_format($montoVentaBrut, 2),
            'IMPUESTO' => number_format($impuestoVentaTot, 2),
            'TOTAL' => number_format($montoVentaNet, 2),
        ]);

        $altBodyLineas = '';
        foreach ($lineasVenta as $linea) {
            $altBodyLineas .= "- {$linea['nombre_producto']} x{$linea['cantidad']} = ₡" . number_format($linea['monto_neto_linea'], 2) . "\n";
        }

        $mail->AltBody = "Hola {$nombre},\n\n"
            . "Gracias por tu compra en GameZone. Orden #{$numeroOrden}\n\n"
            . $altBodyLineas
            . "\nSubtotal: ₡" . number_format($montoVentaBrut, 2) . "\n"
            . "Impuesto (13%): ₡" . number_format($impuestoVentaTot, 2) . "\n"
            . "Total pagado: ₡" . number_format($montoVentaNet, 2) . "\n\n"
            . "Equipo GameZone";

        return $mail->send();
    } catch (Throwable $e) {
        error_log(
            'enviarComprobanteCompra: ' .
            $e->getMessage()
        );

        return false;
    }
}