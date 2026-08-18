-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: gamezone.mysql.database.azure.com    Database: gamezonedb
-- ------------------------------------------------------
-- Server version	8.4.8-azure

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
  `cons_carrito_det` int NOT NULL AUTO_INCREMENT,
  `cons_carrito` int NOT NULL,
  `cons_producto` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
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
  `cons_carrito` int NOT NULL AUTO_INCREMENT,
  `consecutivo` int NOT NULL,
  `fec_registro` date NOT NULL DEFAULT (curdate()),
  `estado` varchar(20) COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'Activo',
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
  `cons_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `estado` varchar(20) COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'Activo',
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
  `cons_inventario_det` int NOT NULL AUTO_INCREMENT,
  `consec_producto` int NOT NULL,
  `cons_inventario` int NOT NULL,
  `cantidad_inventario` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`cons_inventario_det`),
  KEY `FK_inventario_det_enc` (`cons_inventario`),
  KEY `FK_inventario_det_producto` (`consec_producto`),
  CONSTRAINT `FK_inventario_det_enc` FOREIGN KEY (`cons_inventario`) REFERENCES `inventario_enc` (`cons_inventario`),
  CONSTRAINT `FK_inventario_det_producto` FOREIGN KEY (`consec_producto`) REFERENCES `producto` (`cons_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_det`
--

LOCK TABLES `inventario_det` WRITE;
/*!40000 ALTER TABLE `inventario_det` DISABLE KEYS */;
INSERT INTO `inventario_det` VALUES (1,3,1,2),(2,14,2,1),(3,14,3,2),(4,14,4,1),(5,14,5,10),(6,15,6,5),(7,12,7,2),(8,15,8,3),(9,15,9,4),(10,12,10,2),(11,12,11,1),(12,12,12,1),(13,12,13,1),(14,12,14,1),(15,12,15,2),(16,14,16,16),(17,6,17,25),(18,3,18,10),(19,5,19,20),(20,13,20,8),(21,13,21,16),(22,14,22,30),(23,6,23,25),(24,3,24,15),(25,5,25,18),(26,13,26,13),(27,12,27,5),(28,5,28,1);
/*!40000 ALTER TABLE `inventario_det` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario_enc`
--

DROP TABLE IF EXISTS `inventario_enc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventario_enc` (
  `cons_inventario` int NOT NULL AUTO_INCREMENT,
  `fec_inventario` date NOT NULL DEFAULT (curdate()),
  `observaciones` text COLLATE utf8mb4_spanish_ci,
  `estado_inv` varchar(20) COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`cons_inventario`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_enc`
--

LOCK TABLES `inventario_enc` WRITE;
/*!40000 ALTER TABLE `inventario_enc` DISABLE KEYS */;
INSERT INTO `inventario_enc` VALUES (1,'2026-07-17','Ajustes','Activo'),(2,'2026-07-20','Ajuste test','Activo'),(3,'2026-07-20','Devolucion por rotura','Activo'),(4,'2026-07-20','test','Activo'),(5,'2026-07-20','Camisas danadas','Activo'),(6,'2026-07-22','Juegos no llegaron','Activo'),(7,'2026-07-29','ajuste por falta de stock','Activo'),(8,'2026-07-29','ajuste','Activo'),(9,'2026-07-29','ajuste','Activo'),(10,'2026-07-29','ajuste','Activo'),(11,'2026-07-29','ajuste','Activo'),(12,'2026-07-29','ajuste','Activo'),(13,'2026-07-29','ajuste','Activo'),(14,'2026-07-29','ajuste','Activo'),(15,'2026-07-29','ajuste','Activo'),(16,'2026-07-29','ajuste','Activo'),(17,'2026-07-29','ajuste','Activo'),(18,'2026-07-29','ajuste','Activo'),(19,'2026-07-29','ajuste','Activo'),(20,'2026-07-29','ajuste','Activo'),(21,'2026-07-29','a','Activo'),(22,'2026-07-29','ajuste','Activo'),(23,'2026-07-29','ajuste','Activo'),(24,'2026-07-29','ajuste','Activo'),(25,'2026-07-29','ajuste','Activo'),(26,'2026-07-29','a','Activo'),(27,'2026-07-29','a','Activo'),(28,'2026-07-29','Ajustes','Activo');
/*!40000 ALTER TABLE `inventario_enc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto` (
  `cons_producto` int NOT NULL AUTO_INCREMENT,
  `nombre_producto` varchar(150) COLLATE utf8mb4_spanish_ci NOT NULL,
  `descripcion_producto` text COLLATE utf8mb4_spanish_ci,
  `imagen` varchar(300) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `unidad_medida` varchar(30) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `existencia` int NOT NULL DEFAULT '0',
  `existenciaMin` int NOT NULL DEFAULT '0',
  `existenciaMax` int NOT NULL DEFAULT '0',
  `estado` varchar(20) COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'Activo',
  `registro_prod` date NOT NULL DEFAULT (curdate()),
  `cons_categoria` int NOT NULL,
  `plataforma` varchar(50) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `genero` varchar(50) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `clasificacion_edad` varchar(10) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `desarrollador` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `publicador` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `tipo_producto` varchar(30) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  PRIMARY KEY (`cons_producto`),
  KEY `FK_producto_categoria` (`cons_categoria`),
  CONSTRAINT `FK_producto_categoria` FOREIGN KEY (`cons_categoria`) REFERENCES `categoria` (`cons_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
INSERT INTO `producto` VALUES (1,'The Legend of Zelda: Tears of the Kingdom','Continúa la aventura épica de Link en Hyrule con nuevas mecánicas de construcción y exploración aérea.','assets/img/productos/zelda-totk.jpg',24999.99,'Unidad',14,3,50,'Activo','2026-07-15',1,'Nintendo Switch','Aventura/Acción','E10+','Nintendo EPD','Nintendo','Videojuego'),(2,'God of War Ragnarök','Kratos y Atreus enfrentan el Ragnarök nórdico en esta épica secuela de acción.','assets/img/productos/God_of_War_Ragnarok.webp',22999.99,'Unidad',10,2,40,'Activo','2026-07-15',1,'PS5','Acción/Aventura','M','Santa Monica Studio','Sony Interactive','Videojuego'),(3,'Elden Ring','Un RPG de mundo abierto desarrollado por FromSoftware y George R.R. Martin.','assets/img/productos/elden-ring.webp',19999.99,'Unidad',14,2,30,'Activo','2026-07-15',1,'PS5/Xbox/PC','RPG/Acción','M','FromSoftware','Bandai Namco','Videojuego'),(4,'Marvel Spider-Man 2','Peter Parker y Miles Morales se unen para combatir nuevas amenazas en Nueva York.','assets/img/productos/marvel-mpider-man2.jpg',26999.99,'Unidad',12,3,40,'Activo','2026-07-15',1,'PS5','Acción/Aventura','T','Insomniac Games','Sony Interactive','Videojuego'),(5,'FIFA 25','La simulación de fútbol más realista con modos Ultimate Team, carrera y más.','assets/img/productos/fifa-25.jpg',17999.99,'Unidad',17,5,60,'Activo','2026-07-15',1,'PS5/Xbox/PC','Deportes','E','EA Sports','Electronic Arts','Videojuego'),(6,'Control DualSense PS5 Midnight Black','Control inalámbrico oficial de PlayStation 5 con retroalimentación háptica y gatillos adaptativos.','assets/img/productos/control-ps5-midnightblack.jpg',18999.99,'Unidad',25,5,80,'Activo','2026-07-15',2,'PS5',NULL,NULL,'Sony','Sony Interactive','Hardware'),(7,'Headset Gaming HyperX Cloud III','Audífonos gaming con sonido surround 7.1, micrófono extraíble y compatibilidad multiplataforma.','assets/img/productos/audifonos-hyperx-cloud3.jpg',29999.99,'Unidad',10,2,30,'Activo','2026-07-15',2,'PC/PS5/Xbox/Switch',NULL,NULL,'HyperX','HyperX','Hardware'),(8,'Teclado Mecánico Redragon K552 RGB','Teclado mecánico compacto TKL con switches rojos, retroiluminación RGB y construcción metálica.','assets/img/productos/teclado-reddragon-k552.jpg',21999.99,'Unidad',7,2,25,'Activo','2026-07-15',2,'PC',NULL,NULL,'Redragon','Redragon','Hardware'),(9,'Mouse Gamer Logitech G502 Hero','Mouse gaming con sensor HERO 25K, 11 botones programables y pesas ajustables.','assets/img/productos/logitech-502.jpg',16999.99,'Unidad',16,3,50,'Activo','2026-07-15',2,'PC',NULL,NULL,'Logitech','Logitech','Hardware'),(10,'PlayStation 5 Slim','La consola de nueva generación de Sony con SSD ultrarrápido, ray tracing y hasta 120fps.','assets/img/productos/ps5-slim.jpg',215000.00,'Unidad',2,1,20,'Activo','2026-07-15',3,'PS5',NULL,NULL,'Sony','Sony Interactive','Hardware'),(11,'Nintendo Switch OLED','Consola híbrida con pantalla OLED de 7 pulgadas, 64GB de almacenamiento y dock mejorado.','assets/img/productos/nintendo-swith-oled.jpg',189999.99,'Unidad',5,1,15,'Activo','2026-07-15',3,'Nintendo Switch',NULL,NULL,'Nintendo','Nintendo','Hardware'),(12,'Xbox Series S','La consola Xbox más pequeña y económica para gaming en la nube y títulos de nueva generación.','assets/img/productos/xboxseriess.webp',149999.99,'Unidad',5,1,15,'Activo','2026-07-15',3,'Xbox',NULL,NULL,'Microsoft','Microsoft','Hardware'),(13,'Figura Coleccionable Master Chief - Halo','Figura de 30cm de Master Chief con armadura detallada y accesorios intercambiables.','assets/img/productos/coleccionable-masterchief.jpg',12999.99,'Unidad',13,2,20,'Activo','2026-07-15',4,NULL,NULL,NULL,'McFarlane Toys','Xbox','Hardware'),(14,'Camiseta GameZone Edición Limitada','Camiseta 100% algodón con diseño exclusivo GameZone. Disponible en tallas S, M, L, XL.','assets/img/productos/gamezone-camisa.png',7999.99,'Unidad',28,5,100,'Activo','2026-07-15',4,NULL,NULL,NULL,'GameZone','GameZone','Hardware'),(15,'Resident Evil 2','Juego RE PS5','assets/img/productos/resident-evil2.jpg',30000.00,'Unidad',0,1,6,'Activo','2026-07-20',1,NULL,NULL,NULL,NULL,NULL,'Videojuego');
/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol` (
  `consecutivo` int NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(50) COLLATE utf8mb4_spanish_ci NOT NULL,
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
-- Table structure for table `tb_error`
--

DROP TABLE IF EXISTS `tb_error`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_error` (
  `Consecutivo` int NOT NULL AUTO_INCREMENT,
  `Mensaje` varchar(8000) COLLATE utf8mb4_spanish_ci NOT NULL,
  `FechaHora` datetime NOT NULL,
  `Accion` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `ConsecutivoUsuario` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`Consecutivo`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_error`
--

LOCK TABLES `tb_error` WRITE;
/*!40000 ALTER TABLE `tb_error` DISABLE KEYS */;
INSERT INTO `tb_error` VALUES (1,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_enc`, CONSTRAINT `FK_venta_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`))','2026-07-17 07:46:35','CrearEncabezadoVentaModel',0),(2,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_det`, CONSTRAINT `FK_venta_det_enc` FOREIGN KEY (`cons_venta`) REFERENCES `venta_enc` (`cons_venta`))','2026-07-17 07:46:36','ProcesarLineaVentaInventarioModel',0),(3,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_enc`, CONSTRAINT `FK_venta_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`))','2026-07-17 07:51:09','CrearEncabezadoVentaModel',0),(4,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_det`, CONSTRAINT `FK_venta_det_enc` FOREIGN KEY (`cons_venta`) REFERENCES `venta_enc` (`cons_venta`))','2026-07-17 07:51:10','ProcesarLineaVentaInventarioModel',0),(5,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_enc`, CONSTRAINT `FK_venta_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`))','2026-07-17 08:15:34','CrearEncabezadoVentaModel',0),(6,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_det`, CONSTRAINT `FK_venta_det_enc` FOREIGN KEY (`cons_venta`) REFERENCES `venta_enc` (`cons_venta`))','2026-07-17 08:15:35','ProcesarLineaVentaInventarioModel',0),(7,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_enc`, CONSTRAINT `FK_venta_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`))','2026-07-17 08:16:27','CrearEncabezadoVentaModel',0),(8,'Cannot add or update a child row: a foreign key constraint fails (`gamezonedb`.`venta_det`, CONSTRAINT `FK_venta_det_enc` FOREIGN KEY (`cons_venta`) REFERENCES `venta_enc` (`cons_venta`))','2026-07-17 08:16:28','ProcesarLineaVentaInventarioModel',0),(9,'Operation timed out','2026-07-17 21:30:12','ConsultarCategoriasModel',0),(10,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:53:14','ObtenerProductosStockCriticoModel',0),(11,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:53:17','ObtenerProductosStockCriticoModel',0),(12,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:53:49','ObtenerProductosStockCriticoModel',0),(13,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:53:57','ObtenerProductosStockCriticoModel',0),(14,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:55:59','ObtenerProductosStockCriticoModel',0),(15,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:56:17','ObtenerProductosStockCriticoModel',0),(16,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:56:35','ObtenerProductosStockCriticoModel',0),(17,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:57:10','ObtenerProductosStockCriticoModel',0),(18,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:57:40','ObtenerProductosStockCriticoModel',0),(19,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:58:00','ObtenerProductosStockCriticoModel',0),(20,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:58:15','ObtenerProductosStockCriticoModel',0),(21,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:58:28','ObtenerProductosStockCriticoModel',0),(22,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:58:53','ObtenerProductosStockCriticoModel',0),(23,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:59:24','ObtenerProductosStockCriticoModel',0),(24,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:59:34','ObtenerProductosStockCriticoModel',0),(25,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 01:59:45','ObtenerProductosStockCriticoModel',0),(26,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 02:00:02','ObtenerProductosStockCriticoModel',0),(27,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 02:00:15','ObtenerProductosStockCriticoModel',0),(28,'PROCEDURE gamezonedb.spConsultarProductosStockCritico does not exist','2026-07-29 02:00:23','ObtenerProductosStockCriticoModel',0),(29,'Call to undefined function cargarPlantillaCorreo()','2026-08-11 18:06:14','RecoveryController',0),(30,'Call to undefined function cargarPlantillaCorreo()','2026-08-11 18:07:06','RecoveryController',0),(31,'Call to undefined function cargarPlantillaCorreo()','2026-08-11 18:08:30','RecoveryController',0);
/*!40000 ALTER TABLE `tb_error` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `consecutivo` int NOT NULL AUTO_INCREMENT,
  `identificacion` varchar(20) COLLATE utf8mb4_spanish_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `correoElectronico` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `contrasenna` varchar(255) COLLATE utf8mb4_spanish_ci NOT NULL,
  `requiereCambioContrasenna` tinyint(1) NOT NULL DEFAULT '0',
  `estado` varchar(20) COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'Activo',
  `telefono` varchar(20) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `consecutivoRol` int NOT NULL,
  PRIMARY KEY (`consecutivo`),
  UNIQUE KEY `identificacion` (`identificacion`),
  UNIQUE KEY `correoElectronico` (`correoElectronico`),
  KEY `FK_usuario_rol` (`consecutivoRol`),
  CONSTRAINT `FK_usuario_rol` FOREIGN KEY (`consecutivoRol`) REFERENCES `rol` (`consecutivo`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,'USR-ADMIN001','Administrador GameZone','admin@gamezone.com','$2y$10$ghokFbPc/p9b.Uee3XuoF.w3yHPtcipwxbozHYBbIPpXnhLFtsbjq',0,'Activo','88888888',NULL,1),(2,'USR-CLI001','Cliente de Prueba','cliente@gamezone.com','$2y$10$HfuDUqd2DxI0.PZgpj8BCun9EhEgzxhGYM3lVIunBx2e1ScuQR1m.',0,'Activo','77777777',NULL,2),(3,'USR-5f6448c680d111f1','Jordan','jor109448@gmail.com','$2y$10$2pdriAooN4VahD/LZHVfAuyxHSVTRASmi/2e5RneFksDezfaIMfIK',0,'Activo','111111111',NULL,2),(5,'USR-54759d7383f211f1','Horacio Delgado','horacio@gmail.com','$2y$10$Oetxq5UCiH8iYaFGUpfgCO29/pRFrgoSpkb./66XM6RGptcK7/qHu',0,'Inactivo','888888888',NULL,2),(6,'USR-21d11d358ab111f1','John Doe','johnfide909@gmail.com','$2y$10$JnnGHAi4VrPA7wUGC2JiRusGqushINiAjuf4BEOmk0WGbOqooe4e.',0,'Activo','86790812',NULL,1),(7,'USR-bd555f0d8ab111f1','Maria Gonzalez Echandi','maech45@gmail.com','$2y$10$/9vg0rZiMDyLOwGWOZB/zuRTPCVzrp/gDY0zSO2Fw171EYzl/StXu',0,'Activo','72347869',NULL,2),(9,'USR-1394ada095ae11f1','Maria','mario@gmail.com','$2y$10$PaijUWkwLqJ6vpt4eslseOIyHbkMCyLrTQ2vnQ9dG/fnuFW0NZvrO',1,'Activo','78690834',NULL,2),(10,'USR-87887bd89a8f11f1','Maria Gonzalez Echandi','mario123@gmail.com','$2y$10$ESzKJ3MO8SkWTE3WJkbCn./EhfHsGWgXzBHmRVnHR2AoQcPbuzAGS',0,'Activo','87684531',NULL,2);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `venta_det`
--

DROP TABLE IF EXISTS `venta_det`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venta_det` (
  `cons_venta_det` int NOT NULL AUTO_INCREMENT,
  `cons_venta` int NOT NULL,
  `cons_producto` int NOT NULL,
  `cantidad` int NOT NULL,
  `monto_linea` decimal(10,2) NOT NULL DEFAULT '0.00',
  `impuesto_linea` decimal(10,2) NOT NULL DEFAULT '0.00',
  `monto_neto_linea` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`cons_venta_det`),
  KEY `FK_venta_det_enc` (`cons_venta`),
  KEY `FK_venta_det_producto` (`cons_producto`),
  CONSTRAINT `FK_venta_det_enc` FOREIGN KEY (`cons_venta`) REFERENCES `venta_enc` (`cons_venta`),
  CONSTRAINT `FK_venta_det_producto` FOREIGN KEY (`cons_producto`) REFERENCES `producto` (`cons_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta_det`
--

LOCK TABLES `venta_det` WRITE;
/*!40000 ALTER TABLE `venta_det` DISABLE KEYS */;
INSERT INTO `venta_det` VALUES (5,5,1,1,1000.00,130.00,1130.00),(6,6,12,1,149999.99,19500.00,169499.99),(7,7,14,1,7999.99,1040.00,9039.99),(8,8,14,1,7999.99,1040.00,9039.99),(9,9,10,1,219999.99,28600.00,248599.99),(10,10,11,1,189999.99,24700.00,214699.99),(11,11,9,1,16999.99,2210.00,19209.99),(12,12,14,1,7999.99,1040.00,9039.99),(13,13,9,1,16999.99,2210.00,19209.99),(14,14,14,1,7999.99,1040.00,9039.99),(15,15,14,1,7999.99,1040.00,9039.99),(16,15,12,2,299999.98,39000.00,338999.98),(17,15,10,2,430000.00,55900.00,485900.00),(18,16,12,1,149999.99,19500.00,169499.99),(19,17,15,1,30000.00,3900.00,33900.00),(20,18,14,1,7999.99,1040.00,9039.99),(21,19,5,2,35999.98,4680.00,40679.98),(22,20,14,1,7999.99,1040.00,9039.99),(23,21,3,1,19999.99,2600.00,22599.99);
/*!40000 ALTER TABLE `venta_det` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `venta_enc`
--

DROP TABLE IF EXISTS `venta_enc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `venta_enc` (
  `cons_venta` int NOT NULL AUTO_INCREMENT,
  `consecutivo` int NOT NULL,
  `fec_venta` date NOT NULL DEFAULT (curdate()),
  `monto_venta_brut` decimal(10,2) NOT NULL DEFAULT '0.00',
  `impuesto_venta_tot` decimal(10,2) NOT NULL DEFAULT '0.00',
  `monto_venta_net` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`cons_venta`),
  KEY `FK_venta_enc_usuario` (`consecutivo`),
  CONSTRAINT `FK_venta_enc_usuario` FOREIGN KEY (`consecutivo`) REFERENCES `usuario` (`consecutivo`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta_enc`
--

LOCK TABLES `venta_enc` WRITE;
/*!40000 ALTER TABLE `venta_enc` DISABLE KEYS */;
INSERT INTO `venta_enc` VALUES (5,2,'2026-07-17',1000.00,130.00,1130.00),(6,1,'2026-07-18',149999.99,19500.00,169499.99),(7,1,'2026-07-18',7999.99,1040.00,9039.99),(8,1,'2026-07-20',7999.99,1040.00,9039.99),(9,1,'2026-07-20',219999.99,28600.00,248599.99),(10,2,'2026-07-20',189999.99,24700.00,214699.99),(11,1,'2026-07-20',16999.99,2210.00,19209.99),(12,2,'2026-07-20',7999.99,1040.00,9039.99),(13,1,'2026-07-22',16999.99,2210.00,19209.99),(14,6,'2026-07-28',7999.99,1040.00,9039.99),(15,3,'2026-07-29',737999.97,95940.00,833939.97),(16,3,'2026-07-29',149999.99,19500.00,169499.99),(17,9,'2026-08-11',30000.00,3900.00,33900.00),(18,6,'2026-08-11',7999.99,1040.00,9039.99),(19,6,'2026-08-17',35999.98,4680.00,40679.98),(20,10,'2026-08-17',7999.99,1040.00,9039.99),(21,6,'2026-08-17',19999.99,2600.00,22599.99);
/*!40000 ALTER TABLE `venta_enc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'gamezonedb'
--
/*!50003 DROP PROCEDURE IF EXISTS `spActualizarContrasennaUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spActualizarContrasennaUsuario`(
    IN pConsecutivo INT,
    IN pContrasennaNueva VARCHAR(255)
)
BEGIN

    UPDATE usuario
    SET contrasenna = pContrasennaNueva,
        requiereCambioContrasenna = 0
    WHERE consecutivo = pConsecutivo;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spActualizarProducto` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spActualizarProducto`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spActualizarUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spActualizarUsuario`(
    IN pConsecutivo INT,
    IN pNombre VARCHAR(100),
    IN pConsecutivoRol INT
)
BEGIN

    UPDATE usuario
    SET nombre = pNombre,
        consecutivoRol = pConsecutivoRol
    WHERE consecutivo = pConsecutivo;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spCambiarEstadoProducto` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spCambiarEstadoProducto`(
    IN pConsProducto INT,
    IN pEstado VARCHAR(20)
)
BEGIN

    UPDATE producto
    SET estado = pEstado
    WHERE cons_producto = pConsProducto;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spCambiarEstadoUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spCambiarEstadoUsuario`(
    IN pConsecutivo INT,
    IN pEstado VARCHAR(20)
)
BEGIN

    UPDATE usuario
    SET estado = pEstado
    WHERE consecutivo = pConsecutivo;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarCategorias` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarCategorias`()
BEGIN

    SELECT  cons_categoria,
            nombre_categoria
    FROM categoria
    WHERE estado = 'Activo'
    ORDER BY nombre_categoria ASC;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarClientesConVentas` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarClientesConVentas`()
BEGIN

    SELECT DISTINCT
        U.consecutivo,
        U.nombre,
        U.correoElectronico
    FROM usuario U
    INNER JOIN venta_enc VE
        ON VE.consecutivo = U.consecutivo
    ORDER BY U.nombre ASC;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarProducto` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarProducto`(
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
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarProductos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarProductos`()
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarProductosActivos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarProductosActivos`()
BEGIN
    SELECT  p.cons_producto,
            p.nombre_producto,
            p.descripcion_producto,
            p.imagen,
            p.precio,
            p.existencia,
            p.existenciaMin,
            p.existenciaMax,
            p.tipo_producto,
            p.cons_categoria,
            c.nombre_categoria
    FROM producto p
    INNER JOIN categoria c
        ON p.cons_categoria = c.cons_categoria
    WHERE p.estado = 'Activo'
    ORDER BY p.cons_producto DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarProductosVendidos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarProductosVendidos`()
BEGIN

    SELECT DISTINCT
        P.cons_producto,
        P.nombre_producto
    FROM producto P
    INNER JOIN venta_det VD
        ON VD.cons_producto = P.cons_producto
    ORDER BY P.nombre_producto ASC;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarRoles` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarRoles`()
BEGIN

    SELECT  consecutivo,
            descripcion
    FROM rol
    ORDER BY descripcion;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarUsuario`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarUsuarios` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarUsuarios`()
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spConsultarVentasDetalladas` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spConsultarVentasDetalladas`(
    pFechaInicio DATE,
    pFechaFin DATE,
    pConsecutivoCliente INT,
    pConsProducto INT
)
BEGIN

    SELECT
        VE.cons_venta,
        VE.fec_venta,
        U.consecutivo AS consecutivo_cliente,
        U.nombre AS nombre_cliente,
        U.correoElectronico AS correo_cliente,
        P.cons_producto,
        P.nombre_producto,
        VD.cantidad,
        VD.monto_linea,
        VD.impuesto_linea,
        VD.monto_neto_linea,
        VE.monto_venta_brut,
        VE.impuesto_venta_tot,
        VE.monto_venta_net
    FROM venta_enc VE
    INNER JOIN usuario U
        ON U.consecutivo = VE.consecutivo
    INNER JOIN venta_det VD
        ON VD.cons_venta = VE.cons_venta
    INNER JOIN producto P
        ON P.cons_producto = VD.cons_producto
    WHERE
        (pFechaInicio IS NULL OR VE.fec_venta >= pFechaInicio)
        AND (pFechaFin IS NULL OR VE.fec_venta <= pFechaFin)
        AND (
            pConsecutivoCliente = 0
            OR U.consecutivo = pConsecutivoCliente
        )
        AND (
            pConsProducto = 0
            OR P.cons_producto = pConsProducto
        )
    ORDER BY
        VE.fec_venta DESC,
        VE.cons_venta DESC,
        P.nombre_producto ASC;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spCrearEncabezadoVenta` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spCrearEncabezadoVenta`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spGuardarContrasennaTemporal` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spGuardarContrasennaTemporal`(
    IN pCorreoElectronico VARCHAR(100),
    IN pContrasennaTemporal VARCHAR(255)
)
BEGIN

    UPDATE usuario
    SET contrasenna = pContrasennaTemporal,
        requiereCambioContrasenna = 1
    WHERE correoElectronico = pCorreoElectronico
      AND estado = 'Activo';

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spObtenerExistenciaProducto` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spObtenerExistenciaProducto`(
    IN pConsProducto INT
)
BEGIN

    SELECT existencia
    FROM producto
    WHERE cons_producto = pConsProducto;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spObtenerTodosLosProductos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spObtenerTodosLosProductos`()
BEGIN

    SELECT  p.cons_producto,
            p.nombre_producto,
            p.descripcion_producto,
            p.existencia,
            p.existenciaMin,
            p.existenciaMax,
            p.estado,
            p.tipo_producto,
            p.plataforma,
            p.genero,
            p.clasificacion_edad,
            c.nombre_categoria
    FROM producto p
    INNER JOIN categoria c
        ON p.cons_categoria = c.cons_categoria
    ORDER BY p.nombre_producto ASC;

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
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spProcesarLineaVentaInventario`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spRegistrarError` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spRegistrarError`(
    IN pMensaje             VARCHAR(8000),
    IN pAccion              VARCHAR(100),
    IN pConsecutivoUsuario  INT
)
BEGIN

    INSERT INTO tb_error (Mensaje, FechaHora, Accion, ConsecutivoUsuario)
    VALUES (pMensaje, NOW(), pAccion, pConsecutivoUsuario);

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
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spRegistrarMovimientoInventario`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spRegistrarProducto` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spRegistrarProducto`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spRegistrarUsuarioAdmin` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spRegistrarUsuarioAdmin`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spValidarCorreoRecuperacion` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spValidarCorreoRecuperacion`(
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

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spValidarCorreoUsuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spValidarCorreoUsuario`(
    IN pCorreoElectronico VARCHAR(100)
)
BEGIN

    SELECT  consecutivo,
            correoElectronico
    FROM usuario
    WHERE correoElectronico = pCorreoElectronico;

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `spValidarNombreProducto` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `spValidarNombreProducto`(
    IN pNombreProducto VARCHAR(150),
    IN pConsProducto INT
)
BEGIN

    SELECT  cons_producto,
            nombre_producto
    FROM producto
    WHERE LOWER(TRIM(nombre_producto)) = LOWER(TRIM(pNombreProducto))
      AND (pConsProducto = 0 OR cons_producto <> pConsProducto);

END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_validar_login` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`gamezone123`@`%` PROCEDURE `sp_validar_login`(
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

-- Dump completed on 2026-08-18 16:49:53
