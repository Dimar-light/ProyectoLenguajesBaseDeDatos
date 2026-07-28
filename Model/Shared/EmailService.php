<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/AvanzadaWebProyecto/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function crearMailer(): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'gamezonewebsite1@gmail.com';
    $mail->Password   = str_replace(' ', '', 'igih etto rlxm doar');
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom('gamezonewebsite1@gmail.com', 'GameZone');
    $mail->isHTML(true);

    return $mail;
}

function enviarComprobanteCompra(string $email, string $nombre, int $consVenta, array $lineasVenta, float $montoVentaBrut, float $impuestoVentaTot, float $montoVentaNet): bool
{
    try
    {
        $mail = crearMailer();
        $mail->addAddress($email, $nombre);

        $numeroOrden = str_pad((string)$consVenta, 6, '0', STR_PAD_LEFT);
        $mail->Subject = "GameZone - Comprobante de compra #$numeroOrden";

        $safeName = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');

        $filasHtml = '';
        foreach ($lineasVenta as $linea)
        {
            $nombreProducto = htmlspecialchars($linea['nombre_producto'], ENT_QUOTES, 'UTF-8');
            $cantidad       = (int)$linea['cantidad'];
            $montoLinea     = number_format($linea['monto_linea'], 2);
            $impuestoLinea  = number_format($linea['impuesto_linea'], 2);
            $netoLinea      = number_format($linea['monto_neto_linea'], 2);

            $filasHtml .= "
                <tr>
                    <td style='padding:12px; border-bottom:1px solid rgba(255,255,255,0.08); color:#dfe7ff; font-size:14px;'>{$nombreProducto}</td>
                    <td style='padding:12px; border-bottom:1px solid rgba(255,255,255,0.08); color:#b8c4e3; font-size:14px; text-align:center;'>{$cantidad}</td>
                    <td style='padding:12px; border-bottom:1px solid rgba(255,255,255,0.08); color:#b8c4e3; font-size:14px; text-align:right;'>&#8353;{$montoLinea}</td>
                    <td style='padding:12px; border-bottom:1px solid rgba(255,255,255,0.08); color:#b8c4e3; font-size:14px; text-align:right;'>&#8353;{$impuestoLinea}</td>
                    <td style='padding:12px; border-bottom:1px solid rgba(255,255,255,0.08); color:#00ffa3; font-size:14px; text-align:right; font-weight:700;'>&#8353;{$netoLinea}</td>
                </tr>
            ";
        }

        $totalBrut = number_format($montoVentaBrut, 2);
        $totalImp  = number_format($impuestoVentaTot, 2);
        $totalNet  = number_format($montoVentaNet, 2);

        $mail->Body = "
            <div style='margin:0; padding:32px 16px; background:#06070b; background-image:radial-gradient(circle at top, rgba(0,255,163,0.18), transparent 35%), radial-gradient(circle at bottom right, rgba(0,179,255,0.18), transparent 30%); font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif; color:#f5f7ff;'>
                <div style='max-width:680px; margin:0 auto; border:1px solid rgba(0,255,163,0.22); border-radius:24px; overflow:hidden; background:#0d111b; box-shadow:0 24px 60px rgba(0,0,0,0.45);'>
                    <div style='padding:28px 32px; background:linear-gradient(135deg, #00ffa3 0%, #00b3ff 100%); color:#04111c;'>
                        <div style='font-size:12px; font-weight:800; letter-spacing:3px; text-transform:uppercase; opacity:0.85;'>GameZone Comprobante</div>
                        <h1 style='margin:10px 0 0; font-size:28px; line-height:1.1; font-weight:900;'>Orden #{$numeroOrden}</h1>
                    </div>
                    <div style='padding:32px;'>
                        <p style='margin:0 0 20px; font-size:16px; color:#dfe7ff;'>Hola <strong style='color:#ffffff;'>{$safeName}</strong>, gracias por tu compra.</p>

                        <table style='width:100%; border-collapse:collapse; margin-bottom:20px;'>
                            <thead>
                                <tr>
                                    <th style='padding:12px; text-align:left; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#7f8db0; border-bottom:1px solid rgba(0,255,163,0.28);'>Producto</th>
                                    <th style='padding:12px; text-align:center; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#7f8db0; border-bottom:1px solid rgba(0,255,163,0.28);'>Cant.</th>
                                    <th style='padding:12px; text-align:right; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#7f8db0; border-bottom:1px solid rgba(0,255,163,0.28);'>Subtotal</th>
                                    <th style='padding:12px; text-align:right; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#7f8db0; border-bottom:1px solid rgba(0,255,163,0.28);'>Impuesto</th>
                                    <th style='padding:12px; text-align:right; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#7f8db0; border-bottom:1px solid rgba(0,255,163,0.28);'>Neto</th>
                                </tr>
                            </thead>
                            <tbody>
                                {$filasHtml}
                            </tbody>
                        </table>

                        <div style='margin:24px 0; padding:20px 24px; border-radius:20px; background:linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.015)); border:1px solid rgba(0,179,255,0.22);'>
                            <div style='display:flex; justify-content:space-between; padding:4px 0; color:#b8c4e3; font-size:14px;'>
                                <span>Subtotal:</span><span>&#8353;{$totalBrut}</span>
                            </div>
                            <div style='display:flex; justify-content:space-between; padding:4px 0; color:#b8c4e3; font-size:14px;'>
                                <span>Impuesto (13%):</span><span>&#8353;{$totalImp}</span>
                            </div>
                            <div style='display:flex; justify-content:space-between; padding:10px 0 0; margin-top:8px; border-top:1px solid rgba(0,255,163,0.2); color:#00ffa3; font-size:18px; font-weight:900;'>
                                <span>Total pagado:</span><span>&#8353;{$totalNet}</span>
                            </div>
                        </div>

                        <p style='margin:0; font-size:13px; line-height:1.6; color:#98a7cb;'>Este comprobante es tu respaldo digital de la compra. Guárdalo para cualquier consulta futura.</p>
                    </div>
                    <div style='padding:18px 32px; border-top:1px solid rgba(255,255,255,0.06); background:#0a0e16; color:#7f8db0; font-size:12px; letter-spacing:0.4px;'>
                        GameZone | Videojuegos y periféricos
                    </div>
                </div>
            </div>
        ";

        $altBodyLineas = '';
        foreach ($lineasVenta as $linea)
        {
            $altBodyLineas .= "- {$linea['nombre_producto']} x{$linea['cantidad']} = ₡" . number_format($linea['monto_neto_linea'], 2) . "\n";
        }

        $mail->AltBody = "Hola {$nombre},\n\n"
            . "Gracias por tu compra en GameZone. Orden #{$numeroOrden}\n\n"
            . $altBodyLineas
            . "\nSubtotal: ₡{$totalBrut}\n"
            . "Impuesto (13%): ₡{$totalImp}\n"
            . "Total pagado: ₡{$totalNet}\n\n"
            . "Equipo GameZone";

        return $mail->send();
    }
    catch (Exception $e)
    {
        if (function_exists('AddError')) {
            AddError($e, 'enviarComprobanteCompra');
        }
        return false;
    }
}