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
