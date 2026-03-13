-- MySQL dump 10.13  Distrib 8.0.28, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sistema_hoteles
-- ------------------------------------------------------
-- Server version	8.0.28

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `comentarios`
--

DROP TABLE IF EXISTS `comentarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comentarios` (
  `id_comentario` int NOT NULL AUTO_INCREMENT,
  `activo` tinyint(1) DEFAULT '1',
  `id_usuario` int DEFAULT NULL,
  `calificacion` int DEFAULT NULL,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `comentario` text,
  PRIMARY KEY (`id_comentario`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comentarios`
--

LOCK TABLES `comentarios` WRITE;
/*!40000 ALTER TABLE `comentarios` DISABLE KEYS */;
INSERT INTO `comentarios` VALUES (1,1,7,4,'2025-06-20 03:41:43','Mejor la atención todo muy bonito'),(2,1,7,5,'2025-06-20 03:44:01','El hotel es muy bueno, la habitacion que me toco es muy comodo con una vista espectacular, volvere luego para quedarme mas tiempo'),(3,1,9,2,'2025-06-20 05:55:09','No me gusto la habitacion, estaba sin mantenimiento, no entraba el wifi y su baño no tenia agua caliente'),(4,1,3,2,'2025-06-20 06:24:53','No cuenta con habitaciones disponibles'),(6,1,3,4,'2025-06-23 01:06:30','Muy agradable el ambiente del hostal'),(7,1,16,5,'2025-06-24 02:05:59','Me gusta este hotel siempre me hospedo en este hotel, 100% la atención que dan'),(8,1,9,1,'2025-06-25 08:25:09','No me agrada este hotel, su ubicacion es muy lejos'),(9,1,9,3,'2025-06-25 08:25:45','Fui una vez, el hotel es bonito y limpio solo que es muy lejos ese punto negativo'),(10,1,9,4,'2025-06-25 08:26:17','Me gusta su jardin es muy limpio y bonito y ni que decir de la vista'),(11,1,9,1,'2025-06-25 08:26:42','Fatal atencion no me gusto 😤😤😤'),(12,1,24,5,'2025-06-25 10:52:07','Excelente servicio, muy buena atención y habitaciones cómodas.'),(13,1,7,4,'2025-11-13 06:08:45','Me gusto este hotel, buen servicio 10/10'),(14,1,7,1,'2025-11-13 06:11:23','Me hospede ayer y no me gusto'),(15,1,7,5,'2025-11-13 06:20:08','Me encanta este hotel le doy 1000 estrellas');
/*!40000 ALTER TABLE `comentarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturas`
--

DROP TABLE IF EXISTS `facturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturas` (
  `id_factura` int NOT NULL AUTO_INCREMENT,
  `id_pago` int DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_factura`),
  KEY `id_pago` (`id_pago`),
  CONSTRAINT `facturas_ibfk_1` FOREIGN KEY (`id_pago`) REFERENCES `pagos` (`id_pago`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturas`
--

LOCK TABLES `facturas` WRITE;
/*!40000 ALTER TABLE `facturas` DISABLE KEYS */;
INSERT INTO `facturas` VALUES (1,9,1,'2025-06-19 23:16:58'),(2,10,1,'2025-06-19 23:17:20'),(3,11,1,'2025-06-20 06:26:07'),(4,12,1,'2025-06-22 05:07:16'),(5,19,1,'2025-06-24 00:23:32'),(6,35,1,'2025-06-25 09:22:55'),(7,36,1,'2025-06-25 10:21:08'),(8,37,1,'2025-06-25 10:25:41'),(9,38,1,'2025-06-25 10:29:57'),(10,39,1,'2025-06-25 10:34:28'),(11,40,1,'2025-06-25 10:35:38'),(12,41,1,'2025-06-25 10:37:09'),(13,42,1,'2025-06-25 10:38:00'),(14,43,1,'2025-06-25 10:41:10'),(15,44,1,'2025-06-25 10:43:23'),(16,45,1,'2025-06-25 10:44:22'),(17,46,1,'2025-06-25 10:51:53'),(18,47,1,'2025-06-25 17:57:51'),(19,49,1,'2025-06-25 21:00:32');
/*!40000 ALTER TABLE `facturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galeria`
--

DROP TABLE IF EXISTS `galeria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeria` (
  `id_galeria` int NOT NULL AUTO_INCREMENT,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text,
  `fecha_subido` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_galeria`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galeria`
--

LOCK TABLES `galeria` WRITE;
/*!40000 ALTER TABLE `galeria` DISABLE KEYS */;
INSERT INTO `galeria` VALUES (1,'gal_6858e62f9f030.jpg','El atardecer en la isla del sol es maravilloso, con una vista espectacular','2025-06-23 11:29:19',1),(2,'gal_6858e69769415.jpg','Una de las zonas turisticas de nuestra isla del sol la entrada del sol','2025-06-23 11:31:03',1),(3,'gal_6858ea65a5364.jpeg','','2025-06-23 11:47:17',1),(5,'gal_6858eaae878ea.jpeg','Las mil gradas del inca la atracción que te recibe cuando vienes por primera vez a la isla del sol Comunidad Yumani','2025-06-23 11:48:30',1),(6,'gal_6858f282dbf43.jpg','Hermosa vista ❤️','2025-06-23 12:21:54',1);
/*!40000 ALTER TABLE `galeria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `habitaciones`
--

DROP TABLE IF EXISTS `habitaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `habitaciones` (
  `id_habitacion` int NOT NULL AUTO_INCREMENT,
  `precio_noche` decimal(10,2) DEFAULT NULL,
  `piso` varchar(30) DEFAULT NULL,
  `id_tipo_habitacion` int DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `id_hotel` int DEFAULT NULL,
  `numero_habitacion` varchar(10) DEFAULT NULL,
  `estado` enum('ocupada','libre') DEFAULT 'libre',
  `imagenes` varchar(255) DEFAULT NULL,
  `capacidad_personas` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_habitacion`),
  KEY `id_tipo_habitacion` (`id_tipo_habitacion`),
  KEY `id_hotel` (`id_hotel`),
  CONSTRAINT `habitaciones_ibfk_1` FOREIGN KEY (`id_tipo_habitacion`) REFERENCES `tipos_habitaciones` (`id_tipo_habitacion`),
  CONSTRAINT `habitaciones_ibfk_2` FOREIGN KEY (`id_hotel`) REFERENCES `hoteles` (`id_hotel`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `habitaciones`
--

LOCK TABLES `habitaciones` WRITE;
/*!40000 ALTER TABLE `habitaciones` DISABLE KEYS */;
INSERT INTO `habitaciones` VALUES (1,50.00,'planta baja',1,1,4,'1','libre','hab_68429ceb64e3f.jpg','1 persona'),(2,90.00,'planta baja',1,1,1,'1','ocupada','hab_6842a165af5ee.jpg','1 persona'),(3,25.00,'planta baja',3,1,4,'2','libre','hab_6846752f81a5e.jpg','2 personas'),(4,30.00,'planta baja',2,1,4,'3','libre','hab_68578b008a4c0.jpg','2 personas'),(5,25.00,'primer piso',2,1,1,'2','libre','hab_6858989bd04f8.jpg','2 personas'),(6,35.00,'planta baja',3,1,1,'3','ocupada','hab_6858a0ddb3db3.jpg','2 personas'),(7,80.00,'primer piso',5,1,4,'4','libre','hab_6858a6cd79e8d.jpg','4 personas'),(8,15.00,'primer piso',1,1,3,'1','libre','hab_6858f22d8aed6.jpg','1 persona'),(9,45.00,'primer piso',4,1,1,'4','libre','hab_6858f2ec32847.jpg','3 personas'),(10,50.00,'segundo piso',3,1,1,'5','libre','hab_6858f312744d6.jpg','2 personas'),(11,20.00,'primer piso',3,1,11,'1','libre','hab_685a0c786d34a.jpg','2 personas'),(12,25.00,'planta baja',2,1,11,'2','libre','hab_685ba9fc0b8f4.jpg','2 personas'),(13,80.00,'primer piso',5,0,1,'12','libre','hab_69157aa1df524.jpg,','4 personas'),(14,60.00,'segundo piso',5,1,1,'10','libre','hab_691f27d012295.jpg','4 personas');
/*!40000 ALTER TABLE `habitaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hoteles`
--

DROP TABLE IF EXISTS `hoteles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hoteles` (
  `id_hotel` int NOT NULL AUTO_INCREMENT,
  `imagen` text,
  `id_tipo_hotel` int DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `id_usuario` int DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `comunidad` varchar(100) DEFAULT NULL,
  `informacion` text,
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_hotel`),
  KEY `id_tipo_hotel` (`id_tipo_hotel`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `hoteles_ibfk_1` FOREIGN KEY (`id_tipo_hotel`) REFERENCES `tipos_hoteles` (`id_tipo_hotel`),
  CONSTRAINT `hoteles_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hoteles`
--

LOCK TABLES `hoteles` WRITE;
/*!40000 ALTER TABLE `hoteles` DISABLE KEYS */;
INSERT INTO `hoteles` VALUES (1,'691a515a0b75a_intiwayra.jpg',1,1,1,'Hostal Inti Wayra','Comunidad Yumani / Isla del sol ','El Hostal Inti Wayra es un alojamiento familiar ubicado en la Comunidad Yumani, en la hermosa Isla del Sol en Bolivia. Es conocido por ser una de las primeras opciones de hospedaje en la isla y ofrece una atmósfera tranquila y una atención acogedora.','2025-06-05 06:00:15'),(2,'68413e2339d6e.jpg',2,1,4,'Hotel Las Montañas','Comunidad Yumani / Isla del sol ','El Hotel Las Montañas es un hotel familiar ubicado en la Comunidad Yumani, en la hermosa Isla del Sol en Bolivia. Es conocido por ser una de las primeras opciones de hospedaje en la isla y ofrece una atmósfera tranquila y una atención acogedora.','2025-06-05 06:50:11'),(3,'68413fec42a10.jpg',1,1,2,'Hostal Inti Kachy','Comunidad Yumani / Isla del sol ','El Hostal Inti Kachy es un hostal comodo y caluroso con unas vistas impresionastes de la isla del sol.','2025-06-05 06:57:48'),(4,'6841409b41d65.jpg',2,1,5,'Hotel Kantuta','Comunidad Challa/ Isla del sol ','El Hotel Kantuta es un lugar comodo y centrico, ubicado en un lugar estrategico hacia los lugares turisticos','2025-06-05 07:00:43'),(5,'6841464fd601e.jpg',1,1,6,'Hostal Las Loma','Comunidad Challapampa/ Isla del sol ','El Hostal Las Loma es un hermoso hostal en donde se puede compartir entre amigo y la naturaleza.','2025-06-05 07:25:03'),(7,'6855054a84b1a.jpg',2,1,11,'Hotel Illimani ','Comunidad Challapampa/ Isla del sol ','El Hotel Illimani se encuntra ubicado en la colina de la comunidad, en donde se puede apreciar una vista espectacular a la orilla del mar.','2025-06-20 06:52:58'),(9,'68550739e9467.jpg',1,1,NULL,'Hostal Montaña del sol','Comunidad Yumani / Isla del sol','Hostal Montaña del sol el mejor hostal con promociones de locura','2025-06-20 07:01:13'),(10,'685508b9531ad.jpg',2,1,13,'Hotel Copitos','Comunidad Challa/ Isla del sol','Hotel copos el mejor hotel del mundo','2025-06-20 07:07:37'),(11,'685a0a10171a2.png',1,1,15,'Hostal Puerta del Sol','Comunidad Yumani/Isla del sol','Sean Bienvenidos al Hostal Puerta del Sol, donde brindamos la mejor atención y habitaciones calidas en la comunidad yumani, ven y se parte de nuestro hostal.\r\nTE ESPERAMOS!!','2025-06-24 02:14:40'),(12,'685a0d90080c6.jpg',2,1,17,'Hotel La Posada','Comunidad Yumani/Isla del sol','Hotel La Posada, con las mejores vistas de la isla del sol, sean bienvenidos y siéntanse como en casa','2025-06-24 02:29:36'),(14,'685a125eee943.jpeg',1,1,18,'Hostal kantuta','Comunidad Yumani/Isla del sol','Hostal cantuta siempre estará allí para ti y para tu familia','2025-06-24 02:50:06'),(15,'685a13e420fcd.jpeg',1,1,NULL,'Hostal Sol y Luna','Comunidad Yumani/Isla del sol','Sol y Luna - ISLA DEL SOL se encuentra en Comunidad Yumani y ofrece alojamiento con wifi gratis, jardín con terraza y vistas a la montaña.','2025-06-24 02:56:36'),(16,'685a165919b07.jpeg',1,1,19,'Hostal Sol y Luna','Comunidad Yumani/Isla del sol','Sol y Luna - ISLA DEL SOL se encuentra en Comunidad Yumani y ofrece alojamiento con wifi gratis, jardín con terraza y vistas a la montaña.','2025-06-24 03:07:05'),(17,'691a51d4a6a35_utawasa.jpg',1,1,20,'Hostal Utasawa','Comunidad Yumani/Isla del sol','Utasawa está en Comunidad Yumani y dispone de vistas a la montaña, jardín, zona de playa privada, salón de uso común, terraza y restaurante. Hay wifi gratis en todo el alojamiento.','2025-06-24 03:10:34'),(18,'691a517f67b1c_Ecolodge K\'arasirca.jpg',1,1,38,'Ecolodge K\'arasirca','Comunidad Yumani/Isla del sol','Ecolodge K\'arasirca está en Comunidad Yumani y cuenta con vistas a la montaña, jardín, zona de playa privada, terraza, restaurante y bar. Se ofrece wifi gratis en todo el alojamiento.','2025-11-16 22:13:14'),(19,'691a5195059c8_Casa de la Luna - ISLA DEL SOL.jpg',1,1,39,'Casa de la Luna - ISLA DEL SOL','Comunidad Yumani/Isla del sol','La Casa de la Luna - ISLA DEL SOL se encuentra en la mágica y misteriosa isla del Sol, frente a la costa de Copacabana, y ofrece alojamiento con vistas impresionantes al lago Titicaca','2025-11-16 22:19:34'),(20,'691a51ec50b10_Inti Illimani Lodge.jpg',1,1,40,'Inti Illimani Lodge','Comunidad Yumani/Isla del sol','El Inti Illimani Lodge tiene jardín y está en Comunidad Yumani, en la Isla del Sol. Ofrece vistas al lago y al jardín. El lodge sirve un desayuno a la carta todos los días.','2025-11-16 22:30:40'),(21,'691a52d210fe7.jpg',1,1,41,'Wiñay Inti Lodge','Comunidad Yumani / Isla del sol','Wiñay Inti Lodge está en Comunidad Yumani y dispone de wifi gratis, jardín, terraza y restaurante. Algunas unidades tienen balcón y/o patio con vistas a la montaña o al lago.','2025-11-16 22:40:18'),(22,'691a54c397941.jpg',1,1,42,'Ecolodge La Estancia','Comunidad Yumani/Isla del sol','El Ecolodge La Estancia ofrece 15 cabañas ecológicas construidas en terrazas agrícolas precolombinas con materiales de la zona. Todas gozan de vistas al lago Titicaca.','2025-11-16 22:48:35'),(23,'691a58409813e.jpg',1,1,43,'INTI WASI LODGE','Comunidad Yumani/Isla del sol','INTI WASI LODGE tiene jardín, zona de playa privada, terraza y restaurante en Comunidad Yumani. Hostal o pensión dispone de parking privado gratis y wifi gratis.','2025-11-16 23:03:28'),(24,'691a597f5c5f9.jpg',1,1,44,'Arco Iris','Comunidad Yumani/Isla del sol','Arco Iris ofrece alojamiento con terraza y wifi gratis, y está en Comunidad Yumani. Todas las unidades cuentan con un balcón con vistas al lago.','2025-11-16 23:08:47');
/*!40000 ALTER TABLE `hoteles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hoteles_comentario`
--

DROP TABLE IF EXISTS `hoteles_comentario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hoteles_comentario` (
  `id_hotelescomentario` int NOT NULL AUTO_INCREMENT,
  `id_hotel` int DEFAULT NULL,
  `id_comentario` int DEFAULT NULL,
  PRIMARY KEY (`id_hotelescomentario`),
  KEY `id_hotel` (`id_hotel`),
  KEY `id_comentario` (`id_comentario`),
  CONSTRAINT `hoteles_comentario_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hoteles` (`id_hotel`),
  CONSTRAINT `hoteles_comentario_ibfk_2` FOREIGN KEY (`id_comentario`) REFERENCES `comentarios` (`id_comentario`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hoteles_comentario`
--

LOCK TABLES `hoteles_comentario` WRITE;
/*!40000 ALTER TABLE `hoteles_comentario` DISABLE KEYS */;
INSERT INTO `hoteles_comentario` VALUES (1,1,1),(2,1,2),(3,4,3),(4,5,4),(5,1,6),(6,1,7),(7,2,8),(8,3,9),(9,7,10),(10,9,11),(11,1,12),(12,4,13),(13,4,14),(14,1,15);
/*!40000 ALTER TABLE `hoteles_comentario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hoteles_galeria`
--

DROP TABLE IF EXISTS `hoteles_galeria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hoteles_galeria` (
  `id_hoteles_galeria` int NOT NULL AUTO_INCREMENT,
  `id_hotel` int DEFAULT NULL,
  `id_galeria` int DEFAULT NULL,
  PRIMARY KEY (`id_hoteles_galeria`),
  KEY `id_hotel` (`id_hotel`),
  KEY `id_galeria` (`id_galeria`),
  CONSTRAINT `hoteles_galeria_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hoteles` (`id_hotel`) ON DELETE CASCADE,
  CONSTRAINT `hoteles_galeria_ibfk_2` FOREIGN KEY (`id_galeria`) REFERENCES `galeria` (`id_galeria`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hoteles_galeria`
--

LOCK TABLES `hoteles_galeria` WRITE;
/*!40000 ALTER TABLE `hoteles_galeria` DISABLE KEYS */;
INSERT INTO `hoteles_galeria` VALUES (1,4,1),(2,1,2),(3,1,3),(5,1,5),(6,3,6);
/*!40000 ALTER TABLE `hoteles_galeria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hoteles_normashoteles`
--

DROP TABLE IF EXISTS `hoteles_normashoteles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hoteles_normashoteles` (
  `id_hoteles_normashoteles` int NOT NULL AUTO_INCREMENT,
  `id_hotel` int NOT NULL,
  `id_normas_hoteles` int NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_hoteles_normashoteles`),
  KEY `id_hotel` (`id_hotel`),
  KEY `id_normas_hoteles` (`id_normas_hoteles`),
  CONSTRAINT `hoteles_normashoteles_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hoteles` (`id_hotel`) ON DELETE CASCADE,
  CONSTRAINT `hoteles_normashoteles_ibfk_2` FOREIGN KEY (`id_normas_hoteles`) REFERENCES `normas_hoteles` (`id_normas_hoteles`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hoteles_normashoteles`
--

LOCK TABLES `hoteles_normashoteles` WRITE;
/*!40000 ALTER TABLE `hoteles_normashoteles` DISABLE KEYS */;
INSERT INTO `hoteles_normashoteles` VALUES (1,4,1,1),(2,1,2,1),(3,3,3,1);
/*!40000 ALTER TABLE `hoteles_normashoteles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hoteles_servicios`
--

DROP TABLE IF EXISTS `hoteles_servicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hoteles_servicios` (
  `id_hotelservicio` int NOT NULL AUTO_INCREMENT,
  `id_hotel` int DEFAULT NULL,
  `id_servicio` int DEFAULT NULL,
  PRIMARY KEY (`id_hotelservicio`),
  KEY `id_hotel` (`id_hotel`),
  KEY `id_servicio` (`id_servicio`),
  CONSTRAINT `hoteles_servicios_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hoteles` (`id_hotel`),
  CONSTRAINT `hoteles_servicios_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`)
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hoteles_servicios`
--

LOCK TABLES `hoteles_servicios` WRITE;
/*!40000 ALTER TABLE `hoteles_servicios` DISABLE KEYS */;
INSERT INTO `hoteles_servicios` VALUES (1,2,1),(2,2,2),(3,2,4),(4,3,1),(5,3,4),(6,3,5),(7,4,1),(8,4,2),(9,4,3),(10,5,2),(11,5,3),(12,7,1),(13,7,2),(14,7,4),(15,7,5),(16,7,6),(17,9,1),(18,9,2),(19,9,5),(20,10,1),(21,10,5),(22,10,6),(30,12,2),(31,12,4),(35,14,2),(36,14,4),(37,15,1),(38,15,5),(39,16,1),(40,16,5),(44,11,1),(45,11,4),(76,1,1),(77,1,2),(78,1,3),(79,1,4),(80,1,5),(81,18,1),(82,18,2),(83,18,4),(84,19,1),(85,19,2),(86,19,4),(87,19,5),(88,19,7),(89,17,2),(90,17,4),(91,17,5),(92,20,1),(93,20,4),(94,20,7),(95,21,1),(96,21,2),(97,21,4),(98,21,8),(99,22,4),(100,23,1),(101,23,2),(102,23,4),(103,23,8),(104,24,2),(105,24,8);
/*!40000 ALTER TABLE `hoteles_servicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int DEFAULT NULL,
  `tabla_afectada` varchar(50) NOT NULL,
  `id_registro_afectado` int DEFAULT NULL,
  `accion` varchar(50) NOT NULL,
  `detalle` text,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_usuario` varchar(50) DEFAULT NULL,
  `navegador_usuario` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (1,NULL,'usuarios',NULL,'Login fallido','Intento con correo: gladys@gmial.com (usuario no encontrado)','2025-11-13 05:57:34','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(2,NULL,'usuarios',NULL,'Login fallido','Intento con correo: gladys@gmial.com (usuario no encontrado)','2025-11-13 05:57:54','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(3,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-13 05:58:07','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(4,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-13 05:58:48','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(5,36,'usuarios',36,'Logout','El usuario Manu cerró sesión','2025-11-13 06:00:26','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(6,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-13 06:08:09','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(7,7,'reservas',73,'Inserción','Reserva normal creada para habitación #5 del 2025-11-13 al 2025-11-16. Total: 75','2025-11-13 06:17:58','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(8,7,'habitaciones',5,'Actualización','Habitación ocupada por reserva #73','2025-11-13 06:17:58','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(9,7,'pagos',NULL,'Inicio pago','El usuario inició pago online para la reserva #73','2025-11-13 06:17:58','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(10,7,'usuarios',7,'Logout','El usuario Gladys Lucia  cerró sesión','2025-11-13 06:21:59','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(11,37,'usuarios',37,'Registro','Nuevo usuario registrado: Jasmin Nina (jasmin@gmail.com)','2025-11-13 06:22:59','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(12,37,'usuarios',37,'Login','Inicio de sesión automático después del registro','2025-11-13 06:22:59','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(13,37,'usuarios',37,'Logout','El usuario Jasmin cerró sesión','2025-11-13 06:26:15','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(14,NULL,'usuarios',NULL,'Login fallido','Intento con correo: manuelpaye.13@gmail.com (contraseña incorrecta)','2025-11-13 06:26:23','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(15,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-11-13 06:26:28','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(16,1,'habitaciones',13,'Crear','Habitación 12 creada en hotel ID 1','2025-11-13 06:28:49','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(17,1,'habitaciones',13,'Desactivar','Habitación 12 estado cambiado a 0','2025-11-13 06:29:14','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(18,1,'habitaciones',13,'Activar','Habitación 12 estado cambiado a 1','2025-11-13 06:29:22','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(19,1,'comentarios',NULL,'Consulta','El usuario visualizó los comentarios de sus hoteles.','2025-11-13 06:29:47','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(20,1,'comentarios',NULL,'Consulta','El usuario visualizó los comentarios de sus hoteles.','2025-11-13 06:30:12','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(21,1,'usuarios',1,'Logout','El usuario Manuel cerró sesión','2025-11-13 06:32:32','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(22,37,'usuarios',37,'Login','Inicio de sesión exitoso','2025-11-13 06:32:49','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(23,37,'usuarios',37,'Logout','El usuario Jasmin cerró sesión','2025-11-13 06:35:40','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(24,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-11-13 06:35:47','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(25,1,'usuarios',1,'Logout','El usuario Manuel cerró sesión','2025-11-13 06:35:50','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(26,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-13 06:35:57','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(27,36,'usuarios',36,'Logout','El usuario Manu cerró sesión','2025-11-13 06:40:23','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(28,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-13 14:19:25','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(29,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-13 14:22:21','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(30,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-13 14:52:51','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(31,36,'usuarios',36,'Logout','El usuario Manu cerró sesión','2025-11-13 15:35:20','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(32,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-13 20:47:46','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(33,20,'usuarios',20,'Login','Inicio de sesión exitoso','2025-11-16 21:14:32','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(34,20,'usuarios',20,'Logout','El usuario Rafael cerró sesión','2025-11-16 21:15:18','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(35,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-11-16 21:35:52','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(36,1,'usuarios',1,'Logout','El usuario Manuel cerró sesión','2025-11-16 21:36:30','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(37,38,'usuarios',38,'Registro','Nuevo usuario registrado: Ramiro Vaca (ramiro@gmail.com)','2025-11-16 22:11:55','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(38,38,'usuarios',38,'Login','Inicio de sesión automático después del registro','2025-11-16 22:11:55','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(39,38,'usuarios',38,'Logout','El usuario Ramiro cerró sesión','2025-11-16 22:13:17','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(40,38,'usuarios',38,'Login','Inicio de sesión exitoso','2025-11-16 22:14:16','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(41,38,'usuarios',38,'Logout','El usuario Ramiro cerró sesión','2025-11-16 22:14:32','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(42,39,'usuarios',39,'Registro','Nuevo usuario registrado: Fernando Mamani (fernando@gmail.com)','2025-11-16 22:17:14','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(43,39,'usuarios',39,'Login','Inicio de sesión automático después del registro','2025-11-16 22:17:14','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(44,39,'usuarios',39,'Logout','El usuario Fernando cerró sesión','2025-11-16 22:19:54','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(45,40,'usuarios',40,'Registro','Nuevo usuario registrado: Cesar  Maydana (cesar@gmail.com)','2025-11-16 22:21:17','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(46,40,'usuarios',40,'Login','Inicio de sesión automático después del registro','2025-11-16 22:21:17','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(47,40,'usuarios',40,'Logout','El usuario Cesar  cerró sesión','2025-11-16 22:31:01','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(48,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-16 22:57:54','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(49,43,'usuarios',43,'Registro','Nuevo usuario registrado: Julia Calle (julia@gmail.com)','2025-11-16 23:00:52','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(50,43,'usuarios',43,'Login','Inicio de sesión automático después del registro','2025-11-16 23:00:52','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(51,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-16 23:06:14','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(52,44,'usuarios',44,'Registro','Nuevo usuario registrado: Carlos Mamani (carlos@gmail.com)','2025-11-16 23:07:24','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(53,44,'usuarios',44,'Login','Inicio de sesión automático después del registro','2025-11-16 23:07:24','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(54,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-16 23:08:59','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(55,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-19 04:11:31','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(56,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-20 13:36:50','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(57,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-20 14:07:49','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(58,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-20 14:29:21','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(59,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-11-20 14:36:56','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(60,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-20 14:40:10','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(61,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-11-20 14:41:06','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(62,NULL,'usuarios',NULL,'Login fallido','Intento con correo: ale@gmail.com (contraseña incorrecta)','2025-11-20 15:09:43','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(63,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-11-20 15:11:10','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(64,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-11-20 16:38:45','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(65,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-11-20 17:46:25','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(66,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-11-20 20:05:09','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(67,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-11-20 20:07:24','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(68,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-11-20 20:15:31','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(69,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-11-20 20:30:04','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0'),(70,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-11 02:33:45','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(71,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-16 01:22:47','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(72,NULL,'usuarios',NULL,'Login fallido','Intento con correo: superadmin.manu1@gmail.com (contraseña incorrecta)','2025-12-16 01:37:14','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(73,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-12-16 01:37:19','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(74,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-16 01:38:30','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(75,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-16 04:17:03','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(76,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-17 01:59:57','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(77,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-17 03:22:11','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(78,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-17 04:36:28','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(79,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-12-17 04:44:50','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(80,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 04:36:47','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(81,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 05:44:05','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(82,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 05:44:10','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'),(83,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 05:45:34','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(84,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 05:49:27','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(85,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 05:51:08','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(86,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 05:53:56','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(87,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-12-18 05:56:47','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(88,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:02:13','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(89,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:07:50','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(90,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:08:06','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(91,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:08:28','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(92,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:08:55','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(93,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:14:37','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(94,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:15:31','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(95,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-12-18 06:23:16','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(96,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:25:08','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(97,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:25:42','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(98,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:41:54','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(99,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:43:03','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(100,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 06:57:58','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(101,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-12-18 06:59:03','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(102,40,'usuarios',40,'Login','Inicio de sesión exitoso','2025-12-18 07:34:55','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(103,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-12-18 07:35:19','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(104,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-12-18 08:17:27','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(105,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-12-18 08:23:32','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(106,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-12-18 08:37:50','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(107,NULL,'usuarios',NULL,'Login fallido','Intento con correo: miguel@gmail.com (contraseña incorrecta)','2025-12-18 08:47:24','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(108,16,'usuarios',16,'Login','Inicio de sesión exitoso','2025-12-18 08:47:45','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(109,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 12:05:21','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(110,7,'usuarios',7,'Login','Inicio de sesión exitoso','2025-12-18 13:13:29','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(111,1,'usuarios',1,'Login','Inicio de sesión exitoso','2025-12-18 13:15:41','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(112,NULL,'usuarios',NULL,'Login fallido','Intento con correo: superadmin.manu1@gmail.com (contraseña incorrecta)','2025-12-18 13:17:32','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(113,36,'usuarios',36,'Login','Inicio de sesión exitoso','2025-12-18 13:17:39','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0'),(114,NULL,'usuarios',NULL,'Login fallido','Intento con correo: superadmin.manu1@gmail.com (contraseña incorrecta)','2026-02-20 19:04:00','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(115,36,'usuarios',36,'Login','Inicio de sesión exitoso','2026-02-20 19:04:07','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(116,NULL,'usuarios',NULL,'Login fallido','Intento con correo: gladys@gmail.com (contraseña incorrecta)','2026-02-20 19:04:57','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(117,7,'usuarios',7,'Login','Inicio de sesión exitoso','2026-02-20 19:05:06','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(118,7,'usuarios',7,'Login','Inicio de sesión exitoso','2026-02-20 23:52:58','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(119,1,'usuarios',1,'Login','Inicio de sesión exitoso','2026-02-21 00:08:33','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(120,7,'usuarios',7,'Login','Inicio de sesión exitoso','2026-02-21 00:09:44','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(121,1,'usuarios',1,'Login','Inicio de sesión exitoso','2026-02-21 00:27:24','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(122,7,'usuarios',7,'Login','Inicio de sesión exitoso','2026-02-21 00:28:13','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(123,1,'usuarios',1,'Login','Inicio de sesión exitoso','2026-02-21 00:29:26','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(124,7,'usuarios',7,'Login','Inicio de sesión exitoso','2026-02-21 00:32:26','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(125,NULL,'usuarios',NULL,'Login fallido','Intento con correo: jose@gmail.com (contraseña incorrecta)','2026-02-21 00:32:55','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(126,44,'usuarios',44,'Login','Inicio de sesión exitoso','2026-02-21 00:33:52','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(127,37,'usuarios',37,'Login','Inicio de sesión exitoso','2026-02-21 00:34:32','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(128,1,'usuarios',1,'Login','Inicio de sesión exitoso','2026-02-21 00:35:39','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(129,7,'usuarios',7,'Login','Inicio de sesión exitoso','2026-02-21 01:19:42','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0'),(130,36,'usuarios',36,'Login','Inicio de sesión exitoso','2026-02-21 01:22:22','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `normas_hoteles`
--

DROP TABLE IF EXISTS `normas_hoteles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `normas_hoteles` (
  `id_normas_hoteles` int NOT NULL AUTO_INCREMENT,
  `descripcion` text NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_normas_hoteles`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `normas_hoteles`
--

LOCK TABLES `normas_hoteles` WRITE;
/*!40000 ALTER TABLE `normas_hoteles` DISABLE KEYS */;
INSERT INTO `normas_hoteles` VALUES (1,'El ingreso al hotel es de las 12:00 pm - 21:00 pm \r\ny la salida es de 07:30 am - 09:30 am',1),(2,'Esta permitido traer mascotas siendo caninos🐕 o felinos🐈 ',1),(3,'Ingreso al hotel de las 12:00 Pm - 22:00 Pm salida de 07:30 Am - 10:00 Am',1);
/*!40000 ALTER TABLE `normas_hoteles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagos`
--

DROP TABLE IF EXISTS `pagos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagos` (
  `id_pago` int NOT NULL AUTO_INCREMENT,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `id_reserva` int DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('pagado','pendiente') DEFAULT 'pendiente',
  `codigo_pago_fisico` int DEFAULT NULL,
  PRIMARY KEY (`id_pago`),
  UNIQUE KEY `codigo_pago_fisico` (`codigo_pago_fisico`),
  KEY `id_reserva` (`id_reserva`),
  CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`id_reserva`) REFERENCES `reservas` (`id_reservas`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagos`
--

LOCK TABLES `pagos` WRITE;
/*!40000 ALTER TABLE `pagos` DISABLE KEYS */;
INSERT INTO `pagos` VALUES (1,'Pago móvil',11,1,'2025-06-19 21:24:53','pagado',NULL),(2,'Efectivo',11,1,'2025-06-19 21:26:03','pagado',NULL),(3,'Efectivo',11,1,'2025-06-19 21:29:52','pagado',NULL),(4,'Efectivo',12,1,'2025-06-19 21:36:26','pagado',NULL),(5,'Transferencia bancaria',15,1,'2025-06-19 22:10:08','pagado',NULL),(6,'Transferencia bancaria',16,1,'2025-06-19 22:26:57','pagado',NULL),(7,'Tarjeta de crédito',16,1,'2025-06-19 22:50:34','pagado',NULL),(8,'Pago móvil',16,1,'2025-06-19 22:53:24','pagado',NULL),(9,'Transferencia bancaria',17,1,'2025-06-19 23:08:57','pagado',NULL),(10,'Pago móvil',18,1,'2025-06-19 23:17:18','pagado',NULL),(11,'Tarjeta de crédito',20,1,'2025-06-20 06:26:00','pagado',NULL),(12,'Tarjeta de débito',23,1,'2025-06-22 05:06:54','pagado',NULL),(13,'Pago móvil',26,1,'2025-06-23 01:34:26','pagado',NULL),(14,'Transferencia bancaria',28,1,'2025-06-23 23:45:19','pagado',NULL),(15,'Pago físico',29,1,'2025-06-24 00:00:18','pagado',447982),(16,'Pago físico',30,1,'2025-06-24 00:00:23','pagado',836225),(17,'Pago físico',31,1,'2025-06-24 00:00:54','pendiente',919337),(18,'Transferencia bancaria',32,1,'2025-06-24 00:01:47','pagado',NULL),(19,'Tarjeta de débito',41,1,'2025-06-24 00:23:29','pagado',NULL),(20,'Pago físico',42,1,'2025-06-24 01:17:28','pendiente',951063),(21,'Tarjeta de débito',43,1,'2025-06-24 02:05:06','pagado',NULL),(22,'Transferencia bancaria',44,1,'2025-06-24 03:28:11','pagado',NULL),(23,'pago físico',45,1,'2025-06-24 23:50:37','pendiente',713349),(24,'pago físico',46,1,'2025-06-24 23:57:57','pendiente',995765),(25,'pago físico',47,1,'2025-06-25 00:00:07','pendiente',337609),(26,'pago físico',48,1,'2025-06-25 00:41:07','pendiente',400175),(27,'pago físico',49,1,'2025-06-25 03:32:30','pendiente',667225),(28,'pago físico',50,1,'2025-06-25 03:33:15','pendiente',149309),(29,'pago físico',51,1,'2025-06-25 07:50:41','pendiente',485106),(30,'Pago físico',52,1,'2025-06-25 07:58:30','pendiente',636934),(31,'Pago físico',53,1,'2025-06-25 07:58:30','pendiente',275170),(32,'pago físico',54,1,'2025-06-25 08:07:21','pagado',188503),(33,'Pago físico',55,1,'2025-06-25 08:09:50','pendiente',317692),(34,'pago físico',56,1,'2025-06-25 08:22:25','pendiente',861761),(35,'Transferencia bancaria',57,1,'2025-06-25 09:22:25','pagado',NULL),(36,'Transferencia bancaria',58,1,'2025-06-25 10:21:05','pagado',NULL),(37,'Transferencia bancaria',59,1,'2025-06-25 10:25:38','pagado',NULL),(38,'Transferencia bancaria',60,1,'2025-06-25 10:29:53','pagado',NULL),(39,'Transferencia bancaria',61,1,'2025-06-25 10:34:25','pagado',NULL),(40,'Transferencia bancaria',62,1,'2025-06-25 10:35:35','pagado',NULL),(41,'Transferencia bancaria',63,1,'2025-06-25 10:37:05','pagado',NULL),(42,'Transferencia bancaria',64,1,'2025-06-25 10:37:56','pagado',NULL),(43,'Transferencia bancaria',65,1,'2025-06-25 10:41:06','pagado',NULL),(44,'Transferencia bancaria',66,1,'2025-06-25 10:43:20','pagado',NULL),(45,'Transferencia bancaria',67,1,'2025-06-25 10:44:19','pagado',NULL),(46,'Transferencia bancaria',68,1,'2025-06-25 10:51:50','pagado',NULL),(47,'Transferencia bancaria',69,1,'2025-06-25 17:57:48','pagado',NULL),(48,'pago físico',70,1,'2025-06-25 20:56:26','pagado',828717),(49,'Transferencia bancaria',71,1,'2025-06-25 21:00:28','pagado',NULL),(50,'pago físico',72,1,'2025-09-23 18:54:02','pendiente',889252),(51,'Pago móvil',73,1,'2025-11-13 06:18:11','pagado',NULL),(52,'pendiente',80,1,'2025-11-20 17:58:05','pendiente',785530),(53,'pendiente',81,1,'2025-11-20 20:32:54','pendiente',631434),(54,'pendiente',82,1,'2025-12-17 02:43:43','pendiente',700297),(55,'pendiente',83,1,'2025-12-18 09:13:35','pendiente',448279),(56,'Pago físico',84,1,'2026-02-21 00:28:51','pagado',453826),(57,'Transferencia bancaria',85,1,'2026-02-21 00:35:16','pagado',NULL);
/*!40000 ALTER TABLE `pagos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservas`
--

DROP TABLE IF EXISTS `reservas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservas` (
  `id_reservas` int NOT NULL AUTO_INCREMENT,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `monto_total` decimal(10,2) DEFAULT NULL,
  `estado` enum('cancelada','realizada') DEFAULT 'realizada',
  `id_habitacion` int DEFAULT NULL,
  `id_usuario` int DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_reservas`),
  KEY `id_habitacion` (`id_habitacion`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`id_habitacion`) REFERENCES `habitaciones` (`id_habitacion`),
  CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservas`
--

LOCK TABLES `reservas` WRITE;
/*!40000 ALTER TABLE `reservas` DISABLE KEYS */;
INSERT INTO `reservas` VALUES (1,'2025-06-11','2025-06-14',270.00,'realizada',2,3,1),(2,'2025-06-12','2025-06-15',150.00,'realizada',1,3,1),(3,'2025-06-11','2025-06-15',100.00,'realizada',3,3,1),(4,'2025-06-19','2025-06-22',270.00,'realizada',2,3,1),(5,'2025-06-19','2025-06-20',90.00,'realizada',2,3,1),(6,'2025-06-19','2025-06-20',90.00,'realizada',2,3,1),(7,'2025-06-19','2025-06-20',90.00,'realizada',2,3,1),(8,'2025-06-19','2025-06-20',90.00,'cancelada',2,3,1),(9,'2025-06-19','2025-06-20',90.00,'cancelada',2,3,1),(10,'2025-06-19','2025-06-20',90.00,'cancelada',2,3,1),(11,'2025-06-19','2025-06-20',90.00,'realizada',2,3,1),(12,'2025-06-19','2025-06-22',150.00,'realizada',1,3,1),(13,'2025-06-19','2025-06-20',90.00,'cancelada',2,3,1),(14,'2025-06-19','2025-06-25',150.00,'cancelada',3,3,1),(15,'2025-06-19','2025-06-20',25.00,'cancelada',3,3,1),(16,'2025-06-20','2025-06-21',25.00,'realizada',3,3,1),(17,'2025-06-20','2025-06-21',50.00,'cancelada',1,3,1),(18,'2025-06-20','2025-06-21',90.00,'realizada',2,3,1),(19,'2025-06-20','2025-06-22',180.00,'cancelada',2,7,1),(20,'2025-06-20','2025-06-21',25.00,'realizada',3,3,1),(21,'2025-06-20','2025-06-26',540.00,'cancelada',2,7,1),(22,'2025-06-22','2025-06-24',50.00,'realizada',3,9,1),(23,'2025-06-22','2025-06-25',90.00,'realizada',4,9,1),(24,'2025-06-23','2025-06-24',90.00,'cancelada',2,3,1),(25,'2025-06-23','2025-06-24',50.00,'cancelada',1,3,1),(26,'2025-06-24','2025-06-26',70.00,'cancelada',6,3,1),(27,'2025-06-25','2025-06-28',150.00,'cancelada',10,3,1),(28,'2025-06-24','2025-06-27',270.00,'cancelada',2,3,1),(29,'2025-06-24','2025-06-26',90.00,'cancelada',9,3,1),(30,'2025-06-24','2025-06-26',90.00,'cancelada',9,3,1),(31,'2025-06-24','2025-06-25',90.00,'realizada',2,3,1),(32,'2025-06-24','2025-06-25',30.00,'realizada',4,3,1),(41,'2025-06-24','2025-06-25',25.00,'realizada',5,7,1),(42,'2025-06-24','2025-06-26',100.00,'realizada',1,15,1),(43,'2025-06-24','2025-06-26',90.00,'cancelada',9,16,1),(44,'2025-06-24','2025-06-26',40.00,'realizada',11,21,1),(45,'2025-06-24','2025-06-25',50.00,'realizada',10,7,1),(46,'2025-06-24','2025-06-26',100.00,'cancelada',10,16,1),(47,'2025-06-24','2025-06-25',25.00,'realizada',3,16,1),(48,'2025-06-24','2025-06-28',360.00,'cancelada',2,16,1),(49,'2025-06-24','2025-06-26',180.00,'cancelada',2,16,1),(50,'2025-06-24','2025-06-27',270.00,'realizada',2,16,1),(51,'2025-06-25','2025-06-28',75.00,'cancelada',12,16,1),(52,'2025-06-25','2025-06-28',75.00,'cancelada',12,16,1),(53,'2025-06-25','2025-06-28',75.00,'realizada',12,16,1),(54,'2025-06-25','2025-06-27',70.00,'cancelada',6,9,1),(55,'2025-06-25','2025-06-28',105.00,'realizada',6,9,1),(56,'2025-06-25','2025-06-30',225.00,'realizada',9,9,1),(57,'2025-06-25','2025-06-28',270.00,'cancelada',2,24,1),(58,'2025-06-25','2025-06-28',75.00,'cancelada',5,24,1),(59,'2025-06-25','2025-06-28',105.00,'cancelada',6,24,1),(60,'2025-06-25','2025-06-28',135.00,'cancelada',9,24,1),(61,'2025-06-25','2025-06-28',150.00,'cancelada',10,24,1),(62,'2025-06-25','2025-06-28',270.00,'realizada',2,24,1),(63,'2025-06-25','2025-06-28',75.00,'realizada',5,24,1),(64,'2025-06-25','2025-06-28',105.00,'realizada',6,24,1),(65,'2025-06-25','2025-06-28',135.00,'realizada',9,24,1),(66,'2025-06-25','2025-06-28',150.00,'realizada',10,24,1),(67,'2025-06-25','2025-06-28',150.00,'realizada',1,24,1),(68,'2025-06-25','2025-06-28',75.00,'realizada',3,24,1),(69,'2025-06-25','2025-06-28',90.00,'realizada',4,24,1),(70,'2025-06-25','2025-06-28',270.00,'realizada',2,16,1),(71,'2025-06-25','2025-06-26',25.00,'cancelada',5,3,1),(72,'2025-09-23','2025-09-27',200.00,'realizada',10,7,1),(73,'2025-11-13','2025-11-16',75.00,'cancelada',5,7,1),(74,'2025-11-21','2025-11-23',NULL,'realizada',NULL,NULL,1),(75,'2025-11-21','2025-11-23',NULL,'realizada',NULL,NULL,1),(76,'2025-11-21','2025-11-23',NULL,'realizada',NULL,NULL,1),(77,'2025-11-21','2025-11-23',NULL,'realizada',NULL,NULL,1),(78,'2025-11-21','2025-11-23',NULL,'realizada',NULL,NULL,1),(79,'2025-11-21','2025-11-23',NULL,'realizada',NULL,NULL,1),(80,'2025-11-21','2025-11-23',100.00,'realizada',1,16,1),(81,'2025-11-21','2025-11-23',120.00,'realizada',14,16,1),(82,'2025-12-17','2025-12-19',120.00,'realizada',14,7,1),(83,'2025-12-19','2025-12-22',150.00,'cancelada',1,16,1),(84,'2026-02-21','2026-02-25',140.00,'realizada',6,7,1),(85,'2026-02-21','2026-02-23',180.00,'realizada',2,37,1);
/*!40000 ALTER TABLE `reservas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Administrador'),(2,'Huésped'),(3,'superadmin');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicios`
--

DROP TABLE IF EXISTS `servicios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `servicios` (
  `id_servicio` int NOT NULL AUTO_INCREMENT,
  `activo` tinyint(1) DEFAULT '1',
  `nombre` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_servicio`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicios`
--

LOCK TABLES `servicios` WRITE;
/*!40000 ALTER TABLE `servicios` DISABLE KEYS */;
INSERT INTO `servicios` VALUES (1,1,'Restaurante'),(2,1,'WiFi Gratis'),(3,1,'Transporte Privado'),(4,1,'Jardín'),(5,1,'Comedor'),(6,1,'Cocina'),(7,1,'Desayuno'),(8,1,'Terraza');
/*!40000 ALTER TABLE `servicios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_habitaciones`
--

DROP TABLE IF EXISTS `tipos_habitaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_habitaciones` (
  `id_tipo_habitacion` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_tipo_habitacion`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_habitaciones`
--

LOCK TABLES `tipos_habitaciones` WRITE;
/*!40000 ALTER TABLE `tipos_habitaciones` DISABLE KEYS */;
INSERT INTO `tipos_habitaciones` VALUES (1,'Simple',1),(2,'Doble',1),(3,'Matrimonial',1),(4,'Triple',1),(5,'Cuádruple',1);
/*!40000 ALTER TABLE `tipos_habitaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_hoteles`
--

DROP TABLE IF EXISTS `tipos_hoteles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_hoteles` (
  `id_tipo_hotel` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_tipo_hotel`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_hoteles`
--

LOCK TABLES `tipos_hoteles` WRITE;
/*!40000 ALTER TABLE `tipos_hoteles` DISABLE KEYS */;
INSERT INTO `tipos_hoteles` VALUES (1,'Hostal'),(2,'Hotel'),(3,'Alojamiento'),(4,'Residencia');
/*!40000 ALTER TABLE `tipos_hoteles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `id_rol` int DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `gmail` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `apellido_paterno` varchar(50) DEFAULT NULL,
  `apellido_materno` varchar(50) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `gmail` (`gmail`),
  KEY `id_rol` (`id_rol`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,1,'6998f7a4aba8d.jpeg','manuelpaye.13@gmail.com','$2y$10$f1Vtes53wlUaj.kC82KfSenIqQDR8QBof4S5rNrtxrSUhe1KMQj8C','Paye ','Callisaya','62381810','Manuel'),(2,1,'AP','manu@gmail.com','$2y$10$WroYW/YPu92DqFrTb9y.9eFoe/wz5cPZd.AS5FYo5Lzp7LgY7FMUu','Paye','Callisaya','77240359','Arturo'),(3,2,'6858bc571c9ee.jpeg','ale@gmail.com','$2y$10$CFh5wf1KEmeeaE7r/0n1neljfm3IvLEHaU4HzBwW5sVasp9bpW0Qq','Apaza ','Cori','62387902','Alejandra '),(4,1,'PP.png','prueba@gmail.com','$2y$10$1WOe21cCDiqirFVnhaPl6O2KgIPj2883k2X5gDHRjX59AHoOnMkHm','prueba','prueba','78945612','prueba'),(5,1,'6857874587f21.jpeg','arturo@gmail.com','$2y$10$XhOZyaNBd8kAlLYd3y/pV.rvaSrOp4mdhjInJVrZbvsPBjA.29p8y','Paye','Callisaya','67071122','Arturo'),(6,1,'684145ac06c44.jpeg','juan@gmail.com','$2y$10$uisKB6v1M4aGv2AdTPNyK.IwYcAuChsqi10MB1BS8a4mkY6sPHVh6','Ramos','Quintana','77240359','Juan'),(7,2,'6846793eab1d5.jpeg','gladys@gmail.com','$2y$10$Pm2pKj87sq9HNb.6ud.nDeIcOSmkUosgGmBWBD7Xvz1UksSrY3Bsa','Callisaya','De Paye','67071122','Gladys Lucia '),(8,2,NULL,'dani@gmail.com','$2y$10$WAXoquRLmzEEocisfF4db.k4z5f2h4Z5rnEfBwm8uVqkWFx6.sfhu','Calle','Lazo','78852345','Daniel'),(9,2,'685786ccb10f1.jpeg','jose@gmail.com','$2y$10$wgzoH/So4nO6ElAscmRMge7SY9Q/cuZHnoAH4FrPLfMa6K.wI0x/a','Calle','Quispe','71942015','José'),(10,2,NULL,'pedro@gmail.com','$2y$10$Mhl6LMJs/pGUm8O4SBy6xuWfWBP0q7.FN3DpdnyrirbyRquicbO.q','zapata','montes','62384811','pedrito'),(11,1,'6854ef2d1cc87.jpg','samu@gmail.com','$2y$10$AS9Ut/6kSrPYPxnstVKBb.Txf0iECcejum.yNIwNVmP8PPJAi5bg6','Soto','Ramos','78940122','Samuel'),(12,2,'685505d795c51.jpg','nicole@gmail.com','$2y$10$Z6Ss2Cq6Hj7L3MrIDUvMB.SQP/vDTcsn9mW5wvj.3AIlnGuH99qCO','Apaza','Cori','62397902','Nicole'),(13,1,NULL,'sole@gmail.com','$2y$10$g53SScCG2ufIvQawuRlun.bloJ5OOq6DcFTsihWIpTIhL87AyLMEq','Doria','Medina','79751245','Soledad'),(14,2,NULL,'arturo@gmail.com.bo','$2y$10$HiMWCxqQdzWqidL7M4oAQ.MBQN/0DBK3uP1qXaR5PgbOHQzuBgqoC','hola','arturo','123456asd','hola'),(15,1,NULL,'ros@gmail.com','$2y$10$kcgBUm20amp5J/ZpWGJtpu1sJ9B8zvQHza.W0X8LAYiXbvcnZkWDm','Paye','Callisaya','78852345','Rocio'),(16,2,'691f75f5432b6.jpg','miguel@gmail.com','$2y$10$8rC1s7os/HJVLUcetH.0fOzupLoyaeLaU3hO3LobRyb.gLDNC3P0.','Paye','Callisaya','75223577','Miguel'),(17,1,NULL,'juana@gmail.com','$2y$10$lbFAwdcWIlL7SalTHnfcyejNPDL3.YxCmpOnpTydVLuQC3MZJ/lSu','Callisaya','Callagua','71980466','Juana'),(18,1,NULL,'fabri@gmail.com','$2y$10$wrHrpkIGOdDbAkLgDuGcm.o.MmTHk.oae2IAAkESHjEx9FDj4iST2','Flores','Aliaga','78451230','Fabricio'),(19,1,NULL,'nay@gmail.com.bo','$2y$10$/HnC8xiQ3qBsp1qkDA5bg.XX.EehU3y.iUcIMxrKJWQ.7dU3Z3LfG','Quispe','Flores','79461520','Nayda '),(20,1,'691a3ece6b6e1.png','rafa@gmail.com','$2y$10$UCyut/6t8obWtCAKJN5NkeAbHc37x9hUFY2Br0lisNg71qHLamZiO','Osinaga','Barra','79485012','Rafael'),(21,2,NULL,'lede@gmail.com','$2y$10$tPbnYGcyNkQaYQDVC3z14urgu.gpBgUfbNbtFR4/AoNUnlTlnWjGO','Ledezma ','Carvajal','65847412','Esteban'),(22,2,NULL,'testsyz4wy@gmail.com','$2y$10$T2W7yrXWd6pkceitwr7PeOL.nGDzzHj2Gr7YS2n0b/fxhFwu/.7Fy','Gonzales','Lopez','78945612','Ana'),(23,2,NULL,'test6kw91e@gmail.com','$2y$10$VZx4xaPnldatQgvbNtDxgOqDzWgiHWRlcCvA3oGTqP6yZ1JEDXc5C','Gonzales','Lopez','78945612','Ana'),(24,2,NULL,'lucia@gmail.com','$2y$10$i9CY2/5IynlIhrhmCnZNsuKVsVxSsqqqpW9xoldt3skTQDAbkPO3q','Fernandez','Lopez','78452015','Lucia'),(25,2,NULL,'testpcw1r2@gmail.com','$2y$10$7t5dQGAsBNj//2Ep7i0ES.AtWEBWxrcAdacXNb8MizELy29.yZGpW','Gonzales','Lopez','78945612','Ana'),(26,2,NULL,'test4lbvdw@gmail.com','$2y$10$7jjqlYpYFWbysSxhVazVluJuHNkeJKPABtZnmb061dTtIJLo/R1gC','Gonzales','Lopez','78945612','Ana'),(27,2,NULL,'pedrito@gmail.com','$2y$10$YR7mIzbQJOOtlC3QDd5Wk.fF.GrxFhQziIoN.KhHoCL6Wt/5RJCcu','Infante','Condori','78152415','Pedro'),(28,2,NULL,'testgbrhp1@gmail.com','$2y$10$/HFnBnyAMC2SBpNooqeDdeJT4GYw9LgZ8vNBlEauyulk.L2UVKAzO','Gonzales','Lopez','78945612','Ana'),(29,2,NULL,'testyrzej9@gmail.com','$2y$10$Z5hZq3GZTbvN6D.4Lwze6eLWq68Kg9jLbUsYhTGL3Y4u947LRPERO','Gonzales','Lopez','78945612','Ana'),(30,2,NULL,'tests5affk@gmail.com','$2y$10$YTY4kvNeFZJVJFpvJP9dSejCpDYMbflfPfuVTxg2Xu4I38pr.vWF2','Gonzales','Lopez','78945612','Ana'),(31,2,NULL,'testtp14qy@gmail.com','$2y$10$wFMxXSp1QgxbaEBAQKoPMemuF7kqFuas8PpZ3xJ17HfOPecB1HEo.','Gonzales','Lopez','78945612','Ana'),(32,2,NULL,'test578ydx@gmail.com','$2y$10$wPb01If043uj34gLVkCQwexhteDSK07Xr.a90vwAQrzkpCmYX/Fhq','Gonzales','Lopez','78945612','Ana'),(33,2,NULL,'test3kubco@gmail.com','$2y$10$7QBPhOuatB4aU5QsAY.boOQi/oy6DRWB.fBMnGZKmJBT2qwIDAAye','Gonzales','Lopez','78945612','Ana'),(34,3,'perfil_default.png','superadmin@gmail.com','17c4520f6cfd1ab53d8745e84681eb49','Perez','Gomez','78965412','Carlos'),(35,3,NULL,'superadmin.manuel@gmail.com','$2y$10$DK.hwSW9QA70nXQ6n2ZgPeNxN27GvX2uUNw..kN7eUnE94pewy3y.','Callisaya','Paye','62381810','Manuel'),(36,3,'69156a896b0f4.png','superadmin.manu1@gmail.com','$2y$10$nACBwhYIgyX6PMONWK3LuO99FTkiD/ZYqeh6pZbG8bWNKlBh3cgwO','Callisaya','Paye1','62381810','Manu'),(37,2,NULL,'jasmin@gmail.com','$2y$10$4f4coBYqnnlucIkNoIaNke4viRpU10Hqko.T4.KifkuR26qjvWe7i','Nina','Menina','77794841','Jasmin'),(38,1,NULL,'ramiro@gmail.com','$2y$10$qwnuogFb0SrfnigMFj0aFucT1.HsBnRSD2CuR8fmtltzQVJCdMluS','Vaca','Quispe','64351510','Ramiro'),(39,1,NULL,'fernando@gmail.com','$2y$10$HXHP/ejcxjszOzoI2.Blh.ow.WD0aOTN.qCKgrjWertHTfFc4y3J6','Mamani','Pastrana','7884512','Fernando'),(40,1,NULL,'cesar@gmail.com','$2y$10$hGar6alO5mv4w9UKkEuil.W3yMUH9AO4t2meFmyOrMxyz74I.TrA.','Maydana','Choque','75245120','Cesar '),(41,1,NULL,'maria@gmail.com','$2y$10$vYjPVR9fHNooegQPdcTuoecCF6HOZkHjWaCH6rJDUJu.j.YPhakEG','Chambi','Lopez','62345810','Maria'),(42,1,NULL,'alejandranina@gmail.com','$2y$10$sp4T/TKI5Obx7wyxW9x4sOqaeDy6MBfzIcdAIsU8YnifjRc6Hlsrm','Nina','Sirpa','63524841','Alejandra'),(43,1,NULL,'julia@gmail.com','$2y$10$iE79KNCPH55xGwsmPPQp9Oa96RVKsomUyQTcyecuKNEYzOeceQ6MC','Calle','Mamani','73154512','Julia'),(44,1,NULL,'carlos@gmail.com','$2y$10$ppOJoYyE9Sdmqj23d4.RWOfbi3lOcHp.4ILnO3QCqJx3iWAhTurIa','Mamani','Tellez','78885412','Carlos');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-20 21:23:57
