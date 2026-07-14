DROP DATABASE IF EXISTS GamezoneDB;
CREATE DATABASE GamezoneDB CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE GamezoneDB;

-- ============================================
-- TABLA: rol
-- ============================================
CREATE TABLE rol (
    consecutivo     INT             NOT NULL AUTO_INCREMENT,
    descripcion     VARCHAR(50)     NOT NULL,
    CONSTRAINT PK_rol PRIMARY KEY (consecutivo)
);

-- ============================================
-- TABLA: usuario
-- ============================================
CREATE TABLE usuario (
    consecutivo         INT             NOT NULL AUTO_INCREMENT,
    identificacion      VARCHAR(20)     NOT NULL UNIQUE,
    nombre              VARCHAR(100)    NOT NULL,
    correoElectronico   VARCHAR(100)    NOT NULL UNIQUE,
    contrasenna         VARCHAR(255)    NOT NULL,
    requiereCambioContrasenna TINYINT(1) NOT NULL DEFAULT 0,
    estado              VARCHAR(20)     NOT NULL DEFAULT 'Activo',
    telefono            VARCHAR(20),
    direccion           VARCHAR(200),
    consecutivoRol      INT             NOT NULL,
    CONSTRAINT PK_usuario PRIMARY KEY (consecutivo),
    CONSTRAINT FK_usuario_rol FOREIGN KEY (consecutivoRol) REFERENCES rol(consecutivo)
);

-- ============================================
-- TABLA: categoria
-- ============================================
CREATE TABLE categoria (
    cons_categoria      INT             NOT NULL AUTO_INCREMENT,
    nombre_categoria    VARCHAR(100)    NOT NULL,
    estado              VARCHAR(20)     NOT NULL DEFAULT 'Activo',
    CONSTRAINT PK_categoria PRIMARY KEY (cons_categoria)
);

-- ============================================
-- TABLA: producto
-- ============================================
CREATE TABLE producto (
    cons_producto           INT             NOT NULL AUTO_INCREMENT,
    nombre_producto         VARCHAR(150)    NOT NULL,
    descripcion_producto    TEXT,
    imagen                  VARCHAR(300),
    precio                  DECIMAL(10,2)   NOT NULL,
    unidad_medida           VARCHAR(30),
    existencia              INT             NOT NULL DEFAULT 0,
    existenciaMin           INT             NOT NULL DEFAULT 0,
    existenciaMax           INT             NOT NULL DEFAULT 0,
    estado                  VARCHAR(20)     NOT NULL DEFAULT 'Activo',
    registro_prod           DATE            NOT NULL DEFAULT (CURRENT_DATE),
    cons_categoria          INT             NOT NULL,
    plataforma              VARCHAR(50),
    genero                  VARCHAR(50),
    clasificacion_edad      VARCHAR(10),
    desarrollador           VARCHAR(100),
    publicador              VARCHAR(100),
    tipo_producto           VARCHAR(30),
    CONSTRAINT PK_producto PRIMARY KEY (cons_producto),
    CONSTRAINT FK_producto_categoria FOREIGN KEY (cons_categoria) REFERENCES categoria(cons_categoria)
);

-- ============================================
-- TABLA: venta_enc
-- ============================================
CREATE TABLE venta_enc (
    cons_venta          INT             NOT NULL AUTO_INCREMENT,
    consecutivo         INT             NOT NULL,
    fec_venta           DATE            NOT NULL DEFAULT (CURRENT_DATE),
    monto_venta_brut    DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    impuesto_venta_tot  DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    monto_venta_net     DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    CONSTRAINT PK_venta_enc PRIMARY KEY (cons_venta),
    CONSTRAINT FK_venta_enc_usuario FOREIGN KEY (consecutivo) REFERENCES usuario(consecutivo)
);

-- ============================================
-- TABLA: venta_det
-- ============================================
CREATE TABLE venta_det (
    cons_venta_det      INT             NOT NULL AUTO_INCREMENT,
    cons_venta          INT             NOT NULL,
    cons_producto       INT             NOT NULL,
    cantidad            INT             NOT NULL,
    monto_linea         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    impuesto_linea      DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    monto_neto_linea    DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    CONSTRAINT PK_venta_det PRIMARY KEY (cons_venta_det),
    CONSTRAINT FK_venta_det_enc FOREIGN KEY (cons_venta) REFERENCES venta_enc(cons_venta),
    CONSTRAINT FK_venta_det_producto FOREIGN KEY (cons_producto) REFERENCES producto(cons_producto)
);

-- ============================================
-- TABLA: carrito_enc
-- ============================================
CREATE TABLE carrito_enc (
    cons_carrito    INT             NOT NULL AUTO_INCREMENT,
    consecutivo     INT             NOT NULL,
    fec_registro    DATE            NOT NULL DEFAULT (CURRENT_DATE),
    estado          VARCHAR(20)     NOT NULL DEFAULT 'Activo',
    CONSTRAINT PK_carrito_enc PRIMARY KEY (cons_carrito),
    CONSTRAINT FK_carrito_enc_usuario FOREIGN KEY (consecutivo) REFERENCES usuario(consecutivo)
);

-- ============================================
-- TABLA: carrito_det
-- ============================================
CREATE TABLE carrito_det (
    cons_carrito_det    INT     NOT NULL AUTO_INCREMENT,
    cons_carrito        INT     NOT NULL,
    cons_producto       INT     NOT NULL,
    cantidad            INT     NOT NULL DEFAULT 1,
    CONSTRAINT PK_carrito_det PRIMARY KEY (cons_carrito_det),
    CONSTRAINT FK_carrito_det_enc FOREIGN KEY (cons_carrito) REFERENCES carrito_enc(cons_carrito),
    CONSTRAINT FK_carrito_det_producto FOREIGN KEY (cons_producto) REFERENCES producto(cons_producto)
);

-- ============================================
-- TABLA: inventario_enc
-- ============================================
CREATE TABLE inventario_enc (
    cons_inventario INT             NOT NULL AUTO_INCREMENT,
    fec_inventario  DATE            NOT NULL DEFAULT (CURRENT_DATE),
    observaciones   TEXT,
    estado_inv      VARCHAR(20)     NOT NULL DEFAULT 'Activo',
    CONSTRAINT PK_inventario_enc PRIMARY KEY (cons_inventario)
);

-- ============================================
-- TABLA: inventario_det
-- ============================================
CREATE TABLE inventario_det (
    cons_inventario_det INT     NOT NULL AUTO_INCREMENT,
    consec_producto     INT     NOT NULL,
    cons_inventario     INT     NOT NULL,
    cantidad_inventario INT     NOT NULL DEFAULT 0,
    CONSTRAINT PK_inventario_det PRIMARY KEY (cons_inventario_det),
    CONSTRAINT FK_inventario_det_enc FOREIGN KEY (cons_inventario) REFERENCES inventario_enc(cons_inventario),
    CONSTRAINT FK_inventario_det_producto FOREIGN KEY (consec_producto) REFERENCES producto(cons_producto)
);

-- ============================================
-- DATOS INICIALES
-- ============================================

INSERT INTO rol (descripcion) VALUES
('Administrador'),
('Cliente');

INSERT INTO categoria (nombre_categoria, estado) VALUES
('Videojuegos', 'Activo'),
('Accesorios', 'Activo'),
('Consolas', 'Activo'),
('Merchandising', 'Activo');

-- ============================================
-- PROCEDIMIENTO: validar login
-- ============================================
DROP PROCEDURE IF EXISTS sp_validar_login;

DELIMITER $$

CREATE PROCEDURE sp_validar_login(
    IN p_correoElectronico VARCHAR(100)
)
BEGIN
    SELECT
        u.consecutivo,
        u.identificacion,
        u.nombre,
        u.correoElectronico,
        u.contrasenna,
        u.requiereCambioContrasenna,
        u.consecutivoRol,
        r.descripcion AS rolDescripcion
    FROM usuario u
    INNER JOIN rol r
        ON r.consecutivo = u.consecutivoRol
    WHERE u.correoElectronico = p_correoElectronico
      AND u.estado = 'Activo'
    LIMIT 1;
END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: validar correo recuperación
-- ============================================
DROP PROCEDURE IF EXISTS spValidarCorreoRecuperacion;

DELIMITER $$

CREATE PROCEDURE spValidarCorreoRecuperacion(
    IN pCorreoElectronico VARCHAR(100)
)
BEGIN

    SELECT  consecutivo,
            nombre,
            correoElectronico
    FROM usuario
    WHERE correoElectronico = pCorreoElectronico
      AND estado = 'Activo'
    LIMIT 1;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: guardar contraseña temporal
-- ============================================
DROP PROCEDURE IF EXISTS spGuardarContrasennaTemporal;

DELIMITER $$

CREATE PROCEDURE spGuardarContrasennaTemporal(
    IN pCorreoElectronico VARCHAR(100),
    IN pContrasennaTemporal VARCHAR(255)
)
BEGIN

    UPDATE usuario
    SET contrasenna = pContrasennaTemporal,
        requiereCambioContrasenna = 1
    WHERE correoElectronico = pCorreoElectronico
      AND estado = 'Activo';

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: actualizar contraseña usuario
-- ============================================
DROP PROCEDURE IF EXISTS spActualizarContrasennaUsuario;

DELIMITER $$

CREATE PROCEDURE spActualizarContrasennaUsuario(
    IN pConsecutivo INT,
    IN pContrasennaNueva VARCHAR(255)
)
BEGIN

    UPDATE usuario
    SET contrasenna = pContrasennaNueva,
        requiereCambioContrasenna = 0
    WHERE consecutivo = pConsecutivo;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar roles
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarRoles;

DELIMITER $$

CREATE PROCEDURE spConsultarRoles()
BEGIN

    SELECT  consecutivo,
            descripcion
    FROM rol
    ORDER BY descripcion;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: validar correo usuario
-- ============================================
DROP PROCEDURE IF EXISTS spValidarCorreoUsuario;

DELIMITER $$

CREATE PROCEDURE spValidarCorreoUsuario(
    IN pCorreoElectronico VARCHAR(100)
)
BEGIN

    SELECT  consecutivo,
            correoElectronico
    FROM usuario
    WHERE correoElectronico = pCorreoElectronico;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: registrar usuario administrador
-- ============================================
DROP PROCEDURE IF EXISTS spRegistrarUsuarioAdmin;

DELIMITER $$

CREATE PROCEDURE spRegistrarUsuarioAdmin(
    IN pNombre VARCHAR(100),
    IN pCorreoElectronico VARCHAR(100),
    IN pContrasenna VARCHAR(255),
    IN pTelefono VARCHAR(20),
    IN pConsecutivoRol INT
)
BEGIN

    DECLARE vIdentificacion VARCHAR(20);

    SET vIdentificacion = CONCAT(
        'USR-',
        LEFT(REPLACE(UUID(), '-', ''), 16)
    );

    INSERT INTO usuario (
        identificacion,
        nombre,
        correoElectronico,
        contrasenna,
        estado,
        telefono,
        direccion,
        consecutivoRol
    )
    VALUES (
        vIdentificacion,
        pNombre,
        pCorreoElectronico,
        pContrasenna,
        'Activo',
        pTelefono,
        NULL,
        pConsecutivoRol
    );

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar usuarios
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarUsuarios;

DELIMITER $$

CREATE PROCEDURE spConsultarUsuarios()
BEGIN

    SELECT  u.consecutivo,
            u.nombre,
            u.correoElectronico,
            u.estado,
            u.telefono,
            u.consecutivoRol,
            r.descripcion AS rolDescripcion
    FROM usuario u
    INNER JOIN rol r
        ON r.consecutivo = u.consecutivoRol
    ORDER BY u.consecutivo DESC;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar usuario
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarUsuario;

DELIMITER $$

CREATE PROCEDURE spConsultarUsuario(
    IN pConsecutivo INT
)
BEGIN

    SELECT  consecutivo,
            nombre,
            correoElectronico,
            telefono,
            consecutivoRol,
            estado
    FROM usuario
    WHERE consecutivo = pConsecutivo;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: actualizar usuario
-- ============================================
DROP PROCEDURE IF EXISTS spActualizarUsuario;

DELIMITER $$

CREATE PROCEDURE spActualizarUsuario(
    IN pConsecutivo INT,
    IN pNombre VARCHAR(100),
    IN pConsecutivoRol INT
)
BEGIN

    UPDATE usuario
    SET nombre = pNombre,
        consecutivoRol = pConsecutivoRol
    WHERE consecutivo = pConsecutivo;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: cambiar estado usuario
-- ============================================
DROP PROCEDURE IF EXISTS spCambiarEstadoUsuario;

DELIMITER $$

CREATE PROCEDURE spCambiarEstadoUsuario(
    IN pConsecutivo INT,
    IN pEstado VARCHAR(20)
)
BEGIN

    UPDATE usuario
    SET estado = pEstado
    WHERE consecutivo = pConsecutivo;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar categorias
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarCategorias;

DELIMITER $$

CREATE PROCEDURE spConsultarCategorias()
BEGIN

    SELECT  cons_categoria,
            nombre_categoria
    FROM categoria
    WHERE estado = 'Activo'
    ORDER BY nombre_categoria ASC;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: validar nombre producto
-- ============================================
DROP PROCEDURE IF EXISTS spValidarNombreProducto;

DELIMITER $$

CREATE PROCEDURE spValidarNombreProducto(
    IN pNombreProducto VARCHAR(150),
    IN pConsProducto INT
)
BEGIN

    SELECT  cons_producto,
            nombre_producto
    FROM producto
    WHERE LOWER(TRIM(nombre_producto)) = LOWER(TRIM(pNombreProducto))
      AND (pConsProducto = 0 OR cons_producto <> pConsProducto);

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: registrar producto
-- ============================================
DROP PROCEDURE IF EXISTS spRegistrarProducto;

DELIMITER $$

CREATE PROCEDURE spRegistrarProducto(
    IN pNombreProducto VARCHAR(150),
    IN pDescripcionProducto TEXT,
    IN pImagen VARCHAR(300),
    IN pPrecio DECIMAL(10,2),
    IN pExistencia INT,
    IN pExistenciaMin INT,
    IN pExistenciaMax INT,
    IN pConsCategoria INT,
    IN pTipoProducto VARCHAR(30)
)
BEGIN

    INSERT INTO producto (
        nombre_producto,
        descripcion_producto,
        imagen,
        precio,
        unidad_medida,
        existencia,
        existenciaMin,
        existenciaMax,
        estado,
        cons_categoria,
        tipo_producto
    )
    VALUES (
        pNombreProducto,
        pDescripcionProducto,
        pImagen,
        pPrecio,
        'Unidad',
        pExistencia,
        pExistenciaMin,
        pExistenciaMax,
        'Activo',
        pConsCategoria,
        pTipoProducto
    );

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar productos
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarProductos;

DELIMITER $$

CREATE PROCEDURE spConsultarProductos()
BEGIN

    SELECT  p.cons_producto,
            p.nombre_producto,
            p.descripcion_producto,
            p.imagen,
            p.precio,
            p.existencia,
            p.existenciaMin,
            p.existenciaMax,
            p.estado,
            p.tipo_producto,
            p.cons_categoria,
            c.nombre_categoria
    FROM producto p
    INNER JOIN categoria c
        ON p.cons_categoria = c.cons_categoria
    ORDER BY p.cons_producto DESC;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar producto
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarProducto;

DELIMITER $$

CREATE PROCEDURE spConsultarProducto(
    IN pConsProducto INT
)
BEGIN
    SELECT  cons_producto,
            nombre_producto,
            descripcion_producto,
            imagen,
            precio,
            existencia,
            existenciaMin,
            existenciaMax,
            estado,
            cons_categoria,
            tipo_producto,
            plataforma,
            genero,
            clasificacion_edad,
            desarrollador,
            publicador
    FROM producto
    WHERE cons_producto = pConsProducto;
END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: actualizar producto
-- ============================================
DROP PROCEDURE IF EXISTS spActualizarProducto;

DELIMITER $$

CREATE PROCEDURE spActualizarProducto(
    IN pConsProducto INT,
    IN pNombreProducto VARCHAR(150),
    IN pDescripcionProducto TEXT,
    IN pImagen VARCHAR(300),
    IN pPrecio DECIMAL(10,2),
    IN pExistencia INT,
    IN pExistenciaMin INT,
    IN pExistenciaMax INT,
    IN pConsCategoria INT,
    IN pTipoProducto VARCHAR(30)
)
BEGIN

    UPDATE producto
    SET nombre_producto = pNombreProducto,
        descripcion_producto = pDescripcionProducto,
        imagen = pImagen,
        precio = pPrecio,
        existencia = pExistencia,
        existenciaMin = pExistenciaMin,
        existenciaMax = pExistenciaMax,
        cons_categoria = pConsCategoria,
        tipo_producto = pTipoProducto
    WHERE cons_producto = pConsProducto;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: cambiar estado producto
-- ============================================
DROP PROCEDURE IF EXISTS spCambiarEstadoProducto;

DELIMITER $$

CREATE PROCEDURE spCambiarEstadoProducto(
    IN pConsProducto INT,
    IN pEstado VARCHAR(20)
)
BEGIN

    UPDATE producto
    SET estado = pEstado
    WHERE cons_producto = pConsProducto;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: consultar productos activos
-- ============================================
DROP PROCEDURE IF EXISTS spConsultarProductosActivos;

DELIMITER $$

CREATE PROCEDURE spConsultarProductosActivos()
BEGIN

    SELECT  p.cons_producto,
            p.nombre_producto,
            p.descripcion_producto,
            p.imagen,
            p.precio,
            p.existencia,
            p.tipo_producto,
            c.nombre_categoria
    FROM producto p
    INNER JOIN categoria c
        ON p.cons_categoria = c.cons_categoria
    WHERE p.estado = 'Activo'
    ORDER BY p.cons_producto DESC;

END $$

-- ============================================
-- PROCEDIMIENTO: registrar error
-- ============================================
DROP PROCEDURE IF EXISTS spRegistrarError;

DELIMITER $$

CREATE PROCEDURE spRegistrarError(
    IN pMensaje             VARCHAR(8000),
    IN pAccion              VARCHAR(100),
    IN pConsecutivoUsuario  INT
)
BEGIN

    INSERT INTO tb_error (Mensaje, FechaHora, Accion, ConsecutivoUsuario)
    VALUES (pMensaje, NOW(), pAccion, pConsecutivoUsuario);

END $$

DELIMITER ;

-- ============================================
-- TABLA: tb_error (si no existe)
-- ============================================
CREATE TABLE IF NOT EXISTS tb_error (
    Consecutivo         INT             NOT NULL AUTO_INCREMENT,
    Mensaje             VARCHAR(8000)   NOT NULL,
    FechaHora           DATETIME        NOT NULL,
    Accion              VARCHAR(100)    NOT NULL,
    ConsecutivoUsuario  INT             NOT NULL DEFAULT 0,
    PRIMARY KEY (Consecutivo)
);

-- ============================================
-- PROCEDIMIENTO: obtener todos los productos (con categoría)
-- ============================================
DROP PROCEDURE IF EXISTS spObtenerTodosLosProductos;

DELIMITER $$

CREATE PROCEDURE spObtenerTodosLosProductos()
BEGIN

    SELECT  p.cons_producto,
            p.nombre_producto,
            p.existencia,
            p.existenciaMin,
            p.existenciaMax,
            p.estado,
            c.nombre_categoria
    FROM producto p
    INNER JOIN categoria c
        ON p.cons_categoria = c.cons_categoria
    ORDER BY p.nombre_producto ASC;

END $$

-- ============================================
-- PROCEDIMIENTO: obtener existencia de un producto
-- ============================================
DROP PROCEDURE IF EXISTS spObtenerExistenciaProducto;

DELIMITER $$

CREATE PROCEDURE spObtenerExistenciaProducto(
    IN pConsProducto INT
)
BEGIN

    SELECT existencia
    FROM producto
    WHERE cons_producto = pConsProducto;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: registrar movimiento de inventario
-- Actualiza existencia del producto según tipo (entrada/salida)
-- ============================================
DROP PROCEDURE IF EXISTS spRegistrarMovimientoInventario;

DELIMITER $$

CREATE PROCEDURE spRegistrarMovimientoInventario(
    IN pConsProducto    INT,
    IN pCantidad        INT,
    IN pTipoMovimiento  VARCHAR(20),
    IN pObservaciones   TEXT
)
BEGIN

    DECLARE vConsInventario INT;

    -- Crear encabezado de inventario
    INSERT INTO inventario_enc (fec_inventario, observaciones, estado_inv)
    VALUES (CURRENT_DATE, pObservaciones, 'Activo');

    SET vConsInventario = LAST_INSERT_ID();

    -- Registrar detalle
    INSERT INTO inventario_det (consec_producto, cons_inventario, cantidad_inventario)
    VALUES (pConsProducto, vConsInventario, pCantidad);

    -- Actualizar existencia del producto
    IF pTipoMovimiento = 'entrada' THEN
        UPDATE producto
        SET existencia = existencia + pCantidad
        WHERE cons_producto = pConsProducto;
    ELSEIF pTipoMovimiento = 'salida' THEN
        UPDATE producto
        SET existencia = existencia - pCantidad
        WHERE cons_producto = pConsProducto;
    END IF;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: crear encabezado de venta
-- Retorna el cons_venta generado
-- ============================================
DROP PROCEDURE IF EXISTS spCrearEncabezadoVenta;

DELIMITER $$

CREATE PROCEDURE spCrearEncabezadoVenta(
    IN pConsecutivoUsuario  INT,
    IN pMontoVentaBrut      DECIMAL(10,2),
    IN pImpuestoVentaTot    DECIMAL(10,2),
    IN pMontoVentaNet       DECIMAL(10,2)
)
BEGIN

    INSERT INTO venta_enc (consecutivo, fec_venta, monto_venta_brut, impuesto_venta_tot, monto_venta_net)
    VALUES (pConsecutivoUsuario, CURRENT_DATE, pMontoVentaBrut, pImpuestoVentaTot, pMontoVentaNet);

    -- Retorna el consecutivo recién generado
    SELECT LAST_INSERT_ID() AS cons_venta;

END $$

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: procesar línea de venta y descontar inventario
-- ============================================
DROP PROCEDURE IF EXISTS spProcesarLineaVentaInventario;

DELIMITER $$

CREATE PROCEDURE spProcesarLineaVentaInventario(
    IN pConsVenta       INT,
    IN pConsProducto    INT,
    IN pCantidad        INT,
    IN pMontoLinea      DECIMAL(10,2),
    IN pImpuestoLinea   DECIMAL(10,2),
    IN pMontoNetoLinea  DECIMAL(10,2)
)
BEGIN

    -- Insertar línea de detalle de venta
    INSERT INTO venta_det (cons_venta, cons_producto, cantidad, monto_linea, impuesto_linea, monto_neto_linea)
    VALUES (pConsVenta, pConsProducto, pCantidad, pMontoLinea, pImpuestoLinea, pMontoNetoLinea);

    -- Descontar del inventario automáticamente
    UPDATE producto
    SET existencia = existencia - pCantidad
    WHERE cons_producto = pConsProducto;

END $$

-- ============================================
-- USUARIOS DE PRUEBA
-- Correo admin:    admin@gamezone.com
-- Contraseña:      Admin1234
--
-- Correo cliente:  cliente@gamezone.com
-- Contraseña:      Cliente1234
-- ============================================
 
-- Usuario Administrador
INSERT INTO usuario (
    identificacion,
    nombre,
    correoElectronico,
    contrasenna,
    requiereCambioContrasenna,
    estado,
    telefono,
    direccion,
    consecutivoRol
)
VALUES (
    'USR-ADMIN001',
    'Administrador GameZone',
    'admin@gamezone.com',
    '$2y$10$ghokFbPc/p9b.Uee3XuoF.w3yHPtcipwxbozHYBbIPpXnhLFtsbjq',
    0,
    'Activo',
    '88888888',
    NULL,
    1
);
 
-- Usuario Cliente
INSERT INTO usuario (
    identificacion,
    nombre,
    correoElectronico,
    contrasenna,
    requiereCambioContrasenna,
    estado,
    telefono,
    direccion,
    consecutivoRol
)
VALUES (
    'USR-CLI001',
    'Cliente de Prueba',
    'cliente@gamezone.com',
    '$2y$10$HfuDUqd2DxI0.PZgpj8BCun9EhEgzxhGYM3lVIunBx2e1ScuQR1m.',
    0,
    'Activo',
    '77777777',
    NULL,
    2
);

-- ============================================
-- PRODUCTOS DE PRUEBA - GameZone
-- ============================================

-- Videojuegos (cons_categoria = 1)
INSERT INTO producto (nombre_producto, descripcion_producto, imagen, precio, unidad_medida, existencia, existenciaMin, existenciaMax, estado, cons_categoria, plataforma, genero, clasificacion_edad, desarrollador, publicador, tipo_producto)
VALUES
(
    'The Legend of Zelda: Tears of the Kingdom',
    'Continúa la aventura épica de Link en Hyrule con nuevas mecánicas de construcción y exploración aérea.',
    'assets/img/feature_producto_01.jpg',
    24999.99, 'Unidad', 15, 3, 50, 'Activo', 1,
    'Nintendo Switch', 'Aventura/Acción', 'E10+', 'Nintendo EPD', 'Nintendo', 'Físico'
),
(
    'God of War Ragnarök',
    'Kratos y Atreus enfrentan el Ragnarök nórdico en esta épica secuela de acción.',
    'assets/img/feature_produto_02.jpg',
    22999.99, 'Unidad', 10, 2, 40, 'Activo', 1,
    'PS5', 'Acción/Aventura', 'M', 'Santa Monica Studio', 'Sony Interactive', 'Físico'
),
(
    'Elden Ring',
    'Un RPG de mundo abierto desarrollado por FromSoftware y George R.R. Martin.',
    'assets/img/feature_producto_03.jpg',
    19999.99, 'Unidad', 8, 2, 30, 'Activo', 1,
    'PS5/Xbox/PC', 'RPG/Acción', 'M', 'FromSoftware', 'Bandai Namco', 'Físico'
),
(
    'Marvel Spider-Man 2',
    'Peter Parker y Miles Morales se unen para combatir nuevas amenazas en Nueva York.',
    'assets/img/shop_01.jpg',
    26999.99, 'Unidad', 12, 3, 40, 'Activo', 1,
    'PS5', 'Acción/Aventura', 'T', 'Insomniac Games', 'Sony Interactive', 'Físico'
),
(
    'FIFA 25',
    'La simulación de fútbol más realista con modos Ultimate Team, carrera y más.',
    'assets/img/shop_02.jpg',
    17999.99, 'Unidad', 20, 5, 60, 'Activo', 1,
    'PS5/Xbox/PC', 'Deportes', 'E', 'EA Sports', 'Electronic Arts', 'Físico'
),

-- Accesorios (cons_categoria = 2)
(
    'Control DualSense PS5 Midnight Black',
    'Control inalámbrico oficial de PlayStation 5 con retroalimentación háptica y gatillos adaptativos.',
    'assets/img/shop_03.jpg',
    18999.99, 'Unidad', 25, 5, 80, 'Activo', 2,
    'PS5', NULL, NULL, 'Sony', 'Sony Interactive', 'Accesorio'
),
(
    'Headset Gaming HyperX Cloud II',
    'Audífonos gaming con sonido surround 7.1, micrófono extraíble y compatibilidad multiplataforma.',
    'assets/img/shop_04.jpg',
    29999.99, 'Unidad', 10, 2, 30, 'Activo', 2,
    'PC/PS5/Xbox/Switch', NULL, NULL, 'HyperX', 'HyperX', 'Accesorio'
),
(
    'Teclado Mecánico Redragon K552 RGB',
    'Teclado mecánico compacto TKL con switches rojos, retroiluminación RGB y construcción metálica.',
    'assets/img/shop_05.jpg',
    21999.99, 'Unidad', 7, 2, 25, 'Activo', 2,
    'PC', NULL, NULL, 'Redragon', 'Redragon', 'Accesorio'
),
(
    'Mouse Gamer Logitech G502 Hero',
    'Mouse gaming con sensor HERO 25K, 11 botones programables y pesas ajustables.',
    'assets/img/shop_06.jpg',
    16999.99, 'Unidad', 18, 3, 50, 'Activo', 2,
    'PC', NULL, NULL, 'Logitech', 'Logitech', 'Accesorio'
),

-- Consolas (cons_categoria = 3)
(
    'PlayStation 5 Slim',
    'La consola de nueva generación de Sony con SSD ultrarrápido, ray tracing y hasta 120fps.',
    'assets/img/shop_07.jpg',
    219999.99, 'Unidad', 5, 1, 20, 'Activo', 3,
    'PS5', NULL, NULL, 'Sony', 'Sony Interactive', 'Consola'
),
(
    'Nintendo Switch OLED',
    'Consola híbrida con pantalla OLED de 7 pulgadas, 64GB de almacenamiento y dock mejorado.',
    'assets/img/shop_08.jpg',
    189999.99, 'Unidad', 6, 1, 15, 'Activo', 3,
    'Nintendo Switch', NULL, NULL, 'Nintendo', 'Nintendo', 'Consola'
),
(
    'Xbox Series S',
    'La consola Xbox más pequeña y económica para gaming en la nube y títulos de nueva generación.',
    'assets/img/shop_09.jpg',
    149999.99, 'Unidad', 4, 1, 15, 'Activo', 3,
    'Xbox', NULL, NULL, 'Microsoft', 'Microsoft', 'Consola'
),

-- Merchandising (cons_categoria = 4)
(
    'Figura Coleccionable Master Chief - Halo',
    'Figura de 30cm de Master Chief con armadura detallada y accesorios intercambiables.',
    'assets/img/shop_10.jpg',
    12999.99, 'Unidad', 8, 2, 20, 'Activo', 4,
    NULL, NULL, NULL, 'McFarlane Toys', 'Xbox', 'Merchandising'
),
(
    'Camiseta GameZone Edición Limitada',
    'Camiseta 100% algodón con diseño exclusivo GameZone. Disponible en tallas S, M, L, XL.',
    'assets/img/shop_11.jpg',
    7999.99, 'Unidad', 30, 5, 100, 'Activo', 4,
    NULL, NULL, NULL, 'GameZone', 'GameZone', 'Merchandising'
);


DELIMITER ;
