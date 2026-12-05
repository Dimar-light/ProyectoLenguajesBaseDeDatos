
<?php

require_once __DIR__ . '/../Admin/VentaModel.php';
require_once __DIR__ . '/../Shared/EmailService.php';

// ==========================================
// CONSULTAR ENCABEZADO DEL COMPROBANTE
// ==========================================

function ConsultarComprobanteModel(
    $consVenta,
    $idUsuario
)
{
    $datos = ConsultarCursorVentaOracle(
        'BEGIN
            sp_consultar_comprobante(
                :id_venta,
                :id_usuario,
                :resultado
            );
         END;',
        [
            ':id_venta' => (int)$consVenta,
            ':id_usuario' => (int)$idUsuario
        ]
    );

    return $datos[0] ?? null;
}

// ==========================================
// CONSULTAR DETALLES DEL COMPROBANTE
// ==========================================

function ConsultarDetalleComprobanteModel(
    $consVenta,
    $idUsuario
)
{
    return ConsultarCursorVentaOracle(
        'BEGIN
            sp_consultar_detalle_comprobante(
                :id_venta,
                :id_usuario,
                :resultado
            );
         END;',
        [
            ':id_venta' => (int)$consVenta,
            ':id_usuario' => (int)$idUsuario
        ]
    );
}

// ==========================================
// GENERAR Y ENVIAR COMPROBANTE
// ==========================================

function EnviarComprobanteVentaModel(
    $consVenta,
    $idUsuario
)
{
    try
    {
        $consVenta = (int)$consVenta;
        $idUsuario = (int)$idUsuario;

        if($consVenta <= 0 || $idUsuario <= 0)
        {
            return false;
        }

        // Consultar encabezado de la venta

        $comprobante = ConsultarComprobanteModel(
            $consVenta,
            $idUsuario
        );

        if(!$comprobante)
        {
            throw new RuntimeException(
                'No se encontró el comprobante.'
            );
        }

        // Consultar productos comprados

        $detalles = ConsultarDetalleComprobanteModel(
            $consVenta,
            $idUsuario
        );

        if(empty($detalles))
        {
            throw new RuntimeException(
                'El comprobante no contiene productos.'
            );
        }

        // Validar correo del destinatario

        $correo = $comprobante['correo_cliente'];

        if(!filter_var(
            $correo,
            FILTER_VALIDATE_EMAIL
        ))
        {
            throw new RuntimeException(
                'El correo del cliente no es válido.'
            );
        }

        // Validar consistencia de los importes

        $subtotal = 0;
        $impuestos = 0;
        $total = 0;

        foreach($detalles as $linea)
        {
            $subtotal +=
                (float)$linea['monto_linea'];

            $impuestos +=
                (float)$linea['impuesto_linea'];

            $total +=
                (float)$linea['monto_neto_linea'];
        }

        if(
            round($subtotal, 2) !==
                round((float)$comprobante['monto_venta_brut'], 2)

            || round($impuestos, 2) !==
                round((float)$comprobante['impuesto_venta_tot'], 2)

            || round($total, 2) !==
                round((float)$comprobante['monto_venta_net'], 2)
        )
        {
            throw new RuntimeException(
                'Los importes del comprobante no coinciden.'
            );
        }

        // Enviar correo utilizando PHPMailer

        return enviarComprobanteCompra(
            $correo,
            $comprobante['nombre_cliente'],
            $consVenta,
            $detalles,
            (float)$comprobante['monto_venta_brut'],
            (float)$comprobante['impuesto_venta_tot'],
            (float)$comprobante['monto_venta_net']
        );
    }
    catch(Throwable $e)
    {
        error_log(
            'EnviarComprobanteVentaModel: ' .
            $e->getMessage()
        );

        return false;
    }
}
