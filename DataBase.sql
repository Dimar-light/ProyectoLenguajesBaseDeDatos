-- DROP DATABASE IF EXISTS GamezoneDB;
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
            tipo_producto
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

DELIMITER ;