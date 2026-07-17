-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: gamezonedb
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `carrito_det`
--

DROP TABLE IF EXISTS `carrito_det`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carrito_det` (
  `cons_carrito_det` int(11) NOT NULL AUTO_INCREMENT,
  `cons_carrito` int(11) NOT NULL,
  `cons_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`cons_carrito_det`),
  KEY `FK_carrito_det_enc` (`cons_carrito`),
  KEY `FK_carrito_det_producto` (`cons_producto`),
  CONSTRAINT `FK_carrito_det_enc` FOREIGN KEY (`cons_carrito`) REFERENCES `carrito_enc` (`cons_carrito`),
  CONSTRAINT `FK_carrito_det_producto` FOREIGN KEY (`cons_producto`) REFERENCES `producto` (`cons_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carrito_det`
--

LOCK TABLES `carrito_det` WRITE;
/*!40000 ALTER TABLE `carrito_det` DISABLE KEYS */;
/*!40000 ALTER TABLE `carrito_det` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carrito_enc`
--

DROP TABLE IF EXISTS `carrito_enc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carrito_enc` (
  `cons_carrito` int(11) NOT NULL AUTO_INCREMENT,
  `consecutivo` int(11) NOT NULL,
  `fec_registro` date NOT NULL DEFAULT curdate(),
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`cons_carrito`),
  KEY `FK_carrito_enc_usuario` (`consecutivo`),
  CONSTRAINT `FK_carrito_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carrito_enc`
--

LOCK TABLES `carrito_enc` WRITE;
/*!40000 ALTER TABLE `carrito_enc` DISABLE KEYS */;
/*!40000 ALTER TABLE `carrito_enc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoria` (
  `cons_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(100) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`cons_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES (1,'Videojuegos','Activo'),(2,'Accesorios','Activo'),(3,'Consolas','Activo'),(4,'Merchandising','Activo');
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario_det`
--

DROP TABLE IF EXISTS `inventario_det`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventario_det` (
  `cons_inventario_det` int(11) NOT NULL AUTO_INCREMENT,
  `consec_producto` int(11) NOT NULL,
  `cons_inventario` int(11) NOT NULL,
  `cantidad_inventario` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`cons_inventario_det`),
  KEY `FK_inventario_det_enc` (`cons_inventario`),
  KEY `FK_inventario_det_producto` (`consec_producto`),
  CONSTRAINT `FK_inventario_det_enc` FOREIGN KEY (`cons_inventario`) REFERENCES `inventario_enc` (`cons_inventario`),
  CONSTRAINT `FK_inventario_det_producto` FOREIGN KEY (`consec_producto`) REFERENCES `producto` (`cons_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_det`
--

LOCK TABLES `inventario_det` WRITE;
/*!40000 ALTER TABLE `inventario_det` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventario_det` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario_enc`
--

DROP TABLE IF EXISTS `inventario_enc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventario_enc` (
  `cons_inventario` int(11) NOT NULL AUTO_INCREMENT,
  `fec_inventario` date NOT NULL DEFAULT curdate(),
  `observaciones` text DEFAULT NULL,
  `estado_inv` varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`cons_inventario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_enc`
--

LOCK TABLES `inventario_enc` WRITE;
/*!40000 ALTER TABLE `inventario_enc` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventario_enc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto` (
  `cons_producto` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_producto` varchar(150) NOT NULL,
  `descripcion_producto` text DEFAULT NULL,
  `imagen` varchar(300) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `unidad_medida` varchar(30) DEFAULT NULL,
  `existencia` int(11) NOT NULL DEFAULT 0,
  `existenciaMin` int(11) NOT NULL DEFAULT 0,
  `existenciaMax` int(11) NOT NULL DEFAULT 0,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `registro_prod` date NOT NULL DEFAULT curdate(),
  `cons_categoria` int(11) NOT NULL,
  `plataforma` varchar(50) DEFAULT NULL,
  `genero` varchar(50) DEFAULT NULL,
  `clasificacion_edad` varchar(10) DEFAULT NULL,
  `desarrollador` varchar(100) DEFAULT NULL,
  `publicador` varchar(100) DEFAULT NULL,
  `tipo_producto` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`cons_producto`),
  KEY `FK_producto_categoria` (`cons_categoria`),
  CONSTRAINT `FK_producto_categoria` FOREIGN KEY (`cons_categoria`) REFERENCES `categoria` (`cons_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol` (
  `consecutivo` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(50) NOT NULL,
  PRIMARY KEY (`consecutivo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES (1,'Administrador'),(2,'Cliente');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `consecutivo` int(11) NOT NULL AUTO_INCREMENT,
  `identificacion` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correoElectronico` varchar(100) NOT NULL,
  `contrasenna` varchar(255) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `consecutivoRol` int(11) NOT NULL,
  PRIMARY KEY (`consecutivo`),
  UNIQUE KEY `identificacion` (`identificacion`),
  UNIQUE KEY `correoElectronico` (`correoElectronico`),
  KEY `FK_usuario_rol` (`consecutivoRol`),
  CONSTRAINT `FK_usuario_rol` FOREIGN KEY (`consecutivoRol`) REFERENCES `rol` (`consecutivo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (6,'111111111','Margeline (Admin Master)','admin@gamezone.com','admin123','Activo',NULL,NULL,1);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `venta_det`
--

DROP TABLE IF EXISTS `venta_det`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venta_det` (
  `cons_venta_det` int(11) NOT NULL AUTO_INCREMENT,
  `cons_venta` int(11) NOT NULL,
  `cons_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `monto_linea` decimal(10,2) NOT NULL DEFAULT 0.00,
  `impuesto_linea` decimal(10,2) NOT NULL DEFAULT 0.00,
  `monto_neto_linea` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`cons_venta_det`),
  KEY `FK_venta_det_enc` (`cons_venta`),
  KEY `FK_venta_det_producto` (`cons_producto`),
  CONSTRAINT `FK_venta_det_enc` FOREIGN KEY (`cons_venta`) REFERENCES `venta_enc` (`cons_venta`),
  CONSTRAINT `FK_venta_det_producto` FOREIGN KEY (`cons_producto`) REFERENCES `producto` (`cons_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta_det`
--

LOCK TABLES `venta_det` WRITE;
/*!40000 ALTER TABLE `venta_det` DISABLE KEYS */;
/*!40000 ALTER TABLE `venta_det` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `venta_enc`
--

DROP TABLE IF EXISTS `venta_enc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venta_enc` (
  `cons_venta` int(11) NOT NULL AUTO_INCREMENT,
  `consecutivo` int(11) NOT NULL,
  `fec_venta` date NOT NULL DEFAULT curdate(),
  `monto_venta_brut` decimal(10,2) NOT NULL DEFAULT 0.00,
  `impuesto_venta_tot` decimal(10,2) NOT NULL DEFAULT 0.00,
  `monto_venta_net` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`cons_venta`),
  KEY `FK_venta_enc_usuario` (`consecutivo`),
  CONSTRAINT `FK_venta_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta_enc`
--

LOCK TABLES `venta_enc` WRITE;
/*!40000 ALTER TABLE `venta_enc` DISABLE KEYS */;
/*!40000 ALTER TABLE `venta_enc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'gamezonedb'
--
/*!50003 DROP PROCEDURE IF EXISTS `spObtenerTodosLosProductos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `spObtenerTodosLosProductos`()
BEGIN
    SELECT p.*, c.nombre_categoria 
    FROM producto p 
    INNER JOIN categoria c ON p.cons_categoria = c.cons_categoria;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spProcesarLineaVentaInventario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `spProcesarLineaVentaInventario`(
    IN p_cons_venta INT,
    IN p_cons_producto INT,
    IN p_cantidad INT,
    IN p_monto_linea DECIMAL(10,2),
    IN p_impuesto_linea DECIMAL(10,2),
    IN p_monto_neto_linea DECIMAL(10,2)
)
BEGIN
    DECLARE v_existencia_actual INT;

    -- Obtener la existencia actual
    SELECT existencia INTO v_existencia_actual FROM producto WHERE cons_producto = p_cons_producto;

    -- Validar Criterio: El sistema no debe permitir vender productos sin stock suficiente
    IF v_existencia_actual < p_cantidad THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para procesar la venta de este producto.';
    ELSE
        -- Insertar el detalle de la venta
        INSERT INTO venta_det (cons_venta, cons_producto, cantidad, monto_linea, impuesto_linea, monto_neto_linea)
        VALUES (p_cons_venta, p_cons_producto, p_cantidad, p_monto_linea, p_impuesto_linea, p_monto_neto_linea);

        -- Criterio: Actualizar automáticamente el inventario cuando se realiza una venta
        UPDATE producto SET existencia = existencia - p_cantidad WHERE cons_producto = p_cons_producto;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spRegistrarMovimientoInventario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `spRegistrarMovimientoInventario`(
    IN p_cons_producto INT,
    IN p_cantidad INT,
    IN p_tipo_movimiento VARCHAR(10),
    IN p_observaciones TEXT
)
BEGIN
    DECLARE v_cons_inventario INT;

    -- Registrar el encabezado del ajuste
    INSERT INTO inventario_enc (observaciones, estado_inv) 
    VALUES (p_observaciones, 'Completado');
    
    SET v_cons_inventario = LAST_INSERT_ID();

    -- Registrar el detalle del ajuste
    INSERT INTO inventario_det (consec_producto, cons_inventario, cantidad_inventario) 
    VALUES (p_cons_producto, v_cons_inventario, p_cantidad);

    -- Actualizar las existencias según el tipo de movimiento
    IF p_tipo_movimiento = 'entrada' THEN
        UPDATE producto SET existencia = existencia + p_cantidad WHERE cons_producto = p_cons_producto;
    ELSE
        UPDATE producto SET existencia = existencia - p_cantidad WHERE cons_producto = p_cons_producto;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spValidarLogin` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `spValidarLogin`(
    IN p_correo VARCHAR(100),
    IN p_contrasenna VARCHAR(255)
)
BEGIN
    -- Usamos 'usuario' en singular, calzando con las columnas exactas de tu tabla
    SELECT consecutivo, nombre, consecutivoRol 
    FROM usuario 
    WHERE correoElectronico = p_correo 
      AND contrasenna = p_contrasenna;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-05 23:15:04
