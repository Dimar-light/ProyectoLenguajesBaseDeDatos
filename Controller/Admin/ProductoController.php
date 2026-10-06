<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/ProyectoLenguajesBaseDeDatos/Model/Shop/ProductoModel.php';

    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    $productoEditar = null;

    if(isset($_POST["btnRegistrarProducto"]))
    {
        $nombre = trim($_POST["nombre"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $imagen = trim($_POST["imagen"] ?? "");
        $precio = (float)($_POST["precio"] ?? 0);
        $existencia = (int)($_POST["existencia"] ?? 0);
        $existenciaMin = (int)($_POST["existenciaMin"] ?? 0);
        $existenciaMax = (int)($_POST["existenciaMax"] ?? 0);
        $consCategoria = (int)($_POST["consCategoria"] ?? 0);
        $tipoProducto = trim($_POST["tipoProducto"] ?? "");

        if(
            $nombre == "" ||
            $descripcion == "" ||
            $imagen == "" ||
            $consCategoria <= 0 ||
            $tipoProducto == ""
        )
        {
            $_POST["Mensaje"] = "Debe completar todos los campos.";
            $_POST["TipoMensaje"] = "danger";
        }
        else if($precio <= 0)
        {
            $_POST["Mensaje"] = "El precio debe ser mayor a cero.";
            $_POST["TipoMensaje"] = "danger";
        }
        else if(
            $existencia < 0 ||
            $existenciaMin < 0 ||
            $existenciaMax < 0
        )
        {
            $_POST["Mensaje"] = "Las existencias no pueden ser negativas.";
            $_POST["TipoMensaje"] = "danger";
        }
        else if($existenciaMin > $existenciaMax)
        {
            $_POST["Mensaje"] = "La existencia mínima no puede ser mayor que la existencia máxima.";
            $_POST["TipoMensaje"] = "danger";
        }
        else
        {
            $datos = ValidarNombreProductoModel(
                $nombre,
                0
            );

            if($datos)
            {
                $_POST["Mensaje"] = "Ya existe un producto registrado con ese nombre.";
                $_POST["TipoMensaje"] = "danger";
            }
            else
            {
                $datos = RegistrarProductoModel(
                    $nombre,
                    $descripcion,
                    $imagen,
                    $precio,
                    $existencia,
                    $existenciaMin,
                    $existenciaMax,
                    $consCategoria,
                    $tipoProducto
                );

                if($datos)
                {
                    header("Location: admin-productos.php");
                    exit();
                }

                $_POST["Mensaje"] = "No se pudo registrar el producto.";
                $_POST["TipoMensaje"] = "danger";
            }
        }
    }

    if(isset($_POST["btnEditarProducto"]))
    {
        $consProducto = (int)($_POST["consProducto"] ?? 0);

        if($consProducto > 0)
        {
            $productoEditar = ConsultarProductoModel(
                $consProducto
            );
        }
    }

    if(isset($_POST["btnActualizarProducto"]))
    {
        $consProducto = (int)($_POST["consProducto"] ?? 0);
        $nombre = trim($_POST["nombre"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $imagen = trim($_POST["imagen"] ?? "");
        $precio = (float)($_POST["precio"] ?? 0);
        $existencia = (int)($_POST["existencia"] ?? 0);
        $existenciaMin = (int)($_POST["existenciaMin"] ?? 0);
        $existenciaMax = (int)($_POST["existenciaMax"] ?? 0);
        $consCategoria = (int)($_POST["consCategoria"] ?? 0);
        $tipoProducto = trim($_POST["tipoProducto"] ?? "");

        if(
            $consProducto <= 0 ||
            $nombre == "" ||
            $descripcion == "" ||
            $imagen == "" ||
            $consCategoria <= 0 ||
            $tipoProducto == ""
        )
        {
            $_POST["Mensaje"] = "Debe completar todos los campos.";
            $_POST["TipoMensaje"] = "danger";

            $productoEditar = ConsultarProductoModel(
                $consProducto
            );
        }
        else if($precio <= 0)
        {
            $_POST["Mensaje"] = "El precio debe ser mayor a cero.";
            $_POST["TipoMensaje"] = "danger";

            $productoEditar = ConsultarProductoModel(
                $consProducto
            );
        }
        else if(
            $existencia < 0 ||
            $existenciaMin < 0 ||
            $existenciaMax < 0
        )
        {
            $_POST["Mensaje"] = "Las existencias no pueden ser negativas.";
            $_POST["TipoMensaje"] = "danger";

            $productoEditar = ConsultarProductoModel(
                $consProducto
            );
        }
        else if($existenciaMin > $existenciaMax)
        {
            $_POST["Mensaje"] = "La existencia mínima no puede ser mayor que la existencia máxima.";
            $_POST["TipoMensaje"] = "danger";

            $productoEditar = ConsultarProductoModel(
                $consProducto
            );
        }
        else
        {
            $datos = ValidarNombreProductoModel(
                $nombre,
                $consProducto
            );

            if($datos)
            {
                $_POST["Mensaje"] = "Ya existe otro producto registrado con ese nombre.";
                $_POST["TipoMensaje"] = "danger";

                $productoEditar = ConsultarProductoModel(
                    $consProducto
                );
            }
            else
            {
                $datos = ActualizarProductoModel(
                    $consProducto,
                    $nombre,
                    $descripcion,
                    $imagen,
                    $precio,
                    $existencia,
                    $existenciaMin,
                    $existenciaMax,
                    $consCategoria,
                    $tipoProducto
                );

                if($datos)
                {
                    header("Location: admin-productos.php");
                    exit();
                }

                $_POST["Mensaje"] = "No se pudo actualizar el producto.";
                $_POST["TipoMensaje"] = "danger";

                $productoEditar = ConsultarProductoModel(
                    $consProducto
                );
            }
        }
    }

    if(isset($_POST["btnCambiarEstadoProducto"]))
    {
        $consProducto = (int)($_POST["consProducto"] ?? 0);
        $estado = $_POST["estado"] ?? "";

        if(
            $consProducto > 0 &&
            ($estado == "Activo" || $estado == "Inactivo")
        )
        {
            $datos = CambiarEstadoProductoModel(
                $consProducto,
                $estado
            );

            if($datos)
            {
                header("Location: admin-productos.php");
                exit();
            }
        }

        $_POST["Mensaje"] = "No se pudo cambiar el estado del producto.";
        $_POST["TipoMensaje"] = "danger";
    }

    $categorias = ConsultarCategoriasModel();
    $productos = ConsultarProductosModel();
?>