/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.0.2-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: biotour
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Current Database: `biotour`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `biotour` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `biotour`;

--
-- Table structure for table `administrador`
--

DROP TABLE IF EXISTS `administrador`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `administrador` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `cargo` varchar(80) NOT NULL DEFAULT 'Administradora',
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `administrador_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `administrador`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `administrador` WRITE;
/*!40000 ALTER TABLE `administrador` DISABLE KEYS */;
INSERT INTO `administrador` VALUES
(1,1,'Fundadora y administradora','2026-11-17 20:40:59');
/*!40000 ALTER TABLE `administrador` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `banner`
--

DROP TABLE IF EXISTS `banner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banner` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `oferta_id` int(10) unsigned DEFAULT NULL,
  `titulo` varchar(120) NOT NULL,
  `imagen_ruta` varchar(255) NOT NULL,
  `orden` smallint(5) unsigned NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `vigente_desde` date DEFAULT NULL,
  `vigente_hasta` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `banner_oferta_id_foreign` (`oferta_id`),
  CONSTRAINT `banner_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banner`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `banner` WRITE;
/*!40000 ALTER TABLE `banner` DISABLE KEYS */;
INSERT INTO `banner` VALUES
(4,NULL,'Imagen Principal','img/banners/img1.png',1,1,NULL,NULL);
/*!40000 ALTER TABLE `banner` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoria` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `padre_id` smallint(5) unsigned DEFAULT NULL,
  `nombre` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `icono` varchar(40) DEFAULT NULL,
  `orden` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `categoria_padre_id_foreign` (`padre_id`),
  CONSTRAINT `categoria_padre_id_foreign` FOREIGN KEY (`padre_id`) REFERENCES `categoria` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES
(1,NULL,'Río y lagos','rio-y-lagos','waves',0),
(2,NULL,'Montaña','montana','mountain',1),
(3,NULL,'Nieve','nieve','snowflake',2),
(4,NULL,'Playas','playas','umbrella',3),
(5,NULL,'Trekking','trekking','footprints',4),
(6,NULL,'Termas','termas','droplets',5),
(7,NULL,'Viñas','vinas','grape',6),
(8,NULL,'Gastronomía','gastronomia','utensils',7),
(9,NULL,'Cultura','cultura','landmark',8),
(10,NULL,'Aventura','aventura','compass',9),
(11,NULL,'Relax','relax','flower-2',10),
(12,NULL,'Ciudad','ciudad','building-2',11),
(13,NULL,'Familia','familia','users',12),
(14,NULL,'Alojamientos','alojamientos','bed-double',13),
(15,NULL,'Experiencias','experiencias','sparkles',14),
(16,NULL,'Piscina','piscina','waves',20),
(17,NULL,'Centro de eventos','centro-de-eventos','party-popper',21);
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `comision`
--

DROP TABLE IF EXISTS `comision`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comision` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `reserva_id` int(10) unsigned NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `monto_base` int(10) unsigned NOT NULL,
  `porcentaje` decimal(5,2) NOT NULL,
  `monto_comision` int(10) unsigned NOT NULL,
  `registrado_por` int(10) unsigned NOT NULL,
  `registrado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reserva_id` (`reserva_id`),
  KEY `comision_estado_id_foreign` (`estado_id`),
  KEY `comision_registrado_por_foreign` (`registrado_por`),
  CONSTRAINT `comision_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `comision_registrado_por_foreign` FOREIGN KEY (`registrado_por`) REFERENCES `usuario` (`id`),
  CONSTRAINT `comision_reserva_id_foreign` FOREIGN KEY (`reserva_id`) REFERENCES `reserva` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comision`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `comision` WRITE;
/*!40000 ALTER TABLE `comision` DISABLE KEYS */;
INSERT INTO `comision` VALUES
(1,1,18,45000,10.00,4500,1,'2026-11-17 20:40:59'),
(2,2,19,52000,10.00,5200,1,'2026-11-17 20:40:59'),
(3,3,18,59000,10.00,5900,1,'2026-11-17 20:40:59'),
(4,5,18,73000,10.00,7300,1,'2026-11-17 20:40:59');
/*!40000 ALTER TABLE `comision` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `comuna`
--

DROP TABLE IF EXISTS `comuna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comuna` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `imagen_ruta` varchar(255) DEFAULT NULL,
  `habilitada` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comuna`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `comuna` WRITE;
/*!40000 ALTER TABLE `comuna` DISABLE KEYS */;
INSERT INTO `comuna` VALUES
(1,'Los Ángeles','los-angeles','img/comunas/0b595afda5b1adbd.jpg',1),
(2,'Antuco','antuco','img/comunas/7ad08c1f31a9523f.jpg',1),
(3,'Cabrero','cabrero','img/comunas/e5c1f2719bb0b103.jpg',1),
(4,'Laja','laja','img/comunas/8d67511446c3bdcc.jpg',1),
(5,'Mulchén','mulchen','img/comunas/a8bfb9e45bd4378c.jpg',1),
(6,'Nacimiento','nacimiento','img/comunas/8b1a2fa17e474e47.jpg',1),
(7,'Negrete','negrete','img/comunas/47868dbd74da77a3.jpg',1),
(8,'Quilaco','quilaco','img/comunas/95d87796365fc681.jpg',1),
(9,'Quilleco','quilleco','img/comunas/81a59555335784ac.jpg',1),
(10,'San Rosendo','san-rosendo','img/comunas/f4cb9187697112a4.jpg',1),
(11,'Santa Bárbara','santa-barbara','img/comunas/80f4451e20c2af5a.jpg',1),
(12,'Tucapel','tucapel','img/comunas/88e1aafec3a75b43.jpg',1),
(13,'Yumbel','yumbel','img/comunas/2a9a0392739df61f.jpg',1),
(14,'Alto Biobío','alto-biobio','img/comunas/96bb65e54a15303e.jpg',1);
/*!40000 ALTER TABLE `comuna` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `consentimiento`
--

DROP TABLE IF EXISTS `consentimiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `consentimiento` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `version` varchar(20) NOT NULL,
  `aceptado_en` datetime DEFAULT NULL,
  `revocado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consentimiento_usuario_id_foreign` (`usuario_id`),
  CONSTRAINT `consentimiento_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consentimiento`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `consentimiento` WRITE;
/*!40000 ALTER TABLE `consentimiento` DISABLE KEYS */;
INSERT INTO `consentimiento` VALUES
(2,6,'datos_personales','2026-01','2026-11-17 20:44:09',NULL),
(3,7,'datos_personales','2026-01','2026-11-28 05:35:31',NULL),
(4,8,'datos_personales','2026-01','2026-12-04 18:05:09',NULL),
(5,21,'datos_personales','2026-01','2026-12-06 05:26:45',NULL);
/*!40000 ALTER TABLE `consentimiento` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `contenido_traduccion`
--

DROP TABLE IF EXISTS `contenido_traduccion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contenido_traduccion` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `entidad` varchar(40) NOT NULL,
  `entidad_id` int(10) unsigned NOT NULL,
  `campo` varchar(40) NOT NULL,
  `locale` varchar(5) NOT NULL,
  `texto` text NOT NULL,
  `origen` varchar(10) NOT NULL DEFAULT 'auto',
  `creado_en` datetime DEFAULT NULL,
  `actualizado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `entidad_entidad_id_campo_locale` (`entidad`,`entidad_id`,`campo`,`locale`)
) ENGINE=InnoDB AUTO_INCREMENT=1478 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contenido_traduccion`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `contenido_traduccion` WRITE;
/*!40000 ALTER TABLE `contenido_traduccion` DISABLE KEYS */;
INSERT INTO `contenido_traduccion` VALUES
(92,'oferta',27,'nombre','en','Outdoor hot spring circuit','auto','2026-12-10 16:50:32','2026-12-10 16:50:32'),
(93,'oferta',27,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:50:34','2026-12-10 16:50:34'),
(94,'categoria',6,'nombre','en','Hot Springs','manual','2026-12-10 16:50:35','2026-12-14 23:00:11'),
(95,'comuna',14,'nombre','en','Alto Biobio.','auto','2026-12-10 16:50:36','2026-12-10 16:50:36'),
(96,'oferta',28,'nombre','en','Hot tubs overlooking the mountain range','auto','2026-12-10 16:50:38','2026-12-10 16:50:38'),
(97,'oferta',28,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:50:39','2026-12-10 16:50:39'),
(98,'categoria',11,'nombre','en','Relaxation','manual','2026-12-10 16:50:40','2026-12-14 23:00:11'),
(99,'oferta',29,'nombre','en','Pehuenche Rafting and Ziplining','auto','2026-12-10 16:50:42','2026-12-10 16:50:42'),
(100,'oferta',29,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:50:43','2026-12-10 16:50:43'),
(101,'categoria',10,'nombre','en','Adventure','manual','2026-12-10 16:50:44','2026-12-14 23:00:11'),
(102,'comuna',2,'nombre','en','Antuco','auto','2026-12-10 16:50:45','2026-12-10 16:50:45'),
(103,'oferta',30,'nombre','en','Guided Trekking at Laguna del Laja','auto','2026-12-10 16:50:46','2026-12-10 16:50:46'),
(104,'oferta',30,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:50:48','2026-12-10 16:50:48'),
(105,'categoria',5,'nombre','en','Trekking','manual','2026-12-10 16:50:49','2026-12-14 23:00:11'),
(106,'oferta',31,'nombre','en','Rural flavors tour','auto','2026-12-10 16:50:51','2026-12-10 16:50:51'),
(107,'oferta',31,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:50:52','2026-12-10 16:50:52'),
(108,'categoria',8,'nombre','en','Cuisine','manual','2026-12-10 16:50:53','2026-12-14 23:00:11'),
(109,'comuna',1,'nombre','en','Los Angeles','auto','2026-12-10 16:50:54','2026-12-10 16:50:54'),
(110,'oferta',32,'nombre','en','Mapuche dinner with local produce','auto','2026-12-10 16:50:55','2026-12-10 16:50:55'),
(111,'oferta',32,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:50:56','2026-12-10 16:50:56'),
(112,'oferta',33,'nombre','en','Domes overlooking the lagoon','auto','2026-12-10 16:52:17','2026-12-10 16:52:17'),
(113,'oferta',33,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:52:19','2026-12-10 16:52:19'),
(114,'categoria',14,'nombre','en','Lodging','manual','2026-12-10 16:52:20','2026-12-14 23:00:11'),
(115,'comuna',4,'nombre','en','Laja','auto','2026-12-10 16:52:20','2026-12-10 16:52:20'),
(116,'oferta',34,'nombre','en','Kayaking and fishing in the lagoon','auto','2026-12-10 16:52:22','2026-12-10 16:52:22'),
(117,'oferta',34,'descripcion','en','Demo experience for dashboard reports.','auto','2026-12-10 16:52:24','2026-12-10 16:52:24'),
(118,'categoria',1,'nombre','en','Rivers & Lakes','manual','2026-12-10 16:52:25','2026-12-14 23:00:11'),
(119,'oferta',1,'nombre','en','Cabin on the banks of the Biobío River','auto','2026-12-10 16:52:58','2026-12-10 16:52:58'),
(120,'oferta',1,'descripcion','en','Fully equipped cabin on the banks of the Biobío River, ideal for relaxing with the family. Includes a hot tub overlooking the water, a terrace, and a barbecue area. A peaceful retreat surrounded by nature, just a few minutes from downtown Santa Barbara.','auto','2026-12-10 16:52:59','2026-12-10 16:52:59'),
(121,'oferta',2,'nombre','en','Bosque Nativo Campground','auto','2026-12-10 16:53:01','2026-12-10 16:53:01'),
(122,'oferta',2,'descripcion','en','Campground in a native forest with spacious sites, fire pits, and restrooms. Perfect for unplugging, hiking, and enjoying a night under the stars by the river.','auto','2026-12-10 16:53:02','2026-12-10 16:53:02'),
(123,'oferta',3,'nombre','en','Alto Biobío Rafting Tour','auto','2026-12-10 16:53:04','2026-12-10 16:53:04'),
(124,'oferta',3,'descripcion','en','Rafting adventure through the rapids of the Alto Biobío with certified guides and all safety equipment included. An adrenaline-fueled experience on one of the most beautiful rivers in the south.','auto','2026-12-10 16:53:05','2026-12-10 16:53:05'),
(125,'oferta',4,'nombre','en','Hidden hot springs','auto','2026-12-10 16:53:07','2026-12-10 16:53:07'),
(126,'oferta',4,'descripcion','en','A day of relaxation in natural hot springs surrounded by mountains. Includes a local guide who will take you along the trail to the hot springs.','auto','2026-12-10 16:53:08','2026-12-10 16:53:08'),
(127,'oferta',5,'nombre','en','Mountain horseback riding','auto','2026-12-10 16:53:10','2026-12-10 16:53:10'),
(128,'oferta',5,'descripcion','en','Guided horseback ride along mountain trails with panoramic views of the foothills. Suitable for beginners; includes gentle horses, equipment, and an experienced guide.','auto','2026-12-10 16:53:11','2026-12-10 16:53:11'),
(129,'oferta',6,'nombre','en','Rural culinary tour','auto','2026-12-10 16:53:12','2026-12-10 16:53:12'),
(130,'oferta',6,'descripcion','en','Tour of local flavors: bakery, farm cheeses, honey, and wood-fired cooking. Meet the farming families and enjoy a tasting of local products.','auto','2026-12-10 16:53:14','2026-12-10 16:53:14'),
(131,'oferta',7,'nombre','en','Homestay in Santa Barbara','auto','2026-12-10 16:53:15','2026-12-10 16:53:15'),
(132,'oferta',7,'descripcion','en','Cozy lodging in downtown Santa Barbara, with homemade breakfast included and comfortable rooms. Personalized service and recommendations for exploring the area.','auto','2026-12-10 16:53:17','2026-12-10 16:53:17'),
(133,'oferta',8,'nombre','en','Salto del Río Trek','auto','2026-12-10 16:53:18','2026-12-10 16:53:18'),
(134,'oferta',8,'descripcion','en','Guided hike to a waterfall hidden in the forest. Moderate difficulty, ideal for nature and photography lovers.','auto','2026-12-10 16:53:20','2026-12-10 16:53:20'),
(135,'oferta',9,'nombre','en','Fishing day with locals','auto','2026-12-10 16:53:21','2026-12-10 16:53:21'),
(136,'oferta',9,'descripcion','en','A day of sport fishing with locals who know the river\'s best spots. Includes equipment, guidance, and the warmth of the local people.','auto','2026-12-10 16:53:22','2026-12-10 16:53:22'),
(137,'oferta',10,'nombre','en','Relaxing afternoon and hot tub','auto','2026-12-10 16:53:24','2026-12-10 16:53:24'),
(138,'oferta',10,'descripcion','en','An afternoon of relaxation in a wood-fired hot tub with a view of the river. The perfect plan to relax as a couple or with friends after a day of adventure.','auto','2026-12-10 16:53:25','2026-12-10 16:53:25'),
(139,'categoria',2,'nombre','en','Mountain','manual','2026-12-10 16:53:26','2026-12-14 23:00:11'),
(140,'categoria',3,'nombre','en','Snow','manual','2026-12-10 16:53:28','2026-12-14 23:00:11'),
(141,'categoria',4,'nombre','en','Beaches','manual','2026-12-10 16:53:29','2026-12-14 23:00:11'),
(142,'categoria',7,'nombre','en','Wineries','manual','2026-12-10 16:53:30','2026-12-14 23:00:11'),
(143,'categoria',9,'nombre','en','Culture','manual','2026-12-10 16:53:31','2026-12-14 23:00:11'),
(144,'categoria',12,'nombre','en','City','manual','2026-12-10 16:53:32','2026-12-14 23:00:11'),
(145,'categoria',13,'nombre','en','Family','manual','2026-12-10 16:53:33','2026-12-14 23:00:11'),
(146,'categoria',15,'nombre','en','Experiences','manual','2026-12-10 16:53:34','2026-12-14 23:00:11'),
(147,'categoria',16,'nombre','en','Pool','manual','2026-12-10 16:53:35','2026-12-14 23:00:11'),
(148,'categoria',17,'nombre','en','Event Center','manual','2026-12-10 16:53:36','2026-12-14 23:00:11'),
(149,'comuna',3,'nombre','en','Cabrero','auto','2026-12-10 16:53:37','2026-12-10 16:53:37'),
(150,'comuna',5,'nombre','en','MULCHEN','auto','2026-12-10 16:53:39','2026-12-10 16:53:39'),
(151,'comuna',6,'nombre','en','Birth','auto','2026-12-10 16:53:40','2026-12-10 16:53:40'),
(152,'comuna',7,'nombre','en','Negrete','auto','2026-12-10 16:53:40','2026-12-10 16:53:40'),
(153,'comuna',8,'nombre','en','QUILACO','auto','2026-12-10 16:53:42','2026-12-10 16:53:42'),
(154,'comuna',9,'nombre','en','QUILLECO','auto','2026-12-10 16:53:43','2026-12-10 16:53:43'),
(155,'comuna',10,'nombre','en','SAN ROSENDO','auto','2026-12-10 16:53:44','2026-12-10 16:53:44'),
(156,'comuna',11,'nombre','en','Santa Barbara','auto','2026-12-10 16:53:45','2026-12-10 16:53:45'),
(157,'comuna',12,'nombre','en','TUCAPEL','auto','2026-12-10 16:53:47','2026-12-10 16:53:47'),
(158,'comuna',13,'nombre','en','Yumbel','auto','2026-12-10 16:53:49','2026-12-10 16:53:49'),
(159,'pagina_contenido',1,'titulo','en','What to bring on a Biobío trekking trip','auto','2026-12-10 16:53:50','2026-12-10 16:53:50'),
(160,'pagina_contenido',1,'resumen','en','A short and honest list so that your first trip to the mountains doesn\'t catch you off guard.','auto','2026-12-10 16:53:52','2026-12-10 16:53:52'),
(161,'pagina_contenido',1,'cuerpo','en','The weather in Biobío can change in a matter of hours, so the golden rule is to dress in layers.\n\nAlways carry plenty of water, a windbreaker, sunscreen, and something to eat with sugar. Footwear matters more than clothing: shoes with a good sole will save you from most slips.\n\nAnd most importantly, let someone know where you\'re going to hike and what time you plan to return.','auto','2026-12-10 16:53:53','2026-12-10 16:53:53'),
(162,'pagina_contenido',2,'titulo','en','High season: Why it\'s a good idea to book in advance','auto','2026-12-10 16:53:55','2026-12-10 16:53:55'),
(163,'pagina_contenido',2,'resumen','en','Between January and February, cabins in the south are snapped up. We\'ll tell you how to secure your spot.','auto','2026-12-10 16:53:56','2026-12-10 16:53:56'),
(164,'pagina_contenido',2,'cuerpo','en','It\'s the same every summer: the best experiences sell out weeks in advance.\n\nWith BioTour, you book directly with the entrepreneur, with no commissions in between, so the price you see is the price you pay. If you already have dates, submit your request and the host will confirm availability.','auto','2026-12-10 16:53:58','2026-12-10 16:53:58'),
(165,'pagina_contenido',3,'titulo','en','Salto del Laja in a weekend','auto','2026-12-10 16:53:59','2026-12-10 16:53:59'),
(166,'pagina_contenido',3,'resumen','en','Two days to explore one of the most famous waterfalls in the region, at your own pace.','auto','2026-12-10 16:54:02','2026-12-10 16:54:02'),
(167,'pagina_contenido',3,'cuerpo','en','Day 1: Arrival, main lookout point, and an easy hike along the riverbank.\n\nDay 2: Breakfast with a view, descent to the pools, and return. Ideal for families; there are cabins and campsites just a few minutes from the waterfall.\n\nWear clothes that can get wet: the mist from the waterfall is relentless.','auto','2026-12-10 16:54:03','2026-12-10 16:54:03'),
(168,'pagina_contenido',4,'titulo','en','Alto Biobío: Rafting and hot springs in three days','auto','2026-12-10 16:54:05','2026-12-10 16:54:05'),
(169,'pagina_contenido',4,'resumen','en','Adrenaline on the river and relaxation in the hidden hot springs of the mountain range.','auto','2026-12-10 16:54:06','2026-12-10 16:54:06'),
(170,'pagina_contenido',4,'cuerpo','en','An itinerary designed for those who want a little bit of everything.\n\nFirst day of guided rafting on the Biobío River, second day of horseback riding in the mountains, and ending at the hot springs. An average level of fitness is recommended, and it is advisable to book the rafting trip in advance.','auto','2026-12-10 16:54:08','2026-12-10 16:54:08'),
(171,'pagina_contenido',5,'titulo','en','Harvest Festival,','auto','2026-12-10 16:54:10','2026-12-10 16:54:10'),
(172,'pagina_contenido',5,'resumen','en','March in the Valley: Harvest, Local Cuisine, and Live Music.','auto','2026-12-10 16:54:11','2026-12-10 16:54:11'),
(173,'pagina_contenido',5,'cuerpo','en','The grape harvest marks the end of summer in the Biobío Valley.\n\nOver the weekend, there are tastings, country cooking, and activities for the whole family. Several BioTour SMEs put together accommodation packages for those days.','auto','2026-12-10 16:54:13','2026-12-10 16:54:13'),
(174,'pagina_contenido',6,'titulo','en','Pewenche crafts exhibition','auto','2026-12-10 16:54:14','2026-12-10 16:54:14'),
(175,'pagina_contenido',6,'resumen','en','A gathering to learn about woodworking, woolworking, and silversmithing in the mountain region.','auto','2026-12-10 16:54:16','2026-12-10 16:54:16'),
(176,'pagina_contenido',6,'cuerpo','en','Craftspeople from the mountain range display and sell their work for a week.\n\nIt\'s a great opportunity to take home a handmade souvenir and chat with those who keep these techniques alive.','auto','2026-12-10 16:54:17','2026-12-10 16:54:17'),
(177,'plan',1,'nombre','en','Digital Presence','auto','2026-12-10 16:54:19','2026-12-10 16:54:19'),
(178,'plan',1,'descripcion','en','Your business is visible, bookable, and always available on BioTour.','auto','2026-12-10 16:54:20','2026-12-10 16:54:20'),
(179,'plan',2,'nombre','en','BioTour Boost','auto','2026-12-10 16:54:22','2026-12-10 16:54:22'),
(180,'plan',2,'descripcion','en','Presence on the platform + monthly promotion to attract more bookings and visitors.','auto','2026-12-10 16:54:23','2026-12-10 16:54:23'),
(181,'plan',3,'nombre','en','Customized BioTour','auto','2026-12-10 16:54:24','2026-12-10 16:54:24'),
(182,'plan',3,'descripcion','en','A comprehensive, flexible, and customized solution to maximize your business\'s potential.','auto','2026-12-10 16:54:26','2026-12-10 16:54:26'),
(183,'oferta',1,'nombre','pt','Chalé às margens do Bío-Bío','auto','2026-12-10 16:54:27','2026-12-10 16:54:27'),
(184,'oferta',1,'descripcion','pt','Chalé equipado às margens do rio Biobío, ideal para descansar em família. Inclui banheira de hidromassagem com vista para a água, terraço e churrasqueira. Um refúgio tranquilo cercado pela natureza, a poucos minutos do centro de Santa Bárbara.','auto','2026-12-10 16:54:28','2026-12-10 16:54:28'),
(185,'oferta',2,'nombre','pt','Camping Bosque Nativo','auto','2026-12-10 16:54:30','2026-12-10 16:54:30'),
(186,'oferta',2,'descripcion','pt','Camping em meio à floresta nativa, com espaços amplos, fogueiras e banheiros. Perfeito para relaxar, fazer trilhas e curtir uma noite estrelada à beira do rio.','auto','2026-12-10 16:54:31','2026-12-10 16:54:31'),
(187,'oferta',3,'nombre','pt','Passeio de rafting no Alto Biobío','auto','2026-12-10 16:54:33','2026-12-10 16:54:33'),
(188,'oferta',3,'descripcion','pt','Aventura de rafting pelas corredeiras do Alto Biobío com guias certificados e todos os equipamentos de segurança incluídos. Uma experiência repleta de adrenalina em um dos rios mais bonitos do sul.','auto','2026-12-10 16:54:34','2026-12-10 16:54:34'),
(189,'oferta',4,'nombre','pt','Termas escondidas','auto','2026-12-10 16:54:35','2026-12-10 16:54:35'),
(190,'oferta',4,'descripcion','pt','Dia de relaxamento em piscinas de águas termais naturais cercadas pela cordilheira. Inclui um guia local que levará você pela trilha até as termas.','auto','2026-12-10 16:54:37','2026-12-10 16:54:37'),
(191,'oferta',5,'nombre','pt','Passeio a cavalo na cordilheira','auto','2026-12-10 16:54:38','2026-12-10 16:54:38'),
(192,'oferta',5,'descripcion','pt','Passeio a cavalo guiado por trilhas de montanha com vistas panorâmicas da precordilheira. Adequada para iniciantes; inclui cavalos dóceis, equipamentos e guia experiente.','auto','2026-12-10 16:54:39','2026-12-10 16:54:39'),
(193,'oferta',6,'nombre','pt','Roteiro gastronômico rural','auto','2026-12-10 16:54:41','2026-12-10 16:54:41'),
(194,'oferta',6,'descripcion','pt','Passeio pelos sabores locais: padaria, queijos do campo, mel e cozinha a lenha. Conheça as famílias produtoras e desfrute de uma degustação com produtos da região.','auto','2026-12-10 16:54:42','2026-12-10 16:54:42'),
(195,'oferta',7,'nombre','pt','Pensão Santa Barbara','auto','2026-12-10 16:54:43','2026-12-10 16:54:43'),
(196,'oferta',7,'descripcion','pt','Acomodação aconchegante no centro de Santa Bárbara, com café da manhã caseiro incluso e quartos confortáveis. Atendimento atencioso e recomendações para conhecer a região.','auto','2026-12-10 16:54:45','2026-12-10 16:54:45'),
(197,'oferta',8,'nombre','pt','Trilha Salto del Río','auto','2026-12-10 16:54:46','2026-12-10 16:54:46'),
(198,'oferta',8,'descripcion','pt','Caminhada guiada até uma cachoeira escondida na floresta. Dificuldade média, ideal para amantes da natureza e da fotografia.','auto','2026-12-10 16:54:47','2026-12-10 16:54:47'),
(199,'oferta',9,'nombre','pt','Dia de pesca com moradores locais','auto','2026-12-10 16:54:49','2026-12-10 16:54:49'),
(200,'oferta',9,'descripcion','pt','Dia de pesca esportiva com moradores locais que conhecem os melhores pontos do rio. Inclui equipamentos, orientações e a simpatia dos moradores locais.','auto','2026-12-10 16:54:50','2026-12-10 16:54:50'),
(201,'oferta',10,'nombre','pt','Tarde de relaxamento e banheira de hidromassagem','auto','2026-12-10 16:54:52','2026-12-10 16:54:52'),
(202,'oferta',10,'descripcion','pt','Tarde de descanso com banheira de madeira aquecida a lenha e vista para o rio. O programa perfeito para relaxar a dois ou com amigos depois de um dia de aventura.','auto','2026-12-10 16:54:53','2026-12-10 16:54:53'),
(203,'oferta',27,'nombre','pt','Circuito de termas ao ar livre','auto','2026-12-10 16:54:54','2026-12-10 16:54:54'),
(204,'oferta',27,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:54:56','2026-12-10 16:54:56'),
(205,'oferta',28,'nombre','pt','Banheiras de hidromassagem com vista para a cordilheira','auto','2026-12-10 16:54:57','2026-12-10 16:54:57'),
(206,'oferta',28,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:54:59','2026-12-10 16:54:59'),
(207,'oferta',29,'nombre','pt','Rafting e tirolesa Pehuenche','auto','2026-12-10 16:55:00','2026-12-10 16:55:00'),
(208,'oferta',29,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:55:02','2026-12-10 16:55:02'),
(209,'oferta',30,'nombre','pt','Trilha guiada na Laguna del Laja','auto','2026-12-10 16:55:03','2026-12-10 16:55:03'),
(210,'oferta',30,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:55:04','2026-12-10 16:55:04'),
(211,'oferta',31,'nombre','pt','Roteiro dos sabores rurais','auto','2026-12-10 16:55:05','2026-12-10 16:55:05'),
(212,'oferta',31,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:55:07','2026-12-10 16:55:07'),
(213,'oferta',32,'nombre','pt','Jantar mapuche com produtos locais','auto','2026-12-10 16:55:08','2026-12-10 16:55:08'),
(214,'oferta',32,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:55:09','2026-12-10 16:55:09'),
(215,'oferta',33,'nombre','pt','Domes de frente para a lagoa','auto','2026-12-10 16:55:11','2026-12-10 16:55:11'),
(216,'oferta',33,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:55:12','2026-12-10 16:55:12'),
(217,'oferta',34,'nombre','pt','Caiaque e pesca na lagoa','auto','2026-12-10 16:55:14','2026-12-10 16:55:14'),
(218,'oferta',34,'descripcion','pt','Experiência de demonstração para os relatórios do painel.','auto','2026-12-10 16:55:15','2026-12-10 16:55:15'),
(219,'categoria',1,'nombre','pt','Rio e lagos','auto','2026-12-10 16:55:16','2026-12-10 16:55:16'),
(220,'categoria',2,'nombre','pt','Montanha','auto','2026-12-10 16:55:17','2026-12-10 16:55:17'),
(221,'categoria',3,'nombre','pt','Neve','auto','2026-12-10 16:55:18','2026-12-10 16:55:18'),
(222,'categoria',4,'nombre','pt','Praias','auto','2026-12-10 16:55:19','2026-12-10 16:55:19'),
(223,'categoria',5,'nombre','pt','Trekking','auto','2026-12-10 16:55:20','2026-12-10 16:55:20'),
(224,'categoria',6,'nombre','pt','Fonte termal','auto','2026-12-10 16:55:21','2026-12-10 16:55:21'),
(225,'categoria',7,'nombre','pt','Vinhas','auto','2026-12-10 16:55:22','2026-12-10 16:55:22'),
(226,'categoria',8,'nombre','pt','Gastronomia','auto','2026-12-10 16:55:23','2026-12-10 16:55:23'),
(227,'categoria',9,'nombre','pt','Cultura','auto','2026-12-10 16:55:24','2026-12-10 16:55:24'),
(228,'categoria',10,'nombre','pt','Aventura','auto','2026-12-10 16:55:25','2026-12-10 16:55:25'),
(229,'categoria',11,'nombre','pt','Relax','auto','2026-12-10 16:55:26','2026-12-10 16:55:26'),
(230,'categoria',12,'nombre','pt','Cidade','auto','2026-12-10 16:55:27','2026-12-10 16:55:27'),
(231,'categoria',13,'nombre','pt','Família','auto','2026-12-10 16:55:28','2026-12-10 16:55:28'),
(232,'categoria',14,'nombre','pt','Alojamentos','auto','2026-12-10 16:55:30','2026-12-10 16:55:30'),
(233,'categoria',15,'nombre','pt','Experiências','auto','2026-12-10 16:55:31','2026-12-10 16:55:31'),
(234,'categoria',16,'nombre','pt','Piscina','auto','2026-12-10 16:55:32','2026-12-10 16:55:32'),
(235,'categoria',17,'nombre','pt','Centro de Eventos','auto','2026-12-10 16:55:33','2026-12-10 16:55:33'),
(236,'comuna',14,'nombre','pt','Alto Biobío','auto','2026-12-10 16:55:34','2026-12-10 16:55:34'),
(237,'comuna',2,'nombre','pt','Antuco','auto','2026-12-10 16:55:35','2026-12-10 16:55:35'),
(238,'comuna',3,'nombre','pt','arte de arremeço tipo campânula','auto','2026-12-10 16:55:37','2026-12-10 16:55:37'),
(239,'comuna',4,'nombre','pt','Laja','auto','2026-12-10 16:55:38','2026-12-10 16:55:38'),
(240,'comuna',1,'nombre','pt','Los Angeles','auto','2026-12-10 16:55:39','2026-12-10 16:55:39'),
(241,'comuna',5,'nombre','pt','Cobertura morta','auto','2026-12-10 16:55:40','2026-12-10 16:55:40'),
(242,'comuna',6,'nombre','pt','Nascimento','auto','2026-12-10 16:55:41','2026-12-10 16:55:41'),
(243,'comuna',7,'nombre','pt','Negrete','auto','2026-12-10 16:55:42','2026-12-10 16:55:42'),
(244,'comuna',8,'nombre','pt','Quilaco','auto','2026-12-10 16:55:43','2026-12-10 16:55:43'),
(245,'comuna',9,'nombre','pt','Quilleco','auto','2026-12-10 16:55:45','2026-12-10 16:55:45'),
(246,'comuna',10,'nombre','pt','São Rosendo','auto','2026-12-10 16:55:46','2026-12-10 16:55:46'),
(247,'comuna',11,'nombre','pt','Santa Bárbara','auto','2026-12-10 16:55:48','2026-12-10 16:55:48'),
(248,'comuna',12,'nombre','pt','Tucapel','auto','2026-12-10 16:55:49','2026-12-10 16:55:49'),
(249,'comuna',13,'nombre','pt','Yumbel','auto','2026-12-10 16:55:50','2026-12-10 16:55:50'),
(250,'pagina_contenido',1,'titulo','pt','O que levar para uma trilha no Biobío','auto','2026-12-10 16:55:52','2026-12-10 16:55:52'),
(251,'pagina_contenido',1,'resumen','pt','Uma lista curta e honesta para que a primeira saída para a cordilheira não pegue você desprevenido.','auto','2026-12-10 16:55:53','2026-12-10 16:55:53'),
(252,'pagina_contenido',1,'cuerpo','pt','O clima em Biobío muda em questão de horas, por isso a regra de ouro é usar camadas de roupas.\n\nLeve sempre água extra, um corta-vento, protetor solar e algo para comer com açúcar. O calçado é mais importante do que as roupas: tênis com uma boa sola evitam a maioria dos escorregões.\n\nE o mais importante: avise alguém por onde você vai caminhar e a que horas pretende voltar.','auto','2026-12-10 16:55:55','2026-12-10 16:55:55'),
(253,'pagina_contenido',2,'titulo','pt','Alta temporada: por que é aconselhável reservar com antecedência','auto','2026-12-10 16:55:56','2026-12-10 16:55:56'),
(254,'pagina_contenido',2,'resumen','pt','Entre janeiro e fevereiro, os chalés do sul se esgotam rapidamente. Vamos explicar como garantir sua vaga.','auto','2026-12-10 16:55:57','2026-12-10 16:55:57'),
(255,'pagina_contenido',2,'cuerpo','pt','Todo verão acontece a mesma coisa: as melhores experiências se esgotam semanas antes.\n\nNo BioTour, você reserva diretamente com o empreendedor, sem comissões envolvidas, portanto, o preço que você vê é o preço que você paga. Se você já tiver datas, deixe sua solicitação e o anfitrião confirmará a disponibilidade.','auto','2026-12-10 16:55:59','2026-12-10 16:55:59'),
(256,'pagina_contenido',3,'titulo','pt','Salto del Laja em um fim de semana','auto','2026-12-10 16:56:00','2026-12-10 16:56:00'),
(257,'pagina_contenido',3,'resumen','pt','Dois dias para conhecer uma das cachoeiras mais famosas da região, sem pressa.','auto','2026-12-10 16:56:02','2026-12-10 16:56:02'),
(258,'ui',0,'788b9204000989be38592a89437decf0','en','(optional)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(259,'ui',0,'bc91c7ef5aaca45b7ebf2020fb925f27','en','(valid only on cabins)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(260,'ui',0,'b09899a436dde61b3445c211a9f3216a','en','30 days','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(261,'ui',0,'4eeaa025c1c0c00e8620e4dfd0e00e13','en','To pay','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(262,'ui',0,'ab31118213a4d71803d54bc363b8bf46','en','Sign in to see the experience photos and book.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(263,'ui',0,'56abce165639a23efca22228d0584e32','en','I accept the','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(264,'ui',0,'ca49d6ff0b13ddea1e094ce3420b279d','en','Active','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(265,'ui',0,'75d0f234e722f37608dc683415c7d4dd','en','Featured active','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(266,'ui',0,'f4e6596b9bd990b5c144391cbfba1a57','en','Active under review','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(267,'ui',0,'c8db23aa9f603afe7a90533e19397c70','en','Add experiences from their pages to build your trip.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(268,'ui',0,'1c0796bb6b9ec4219dc8f63696dc6318','en','Add to cart','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(269,'ui',0,'5cccd8638fee19129acf3c7d204b0566','en','When we confirm your request we permanently delete your account, your profile data and preferences, and the link to your Facebook or Google account. We do not keep your personal information, except what the law requires us to retain (for example, accounting or security records), which is kept for a limited time and then deleted.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(270,'ui',0,'7cb42facd4bb7902f05124aaad6c51f9','en','By submitting, BioTour will use this data only to contact you.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(272,'ui',0,'1d4a5c8161dd14ef477927a42af874e9','en','When you book you receive a','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(273,'ui',0,'6209db2aad9e8413b4ac87be1433c9a0','en','Aligned with Law 19.628 and Law 21.719 (Chile).','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(274,'ui',0,'73913b1d329845553dcde5ef3e4ebfbd','en','Last name','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(275,'ui',0,'f0ed2dc3460afc54a4dc243009b3e282','en','Apply','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(276,'ui',0,'d5aa43d869d9d7f981afa7cca2de72fa','en','Let\'s build your ideal plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(277,'ui',0,'3948152877a73e0cb4b1dc71b3276a1a','en','No experiences published yet.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(278,'ui',0,'e7ddbf464c3914a4a826bb086b834cc9','en','No posts yet in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(279,'ui',0,'3ce724e81f9f58d48f4a5efad88275bb','en','Below','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(280,'ui',0,'f65b72614504f4bbef490522b60fb26e','en','BioTour connects travelers with tourism providers in the Biobío Region. For each party we prepared a specific document with their rights, obligations and conditions.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(282,'ui',0,'1d693a55a9af5dc5d443f80971a51555','en','BioTour is a quality tourism community. Businesses are ranked by the average rating from their travelers (membership standards):','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(283,'ui',0,'62675ecc24768ec3d5fbaad91ff805f6','en','BioTour manages them from the panel.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(284,'ui',0,'e0a202b44b2c95d45878626935bf3f17','en','BioTour validates the receipt and confirms your booking.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(285,'ui',0,'113f74280bedb6175d4537bb4270b63c','en','Search','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(286,'ui',0,'9b3602f88d10dadecc43c783f73cff26','en','Search experiences','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(287,'ui',0,'430a662507f53bbbae42dcefe399e170','en','Cancel and go back to plans','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(288,'ui',0,'14a529a366fe1946b087b0797cdfa9a0','en','Qty.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(289,'ui',0,'bdc258155aa6f9536fd10763dd6de670','en','Near me','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(290,'ui',0,'97c1ddf15b280eba3e00fc7fcd55672f','en','City','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(293,'ui',0,'2a1b3d7e731155c16bc12ef45fd93ac5','en','Share your location to sort experiences by distance.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(294,'ui',0,'9ab13ff2f1ad88ef9e7740cbc3c60c38','en','Share this experience','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(295,'ui',0,'5948e72890c7cd9fc6d2f1d230ca98bf','en','Commitment to quality','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(296,'ui',0,'221c41f9b8e1d37909a317e64512dcd9','en','Municipality','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(297,'ui',0,'470b12eb8b5f3ffcacdaa1070c4dda58','en','Membership condition:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(299,'ui',0,'784ce43d9ca663809c80133269c05bd3','en','Confirm booking','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(300,'ui',0,'fcd3625e321aa09c17fd7558093a9415','en','Consent','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(301,'ui',0,'30718fdf2ccf98fd5ba4781075debd4d','en','Ask on WhatsApp','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(302,'ui',0,'0a25e3680d265c53368dde50f60c925f','en','Contact','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(303,'ui',0,'607fef2d963b53bcc761c49f7e7006e0','en','Direct contact:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(304,'ui',0,'20d540ff1ae42edca2f40b5fc19655d3','en','Continue to payment','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(305,'ui',0,'6e7bc035c10d6d628e9067ae9b034d41','en','Password','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(306,'ui',0,'9481d6d5282e6427e18f796dd9fde443','en','Contact us','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(307,'ui',0,'cfd782c61eed194560b5e55b66b631fc','en','Let\'s talk','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(308,'ui',0,'597b56e53847cd6a4712ac183f61fa68','en','Cookies','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(309,'ui',0,'b2f998c8399925a8d4be47729107ea11','en','You arrange payment with the business and send the receipt.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(310,'ui',0,'e3de83bd816f388dc1a6a0636f9c834e','en','Copy link','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(311,'ui',0,'fd210deff03285afce6b835f6dc495e1','en','Email','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(312,'ui',0,'f04c54105510249e49af8b509e3f7a42','en','Email address','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(313,'ui',0,'4dc1306f597376f0edd1bad8a9248a02','en','Create account','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(314,'ui',0,'7730702de8c753e3837551fa4bd21e31','en','Any experience','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(315,'ui',0,'8120054050d1da464a6b2d3887d49bab','en','Coupon','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(316,'ui',0,'d7e2b071756bfcc45b64b89616ddccb8','en','Tell us about your business','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(317,'ui',0,'b80df63e21b1a5e86dd4f1bf9aee16a8','en','Coupon code','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(318,'ui',0,'d97088f14d2c403c7634c915b553886c','en','How to book, direct bank-transfer payments, cancellation policies, ratings and your consumer rights.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(319,'ui',0,'cb5477e9eddc80bd471b6050cb3d7bf6','en','How to request deletion','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(320,'ui',0,'0c843d146e5032394574cc2eda1b77c4','en','Data we process','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(321,'ui',0,'7b46ec7a3bbb92ce8b5de82f3fc1484e','en','I declare that I have read and understood BioTour\'s quality standards and membership conditions.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(322,'ui',0,'be208e9d991d25d50de63b05ffc383be','en','Discount (cabins)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(323,'ui',0,'fdf5fb8f4848cb1c74a2f912ff23fa4a','en','Coupon discount','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(324,'ui',0,'9a360f601520ed4ac4b189653639b9cd','en','From','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(325,'ui',0,'3245727ab0d8d29649708aa0ee3121d6','en','Highlights of the week','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(326,'ui',0,'8139221559218983c5f59abfd58f02e5','en','Destinations','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(327,'ui',0,'7171d87508532d6b949f030b78fae269','en','Your booking details','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(330,'ui',0,'d68470ebeffda63e0bc11cad3c33802f','en','Contact always stays within BioTour.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(331,'ui',0,'9373950731d7a9dc5d569323bcc2992c','en','The business contact and exact address are shown once the booking is confirmed and paid.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(332,'ui',0,'a500e3877cc6577b3e78f37f6f646f0a','en','Payment for each experience is arranged directly with the business by bank transfer, and BioTour validates the receipt.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(333,'ui',0,'109a53dceea4649cb156a63282bcc12b','en','The total is for reference. Payment is arranged when booking each experience (transfer validated by BioTour).','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(335,'ui',0,'6421d8a347ca8929538560dd8261f210','en','Chosen based on your interests. Adjust them in your account anytime.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(336,'ui',0,'df2cafc5f6fae729a2e6a7e3f2c08814','en','Choose your municipality...','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(337,'ui',0,'6d467e1d8a9156b5cf72ce80e9c0a505','en','Choose your dates and how many people. Your request will be sent to the host for approval.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(338,'ui',0,'1e1541bd84ade2bd9dcda002f182fc5d','en','Choose a password of at least 8 characters.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(339,'ui',0,'c2d52188f037412bed2462b436658b27','en','Data deletion','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(340,'ui',0,'ab832ba053b6878f31b515290f4f20da','en','Delete my data','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(341,'ui',0,'dcd80ecdb5ac05a9ee886580fe639ce3','en','Grow with us','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(342,'ui',0,'8d5b54bc47225a924037b82ad6379d36','en','Businesses','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(343,'ui',0,'d9b669fae555fe415dfe19dbe55bf31e','en','Business','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(344,'ui',0,'e3600847c3199cc044739b31fc970590','en','At BioTour you can request the deletion of your account and the personal data associated with it, including data obtained when signing in with Facebook or Google.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(345,'ui',0,'3f3466455aa2fd35590b91ac47fbcaed','en','Got it','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(346,'ui',0,'3e2b838cab38569b61168653b301e304','en','Check-in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(347,'ui',0,'b687c67a2bfd3c4c97d9eb37450909e5','en','Sign in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(348,'ui',0,'30cc00aea30ec70b7c1292b6458181c0','en','Send','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(349,'ui',0,'b3c4123420637dbbbc859c8c9280c103','en','Send instructions','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(350,'ui',0,'879f3de3716153d8459db779fe256b3e','en','Send request','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(351,'ui',0,'d6d5e1f3bf9880ce1705223fe765b44e','en','Those dates are already booked. Choose another available range.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(352,'ui',0,'05da47e73bb7ad0794b74a700cc647c5','en','Write to us from the','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(353,'ui',0,'e3d52594c1ac9d9733a97622092eed83','en','This is a','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(354,'ui',0,'3830d6e110f45308c745574fa2c2b477','en','This page meets the \"data deletion instructions\" requirement of Facebook Login, and is governed by our','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(355,'ui',0,'09e111df2cbbb891fd6564c802e25693','en','We are adding experiences in this municipality. Today BioTour operates in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(356,'ui',0,'c4ea6b660d62e7ef54d21f97abe2d82f','en','These documents are governed by Chilean law (Consumer Law 19.496 and Personal Data Law 21.719) and do not limit the consumer\'s inalienable rights. Have questions?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(357,'ui',0,'78cbc373ab909b583831afaa923fd718','en','You are subscribing to','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(358,'ui',0,'eda39615cbda9a3259e3b187f467ab85','en','Experiences nearby in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(359,'ui',0,'bd68ef94232487a6791565c172dada05','en','Experiences sorted by distance from your current location.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(360,'ui',0,'1c68bf7409a298ea97b4f7f58650eba3','en','Explore the municipalities where BioTour has experiences, lodging and dining. Pick a destination to discover everything it offers.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(361,'ui',0,'daf0fb0ef613075310fc57da049c03d6','en','Explore by category','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(362,'ui',0,'84a44eeac45f26466502cd45479fb602','en','Explore by municipality','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(363,'ui',0,'c15078907e96ed958c1f492770a0a4a3','en','Explore experiences','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(364,'ui',0,'506e6f34e83962070200c31814d8b5ef','en','Unavailable dates:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(365,'ui',0,'75f3742076f09e9b7de0ae4c904cc00a','en','Profile photo','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(366,'ui',0,'ff21f105275940873be63f935477b6ad','en','Outside that window it stays under review.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(368,'ui',0,'890564f0d61b0acc2d3d90d440622072','en','Free','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(369,'ui',0,'5e3f1293fdcbf95ca9ecad47a2634a19','en','Save password','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(370,'ui',0,'4f5d0152bbd8c43e16f166c68fac9f0b','en','Talk to BioTour','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(371,'ui',0,'3ac951fa50bfee3a2c0b93c24bc4e713','en','To','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(372,'ui',0,'b5e035600703f99dd75c61e482227436','en','Grow your business','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(373,'ui',0,'bb882cad01336305cb6dfb69dddc463f','en','Guests','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(374,'ui',0,'900f75c0d0f624ca3ad3e18c427b084c','en','Sign in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(375,'ui',0,'2eea080f348d1e398b038b37aa3f1a10','en','Sign in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(376,'ui',0,'bf89f6756d11a04ddc3bbac67a272020','en','Home','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(377,'ui',0,'bedd9dea4d67e10308076df4a2fdd515','en','The exact location is revealed when the booking is confirmed and paid.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(378,'ui',0,'779a4d6d6627d31357664154ae848eca','en','Read document','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(379,'ui',0,'f49b2c281d3858f06110dfeb30eb4246','en','Deadlines are calculated from the start of the service.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(380,'ui',0,'9c9cef977c9865fc44dd32eb6722f609','en','Places you can explore','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(382,'ui',0,'75e2b4b7c7508cb03290520400e1a423','en','Mid-range (up to $40,000)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(383,'ui',0,'2e39f6303b151efe944851343d399002','en','Payment method','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(384,'ui',0,'6ebc36e7e20a77e5b4ccd3a35f63c1d2','en','Message','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(385,'ui',0,'deb5dab2410ed4004a8f32e2c7571992','en','Monthly','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(386,'ui',0,'a3fc61cf158682dc351204abe1c07558','en','My business panel','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(388,'ui',0,'3a49e1609c64f42a0ae9c17422336f1c','en','See the featured experiences of the week.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(389,'ui',0,'6cbd7f531dac9807ad3e15017b4168a4','en','My bookings','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(390,'ui',0,'8fd8607ef613374bcece9eda74c25eff','en','Demo mode · simulated payment','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(391,'ui',0,'edad6d2cb9461ad46e3b42a9254c20b9','en','Show your Biobío tourism business to those visiting the region. Leave us your details and we will contact you to activate your account.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(392,'ui',0,'39b6ae0cd1ae1a34f941576d91e91eea','en','More visibility, more bookings and more visitors for your Biobío business. You can upgrade your plan anytime.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(393,'ui',0,'f9f4118e9a7f288826dc1a8699deac92','en','Maximum','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(394,'ui',0,'44db77a9d83973a83b8a995a8fa84c6e','en','Date of birth','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(395,'ui',0,'f9510cd6e02921a447a9209949f0fe50','en','Not available','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(396,'ui',0,'cdc95d6548ab97e9681d423c7e425352','en','Not available right now','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(397,'ui',0,'2f1451d969ac77cf293cfd9fd79e8282','en','Not available right now. Ask us on WhatsApp.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(399,'ui',0,'4777bbaaa0aebe104606b77947d0e22d','en','Name','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(400,'ui',0,'75c40b07caa0042c2cdb09cc6badc9d4','en','Business name','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(401,'ui',0,'ed48f357e46f70f11485ab48b1d74ce5','en','First name','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(402,'ui',0,'02e5148baf3fddb3a451d2d047f9e4a6','en','New password','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(403,'ui',0,'73fa04be34aef055a1c1706edd6daba9','en','New','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(404,'ui',0,'c71df874ca03c1498f0f42731f514367','en','New on BioTour','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(405,'ui',0,'e3871721bed7a0c3f44498da965dbba0','en','Or from the','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(406,'ui',0,'c8e6ef92a48507bc586d5b1e294be534','en','Sort','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(407,'ui',0,'43c9e7fbc4cd5cd6bdb129b86fe38d67','en','Other channels','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(408,'ui',0,'cc5b5a397d5b4c462fc9eec714914c00','en','Pay','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(409,'ui',0,'a851badb347d6644278a5eba3045467e','en','Pay with Mercado Pago','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(410,'ui',0,'0d2314a45139ace9caaee6c8f334a6cb','en','Protected payment. BioTour does not store your card details.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(412,'ui',0,'a66915ad24228acfd10fd037a5177de5','en','For questions about your personal data, write to us through the','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(413,'ui',0,'e91a5a49c8e675c2bb86df087f62419b','en','Country of origin','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(414,'ui',0,'d4e50a9ea2253c9f06bc6bd451fb3a2c','en','People','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(415,'ui',0,'0b6cbdf7ad2928078f1600a3e8979485','en','Plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(416,'ui',0,'ef38b74cc71bc77007323cd56c9e8b70','en','Current plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(417,'ui',0,'97d45027263ec3c55d78d4d3339ac4db','en','Commission-free subscription plans, service publishing, booking management, quality standards and membership on the platform.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(418,'ui',0,'41c25bedbe24662374caaf91a4bc842a','en','Plans for small businesses','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(419,'ui',0,'0672c5de89886ca3d350024408c5891a','en','Plans with no booking commission: you receive 100% of the value of your bookings. Your business is approved by the BioTour team before going live. Benefits and prices may change.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(420,'ui',0,'1f9a742498579ee5ec2efe6abdd80764','en','Plan your trip','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(421,'ui',0,'d45661efb6be431021ff846f95b7ac5b','en','Timeframe','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(423,'ui',0,'d40d34af0c377e15294d74f61f9fff4f','en','Cancellation policy:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(424,'ui',0,'db9d1291efc05e84721b62a85e526f48','en','Privacy policy','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(425,'ui',0,'d40aed93a8d7d8805ac62d39e0d66377','en','Price: high to low','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(426,'ui',0,'61f344b966323a7c5ac9a74ddf7828a8','en','Price: low to high','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(427,'ui',0,'cb4220d5f64eafbfdf8f294a4c2d8ea8','en','We process the request and confirm deletion within a maximum of','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(428,'ui',0,'2c95e62ac277a75a29f68d34cf0d8685','en','Coming soon on social media.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(429,'ui',0,'c97c9097e52ca784bae110faeda8491a','en','We will publish our destinations soon.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(430,'ui',0,'3e8c85faeddf890846b5675f068539cd','en','We will publish our plans for small businesses soon.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(432,'ui',0,'2441c8d2951715fb9503bc4194be58aa','en','Coming soon','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(433,'ui',0,'fe7a98ab818ec736be41285248a14c05','en','Publish lodging','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(435,'ui',0,'6165355f512c97039ea8debb6dc68fc4','en','About us','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(436,'ui',0,'106c29721ce8fdedb6575a8059a9129b','en','I want this plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(437,'ui',0,'1adb9f9b212f9a61c3ca4715869ea1d3','en','I want to receive news and offers by email.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(438,'ui',0,'f46b3218fb60a330a700c675596ac0e0','en','Remove','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(439,'ui',0,'6f3676f90e02755e5e6bf556c2aa6148','en','What we delete','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(440,'ui',0,'c8c31db9ffa9057f0214a37cc4e400b2','en','What you offer, where it is, who it is for...','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(444,'ui',0,'c416dfb596e40ce42ebc482c2f4a670c','en','We collect the minimum data needed: name, email and phone (optional) to manage your account and bookings.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(445,'ui',0,'341ae7cd8314117daf542f2311d0dd35','en','Reset password','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(446,'ui',0,'983e188d47ba3bb06a82a6d89b4bca00','en','Reference','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(447,'ui',0,'d41bc83725edeee26dee24af6abd3c53','en','Register for free to see the photos','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(448,'ui',0,'e4da0e0835568b4402c81357650e457c','en','Clear rules, trust for everyone','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(449,'ui',0,'d2bdcccf2fffb557c68bc23c18443081','en','Register for free to see the experience photos.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(450,'ui',0,'83e7fcc44bd0e41b6fe64eb1bffc1563','en','Relevance','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(451,'ui',0,'ef52166e7d8b75fd1771e1eb4d3c00fa','en','Repeat','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(453,'ui',0,'b08043d8a2a4fa882050ca23073c9f58','en','Book each experience with its button.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(454,'ui',0,'e88a01544c8adeb4344d27ae0b6443de','en','Book now','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(455,'ui',0,'d0a88c8c27a434d56d18c675b741c646','en','Book lodging','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(456,'ui',0,'704a7dab35fc079e437629b5aa442ec3','en','Book this experience','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(457,'ui',0,'8f24c7929f1ed7fc7a81930e2404313b','en','Answer 5 questions and we recommend experiences based on what you want.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(459,'ui',0,'8332fbec31ac4a3cd9d819230e7a6087','en','Summary','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(460,'ui',0,'61035c1813cc288c16c5624d35479004','en','Payment summary','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(461,'ui',0,'ec370bd7a5025729def521ddf2357987','en','Check your inbox and your spam folder.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(462,'ui',0,'326aabb4cc49a35d10d8e6a1fb599652','en','Check-out','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(463,'ui',0,'0ea9136784579d165556ab8c891b9e93','en','Keep exploring','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(464,'ui',0,'0eccfe309366d289ed1ffab9930e7d9c','en','Amenities','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(465,'ui',0,'7c6a196ad2058626fb3056e8a6367404','en','If you signed in with Facebook','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(467,'ui',0,'3787c87a5a1107977bd1762b0541c196','en','Without artificial intelligence','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(469,'ui',0,'bb93200e820b1280259fa089508e3be7','en','No preference','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(470,'ui',0,'7de18473a25ca957f1d2f080910cada1','en','No amenities listed.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(471,'ui',0,'ffb6656dc6700064d940263b3551dcca','en','About this experience','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(472,'ui',0,'a1a3270f1561dc8b5949de3d14e69373','en','Request this plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(473,'ui',0,'2194aaec8cc7086ab0e93f74547e5f53','en','Subtotal','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(474,'ui',0,'729ed57e4c6753798ceecf9a7bf911f1','en','Suggestions for you','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(475,'ui',0,'63d9018b04bdc817b667ba63fc15a72e','en','Add your business','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(476,'ui',0,'3f11479d1399bdf391d0670f2bbe0215','en','Add your business to BioTour','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(477,'ui',0,'cb19632101313f328c0dc41eb13a7771','en','Suspension*','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(478,'ui',0,'942f5a62064b6639f0170276ff16ce89','en','You can also remove BioTour access directly from Facebook, under','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(479,'ui',0,'82c7f4f532ea96f0d41bbb9e3c70b949','en','We will email you instructions to create a new one.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(480,'ui',0,'d091ea99b6d16d3456d1ac7312417f6c','en','Phone','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(481,'ui',0,'72f0e622944b42fd22bd1b4e41734915','en','Phone / WhatsApp','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(482,'ui',0,'ac3b18c12f224d7267701877ab1fa042','en','Whole province','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(483,'ui',0,'1a49cf87992f805cc3f0e2ed8cd8e651','en','All categories','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(484,'ui',0,'96b0141273eabab320119c467cdcaf17','en','Total','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(485,'ui',0,'79ab4e8bfad7c0af7da4750234851e82','en','Estimated total','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(486,'ui',0,'05683cfbc21f0dc80996bc5fe3a6476a','en','Your cart','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(487,'ui',0,'76f18f6d5032612cfcfbbaa51363a457','en','Your cart is empty.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(488,'ui',0,'d23080e9e7281298ab6afa14a44d5386','en','Your password','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(489,'ui',0,'a76e4ef3db475312392e0f524ae6d452','en','Your plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(490,'ui',0,'0d84e2ce30d45ff358da4df7717558f6','en','Your trip plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(491,'ui',0,'0ba9f22e4a907ecb3ea70c873d85323d','en','Your location is not stored.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(492,'ui',0,'f500606c84d56e4fe2fad44cd56f9f98','en','Terms for businesses','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(493,'ui',0,'efed17e98fd77feafbd9e7e7685520cc','en','Terms for travelers','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(494,'ui',0,'25da768ce4934e5e82ac6650e89e0767','en','Terms and conditions','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(498,'ui',0,'3d655db2bb900b66066a8983138e010b','en','We use only essential cookies for the site to work (session and security).','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(500,'ui',0,'5db23dd38eb1fc00f69aa2d5fc9f7e78','en','Use my location','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(501,'ui',0,'abd0cfe49eb396ce1a126436c3c493c4','en','Empty','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(502,'ui',0,'31239533e3982d60b8b5c8801c2a8ac2','en','Validation:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(503,'ui',0,'862fa4aeaf78f5d8d93612ed3a2fe631','en','See','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(504,'ui',0,'37916d01178d16d8e9bfaee6af882194','en','See conditions','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(505,'ui',0,'1e60b54386bc2c94b9f75431a4ce7fc6','en','See highlights','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(507,'ui',0,'0aa7c6ea5acf5978092c4e5bbe8ee9fe','en','See the area on Google Maps','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(508,'ui',0,'691ffed8543ba54a62c66700a3c26f00','en','See plans','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(509,'ui',0,'6ea497c4c9221d70a256ccd550bf7a7f','en','See recommendations','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(510,'ui',0,'62f41d6908fa9dd95d03edd89209c4b6','en','See all','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(511,'ui',0,'34b6cd75171affba6957e308dcbd92be','en','Version','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(512,'ui',0,'cf67974c997c216c02faad68dc719042','en','Version 1.0 · Last updated:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(513,'ui',0,'9f647eb8645f3d685802847aaf353a88','en','Travelers','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(514,'ui',0,'525b1a32085246f196af0c3ea9f8e74f','en','Start over','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(515,'ui',0,'94178ec19340f0e53fb4b18817e21d02','en','Back to exploring','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(516,'ui',0,'4dc1d388e70b768f5f7b2839af911946','en','Back to sign in','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(517,'ui',0,'0e5afa03736c399a6ad5fed88d60e59b','en','Back to cart','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(518,'ui',0,'44b74407d7362a6c865502b0a11d13ca','en','Come back soon.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(519,'ui',0,'fc60d6b691a7689cbacf7220448e758a','en','applied to cabins.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(520,'ui',0,'0d87b5c76b4c480a107b621cc67f469d','en','contact','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(521,'ui',0,'dab0e9a710a1aa6ef62ba876d4ac08e4','en','email you used to create your account','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(522,'ui',0,'70b1a313e1847a86c817d79b57d2f95e','en','from when we verify your identity.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(525,'ui',0,'f43692ff314bb2450cfc0c743bd2534e','en','experience(s)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(526,'ui',0,'8d7f121b5d77f48f8151152bd6ad9408','en','up to','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(527,'ui',0,'e7b6ef738c85878fd10c833dd159a301','en','with the subject','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(528,'ui',0,'21963b604d804a4d8ef2c8a23b9e766b','en','businesses with an average rating below 3.0 ★ and at least 5 verified reviews are suspended; reinstatement is subject to review after a minimum of 30 days from the suspension. You can review the details in the','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(529,'ui',0,'d2db8a610f8c7c0785d2d92a6e8c450e','en','month','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(530,'ui',0,'dbf5c476f31af50bac010421dd9d810c','en','is not stored','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(531,'ui',0,'adbaf9104402ec96e07ecbe74a11c148','en','night(s)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(532,'ui',0,'a8bf1d97bb20c4d1eaee375166bfe73d','en','or continue with','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(533,'ui',0,'36a621166ad019768dbae937af8697ed','en','or sign up with','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(534,'ui',0,'286fde090329818b91a0bdecee5277ef','en','contact page','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(535,'ui',0,'201e2c6c64ec5a6aa377700e669050fb','en','confirmation keyword','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(536,'ui',0,'20bbd1891b13611ce6d549e8e0c9aa9c','en','for the demo: no real charge is made and no card details are requested. On confirming, your plan is activated and the sale is recorded.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(537,'ui',0,'83d3d8e831f119b5008c9806cb1926e8','en','ppl.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(538,'ui',0,'d8af958f6acea2481776640f9f952154','en','person(s)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(539,'ui',0,'7fa686506d1b18330762c7a3b7801c99','en','people','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(540,'ui',0,'e0a6a5480eebd318160269c8e1f1cf8f','en','monthly plan','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(542,'ui',0,'53523e48287e2755e982d5ea7c65cd1c','en','privacy policy','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(543,'ui',0,'13b20f8f05d5fd59ae633282664757f5','en','through any of these channels:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(544,'ui',0,'63b36b77ac13162f9a5858f80503459b','en','review(s)','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(545,'ui',0,'3b1173314ff32c5f2fbe4c00cb44f7b8','en','selecting BioTour and removing it. That revokes access; to delete your account and data at BioTour, please still send us the request through the channels above.','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(546,'ui',0,'f0f01183a15f34b011e0b504be93f002','en','simulated gateway','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(547,'ui',0,'ff507f79d42945cf14fb7329f54f4ac0','en','out of 5','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(548,'ui',0,'98753048288b13670e206c3c52e84d6f','en','terms for businesses','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(549,'ui',0,'a693cfa1a8581ef4c05bd358b4d4e7d4','en','When?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(550,'ui',0,'66202188f178cb9de886335d9cbd154a','en','How many?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(551,'ui',0,'b40027af2eeb295aef17c188ff60a752','en','How do you pay?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(553,'ui',0,'771176eaafa4596ee05d7616cb6b571f','en','Forgot your password?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(554,'ui',0,'6f67ae6753e045220715b92aa3351eca','en','Budget per person?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(555,'ui',0,'e79a60651eb41a6502bdc470f83a10f6','en','What are you looking for?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(557,'ui',0,'45a0070ddf2f938610a7cac3af7eb79d','en','Not sure which plan suits you?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(558,'ui',0,'be16eb4d6b622c6ab21f7f1a199f92c9','en','Empty the cart?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(559,'ui',0,'7e833c81be67a08ed59f3db0770b5952','en','Already have an account?','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(560,'ui',0,'9371a4ee9d14a805b0179cbdbfd9c5da','en','Last updated:','manual','2026-12-10 17:42:34','2026-12-14 23:00:11'),
(578,'ui',0,'8e406feab23e1239a50b0d329b0754fb','en','person','manual','2026-12-11 16:09:42','2026-12-14 23:00:11'),
(579,'ui',0,'a60142eaf28c77df8aba656a0570b156','en','night','manual','2026-12-11 16:09:42','2026-12-14 23:00:11'),
(580,'ui',0,'fb7dddaaa775c08260ea266232b48dee','en','Currency','manual','2026-12-11 16:11:34','2026-12-14 23:00:11'),
(585,'ui',0,'68558f54ac7819d56150b2b5a9d22246','en','Tax status','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(586,'ui',0,'3b42fc8ff1d0ac650fb179303c0c6578','en','By law (SII Circular No. 38/2025), platforms like BioTour must record your tax status. Choose the one that applies:','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(587,'ui',0,'9470019b4abee5c5c7ef58cad2861f81','en','Company (I have a company tax ID)','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(589,'ui',0,'d83df82856787d2c8dd8008fe33fc758','en','I have not registered business activity yet','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(590,'ui',0,'70d8f44485009076523607ed0a4fda18','en','Tax ID (RUT)','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(591,'ui',0,'9977be869968253ec93f5c649256f0b4','en','Business activity','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(592,'ui',0,'4a6efd9db8175d143cbb782185065dcf','en','Proof of business registration (PDF, optional)','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(593,'ui',0,'654f0596af5fcf8f71191afaeb98fd68','en','You can download it from Mi SII. It helps us validate your account faster.','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(594,'ui',0,'a66185efe3fc80f6bfb4b48a6beea2ac','en','To publish on BioTour you need to register your business activity with the SII (it is free and can be just for sales and service receipts). We help you do it during your free trial.','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(595,'ui',0,'d478e02ca0bc42f27e9fe6c7f48a99a0','en','Register activity with the SII','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(596,'ui',0,'5d0e0109a7732a10f497a356fd2ee8f5','en','Tu Empresa en un Día','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(597,'ui',0,'1cf102ba6745a234a91edece48e28938','en','BioTour reports to the SII, where applicable, providers who declare they have not registered business activity (Law 21.713).','manual','2026-12-11 16:24:24','2026-12-14 23:00:11'),
(598,'ui',0,'649837808e0894982a675fa8a4c55bc6','en','Company name / legal name','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(599,'ui',0,'24eb255c86f1ca32267cde5ff4acbe68','en','Category','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(600,'ui',0,'e877f3f06a2868e40d261b8d41ceaabe','en','Choose a category...','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(601,'ui',0,'60d2214fb05d138a39ae4fdbe3a3eb7b','en','Address','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(602,'ui',0,'4de813b26c7cae74abfd15d64eb72599','en','Street, number, area, municipality','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(603,'ui',0,'2694515ce154cb26c0cb3a987e1c01d6','en','Individual or company?','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(604,'ui',0,'fae03425040e32f63ef70044014f7555','en','Company (legal entity)','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(605,'ui',0,'12ba9fd7c3e020274a1501c1b5814c68','en','Individual','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(606,'ui',0,'c1b6488f10f51c14570c4b49591612c4','en','Legal representative','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(607,'ui',0,'a6d9565063e673e6c6f3c81855e5e720','en','Legal representative tax ID','manual','2026-12-14 23:00:11','2026-12-14 23:00:11'),
(608,'ui',0,'4ee5f816686553f4f3bc372be49f3745','en','Accessible','auto','2026-12-15 17:52:16','2026-12-15 17:52:16'),
(609,'ui',0,'2cff48fee136ee81d35f3e5a16d9f263','en','Air conditioning','auto','2026-12-15 17:52:19','2026-12-15 17:52:19'),
(610,'ui',0,'27c5cfe169d6a598443c41302833ceca','en','Breakfast','auto','2026-12-15 17:52:20','2026-12-15 17:52:20'),
(611,'ui',0,'4e3ee68cb8ef250584747a8787376ce6','en','Equipment','auto','2026-12-15 17:52:23','2026-12-15 17:52:23'),
(612,'ui',0,'4525e925e11ada1ae02bce9eb3a76679','en','Parking','auto','2026-12-15 17:52:25','2026-12-15 17:52:25'),
(613,'ui',0,'090f549a7ef145a57088aca0eee3b97c','en','Chimney','auto','2026-12-15 17:52:29','2026-12-15 17:52:29'),
(614,'ui',0,'0582bb5662408a1ad4f329f2f39e119f','en','Local guide','auto','2026-12-15 17:52:33','2026-12-15 17:52:33'),
(615,'ui',0,'5b8ff23ec891a4d35f0b5add8b42c12e','en','Pet friendly','auto','2026-12-15 17:52:37','2026-12-15 17:52:37'),
(616,'ui',0,'6568026eb3bf3fa233b576b5ab00b1a5','en','BBQ Facilities','auto','2026-12-15 17:52:38','2026-12-15 17:52:38'),
(617,'ui',0,'8ddd9fefa91e1a4468ea4c7881bcc122','en','Jar','auto','2026-12-15 17:52:40','2026-12-15 17:52:40'),
(618,'ui',0,'d58a4a08fbb7e7d5d762ccda14e78303','en','Transfer','auto','2026-12-15 17:52:43','2026-12-15 17:52:43'),
(619,'ui',0,'dcdf2ad5ef00ab2fdc8b67c7b0fbbe28','en','River view','auto','2026-12-15 17:52:45','2026-12-15 17:52:45'),
(620,'ui',0,'dbbd91fb2aed7056f4aeac45a5452357','en','WiFi','auto','2026-12-15 17:52:46','2026-12-15 17:52:46'),
(623,'ui',0,'5ceddb378eec4c727001682f56298aec','en','Mountain','auto','2026-12-15 17:52:56','2026-12-15 17:52:56'),
(624,'ui',0,'902c2690f4d6bc8e92ba9f3a376a4901','en','Experiences in the Mountain category','auto','2026-12-15 17:52:59','2026-12-15 17:52:59'),
(625,'ui',0,'d63539b1281e80c18b312434d517f3c8','en','Snow','auto','2026-12-15 17:53:02','2026-12-15 17:53:02'),
(626,'ui',0,'843b3a698b2ef4cc8a1df0c5c4b24ba9','en','Experiences in the Snow category','auto','2026-12-15 17:53:05','2026-12-15 17:53:05'),
(627,'ui',0,'3be80a5636b81dce57b1ae987b75476b','en','Beaches','auto','2026-12-15 17:53:07','2026-12-15 17:53:07'),
(628,'ui',0,'15a0517ec08fb16a63f703f9e5c6c633','en','Experiences in the Beaches category','auto','2026-12-15 17:53:09','2026-12-15 17:53:09'),
(629,'ui',0,'61c343a4d7197eea001770a5bff9c33f','en','Trekking','auto','2026-12-15 17:53:12','2026-12-15 17:53:12'),
(630,'ui',0,'b1614c68cfbac9d3b5b8f21b6fc81883','en','Experiences in the Trekking category','auto','2026-12-15 17:53:16','2026-12-15 17:53:16'),
(631,'ui',0,'5a1fc463e3dd28ba7de6fff5f4cbc8c3','en','Hot spring','auto','2026-12-15 17:53:18','2026-12-15 17:53:18'),
(632,'ui',0,'45211e884db9714b062d933cfcd5a3e9','en','Experiences in the Hot Springs category','auto','2026-12-15 17:53:20','2026-12-15 17:53:20'),
(633,'ui',0,'6a206e253efbf80082ec1f075aa09f80','en','Viñas','auto','2026-12-15 17:53:24','2026-12-15 17:53:24'),
(634,'ui',0,'1e388a804b38cca1726475858013be6a','en','Experiences in the Vineyards category','auto','2026-12-15 17:53:28','2026-12-15 17:53:28'),
(637,'ui',0,'a7e8cdae91be9ccada69ea0c0da5c26d','en','Culture','auto','2026-12-15 17:53:32','2026-12-15 17:53:32'),
(638,'ui',0,'b83108f27a18ff2c261a09ea504b4f6e','en','Experiences in the Culture category','auto','2026-12-15 17:53:34','2026-12-15 17:53:34'),
(639,'ui',0,'858646c63b9cff527d7f90df8abc7806','en','Adventure','auto','2026-12-15 17:53:35','2026-12-15 17:53:35'),
(640,'ui',0,'92a2409356df8f562a4aa16a12c43b91','en','Experiences in the Adventure category','auto','2026-12-15 17:53:38','2026-12-15 17:53:38'),
(641,'ui',0,'f2901a893d204f609b9d6d6b11a481b4','en','Relax','auto','2026-12-15 17:53:39','2026-12-15 17:53:39'),
(642,'ui',0,'1419d4ed7c0c4fc04c665d1bba9f3802','en','Experiences in the Relax category','auto','2026-12-15 17:53:41','2026-12-15 17:53:41'),
(643,'ui',0,'ad8482310b9373e41450daa44f772ce8','en','Experiences in the City category','auto','2026-12-15 17:53:43','2026-12-15 17:53:43'),
(644,'ui',0,'a80b4c72b9b4436270c29f2539cc259c','en','Family','auto','2026-12-15 17:53:45','2026-12-15 17:53:45'),
(645,'ui',0,'7430fe1310231f565f8443004fc04aff','en','Experiences in the Family category','auto','2026-12-15 17:53:47','2026-12-15 17:53:47'),
(646,'ui',0,'b0acc50eb53519d03e9b4bfc312b0390','en','Accommodation','auto','2026-12-15 17:53:48','2026-12-15 17:53:48'),
(647,'ui',0,'fd1448c11eebf34e25bb1081d68da1fa','en','Experiences in the Lodgings category','auto','2026-12-15 17:53:50','2026-12-15 17:53:50'),
(648,'ui',0,'f140ef9b1ec0b7e59f4978c3b1fed7e8','en','Experiences','auto','2026-12-15 17:53:51','2026-12-15 17:53:51'),
(649,'ui',0,'091ca50966d3c740080089bb8dbd5caa','en','Experiences in the Experiences category','auto','2026-12-15 17:53:53','2026-12-15 17:53:53'),
(650,'ui',0,'772dc0fd3b3be7ac75f1b6f7c8537477','en','Pool','auto','2026-12-15 17:53:54','2026-12-15 17:53:54'),
(651,'ui',0,'0a89dfbd000a79d44e03df329138a049','en','Experiences in the Pool category','auto','2026-12-15 17:53:56','2026-12-15 17:53:56'),
(652,'ui',0,'effd370207c7b5f558b3dbcbb65fe7c8','en','event hub','auto','2026-12-15 17:53:57','2026-12-15 17:53:57'),
(653,'ui',0,'01e95edabf9c1f970d92f48ffb2bfbfc','en','Experiences in the Event Center category','auto','2026-12-15 17:53:58','2026-12-15 17:53:58'),
(656,'ui',0,'bca33cdf5402c736666eff64c867f4d9','en','Antuco','auto','2026-12-15 17:54:02','2026-12-15 17:54:02'),
(657,'ui',0,'14251dd60bda8712dce74f9aa6872000','en','Experiences in the municipality of Antuco','auto','2026-12-15 17:54:04','2026-12-15 17:54:04'),
(658,'ui',0,'2663c4c27feef1c86d22b171bbaa280c','en','Cabrero','auto','2026-12-15 17:54:05','2026-12-15 17:54:05'),
(659,'ui',0,'74bdca676e37b64680f2cb34cb69dd2c','en','Experiences in the municipality of Cabrero','auto','2026-12-15 17:54:07','2026-12-15 17:54:07'),
(660,'ui',0,'50b55f623eec1e9b1f9b3a5111614ab3','en','Laja','auto','2026-12-15 17:54:08','2026-12-15 17:54:08'),
(661,'ui',0,'1ac6cd172a8ff7ea75212905243458d6','en','Experiences in the municipality of Laja','auto','2026-12-15 17:54:09','2026-12-15 17:54:09'),
(666,'ui',0,'ada9dc9c3e61c460cbe3e253a3dda55c','en','Experiences in the municipality of Nacimiento','auto','2026-12-15 17:54:17','2026-12-15 17:54:17'),
(667,'ui',0,'07f4b3f624c818ffada76e6b219fccf1','en','Negrete','auto','2026-12-15 17:54:19','2026-12-15 17:54:19'),
(668,'ui',0,'551df7e4c98b4be0cb21b428bb4e8904','en','Experiences in the municipality of Negrete','auto','2026-12-15 17:54:20','2026-12-15 17:54:20'),
(669,'ui',0,'c60ce91bba2fe981d8ce5e8e11f8f478','en','QUILACO','auto','2026-12-15 17:54:23','2026-12-15 17:54:23'),
(670,'ui',0,'dac200d530429ce7a130a8ed88aa8092','en','Experiences in the municipality of Quilaco','auto','2026-12-15 17:54:25','2026-12-15 17:54:25'),
(671,'ui',0,'8e2b3ae1b765020a53005d27ed2b442d','en','QUILLECO','auto','2026-12-15 17:54:26','2026-12-15 17:54:26'),
(672,'ui',0,'0432eb3b2a392187bfdeaa81621c3f3d','en','Experiences in the municipality of Quilleco','auto','2026-12-15 17:54:28','2026-12-15 17:54:28'),
(673,'ui',0,'ccd43610a59373442fa92b0453f8cc82','en','SAN ROSENDO','auto','2026-12-15 17:54:29','2026-12-15 17:54:29'),
(674,'ui',0,'594cad7a1998b149271acbded24bf97a','en','Experiences in the municipality of San Rosendo','auto','2026-12-15 17:54:31','2026-12-15 17:54:31'),
(677,'ui',0,'478ee67c827a5416ff9fe030c6cad970','en','TUCAPEL','auto','2026-12-15 17:54:34','2026-12-15 17:54:34'),
(678,'ui',0,'b9985baa1344b585b7c9d331be68de68','en','Experiences in the municipality of Tucapel','auto','2026-12-15 17:54:36','2026-12-15 17:54:36'),
(679,'ui',0,'22cfad4594e3a2dcddf33bdac769a833','en','Yumbel','auto','2026-12-15 17:54:37','2026-12-15 17:54:37'),
(680,'ui',0,'0decbf17f90b7f1be4e2f3ecdd5bddf1','en','Experiences in the municipality of Yumbel','auto','2026-12-15 17:54:38','2026-12-15 17:54:38'),
(681,'ui',0,'5ff2ef962c496bd308cfe76b4a4efa2e','en','Complete Profile','auto','2026-12-15 17:54:40','2026-12-15 17:54:40'),
(682,'ui',0,'821184096e2d06658bc54946fd10171c','en','photo gallery, description, amenities, and location.','auto','2026-12-15 17:54:41','2026-12-15 17:54:41'),
(683,'ui',0,'b967d2718dfe0df565563a0d4bcb7010','en','Manage your Reservations','auto','2026-12-15 17:54:42','2026-12-15 17:54:42'),
(684,'ui',0,'2c0f81033dd6ae7774aefbc2527c9ffa','en','Receive, confirm, and manage from your calendar.','auto','2026-12-15 17:54:44','2026-12-15 17:54:44'),
(685,'ui',0,'82f8c03a1054a6539899a9a04385c1f2','en','Increased visibility','auto','2026-12-15 17:54:45','2026-12-15 17:54:45'),
(686,'ui',0,'95fe08718c8bc44c1bfbc9dfa9337591','en','Become part of the BioTour tourism network and reach more travelers.','auto','2026-12-15 17:54:46','2026-12-15 17:54:46'),
(687,'ui',0,'7c3b25b1f89db78e77918528d4884001','en','No commission fee','auto','2026-12-15 17:54:48','2026-12-15 17:54:48'),
(688,'ui',0,'6f7afe4cf8d27d07a8c6f77a8fb28cf7','en','receive 100% of the value of your bookings.','auto','2026-12-15 17:54:49','2026-12-15 17:54:49'),
(689,'ui',0,'a000a68db1349b9f725d9a4cc273ddd6','en','Everything in Plan 1','auto','2026-12-15 17:54:50','2026-12-15 17:54:50'),
(690,'ui',0,'63c965daaddb0cac8c10d63abdbdc9c1','en','profile, booking management, calendar and 0% commission.','auto','2026-12-15 17:54:52','2026-12-15 17:54:52'),
(691,'ui',0,'a61437cbd2d47e046fe32ef6b164cdd8','en','1 video per month','auto','2026-12-15 17:54:53','2026-12-15 17:54:53'),
(692,'ui',0,'5602bf0e9d1a0eaf52f2dd5387bd2868','en','Production and posting on Instagram, Facebook, YouTube and TikTok.','auto','2026-12-15 17:54:55','2026-12-15 17:54:55'),
(693,'ui',0,'107a3ade745cc5941cef4756ae07ddad','en','Greater reach and bookings','auto','2026-12-15 17:54:56','2026-12-15 17:54:56'),
(694,'ui',0,'db69ffacf0af7cfcdcdec0b4da779132','en','Increase your visibility, build trust, and attract more customers.','auto','2026-12-15 17:54:58','2026-12-15 17:54:58'),
(695,'ui',0,'0afa5e3c5cbcc05688a1e1bb91fc00bc','en','Customized strategy','auto','2026-12-15 17:54:59','2026-12-15 17:54:59'),
(696,'ui',0,'bd8e29cfa1b335001ef577edf00ddc8e','en','a plan based on your goals and the season.','auto','2026-12-15 17:55:00','2026-12-15 17:55:00'),
(697,'ui',0,'e27f69a8eb8e81864a38e607067ec863','en','Increased audiovisual production','auto','2026-12-15 17:55:02','2026-12-15 17:55:02'),
(698,'ui',0,'0957665a87b55c96d12ed7e4160ff97f','en','more videos, reels, and special coverage.','auto','2026-12-15 17:55:03','2026-12-15 17:55:03'),
(699,'ui',0,'82de58851e5e94885b999d7994ba72fd','en','High-impact campaigns','auto','2026-12-15 17:55:05','2026-12-15 17:55:05'),
(700,'ui',0,'b8ef99e0061be32516d9e5cca6fd83fd','en','Prominent promotion on the platform and on our social media channels.','auto','2026-12-15 17:55:07','2026-12-15 17:55:07'),
(701,'ui',0,'2e597100d8517c6562383c38419bd3a8','en','Ongoing support','auto','2026-12-15 17:55:08','2026-12-15 17:55:08'),
(702,'ui',0,'4b6592eeced9486a5481ddfd606ae611','en','Strategic consulting and monitoring of results.','auto','2026-12-15 17:55:10','2026-12-15 17:55:10'),
(703,'ui',0,'13b303a6c0d90897b5375ce901acc445','en','Flexible','auto','2026-12-15 17:55:11','2026-12-15 17:55:11'),
(704,'ui',0,'8b07d0caba9c6b76ed653e655ad377e3','en','Full refund if canceled 1 day or more in advance.','auto','2026-12-15 17:55:12','2026-12-15 17:55:12'),
(705,'ui',0,'6f15e91f6b8fe5dd041b001239da112d','en','Moderate','auto','2026-12-15 17:55:13','2026-12-15 17:55:13'),
(706,'ui',0,'7679693292bf67870f2c474b66510171','en','100% refund with 5 days or more; 50% between 1 and 5 days.','auto','2026-12-15 17:55:16','2026-12-15 17:55:16'),
(707,'ui',0,'666f52811c1d1501d70f53f3e53c9942','en','Strict','auto','2026-12-15 17:55:17','2026-12-15 17:55:17'),
(708,'ui',0,'47a353025387149392fc634bf15739c5','en','100% refund with 14 days or more; 50% between 7 and 14 days.','auto','2026-12-15 17:55:18','2026-12-15 17:55:18'),
(709,'ui',0,'c3502d7281554dd9ff6b7c89d4c56015','en','Excellent','auto','2026-12-15 17:55:19','2026-12-15 17:55:19'),
(710,'ui',0,'c3b8e5a5ce300ecd4b154e0eb5f75355','en','Very Good','auto','2026-12-15 17:55:20','2026-12-15 17:55:20'),
(711,'ui',0,'f9f30171216ba18a407c63dad0e1b265','en','Good','auto','2026-12-15 17:55:22','2026-12-15 17:55:22'),
(712,'ui',0,'d2203cb1237cb6460cbad94564e39345','en','Fair','auto','2026-12-15 17:55:23','2026-12-15 17:55:23'),
(713,'ui',0,'0cbe717ccdb04605dc2ac51500bf573c','en','Deficient','auto','2026-12-15 17:55:24','2026-12-15 17:55:24'),
(716,'ui',0,'3f3466455aa2fd35590b91ac47fbcaed','pt','Entendido','auto','2026-12-15 17:55:27','2026-12-15 17:55:27'),
(718,'ui',0,'e79a60651eb41a6502bdc470f83a10f6','pt','O que você está procurando?','auto','2026-12-15 17:55:29','2026-12-15 17:55:29'),
(720,'ui',0,'1a49cf87992f805cc3f0e2ed8cd8e651','pt','Todas as categorias','auto','2026-12-15 17:55:32','2026-12-15 17:55:32'),
(722,'ui',0,'ac3b18c12f224d7267701877ab1fa042','pt','Toda a província','auto','2026-12-15 17:55:34','2026-12-15 17:55:34'),
(723,'ui',0,'9a360f601520ed4ac4b189653639b9cd','pt','A partir de','auto','2026-12-15 17:55:35','2026-12-15 17:55:35'),
(724,'ui',0,'3ac951fa50bfee3a2c0b93c24bc4e713','pt','Até','auto','2026-12-15 17:55:36','2026-12-15 17:55:36'),
(725,'ui',0,'d4e50a9ea2253c9f06bc6bd451fb3a2c','pt','Personas','auto','2026-12-15 17:55:37','2026-12-15 17:55:37'),
(726,'ui',0,'113f74280bedb6175d4537bb4270b63c','pt','Pesquisar','auto','2026-12-15 17:55:38','2026-12-15 17:55:38'),
(727,'ui',0,'63d9018b04bdc817b667ba63fc15a72e','pt','Adicione o seu negócio','auto','2026-12-15 17:55:39','2026-12-15 17:55:39'),
(728,'ui',0,'2c95e62ac277a75a29f68d34cf0d8685','pt','Em breve nas redes sociais.','auto','2026-12-15 17:55:41','2026-12-15 17:55:41'),
(729,'ui',0,'ab832ba053b6878f31b515290f4f20da','pt','Excluir meus dados','auto','2026-12-15 17:55:42','2026-12-15 17:55:42'),
(730,'ui',0,'fb7dddaaa775c08260ea266232b48dee','pt','Moeda','auto','2026-12-15 17:55:43','2026-12-15 17:55:43'),
(731,'ui',0,'a3fc61cf158682dc351204abe1c07558','pt','Meu painel de empreendedor','auto','2026-12-15 17:55:45','2026-12-15 17:55:45'),
(732,'ui',0,'fe7a98ab818ec736be41285248a14c05','pt','Publicar acomodação','auto','2026-12-15 17:55:47','2026-12-15 17:55:47'),
(733,'ui',0,'6cbd7f531dac9807ad3e15017b4168a4','pt','As minhas reservas','auto','2026-12-15 17:55:48','2026-12-15 17:55:48'),
(734,'ui',0,'d41bc83725edeee26dee24af6abd3c53','pt','Cadastre-se gratuitamente para ver as fotos','auto','2026-12-15 17:55:49','2026-12-15 17:55:49'),
(735,'ui',0,'f9510cd6e02921a447a9209949f0fe50','pt','Não disponível','auto','2026-12-15 17:55:50','2026-12-15 17:55:50'),
(736,'ui',0,'73fa04be34aef055a1c1706edd6daba9','pt','Novo!','auto','2026-12-15 17:55:51','2026-12-15 17:55:51'),
(737,'ui',0,'2eea080f348d1e398b038b37aa3f1a10','pt','Iniciar sessão','auto','2026-12-15 17:55:52','2026-12-15 17:55:52'),
(738,'ui',0,'ab31118213a4d71803d54bc363b8bf46','pt','Faça login para ver as fotos das experiências e reservar.','auto','2026-12-15 17:55:53','2026-12-15 17:55:53'),
(739,'ui',0,'fd210deff03285afce6b835f6dc495e1','pt','E-mail','auto','2026-12-15 17:55:54','2026-12-15 17:55:54'),
(740,'ui',0,'6e7bc035c10d6d628e9067ae9b034d41','pt','Palavra-passe','auto','2026-12-15 17:55:55','2026-12-15 17:55:55'),
(741,'ui',0,'d23080e9e7281298ab6afa14a44d5386','pt','A sua palavra-passe','auto','2026-12-15 17:55:56','2026-12-15 17:55:56'),
(742,'ui',0,'b687c67a2bfd3c4c97d9eb37450909e5','pt','Entrar','auto','2026-12-15 17:55:57','2026-12-15 17:55:57'),
(743,'ui',0,'a8bf1d97bb20c4d1eaee375166bfe73d','pt','ou continue com','auto','2026-12-15 17:55:58','2026-12-15 17:55:58'),
(744,'ui',0,'771176eaafa4596ee05d7616cb6b571f','pt','Palavra-passe esquecida?','auto','2026-12-15 17:55:59','2026-12-15 17:55:59'),
(745,'ui',0,'4dc1306f597376f0edd1bad8a9248a02','pt','Criar conta','auto','2026-12-15 17:56:00','2026-12-15 17:56:00'),
(746,'ui',0,'341ae7cd8314117daf542f2311d0dd35','pt','Recuperar palavra passe','auto','2026-12-15 17:56:01','2026-12-15 17:56:01'),
(747,'ui',0,'82c7f4f532ea96f0d41bbb9e3c70b949','pt','Enviaremos instruções para o seu e-mail para você criar uma nova senha.','auto','2026-12-15 17:56:03','2026-12-15 17:56:03'),
(748,'ui',0,'b3c4123420637dbbbc859c8c9280c103','pt','Enviar instruções','auto','2026-12-15 17:56:04','2026-12-15 17:56:04'),
(749,'ui',0,'ec370bd7a5025729def521ddf2357987','pt','Verifique sua caixa de entrada e a pasta de spam.','auto','2026-12-15 17:56:05','2026-12-15 17:56:05'),
(750,'ui',0,'4dc1d388e70b768f5f7b2839af911946','pt','Voltar ao início de sessão','auto','2026-12-15 17:56:06','2026-12-15 17:56:06'),
(751,'ui',0,'d2bdcccf2fffb557c68bc23c18443081','pt','Cadastre-se gratuitamente para ver as fotos das experiências.','auto','2026-12-15 17:56:08','2026-12-15 17:56:08'),
(752,'ui',0,'ed48f357e46f70f11485ab48b1d74ce5','pt','Nomes','auto','2026-12-15 17:56:09','2026-12-15 17:56:09'),
(753,'ui',0,'73913b1d329845553dcde5ef3e4ebfbd','pt','Apelidos','auto','2026-12-15 17:56:10','2026-12-15 17:56:10'),
(754,'ui',0,'ef52166e7d8b75fd1771e1eb4d3c00fa','pt','Repetir','auto','2026-12-15 17:56:11','2026-12-15 17:56:11'),
(755,'ui',0,'e91a5a49c8e675c2bb86df087f62419b','pt','País de origem','auto','2026-12-15 17:56:12','2026-12-15 17:56:12'),
(756,'ui',0,'97c1ddf15b280eba3e00fc7fcd55672f','pt','Cidade','auto','2026-12-15 17:56:13','2026-12-15 17:56:13'),
(757,'ui',0,'788b9204000989be38592a89437decf0','pt','(opcional)','auto','2026-12-15 17:56:14','2026-12-15 17:56:14'),
(758,'ui',0,'d091ea99b6d16d3456d1ac7312417f6c','pt','Telefone','auto','2026-12-15 17:56:15','2026-12-15 17:56:15'),
(759,'ui',0,'44db77a9d83973a83b8a995a8fa84c6e','pt','Nascimento','auto','2026-12-15 17:56:16','2026-12-15 17:56:16'),
(760,'ui',0,'75f3742076f09e9b7de0ae4c904cc00a','pt','Foto de perfil','auto','2026-12-15 17:56:18','2026-12-15 17:56:18'),
(761,'ui',0,'56abce165639a23efca22228d0584e32','pt','Aceito a','auto','2026-12-15 17:56:18','2026-12-15 17:56:18'),
(762,'ui',0,'53523e48287e2755e982d5ea7c65cd1c','pt','política de privacidade','auto','2026-12-15 17:56:19','2026-12-15 17:56:19'),
(763,'ui',0,'1adb9f9b212f9a61c3ca4715869ea1d3','pt','Quero receber novidades e ofertas por e-mail.','auto','2026-12-15 17:56:21','2026-12-15 17:56:21'),
(764,'ui',0,'36a621166ad019768dbae937af8697ed','pt','ou cadastre-se com','auto','2026-12-15 17:56:22','2026-12-15 17:56:22'),
(765,'ui',0,'7e833c81be67a08ed59f3db0770b5952','pt','Você não tem uma conta?','auto','2026-12-15 17:56:23','2026-12-15 17:56:23'),
(766,'ui',0,'900f75c0d0f624ca3ad3e18c427b084c','pt','Inicie sessão','auto','2026-12-15 17:56:24','2026-12-15 17:56:24'),
(767,'ui',0,'02e5148baf3fddb3a451d2d047f9e4a6','pt','Palavra-passe nova','auto','2026-12-15 17:56:25','2026-12-15 17:56:25'),
(768,'ui',0,'1e1541bd84ade2bd9dcda002f182fc5d','pt','Escolha uma senha com pelo menos 8 caracteres.','auto','2026-12-15 17:56:27','2026-12-15 17:56:27'),
(769,'ui',0,'5e3f1293fdcbf95ca9ecad47a2634a19','pt','Gravar a senha','auto','2026-12-15 17:56:28','2026-12-15 17:56:28'),
(770,'ui',0,'9b3602f88d10dadecc43c783f73cff26','pt','Procurar Experiências','auto','2026-12-15 17:56:29','2026-12-15 17:56:29'),
(771,'ui',0,'f43692ff314bb2450cfc0c743bd2534e','pt','experiência(s)','auto','2026-12-15 17:56:30','2026-12-15 17:56:30'),
(772,'ui',0,'c8e6ef92a48507bc586d5b1e294be534','pt','Ordenar','auto','2026-12-15 17:56:31','2026-12-15 17:56:31'),
(773,'ui',0,'83e7fcc44bd0e41b6fe64eb1bffc1563','pt','Relevância','auto','2026-12-15 17:56:32','2026-12-15 17:56:32'),
(774,'ui',0,'61f344b966323a7c5ac9a74ddf7828a8','pt','Preço: do menor para o maior','auto','2026-12-15 17:56:33','2026-12-15 17:56:33'),
(775,'ui',0,'d40aed93a8d7d8805ac62d39e0d66377','pt','Preço: do maior para o menor','auto','2026-12-15 17:56:34','2026-12-15 17:56:34'),
(776,'ui',0,'bdc258155aa6f9536fd10763dd6de670','pt','Perto','auto','2026-12-15 17:56:36','2026-12-15 17:56:36'),
(777,'ui',0,'05683cfbc21f0dc80996bc5fe3a6476a','pt','O seu carrinho','auto','2026-12-15 17:56:37','2026-12-15 17:56:37'),
(778,'ui',0,'76f18f6d5032612cfcfbbaa51363a457','pt','O seu carrinho está vazio','auto','2026-12-15 17:56:38','2026-12-15 17:56:38'),
(779,'ui',0,'c8db23aa9f603afe7a90533e19397c70','pt','Adicione experiências a partir das suas fichas para montar sua viagem.','auto','2026-12-15 17:56:39','2026-12-15 17:56:39'),
(780,'ui',0,'c15078907e96ed958c1f492770a0a4a3','pt','Explorar experiências','auto','2026-12-15 17:56:41','2026-12-15 17:56:41'),
(781,'ui',0,'7171d87508532d6b949f030b78fae269','pt','Detalhes da sua reserva','auto','2026-12-15 17:56:42','2026-12-15 17:56:42'),
(782,'ui',0,'8d7f121b5d77f48f8151152bd6ad9408','pt','até','auto','2026-12-15 17:56:43','2026-12-15 17:56:43'),
(783,'ui',0,'cdc95d6548ab97e9681d423c7e425352','pt','Indisponível no momento','auto','2026-12-15 17:56:44','2026-12-15 17:56:44'),
(784,'ui',0,'14a529a366fe1946b087b0797cdfa9a0','pt','Qtd.','auto','2026-12-15 17:56:45','2026-12-15 17:56:45'),
(785,'ui',0,'0ea9136784579d165556ab8c891b9e93','pt','Continuar explorando','auto','2026-12-15 17:56:47','2026-12-15 17:56:47'),
(786,'ui',0,'be16eb4d6b622c6ab21f7f1a199f92c9','pt','Esvaziar o carrinho?','auto','2026-12-15 17:56:48','2026-12-15 17:56:48'),
(787,'ui',0,'abd0cfe49eb396ce1a126436c3c493c4','pt','Esvaziar','auto','2026-12-15 17:56:49','2026-12-15 17:56:49'),
(788,'ui',0,'8332fbec31ac4a3cd9d819230e7a6087','pt','Resumo','auto','2026-12-15 17:56:50','2026-12-15 17:56:50'),
(789,'ui',0,'b80df63e21b1a5e86dd4f1bf9aee16a8','pt','Código de cupom','auto','2026-12-15 17:56:51','2026-12-15 17:56:51'),
(790,'ui',0,'bc91c7ef5aaca45b7ebf2020fb925f27','pt','(válido apenas para cabanas)','auto','2026-12-15 17:56:53','2026-12-15 17:56:53'),
(791,'ui',0,'f0ed2dc3460afc54a4dc243009b3e282','pt','Aplicar','auto','2026-12-15 17:56:54','2026-12-15 17:56:54'),
(792,'ui',0,'8120054050d1da464a6b2d3887d49bab','pt','Cupão','auto','2026-12-15 17:56:55','2026-12-15 17:56:55'),
(793,'ui',0,'fc60d6b691a7689cbacf7220448e758a','pt','aplicado em cabanas.','auto','2026-12-15 17:56:57','2026-12-15 17:56:57'),
(794,'ui',0,'f46b3218fb60a330a700c675596ac0e0','pt','Retirar','auto','2026-12-15 17:56:58','2026-12-15 17:56:58'),
(795,'ui',0,'2194aaec8cc7086ab0e93f74547e5f53','pt','Subtotal','auto','2026-12-15 17:56:59','2026-12-15 17:56:59'),
(796,'ui',0,'be208e9d991d25d50de63b05ffc383be','pt','Desconto (cabanas)','auto','2026-12-15 17:57:00','2026-12-15 17:57:00'),
(797,'ui',0,'96b0141273eabab320119c467cdcaf17','pt','Total','auto','2026-12-15 17:57:01','2026-12-15 17:57:01'),
(798,'ui',0,'109a53dceea4649cb156a63282bcc12b','pt','O valor total é apenas uma referência. O pagamento é coordenado no momento da reserva de cada experiência (transferência validada pela BioTour).','auto','2026-12-15 17:57:03','2026-12-15 17:57:03'),
(799,'ui',0,'20d540ff1ae42edca2f40b5fc19655d3','pt','Continuar para o pagamento','auto','2026-12-15 17:57:04','2026-12-15 17:57:04'),
(800,'ui',0,'0e5afa03736c399a6ad5fed88d60e59b','pt','Voltar ao carrinho','auto','2026-12-15 17:57:05','2026-12-15 17:57:05'),
(801,'ui',0,'61035c1813cc288c16c5624d35479004','pt','RESUMOS DAS','auto','2026-12-15 17:57:06','2026-12-15 17:57:06'),
(802,'ui',0,'a500e3877cc6577b3e78f37f6f646f0a','pt','O pagamento de cada experiência é coordenado diretamente com a PME por meio de transferência bancária, e a BioTour valida o comprovante.','auto','2026-12-15 17:57:08','2026-12-15 17:57:08'),
(803,'ui',0,'7fa686506d1b18330762c7a3b7801c99','pt','pessoas','auto','2026-12-15 17:57:09','2026-12-15 17:57:09'),
(804,'ui',0,'704a7dab35fc079e437629b5aa442ec3','pt','Reservar esta experiência','auto','2026-12-15 17:57:10','2026-12-15 17:57:10'),
(805,'ui',0,'fdf5fb8f4848cb1c74a2f912ff23fa4a','pt','Desconto de cupom','auto','2026-12-15 17:57:11','2026-12-15 17:57:11'),
(806,'ui',0,'4eeaa025c1c0c00e8620e4dfd0e00e13','pt','a pagar','auto','2026-12-15 17:57:13','2026-12-15 17:57:13'),
(807,'ui',0,'b40027af2eeb295aef17c188ff60a752','pt','Como se paga?','auto','2026-12-15 17:57:14','2026-12-15 17:57:14'),
(808,'ui',0,'b08043d8a2a4fa882050ca23073c9f58','pt','Reserve cada experiência com o respectivo botão.','auto','2026-12-15 17:57:15','2026-12-15 17:57:15'),
(809,'ui',0,'b2f998c8399925a8d4be47729107ea11','pt','Você coordena o pagamento com a PME e envia o comprovante.','auto','2026-12-15 17:57:16','2026-12-15 17:57:16'),
(810,'ui',0,'e0a202b44b2c95d45878626935bf3f17','pt','A BioTour valida o comprovante e confirma a sua reserva.','auto','2026-12-15 17:57:18','2026-12-15 17:57:18'),
(811,'ui',0,'31239533e3982d60b8b5c8801c2a8ac2','pt','Validação:','auto','2026-12-15 17:57:19','2026-12-15 17:57:19'),
(812,'ui',0,'ff21f105275940873be63f935477b6ad','pt','Fora desse horário, está em revisão.','auto','2026-12-15 17:57:20','2026-12-15 17:57:20'),
(813,'ui',0,'2a1b3d7e731155c16bc12ef45fd93ac5','pt','Compartilhe sua localização para ordenar as experiências por proximidade.','auto','2026-12-15 17:57:21','2026-12-15 17:57:21'),
(814,'ui',0,'0ba9f22e4a907ecb3ea70c873d85323d','pt','Sua localização não é armazenada.','auto','2026-12-15 17:57:23','2026-12-15 17:57:23'),
(815,'ui',0,'5db23dd38eb1fc00f69aa2d5fc9f7e78','pt','Usar minha localização','auto','2026-12-15 17:57:24','2026-12-15 17:57:24'),
(816,'ui',0,'bd68ef94232487a6791565c172dada05','pt','Experiências ordenadas por proximidade com sua localização atual.','auto','2026-12-15 17:57:25','2026-12-15 17:57:25'),
(817,'ui',0,'94178ec19340f0e53fb4b18817e21d02','pt','Pesquisar de Novo','auto','2026-12-15 17:57:26','2026-12-15 17:57:26'),
(824,'ui',0,'d8af958f6acea2481776640f9f952154','pt','(para humanos, preencha, abaixo,','auto','2026-12-15 17:57:36','2026-12-15 17:57:36'),
(826,'ui',0,'8139221559218983c5f59abfd58f02e5','pt','Destinos','auto','2026-12-15 17:57:38','2026-12-15 17:57:38'),
(827,'ui',0,'1c68bf7409a298ea97b4f7f58650eba3','pt','Explore os municípios onde a BioTour oferece experiências, acomodações e gastronomia. Escolha um destino para descobrir tudo o que ele oferece.','auto','2026-12-15 17:57:39','2026-12-15 17:57:39'),
(828,'ui',0,'c97c9097e52ca784bae110faeda8491a','pt','Em breve, publicaremos nossos destinos.','auto','2026-12-15 17:57:41','2026-12-15 17:57:41'),
(829,'ui',0,'2441c8d2951715fb9503bc4194be58aa','pt','Brevemente...','auto','2026-12-15 17:57:42','2026-12-15 17:57:42'),
(830,'ui',0,'bf89f6756d11a04ddc3bbac67a272020','pt','início','auto','2026-12-15 17:57:43','2026-12-15 17:57:43'),
(831,'ui',0,'c71df874ca03c1498f0f42731f514367','pt','Novidade no BioTour','auto','2026-12-15 17:57:44','2026-12-15 17:57:44'),
(832,'ui',0,'ffb6656dc6700064d940263b3551dcca','pt','Sobre esta experiência','auto','2026-12-15 17:57:45','2026-12-15 17:57:45'),
(833,'ui',0,'0eccfe309366d289ed1ffab9930e7d9c','pt','Serviços','auto','2026-12-15 17:57:46','2026-12-15 17:57:46'),
(834,'ui',0,'7de18473a25ca957f1d2f080910cada1','pt','Nenhum serviço listado.','auto','2026-12-15 17:57:47','2026-12-15 17:57:47'),
(836,'ui',0,'bedd9dea4d67e10308076df4a2fdd515','pt','A localização exata é revelada após a confirmação e o pagamento da reserva.','auto','2026-12-15 17:57:50','2026-12-15 17:57:50'),
(837,'ui',0,'0aa7c6ea5acf5978092c4e5bbe8ee9fe','pt','Ver a região no Google Maps','auto','2026-12-15 17:57:51','2026-12-15 17:57:51'),
(838,'ui',0,'1c0796bb6b9ec4219dc8f63696dc6318','pt','Agregar ao carrinho','auto','2026-12-15 17:57:52','2026-12-15 17:57:52'),
(839,'ui',0,'e88a01544c8adeb4344d27ae0b6443de','pt','Reservar agora','auto','2026-12-15 17:57:53','2026-12-15 17:57:53'),
(840,'ui',0,'2f1451d969ac77cf293cfd9fd79e8282','pt','Indisponível no momento. Fale conosco pelo WhatsApp.','auto','2026-12-15 17:57:55','2026-12-15 17:57:55'),
(841,'ui',0,'30718fdf2ccf98fd5ba4781075debd4d','pt','Consultar pelo WhatsApp','auto','2026-12-15 17:57:56','2026-12-15 17:57:56'),
(842,'ui',0,'d40d34af0c377e15294d74f61f9fff4f','pt','Política de Cancelamento:','auto','2026-12-15 17:57:57','2026-12-15 17:57:57'),
(843,'ui',0,'f49b2c281d3858f06110dfeb30eb4246','pt','Os prazos são calculados a partir do início do serviço.','auto','2026-12-15 17:57:58','2026-12-15 17:57:58'),
(844,'ui',0,'37916d01178d16d8e9bfaee6af882194','pt','Ver as condições','auto','2026-12-15 17:57:59','2026-12-15 17:57:59'),
(845,'ui',0,'607fef2d963b53bcc761c49f7e7006e0','pt','Contacto direto','auto','2026-12-15 17:58:00','2026-12-15 17:58:00'),
(846,'ui',0,'9373950731d7a9dc5d569323bcc2992c','pt','O contato e o endereço exato da PME são exibidos após a confirmação e o pagamento da reserva.','auto','2026-12-15 17:58:02','2026-12-15 17:58:02'),
(847,'ui',0,'9ab13ff2f1ad88ef9e7740cbc3c60c38','pt','Compartilhar esta experiência','auto','2026-12-15 17:58:03','2026-12-15 17:58:03'),
(848,'ui',0,'e3de83bd816f388dc1a6a0636f9c834e','pt','\"Copiar enlace\"','auto','2026-12-15 17:58:04','2026-12-15 17:58:04'),
(849,'ui',0,'eda39615cbda9a3259e3b187f467ab85','pt','Experiências perto de','auto','2026-12-15 17:58:06','2026-12-15 17:58:06'),
(853,'ui',0,'ff507f79d42945cf14fb7329f54f4ac0','pt','em 5','auto','2026-12-15 17:58:11','2026-12-15 17:58:11'),
(854,'ui',0,'63b36b77ac13162f9a5858f80503459b','pt','avaliação(ões)','auto','2026-12-15 17:58:12','2026-12-15 17:58:12'),
(855,'ui',0,'8f24c7929f1ed7fc7a81930e2404313b','pt','Responda a 5 perguntas e recomendaremos experiências de acordo com o que você está buscando.','auto','2026-12-15 17:58:14','2026-12-15 17:58:14'),
(856,'ui',0,'1f9a742498579ee5ec2efe6abdd80764','pt','Planeje sua viagem','auto','2026-12-15 17:58:15','2026-12-15 17:58:15'),
(857,'ui',0,'4f5d0152bbd8c43e16f166c68fac9f0b','pt','Falar com a BioTour','auto','2026-12-15 17:58:18','2026-12-15 17:58:18'),
(858,'ui',0,'3a49e1609c64f42a0ae9c17422336f1c','pt','Confira as experiências em destaque da semana.','auto','2026-12-15 17:58:19','2026-12-15 17:58:19'),
(859,'ui',0,'1e60b54386bc2c94b9f75431a4ce7fc6','pt','Ver destaques','auto','2026-12-15 17:58:20','2026-12-15 17:58:20'),
(860,'ui',0,'daf0fb0ef613075310fc57da049c03d6','pt','Explore por categoria','auto','2026-12-15 17:58:22','2026-12-15 17:58:22'),
(861,'ui',0,'84a44eeac45f26466502cd45479fb602','pt','Explore por município','auto','2026-12-15 17:58:23','2026-12-15 17:58:23'),
(862,'ui',0,'3245727ab0d8d29649708aa0ee3121d6','pt','Destaques da semana','auto','2026-12-15 17:58:24','2026-12-15 17:58:24'),
(863,'ui',0,'62f41d6908fa9dd95d03edd89209c4b6','pt','Ver tudo','auto','2026-12-15 17:58:25','2026-12-15 17:58:25'),
(864,'ui',0,'3948152877a73e0cb4b1dc71b3276a1a','pt','Ainda não há experiências publicadas.','auto','2026-12-15 17:58:26','2026-12-15 17:58:26'),
(865,'ui',0,'729ed57e4c6753798ceecf9a7bf911f1','pt','Sugestões para você','auto','2026-12-15 17:58:28','2026-12-15 17:58:28'),
(866,'ui',0,'9c9cef977c9865fc44dd32eb6722f609','pt','Lugares que você pode visitar','auto','2026-12-15 17:58:29','2026-12-15 17:58:29'),
(867,'ui',0,'6421d8a347ca8929538560dd8261f210','pt','Selecionadas de acordo com seus interesses. Ajuste-os na sua conta quando quiser.','auto','2026-12-15 17:58:30','2026-12-15 17:58:30'),
(869,'ui',0,'0a25e3680d265c53368dde50f60c925f','pt','Contacto','auto','2026-12-15 17:58:33','2026-12-15 17:58:33'),
(870,'ui',0,'4777bbaaa0aebe104606b77947d0e22d','pt','Nome','auto','2026-12-15 17:58:34','2026-12-15 17:58:34'),
(871,'ui',0,'6ebc36e7e20a77e5b4ccd3a35f63c1d2','pt','Preencher mensagem','auto','2026-12-15 17:58:35','2026-12-15 17:58:35'),
(872,'ui',0,'30cc00aea30ec70b7c1292b6458181c0','pt','Enviar','auto','2026-12-15 17:58:36','2026-12-15 17:58:36'),
(873,'ui',0,'43c9e7fbc4cd5cd6bdb129b86fe38d67','pt','Outros Canais','auto','2026-12-15 17:58:37','2026-12-15 17:58:37'),
(874,'ui',0,'e7ddbf464c3914a4a826bb086b834cc9','pt','Ainda não há publicações em','auto','2026-12-15 17:58:39','2026-12-15 17:58:39'),
(875,'ui',0,'62675ecc24768ec3d5fbaad91ff805f6','pt','A BioTour as gerencia no painel.','auto','2026-12-15 17:58:40','2026-12-15 17:58:40'),
(876,'ui',0,'c2d52188f037412bed2462b436658b27','pt','eliminação intencional dos dados','auto','2026-12-15 17:58:42','2026-12-15 17:58:42'),
(877,'ui',0,'e3600847c3199cc044739b31fc970590','pt','No BioTour, você pode solicitar a exclusão da sua conta e dos dados pessoais associados a ela, incluindo os dados obtidos ao fazer login com o Facebook ou o Google.','auto','2026-12-15 17:58:43','2026-12-15 17:58:43'),
(878,'ui',0,'cb5477e9eddc80bd471b6050cb3d7bf6','pt','Como solicitar a exclusão','auto','2026-12-15 17:58:45','2026-12-15 17:58:45'),
(879,'ui',0,'05da47e73bb7ad0794b74a700cc647c5','pt','Escreva para nós a partir do','auto','2026-12-15 17:58:46','2026-12-15 17:58:46'),
(880,'ui',0,'dab0e9a710a1aa6ef62ba876d4ac08e4','pt','e-mail com o qual você criou sua conta','auto','2026-12-15 17:58:47','2026-12-15 17:58:47'),
(881,'ui',0,'e7b6ef738c85878fd10c833dd159a301','pt','indicando o assunto','auto','2026-12-15 17:58:50','2026-12-15 17:58:50'),
(882,'ui',0,'13b20f8f05d5fd59ae633282664757f5','pt','por qualquer um destes meios:','auto','2026-12-15 17:58:51','2026-12-15 17:58:51'),
(883,'ui',0,'e3871721bed7a0c3f44498da965dbba0','pt','Ou pelo formulário de','auto','2026-12-15 17:58:52','2026-12-15 17:58:52'),
(884,'ui',0,'0d87b5c76b4c480a107b621cc67f469d','pt','contacto','auto','2026-12-15 17:58:53','2026-12-15 17:58:53'),
(885,'ui',0,'6f3676f90e02755e5e6bf556c2aa6148','pt','O que eliminamos','auto','2026-12-15 17:58:55','2026-12-15 17:58:55'),
(886,'ui',0,'5cccd8638fee19129acf3c7d204b0566','pt','Ao confirmar sua solicitação, excluímos permanentemente sua conta, seus dados de perfil e preferências e a conexão com sua conta do Facebook ou do Google. Não mantemos suas informações pessoais, exceto aquelas que a lei nos obriga a manter (por exemplo, registros contábeis ou de segurança), que são armazenadas de forma limitada e depois excluídas.','auto','2026-12-15 17:58:56','2026-12-15 17:58:56'),
(887,'ui',0,'d45661efb6be431021ff846f95b7ac5b','pt','Prazo','auto','2026-12-15 17:58:57','2026-12-15 17:58:57'),
(888,'ui',0,'cb4220d5f64eafbfdf8f294a4c2d8ea8','pt','Processamos a solicitação e confirmamos a exclusão dentro de um prazo máximo de','auto','2026-12-15 17:58:59','2026-12-15 17:58:59'),
(889,'ui',0,'b09899a436dde61b3445c211a9f3216a','pt','30 dias','auto','2026-12-15 17:59:00','2026-12-15 17:59:00'),
(890,'ui',0,'70b1a313e1847a86c817d79b57d2f95e','pt','desde que verificamos sua identidade.','auto','2026-12-15 17:59:01','2026-12-15 17:59:01'),
(891,'ui',0,'7c6a196ad2058626fb3056e8a6367404','pt','Se você fez login com o Facebook','auto','2026-12-15 17:59:02','2026-12-15 17:59:02'),
(892,'ui',0,'942f5a62064b6639f0170276ff16ce89','pt','Você também pode remover o acesso do BioTour diretamente do Facebook, em','auto','2026-12-15 17:59:04','2026-12-15 17:59:04'),
(893,'ui',0,'3b1173314ff32c5f2fbe4c00cb44f7b8','pt','selecionando o BioTour e excluindo-o. Isso revoga o acesso. Para excluir sua conta e seus dados no BioTour, envie-nos a solicitação pelos canais acima de qualquer maneira.','auto','2026-12-15 17:59:05','2026-12-15 17:59:05'),
(894,'ui',0,'3830d6e110f45308c745574fa2c2b477','pt','Esta página atende ao requisito de \"instruções de exclusão de dados\" do Login com o Facebook e é regida pela nossa','auto','2026-12-15 17:59:06','2026-12-15 17:59:06'),
(895,'ui',0,'db9d1291efc05e84721b62a85e526f48','pt','Política de privacidade','auto','2026-12-15 17:59:07','2026-12-15 17:59:07'),
(896,'ui',0,'9371a4ee9d14a805b0179cbdbfd9c5da','pt','Última actualização:','auto','2026-12-15 17:59:08','2026-12-15 17:59:08'),
(898,'ui',0,'34b6cd75171affba6957e308dcbd92be','pt','Versão','auto','2026-12-15 17:59:11','2026-12-15 17:59:11'),
(899,'ui',0,'6209db2aad9e8413b4ac87be1433c9a0','pt','Em conformidade com a Lei nº 19.628 e a Lei nº 21.719 (Chile).','auto','2026-12-15 17:59:13','2026-12-15 17:59:13'),
(900,'ui',0,'0c843d146e5032394574cc2eda1b77c4','pt','Dados que tratamos','auto','2026-12-15 17:59:15','2026-12-15 17:59:15'),
(901,'ui',0,'c416dfb596e40ce42ebc482c2f4a670c','pt','Coletamos os dados mínimos necessários: nome, e-mail e telefone (opcional) para gerenciar sua conta e suas reservas.','auto','2026-12-15 17:59:17','2026-12-15 17:59:17'),
(902,'ui',0,'fcd3625e321aa09c17fd7558093a9415','pt','Consentimento','auto','2026-12-15 17:59:18','2026-12-15 17:59:18'),
(904,'ui',0,'8be46f4db3777589fd4b560a46dd5cd7','en','What do you want to do','auto','2026-12-18 00:53:45','2026-12-18 00:53:45'),
(905,'ui',0,'78a09402a5d25f7fb4bd62934db96a83','en','Where','auto','2026-12-18 00:53:46','2026-12-18 00:53:46'),
(906,'ui',0,'5e42e7e09d08b11f722692d5a0d40176','en','Empty the cart','auto','2026-12-18 00:53:47','2026-12-18 00:53:47'),
(907,'ui',0,'847607d75e504090b5aff16a6e6c8351','en','Cancel','auto','2026-12-18 00:53:48','2026-12-18 00:53:48'),
(908,'ui',0,'315640b0322e040ada18e530b303387c','en','Reviews','auto','2026-12-18 00:53:49','2026-12-18 00:53:49'),
(909,'ui',0,'010d4a58984d8f6ba86b89747ac3ec93','en','This experience doesn\'t have any verified reviews yet.','auto','2026-12-18 00:53:50','2026-12-18 00:53:50'),
(910,'ui',0,'55800f4cdc2b5e8382da49ecc9ad0d06','en','What do you want to do?','auto','2026-12-18 00:53:51','2026-12-18 00:53:51'),
(911,'ui',0,'f4b41d382c9a6ac248241a5267788cd9','en','Where?','auto','2026-12-18 00:53:52','2026-12-18 00:53:52'),
(913,'ui',0,'b705c3ee0930fd305b10e1a4da257fd7','en','and lakes','auto','2026-12-18 00:53:55','2026-12-18 00:53:55'),
(914,'ui',0,'e83a24ad7bf103c867fffd5b4e4be1de','en','Experiences in the Rivers and Lakes category','auto','2026-12-18 00:53:56','2026-12-18 00:53:56'),
(915,'ui',0,'9de5237517033db39bf1c6a2ee542496','en','Cuisine','auto','2026-12-18 00:53:57','2026-12-18 00:53:57'),
(916,'ui',0,'986eca33377bb86f0e2344522853baeb','en','Experiences in the Food category','auto','2026-12-18 00:53:59','2026-12-18 00:53:59'),
(917,'ui',0,'7984d430bb84932ee7b9f8bb65648a39','en','Alto Biobío','auto','2026-12-18 00:54:01','2026-12-18 00:54:01'),
(918,'ui',0,'5da77c346826157428e72b84e60e5b00','en','Experiences in the municipality of Alto Biobío','auto','2026-12-18 00:54:02','2026-12-18 00:54:02'),
(919,'ui',0,'6c78382fa56f9886e52dea0170bd82e7','en','Los Ángeles','auto','2026-12-18 00:54:04','2026-12-18 00:54:04'),
(920,'ui',0,'746f314431fe73b309eb32daa57f936e','en','Experiences in the municipality of Los Ángeles','auto','2026-12-18 00:54:06','2026-12-18 00:54:06'),
(921,'ui',0,'aef542ddaa42a46627c6633d6ad83f03','en','Mulchén','auto','2026-12-18 00:54:07','2026-12-18 00:54:07'),
(922,'ui',0,'279d4641b0bab24cc7e2a862b648e4ae','en','Experiences in the municipality of Mulchén','auto','2026-12-18 00:54:09','2026-12-18 00:54:09'),
(923,'ui',0,'1a0dd96d795cbc61397e696372e1aa8e','en','Santa Bárbara','auto','2026-12-18 00:54:10','2026-12-18 00:54:10'),
(924,'ui',0,'68cd4a7fd6fa58984bd721d92d88c596','en','Experiences in the municipality of Santa Bárbara','auto','2026-12-18 00:54:11','2026-12-18 00:54:11'),
(925,'ui',0,'8be46f4db3777589fd4b560a46dd5cd7','pt','O que queres fazer?','auto','2026-12-18 00:54:13','2026-12-18 00:54:13'),
(926,'ui',0,'78a09402a5d25f7fb4bd62934db96a83','pt','Onde','auto','2026-12-18 00:54:14','2026-12-18 00:54:14'),
(927,'ui',0,'5e42e7e09d08b11f722692d5a0d40176','pt','Esvaziar o carrinho','auto','2026-12-18 00:54:15','2026-12-18 00:54:15'),
(928,'ui',0,'847607d75e504090b5aff16a6e6c8351','pt','Cancelar','auto','2026-12-18 00:54:16','2026-12-18 00:54:16'),
(929,'ui',0,'315640b0322e040ada18e530b303387c','pt','Críticas','auto','2026-12-18 00:54:17','2026-12-18 00:54:17'),
(930,'ui',0,'010d4a58984d8f6ba86b89747ac3ec93','pt','Esta experiência ainda não tem avaliações verificadas.','auto','2026-12-18 00:54:19','2026-12-18 00:54:19'),
(933,'ui',0,'dbf5c476f31af50bac010421dd9d810c','pt','não é armazenado','auto','2026-12-18 00:54:23','2026-12-18 00:54:23'),
(934,'ui',0,'597b56e53847cd6a4712ac183f61fa68','pt','Cookies','auto','2026-12-18 00:54:24','2026-12-18 00:54:24'),
(935,'ui',0,'3d655db2bb900b66066a8983138e010b','pt','Usamos apenas cookies essenciais para o funcionamento do site (sessão e segurança).','auto','2026-12-18 00:54:25','2026-12-18 00:54:25'),
(936,'ui',0,'a66915ad24228acfd10fd037a5177de5','pt','Para consultas sobre seus dados pessoais, escreva para nós por meio do','auto','2026-12-18 00:54:26','2026-12-18 00:54:26'),
(937,'ui',0,'286fde090329818b91a0bdecee5277ef','pt','página de contato','auto','2026-12-18 00:54:28','2026-12-18 00:54:28'),
(938,'ui',0,'6165355f512c97039ea8debb6dc68fc4','pt','Quem somos','auto','2026-12-18 00:54:29','2026-12-18 00:54:29'),
(943,'ui',0,'e4da0e0835568b4402c81357650e457c','pt','Regras claras, confiança para todos','auto','2026-12-18 00:54:35','2026-12-18 00:54:35'),
(944,'ui',0,'25da768ce4934e5e82ac6650e89e0767','pt','Termos e condições','auto','2026-12-18 00:54:36','2026-12-18 00:54:36'),
(945,'ui',0,'f65b72614504f4bbef490522b60fb26e','pt','O BioTour conecta viajantes a prestadores de serviços turísticos da Região do Biobío. Para cada parte, preparamos um documento específico com seus direitos, obrigações e condições.','auto','2026-12-18 00:54:38','2026-12-18 00:54:38'),
(946,'ui',0,'9f647eb8645f3d685802847aaf353a88','pt','Hóspedes','auto','2026-12-18 00:54:39','2026-12-18 00:54:39'),
(947,'ui',0,'efed17e98fd77feafbd9e7e7685520cc','pt','Termos para viajantes','auto','2026-12-18 00:54:40','2026-12-18 00:54:40'),
(948,'ui',0,'d97088f14d2c403c7634c915b553886c','pt','Como reservar, pagamentos por transferência bancária, políticas de cancelamento, avaliações e seus direitos como consumidor.','auto','2026-12-18 00:54:41','2026-12-18 00:54:41'),
(949,'ui',0,'779a4d6d6627d31357664154ae848eca','pt','Ler documento','auto','2026-12-18 00:54:43','2026-12-18 00:54:43'),
(950,'ui',0,'8d5b54bc47225a924037b82ad6379d36','pt','Empreendedores','auto','2026-12-18 00:54:44','2026-12-18 00:54:44'),
(951,'ui',0,'f500606c84d56e4fe2fad44cd56f9f98','pt','Termos para empreendedores','auto','2026-12-18 00:54:45','2026-12-18 00:54:45'),
(952,'ui',0,'97d45027263ec3c55d78d4d3339ac4db','pt','Planos de assinatura sem comissão, publicação de serviços, gestão de reservas, padrões de qualidade e permanência na plataforma.','auto','2026-12-18 00:54:47','2026-12-18 00:54:47'),
(953,'ui',0,'c4ea6b660d62e7ef54d21f97abe2d82f','pt','Estes documentos são regidos pela legislação chilena (Lei do Consumidor nº 19.496 e Lei de Dados Pessoais nº 21.719) e não limitam os direitos inalienáveis do consumidor. Tem alguma dúvida?','auto','2026-12-18 00:54:48','2026-12-18 00:54:48'),
(954,'ui',0,'9481d6d5282e6427e18f796dd9fde443','pt','Contacte-nos','auto','2026-12-18 00:54:49','2026-12-18 00:54:49'),
(955,'ui',0,'cf67974c997c216c02faad68dc719042','pt','Versão 1.0 · Última atualização:','auto','2026-12-18 00:54:51','2026-12-18 00:54:51'),
(956,'ui',0,'b5e035600703f99dd75c61e482227436','pt','Faça o seu negócio crescer','auto','2026-12-18 00:54:52','2026-12-18 00:54:52'),
(957,'ui',0,'41c25bedbe24662374caaf91a4bc842a','pt','Planos para PMEs','auto','2026-12-18 00:54:53','2026-12-18 00:54:53'),
(958,'ui',0,'39b6ae0cd1ae1a34f941576d91e91eea','pt','Mais visibilidade, mais reservas e mais visitantes para o seu negócio em Biobío. Você pode fazer upgrade do seu plano quando quiser.','auto','2026-12-18 00:54:54','2026-12-18 00:54:54'),
(959,'ui',0,'3e8c85faeddf890846b5675f068539cd','pt','Em breve, publicaremos nossos planos para pequenas e médias empresas.','auto','2026-12-18 00:54:57','2026-12-18 00:54:57'),
(960,'ui',0,'0b6cbdf7ad2928078f1600a3e8979485','pt','Plano','auto','2026-12-18 00:54:58','2026-12-18 00:54:58'),
(961,'ui',0,'cfd782c61eed194560b5e55b66b631fc','pt','Vamos conversar.','auto','2026-12-18 00:54:59','2026-12-18 00:54:59'),
(962,'ui',0,'d5aa43d869d9d7f981afa7cca2de72fa','pt','Vamos montar o seu plano ideal','auto','2026-12-18 00:55:01','2026-12-18 00:55:01'),
(963,'ui',0,'a76e4ef3db475312392e0f524ae6d452','pt','Seu plano','auto','2026-12-18 00:55:03','2026-12-18 00:55:03'),
(964,'ui',0,'ef38b74cc71bc77007323cd56c9e8b70','pt','Plano atual','auto','2026-12-18 00:55:04','2026-12-18 00:55:04'),
(965,'ui',0,'a851badb347d6644278a5eba3045467e','pt','Pagar com Mercado Pago','auto','2026-12-18 00:55:05','2026-12-18 00:55:05'),
(966,'ui',0,'890564f0d61b0acc2d3d90d440622072','pt','Gratuito?','auto','2026-12-18 00:55:06','2026-12-18 00:55:06'),
(967,'ui',0,'a1a3270f1561dc8b5949de3d14e69373','pt','Solicitar este plano','auto','2026-12-18 00:55:07','2026-12-18 00:55:07'),
(968,'ui',0,'106c29721ce8fdedb6575a8059a9129b','pt','Quero este plano','auto','2026-12-18 00:55:09','2026-12-18 00:55:09'),
(969,'ui',0,'deb5dab2410ed4004a8f32e2c7571992','pt','Mensal','auto','2026-12-18 00:55:09','2026-12-18 00:55:09'),
(970,'ui',0,'45a0070ddf2f938610a7cac3af7eb79d','pt','Tem dúvidas sobre qual plano é o ideal para você?','auto','2026-12-18 00:55:11','2026-12-18 00:55:11'),
(971,'ui',0,'0672c5de89886ca3d350024408c5891a','pt','Planos sem comissão por reserva: você recebe 100% do valor das suas reservas. Sua PME é aprovada pela equipe da BioTour antes de ser publicada. Os benefícios e os preços podem ser ajustados.','auto','2026-12-18 00:55:12','2026-12-18 00:55:12'),
(972,'ui',0,'8fd8607ef613374bcece9eda74c25eff','pt','Modo de demonstração · pagamento simulado','auto','2026-12-18 00:55:13','2026-12-18 00:55:13'),
(973,'ui',0,'78cbc373ab909b583831afaa923fd718','pt','Você está contratando','auto','2026-12-18 00:55:15','2026-12-18 00:55:15'),
(974,'ui',0,'d2db8a610f8c7c0785d2d92a6e8c450e','pt','mês','auto','2026-12-18 00:55:16','2026-12-18 00:55:16'),
(975,'ui',0,'d9b669fae555fe415dfe19dbe55bf31e','pt','Empreendimento','auto','2026-12-18 00:55:17','2026-12-18 00:55:17'),
(976,'ui',0,'e0a6a5480eebd318160269c8e1f1cf8f','pt','Plano mensal','auto','2026-12-18 00:55:18','2026-12-18 00:55:18'),
(977,'ui',0,'983e188d47ba3bb06a82a6d89b4bca00','pt','Referência','auto','2026-12-18 00:55:19','2026-12-18 00:55:19'),
(978,'ui',0,'2e39f6303b151efe944851343d399002','pt','instrumento de pagamento','auto','2026-12-18 00:55:20','2026-12-18 00:55:20'),
(979,'ui',0,'e3d52594c1ac9d9733a97622092eed83','pt','Esta é uma passarela','auto','2026-12-18 00:55:21','2026-12-18 00:55:21'),
(980,'ui',0,'f0f01183a15f34b011e0b504be93f002','pt','simulada','auto','2026-12-18 00:55:23','2026-12-18 00:55:23'),
(981,'ui',0,'20bbd1891b13611ce6d549e8e0c9aa9c','pt','para a demonstração: nenhuma cobrança real é feita e nenhum dado do cartão é solicitado. Ao confirmar, seu plano é ativado e a venda é registrada.','auto','2026-12-18 00:55:24','2026-12-18 00:55:24'),
(982,'ui',0,'cc5b5a397d5b4c462fc9eec714914c00','pt','Pagar','auto','2026-12-18 00:55:25','2026-12-18 00:55:25'),
(983,'ui',0,'430a662507f53bbbae42dcefe399e170','pt','Cancelar e voltar aos planos','auto','2026-12-18 00:55:27','2026-12-18 00:55:27'),
(984,'ui',0,'0d2314a45139ace9caaee6c8f334a6cb','pt','Pagamento protegido. A BioTour não armazena os dados do seu cartão.','auto','2026-12-18 00:55:28','2026-12-18 00:55:28'),
(985,'ui',0,'3787c87a5a1107977bd1762b0541c196','pt','INTELIGÊNCIA ARTIFICIAL','auto','2026-12-18 00:55:29','2026-12-18 00:55:29'),
(987,'ui',0,'55800f4cdc2b5e8382da49ecc9ad0d06','pt','O que queres fazer?','auto','2026-12-18 00:55:31','2026-12-18 00:55:31'),
(988,'ui',0,'7730702de8c753e3837551fa4bd21e31','pt','Qualquer experiência','auto','2026-12-18 00:55:33','2026-12-18 00:55:33'),
(989,'ui',0,'f4b41d382c9a6ac248241a5267788cd9','pt','Onde?','auto','2026-12-18 00:55:34','2026-12-18 00:55:34'),
(990,'ui',0,'a693cfa1a8581ef4c05bd358b4d4e7d4','pt','Rio Cuando','auto','2026-12-18 00:55:35','2026-12-18 00:55:35'),
(991,'ui',0,'66202188f178cb9de886335d9cbd154a','pt','Quantos?','auto','2026-12-18 00:55:37','2026-12-18 00:55:37'),
(992,'ui',0,'6f67ae6753e045220715b92aa3351eca','pt','Orçamento por pessoa?','auto','2026-12-18 00:55:38','2026-12-18 00:55:38'),
(993,'ui',0,'bb93200e820b1280259fa089508e3be7','pt','Sem preferência','auto','2026-12-18 00:55:39','2026-12-18 00:55:39'),
(995,'ui',0,'75e2b4b7c7508cb03290520400e1a423','pt','Média (até US$ 40 mil)','auto','2026-12-18 00:55:42','2026-12-18 00:55:42'),
(997,'ui',0,'6ea497c4c9221d70a256ccd550bf7a7f','pt','Ver recomendações','auto','2026-12-18 00:55:45','2026-12-18 00:55:45'),
(998,'ui',0,'0d84e2ce30d45ff358da4df7717558f6','pt','plano de marcha','auto','2026-12-18 00:55:46','2026-12-18 00:55:46'),
(1000,'ui',0,'525b1a32085246f196af0c3ea9f8e74f','pt','Começar de novo','auto','2026-12-18 00:55:48','2026-12-18 00:55:48'),
(1001,'ui',0,'09e111df2cbbb891fd6564c802e25693','pt','Estamos acumulando experiências neste município. Hoje, o BioTour atua em','auto','2026-12-18 00:55:49','2026-12-18 00:55:49'),
(1002,'ui',0,'44b74407d7362a6c865502b0a11d13ca','pt','back soon','auto','2026-12-18 00:55:51','2026-12-18 00:55:51'),
(1003,'ui',0,'862fa4aeaf78f5d8d93612ed3a2fe631','pt','Ver','auto','2026-12-18 00:55:52','2026-12-18 00:55:52'),
(1004,'ui',0,'d0a88c8c27a434d56d18c675b741c646','pt','Reservar acomodação','auto','2026-12-18 00:55:53','2026-12-18 00:55:53'),
(1005,'ui',0,'6d467e1d8a9156b5cf72ce80e9c0a505','pt','Escolha suas datas e o número de pessoas. Seu pedido será enviado ao anfitrião para aprovação.','auto','2026-12-18 00:55:54','2026-12-18 00:55:54'),
(1006,'ui',0,'3e2b838cab38569b61168653b301e304','pt','Entrada','auto','2026-12-18 00:55:56','2026-12-18 00:55:56'),
(1007,'ui',0,'326aabb4cc49a35d10d8e6a1fb599652','pt','Saída','auto','2026-12-18 00:55:57','2026-12-18 00:55:57'),
(1008,'ui',0,'bb882cad01336305cb6dfb69dddc463f','pt','Hóspedes','auto','2026-12-18 00:55:58','2026-12-18 00:55:58'),
(1009,'ui',0,'f9f4118e9a7f288826dc1a8699deac92','pt','Máximo','auto','2026-12-18 00:55:59','2026-12-18 00:55:59'),
(1010,'ui',0,'adbaf9104402ec96e07ecbe74a11c148','pt','noite(s)','auto','2026-12-18 00:56:01','2026-12-18 00:56:01'),
(1011,'ui',0,'79ab4e8bfad7c0af7da4750234851e82','pt','Total estimado','auto','2026-12-18 00:56:02','2026-12-18 00:56:02'),
(1012,'ui',0,'784ce43d9ca663809c80133269c05bd3','pt','Confirmar reserva','auto','2026-12-18 00:56:03','2026-12-18 00:56:03'),
(1013,'ui',0,'1d4a5c8161dd14ef477927a42af874e9','pt','Ao fazer a reserva, você recebe uma','auto','2026-12-18 00:56:04','2026-12-18 00:56:04'),
(1014,'ui',0,'201e2c6c64ec5a6aa377700e669050fb','pt','palavra-chave de confirmação','auto','2026-12-18 00:56:05','2026-12-18 00:56:05'),
(1015,'ui',0,'d68470ebeffda63e0bc11cad3c33802f','pt','O contato é sempre dentro da BioTour.','auto','2026-12-18 00:56:07','2026-12-18 00:56:07'),
(1016,'ui',0,'83d3d8e831f119b5008c9806cb1926e8','pt','colaboradores pessoais','auto','2026-12-18 00:56:08','2026-12-18 00:56:08'),
(1017,'ui',0,'d6d5e1f3bf9880ce1705223fe765b44e','pt','Essas datas já estão reservadas. Escolha outro período disponível.','auto','2026-12-18 00:56:09','2026-12-18 00:56:09'),
(1018,'ui',0,'506e6f34e83962070200c31814d8b5ef','pt','Datas indisponíveis:','auto','2026-12-18 00:56:10','2026-12-18 00:56:10'),
(1019,'ui',0,'dcd80ecdb5ac05a9ee886580fe639ce3','pt','Empreenda conosco','auto','2026-12-18 00:56:12','2026-12-18 00:56:12'),
(1020,'ui',0,'3f11479d1399bdf391d0670f2bbe0215','pt','Adicione o seu negócio ao BioTour','auto','2026-12-18 00:56:13','2026-12-18 00:56:13'),
(1021,'ui',0,'edad6d2cb9461ad46e3b42a9254c20b9','pt','Mostre o seu empreendimento turístico do Biobío para quem visita a região. Deixe seus dados e entraremos em contato com você para ativar sua conta.','auto','2026-12-18 00:56:14','2026-12-18 00:56:14'),
(1022,'ui',0,'691ffed8543ba54a62c66700a3c26f00','pt','Ver planos','auto','2026-12-18 00:56:16','2026-12-18 00:56:16'),
(1023,'ui',0,'75c40b07caa0042c2cdb09cc6badc9d4','pt','Nome comercial','auto','2026-12-18 00:56:17','2026-12-18 00:56:17'),
(1024,'ui',0,'649837808e0894982a675fa8a4c55bc6','pt','Nome da empresa/razão social','auto','2026-12-18 00:56:19','2026-12-18 00:56:19'),
(1025,'ui',0,'24eb255c86f1ca32267cde5ff4acbe68','pt','Categoria/item','auto','2026-12-18 00:56:20','2026-12-18 00:56:20'),
(1026,'ui',0,'e877f3f06a2868e40d261b8d41ceaabe','pt','Escolher uma categoria','auto','2026-12-18 00:56:21','2026-12-18 00:56:21'),
(1027,'ui',0,'f04c54105510249e49af8b509e3f7a42','pt','E-mail','auto','2026-12-18 00:56:22','2026-12-18 00:56:22'),
(1028,'ui',0,'72f0e622944b42fd22bd1b4e41734915','pt','Telefone | Whatsapp','auto','2026-12-18 00:56:23','2026-12-18 00:56:23'),
(1029,'ui',0,'221c41f9b8e1d37909a317e64512dcd9','pt','Comuna','auto','2026-12-18 00:56:24','2026-12-18 00:56:24'),
(1030,'ui',0,'df2cafc5f6fae729a2e6a7e3f2c08814','pt','Escolha seu município...','auto','2026-12-18 00:56:26','2026-12-18 00:56:26'),
(1031,'ui',0,'60d2214fb05d138a39ae4fdbe3a3eb7b','pt','Endereço','auto','2026-12-18 00:56:27','2026-12-18 00:56:27'),
(1032,'ui',0,'4de813b26c7cae74abfd15d64eb72599','pt','Rua, número, setor, município','auto','2026-12-18 00:56:28','2026-12-18 00:56:28'),
(1033,'ui',0,'d7e2b071756bfcc45b64b89616ddccb8','pt','Conte-nos sobre o seu negócio','auto','2026-12-18 00:56:29','2026-12-18 00:56:29'),
(1034,'ui',0,'c8c31db9ffa9057f0214a37cc4e400b2','pt','O que você oferece, onde fica, para quem...','auto','2026-12-18 00:56:30','2026-12-18 00:56:30'),
(1035,'ui',0,'68558f54ac7819d56150b2b5a9d22246','pt','Situação tributária','auto','2026-12-18 00:56:32','2026-12-18 00:56:32'),
(1036,'ui',0,'3b42fc8ff1d0ac650fb179303c0c6578','pt','Por lei (Circular SII nº 38/2025), plataformas como a BioTour devem registrar sua situação fiscal. Escolha a opção correspondente:','auto','2026-12-18 00:56:33','2026-12-18 00:56:33'),
(1037,'ui',0,'9470019b4abee5c5c7ef58cad2861f81','pt','Empresa (tenho RUT de empresa)','auto','2026-12-18 00:56:34','2026-12-18 00:56:34'),
(1038,'ui',0,'d83df82856787d2c8dd8008fe33fc758','pt','Ainda não tenho início de atividades','auto','2026-12-18 00:56:36','2026-12-18 00:56:36'),
(1039,'ui',0,'2694515ce154cb26c0cb3a987e1c01d6','pt','Pessoa física ou jurídica?','auto','2026-12-18 00:56:37','2026-12-18 00:56:37'),
(1040,'ui',0,'fae03425040e32f63ef70044014f7555','pt','Pessoa jurídica (empresa)','auto','2026-12-18 00:56:38','2026-12-18 00:56:38'),
(1041,'ui',0,'12ba9fd7c3e020274a1501c1b5814c68','pt','Pessoa','auto','2026-12-18 00:56:39','2026-12-18 00:56:39'),
(1042,'ui',0,'70d8f44485009076523607ed0a4fda18','pt','RUT','auto','2026-12-18 00:56:40','2026-12-18 00:56:40'),
(1043,'ui',0,'c1b6488f10f51c14570c4b49591612c4','pt','Representação processual','auto','2026-12-18 00:56:41','2026-12-18 00:56:41'),
(1044,'ui',0,'a6d9565063e673e6c6f3c81855e5e720','pt','RUT do representante legal','auto','2026-12-18 00:56:43','2026-12-18 00:56:43'),
(1045,'ui',0,'9977be869968253ec93f5c649256f0b4','pt','Ramo/atividade','auto','2026-12-18 00:56:44','2026-12-18 00:56:44'),
(1046,'ui',0,'4a6efd9db8175d143cbb782185065dcf','pt','Comprovante de início das atividades (PDF, opcional)','auto','2026-12-18 00:56:45','2026-12-18 00:56:45'),
(1047,'ui',0,'654f0596af5fcf8f71191afaeb98fd68','pt','Você pode baixá-lo em \"Minha SII\". Isso nos ajuda a validar sua conta mais rapidamente.','auto','2026-12-18 00:56:46','2026-12-18 00:56:46'),
(1048,'ui',0,'a66185efe3fc80f6bfb4b48a6beea2ac','pt','Para publicar no BioTour, você precisa iniciar atividades no SII (é gratuito e pode ser apenas para notas fiscais de vendas e serviços). Ajudamos você a fazer isso durante o seu teste grátis.','auto','2026-12-18 00:56:48','2026-12-18 00:56:48'),
(1049,'ui',0,'d478e02ca0bc42f27e9fe6c7f48a99a0','pt','Iniciar atividades no SII','auto','2026-12-18 00:56:49','2026-12-18 00:56:49'),
(1050,'ui',0,'5d0e0109a7732a10f497a356fd2ee8f5','pt','Sua empresa em um dia','auto','2026-12-18 00:56:50','2026-12-18 00:56:50'),
(1051,'ui',0,'1cf102ba6745a234a91edece48e28938','pt','A BioTour informa ao SII, quando aplicável, os prestadores que declaram não ter início de atividades (Lei 21.713).','auto','2026-12-18 00:56:52','2026-12-18 00:56:52'),
(1052,'ui',0,'5948e72890c7cd9fc6d2f1d230ca98bf','pt','Compromisso com a qualidade','auto','2026-12-18 00:56:53','2026-12-18 00:56:53'),
(1053,'ui',0,'1d693a55a9af5dc5d443f80971a51555','pt','A BioTour é uma comunidade de turismo de qualidade. Os empreendimentos são classificados de acordo com a avaliação média dos seus viajantes (padrões de estadia):','auto','2026-12-18 00:56:54','2026-12-18 00:56:54'),
(1054,'ui',0,'75d0f234e722f37608dc683415c7d4dd','pt','Conteúdo em destaque','auto','2026-12-18 00:56:56','2026-12-18 00:56:56'),
(1055,'ui',0,'ca49d6ff0b13ddea1e094ce3420b279d','pt','Ativo','auto','2026-12-18 00:56:57','2026-12-18 00:56:57'),
(1056,'ui',0,'f4e6596b9bd990b5c144391cbfba1a57','pt','Ativo em observação','auto','2026-12-18 00:56:58','2026-12-18 00:56:58'),
(1057,'ui',0,'3ce724e81f9f58d48f4a5efad88275bb','pt','Baixo','auto','2026-12-18 00:57:00','2026-12-18 00:57:00'),
(1058,'ui',0,'cb19632101313f328c0dc41eb13a7771','pt','Suspensão','auto','2026-12-18 00:57:01','2026-12-18 00:57:01'),
(1059,'ui',0,'470b12eb8b5f3ffcacdaa1070c4dda58','pt','Condição de permanência:','auto','2026-12-18 00:57:03','2026-12-18 00:57:03'),
(1060,'ui',0,'21963b604d804a4d8ef2c8a23b9e766b','pt','Os empreendimentos com uma avaliação média inferior a 3,0 ★ e pelo menos 5 avaliações verificadas são suspensos; a reintegração está sujeita a avaliação após um período mínimo de 30 dias a partir da suspensão. Você pode conferir os detalhes nos','auto','2026-12-18 00:57:05','2026-12-18 00:57:05'),
(1061,'ui',0,'98753048288b13670e206c3c52e84d6f','pt','termos para empreendedores','auto','2026-12-18 00:57:06','2026-12-18 00:57:06'),
(1062,'ui',0,'7b46ec7a3bbb92ce8b5de82f3fc1484e','pt','Declaro que li e compreendi os padrões de qualidade e as condições de permanência da BioTour.','auto','2026-12-18 00:57:07','2026-12-18 00:57:07'),
(1063,'ui',0,'879f3de3716153d8459db779fe256b3e','pt','Enviar pedido','auto','2026-12-18 00:57:08','2026-12-18 00:57:08'),
(1064,'ui',0,'7cb42facd4bb7902f05124aaad6c51f9','pt','Ao enviar, a BioTour usará esses dados apenas para entrar em contato com você.','auto','2026-12-18 00:57:10','2026-12-18 00:57:10'),
(1065,'ui',0,'a60142eaf28c77df8aba656a0570b156','pt','noite','auto','2026-12-18 00:57:11','2026-12-18 00:57:11'),
(1066,'ui',0,'8e406feab23e1239a50b0d329b0754fb','pt','Denominações de Grupos','auto','2026-12-18 00:57:12','2026-12-18 00:57:12'),
(1067,'ui',0,'4ee5f816686553f4f3bc372be49f3745','pt','Acessível','auto','2026-12-18 00:57:13','2026-12-18 00:57:13'),
(1068,'ui',0,'2cff48fee136ee81d35f3e5a16d9f263','pt','Ar Condicionado','auto','2026-12-18 00:57:15','2026-12-18 00:57:15'),
(1069,'ui',0,'27c5cfe169d6a598443c41302833ceca','pt','Pequeno-almoço','auto','2026-12-18 00:57:16','2026-12-18 00:57:16'),
(1070,'ui',0,'4e3ee68cb8ef250584747a8787376ce6','pt','Equipamento','auto','2026-12-18 00:57:18','2026-12-18 00:57:18'),
(1071,'ui',0,'4525e925e11ada1ae02bce9eb3a76679','pt','Estacionamento','auto','2026-12-18 00:57:19','2026-12-18 00:57:19'),
(1072,'ui',0,'090f549a7ef145a57088aca0eee3b97c','pt','Fogão','auto','2026-12-18 00:57:20','2026-12-18 00:57:20'),
(1073,'ui',0,'0582bb5662408a1ad4f329f2f39e119f','pt','Guia local','auto','2026-12-18 00:57:22','2026-12-18 00:57:22'),
(1074,'ui',0,'5b8ff23ec891a4d35f0b5add8b42c12e','pt','Pet-friendly','auto','2026-12-18 00:57:23','2026-12-18 00:57:23'),
(1075,'ui',0,'6568026eb3bf3fa233b576b5ab00b1a5','pt','Churrasqueira','auto','2026-12-18 00:57:25','2026-12-18 00:57:25'),
(1076,'ui',0,'8ddd9fefa91e1a4468ea4c7881bcc122','pt','Tino','auto','2026-12-18 00:57:26','2026-12-18 00:57:26'),
(1077,'ui',0,'d58a4a08fbb7e7d5d762ccda14e78303','pt','TRANSFERÊNCIA','auto','2026-12-18 00:57:28','2026-12-18 00:57:28'),
(1078,'ui',0,'dcdf2ad5ef00ab2fdc8b67c7b0fbbe28','pt','Vista para o rio','auto','2026-12-18 00:57:29','2026-12-18 00:57:29'),
(1079,'ui',0,'dbbd91fb2aed7056f4aeac45a5452357','pt','Wi-Fi','auto','2026-12-18 00:57:30','2026-12-18 00:57:30'),
(1081,'ui',0,'b705c3ee0930fd305b10e1a4da257fd7','pt','Rio e lagos','auto','2026-12-18 00:57:32','2026-12-18 00:57:32'),
(1082,'ui',0,'e83a24ad7bf103c867fffd5b4e4be1de','pt','Experiências da categoria \"Rios e lagos\"','auto','2026-12-18 00:57:34','2026-12-18 00:57:34'),
(1083,'ui',0,'5ceddb378eec4c727001682f56298aec','pt','Montanha','auto','2026-12-18 00:57:35','2026-12-18 00:57:35'),
(1084,'ui',0,'902c2690f4d6bc8e92ba9f3a376a4901','pt','Experiências da categoria Montanha','auto','2026-12-18 00:57:36','2026-12-18 00:57:36'),
(1085,'ui',0,'d63539b1281e80c18b312434d517f3c8','pt','Neve','auto','2026-12-18 00:57:37','2026-12-18 00:57:37'),
(1086,'ui',0,'843b3a698b2ef4cc8a1df0c5c4b24ba9','pt','Experiências da categoria Neve','auto','2026-12-18 00:57:39','2026-12-18 00:57:39'),
(1087,'ui',0,'3be80a5636b81dce57b1ae987b75476b','pt','Praias','auto','2026-12-18 00:57:40','2026-12-18 00:57:40'),
(1088,'ui',0,'15a0517ec08fb16a63f703f9e5c6c633','pt','Experiências da categoria Praias','auto','2026-12-18 00:57:42','2026-12-18 00:57:42'),
(1089,'ui',0,'61c343a4d7197eea001770a5bff9c33f','pt','Trekking','auto','2026-12-18 00:57:43','2026-12-18 00:57:43'),
(1090,'ui',0,'b1614c68cfbac9d3b5b8f21b6fc81883','pt','Experiências da categoria Trekking','auto','2026-12-18 00:57:44','2026-12-18 00:57:44'),
(1091,'ui',0,'5a1fc463e3dd28ba7de6fff5f4cbc8c3','pt','Fonte termal','auto','2026-12-18 00:57:45','2026-12-18 00:57:45'),
(1092,'ui',0,'45211e884db9714b062d933cfcd5a3e9','pt','Experiências da categoria Termas','auto','2026-12-18 00:57:47','2026-12-18 00:57:47'),
(1093,'ui',0,'6a206e253efbf80082ec1f075aa09f80','pt','Vinhas','auto','2026-12-18 00:57:48','2026-12-18 00:57:48'),
(1094,'ui',0,'1e388a804b38cca1726475858013be6a','pt','Experiências da categoria Vinhedos','auto','2026-12-18 00:57:49','2026-12-18 00:57:49'),
(1095,'ui',0,'9de5237517033db39bf1c6a2ee542496','pt','Gastronomia','auto','2026-12-18 00:57:51','2026-12-18 00:57:51'),
(1096,'ui',0,'986eca33377bb86f0e2344522853baeb','pt','Experiências da categoria Gastronomia','auto','2026-12-18 00:57:52','2026-12-18 00:57:52'),
(1097,'ui',0,'a7e8cdae91be9ccada69ea0c0da5c26d','pt','Cultura','auto','2026-12-18 00:57:53','2026-12-18 00:57:53'),
(1098,'ui',0,'b83108f27a18ff2c261a09ea504b4f6e','pt','Experiências da categoria Cultura','auto','2026-12-18 00:57:55','2026-12-18 00:57:55'),
(1099,'ui',0,'858646c63b9cff527d7f90df8abc7806','pt','Aventura','auto','2026-12-18 00:57:56','2026-12-18 00:57:56'),
(1100,'ui',0,'92a2409356df8f562a4aa16a12c43b91','pt','Experiências da categoria Aventura','auto','2026-12-18 00:57:57','2026-12-18 00:57:57'),
(1101,'ui',0,'f2901a893d204f609b9d6d6b11a481b4','pt','Relax','auto','2026-12-18 00:57:58','2026-12-18 00:57:58'),
(1102,'ui',0,'1419d4ed7c0c4fc04c665d1bba9f3802','pt','Experiências da categoria Relaxamento','auto','2026-12-18 00:58:00','2026-12-18 00:58:00'),
(1103,'ui',0,'ad8482310b9373e41450daa44f772ce8','pt','Experiências da categoria Cidade','auto','2026-12-18 00:58:01','2026-12-18 00:58:01'),
(1104,'ui',0,'a80b4c72b9b4436270c29f2539cc259c','pt','Família','auto','2026-12-18 00:58:02','2026-12-18 00:58:02'),
(1105,'ui',0,'7430fe1310231f565f8443004fc04aff','pt','Experiências da categoria Família','auto','2026-12-18 00:58:04','2026-12-18 00:58:04'),
(1106,'ui',0,'b0acc50eb53519d03e9b4bfc312b0390','pt','Alojamentos','auto','2026-12-18 00:58:05','2026-12-18 00:58:05'),
(1107,'ui',0,'fd1448c11eebf34e25bb1081d68da1fa','pt','Experiências da categoria Acomodações','auto','2026-12-18 00:58:06','2026-12-18 00:58:06'),
(1108,'ui',0,'f140ef9b1ec0b7e59f4978c3b1fed7e8','pt','Experiências','auto','2026-12-18 00:58:08','2026-12-18 00:58:08'),
(1109,'ui',0,'091ca50966d3c740080089bb8dbd5caa','pt','Experiências da categoria Experiências','auto','2026-12-18 00:58:09','2026-12-18 00:58:09'),
(1110,'ui',0,'772dc0fd3b3be7ac75f1b6f7c8537477','pt','Piscina','auto','2026-12-18 00:58:10','2026-12-18 00:58:10'),
(1111,'ui',0,'0a89dfbd000a79d44e03df329138a049','pt','Experiências da categoria Piscina','auto','2026-12-18 00:58:12','2026-12-18 00:58:12'),
(1112,'ui',0,'effd370207c7b5f558b3dbcbb65fe7c8','pt','Centro de Eventos','auto','2026-12-18 00:58:13','2026-12-18 00:58:13'),
(1113,'ui',0,'01e95edabf9c1f970d92f48ffb2bfbfc','pt','Experiências da categoria Centro de eventos','auto','2026-12-18 00:58:14','2026-12-18 00:58:14'),
(1114,'ui',0,'7984d430bb84932ee7b9f8bb65648a39','pt','Alto Biobío','auto','2026-12-18 00:58:16','2026-12-18 00:58:16'),
(1115,'ui',0,'5da77c346826157428e72b84e60e5b00','pt','Experiências no município de Alto Biobío','auto','2026-12-18 00:58:17','2026-12-18 00:58:17'),
(1116,'ui',0,'bca33cdf5402c736666eff64c867f4d9','pt','Antuco','auto','2026-12-18 00:58:18','2026-12-18 00:58:18'),
(1117,'ui',0,'14251dd60bda8712dce74f9aa6872000','pt','Experiências no município de Antuco','auto','2026-12-18 00:58:20','2026-12-18 00:58:20'),
(1118,'ui',0,'2663c4c27feef1c86d22b171bbaa280c','pt','arte de arremeço tipo campânula','auto','2026-12-18 00:58:21','2026-12-18 00:58:21'),
(1119,'ui',0,'74bdca676e37b64680f2cb34cb69dd2c','pt','Experiências no município de Cabrero','auto','2026-12-18 00:58:22','2026-12-18 00:58:22'),
(1120,'ui',0,'50b55f623eec1e9b1f9b3a5111614ab3','pt','Laja','auto','2026-12-18 00:58:23','2026-12-18 00:58:23'),
(1121,'ui',0,'1ac6cd172a8ff7ea75212905243458d6','pt','Experiências no município de Laja','auto','2026-12-18 00:58:25','2026-12-18 00:58:25'),
(1122,'ui',0,'6c78382fa56f9886e52dea0170bd82e7','pt','Los Angeles','auto','2026-12-18 00:58:26','2026-12-18 00:58:26'),
(1123,'ui',0,'746f314431fe73b309eb32daa57f936e','pt','Experiências no município de Los Angeles','auto','2026-12-18 00:58:27','2026-12-18 00:58:27'),
(1124,'ui',0,'aef542ddaa42a46627c6633d6ad83f03','pt','Mulchén','auto','2026-12-18 00:58:29','2026-12-18 00:58:29'),
(1125,'ui',0,'279d4641b0bab24cc7e2a862b648e4ae','pt','Experiências no município de Mulchén','auto','2026-12-18 00:58:30','2026-12-18 00:58:30'),
(1126,'ui',0,'ada9dc9c3e61c460cbe3e253a3dda55c','pt','Experiências no município de Nacimiento','auto','2026-12-18 00:58:31','2026-12-18 00:58:31'),
(1127,'ui',0,'07f4b3f624c818ffada76e6b219fccf1','pt','Negrete','auto','2026-12-18 00:58:32','2026-12-18 00:58:32'),
(1128,'ui',0,'551df7e4c98b4be0cb21b428bb4e8904','pt','Experiências no município de Negrete','auto','2026-12-18 00:58:33','2026-12-18 00:58:33'),
(1129,'ui',0,'c60ce91bba2fe981d8ce5e8e11f8f478','pt','Quilaco','auto','2026-12-18 00:58:35','2026-12-18 00:58:35'),
(1130,'ui',0,'dac200d530429ce7a130a8ed88aa8092','pt','Experiências no município de Quilaco','auto','2026-12-18 00:58:36','2026-12-18 00:58:36'),
(1131,'ui',0,'8e2b3ae1b765020a53005d27ed2b442d','pt','Quilleco','auto','2026-12-18 00:58:38','2026-12-18 00:58:38'),
(1132,'ui',0,'0432eb3b2a392187bfdeaa81621c3f3d','pt','Experiências no município de Quilleco','auto','2026-12-18 00:58:39','2026-12-18 00:58:39'),
(1133,'ui',0,'ccd43610a59373442fa92b0453f8cc82','pt','São Rosendo','auto','2026-12-18 00:58:40','2026-12-18 00:58:40'),
(1134,'ui',0,'594cad7a1998b149271acbded24bf97a','pt','Experiências no município de San Rosendo','auto','2026-12-18 00:58:42','2026-12-18 00:58:42'),
(1135,'ui',0,'1a0dd96d795cbc61397e696372e1aa8e','pt','Santa Bárbara','auto','2026-12-18 00:58:43','2026-12-18 00:58:43'),
(1136,'ui',0,'68cd4a7fd6fa58984bd721d92d88c596','pt','Experiências no município de Santa Bárbara','auto','2026-12-18 00:58:44','2026-12-18 00:58:44'),
(1137,'ui',0,'478ee67c827a5416ff9fe030c6cad970','pt','Tucapel','auto','2026-12-18 00:58:45','2026-12-18 00:58:45'),
(1138,'ui',0,'b9985baa1344b585b7c9d331be68de68','pt','Experiências no município de Tucapel','auto','2026-12-18 00:58:46','2026-12-18 00:58:46'),
(1139,'ui',0,'22cfad4594e3a2dcddf33bdac769a833','pt','Yumbel','auto','2026-12-18 00:58:48','2026-12-18 00:58:48'),
(1140,'ui',0,'0decbf17f90b7f1be4e2f3ecdd5bddf1','pt','Experiências no município de Yumbel','auto','2026-12-18 00:58:50','2026-12-18 00:58:50'),
(1141,'ui',0,'5ff2ef962c496bd308cfe76b4a4efa2e','pt','Perfil completo','auto','2026-12-18 00:58:51','2026-12-18 00:58:51'),
(1142,'ui',0,'821184096e2d06658bc54946fd10171c','pt','galeria de fotos, descrição, serviços e localização.','auto','2026-12-18 00:58:52','2026-12-18 00:58:52'),
(1143,'ui',0,'b967d2718dfe0df565563a0d4bcb7010','pt','Gerencie suas reservas','auto','2026-12-18 00:58:53','2026-12-18 00:58:53'),
(1144,'ui',0,'2c0f81033dd6ae7774aefbc2527c9ffa','pt','Receba, confirme e gerencie a partir do seu calendário.','auto','2026-12-18 00:58:55','2026-12-18 00:58:55'),
(1145,'ui',0,'82f8c03a1054a6539899a9a04385c1f2','pt','Maior visibilidade','auto','2026-12-18 00:58:56','2026-12-18 00:58:56'),
(1146,'ui',0,'95fe08718c8bc44c1bfbc9dfa9337591','pt','Faça parte da rede de turismo da BioTour e alcance mais viajantes.','auto','2026-12-18 00:58:57','2026-12-18 00:58:57'),
(1147,'ui',0,'7c3b25b1f89db78e77918528d4884001','pt','Sem taxa de comissão','auto','2026-12-18 00:58:59','2026-12-18 00:58:59'),
(1148,'ui',0,'6f7afe4cf8d27d07a8c6f77a8fb28cf7','pt','Receba 100% do valor das suas reservas.','auto','2026-12-18 00:59:00','2026-12-18 00:59:00'),
(1149,'ui',0,'a000a68db1349b9f725d9a4cc273ddd6','pt','Tudo do Plano 1','auto','2026-12-18 00:59:01','2026-12-18 00:59:01'),
(1150,'ui',0,'63c965daaddb0cac8c10d63abdbdc9c1','pt','Perfil, gestão de reservas, calendário e 0% de comissão.','auto','2026-12-18 00:59:03','2026-12-18 00:59:03'),
(1151,'ui',0,'a61437cbd2d47e046fe32ef6b164cdd8','pt','1 vídeo por mês','auto','2026-12-18 00:59:04','2026-12-18 00:59:04'),
(1152,'ui',0,'5602bf0e9d1a0eaf52f2dd5387bd2868','pt','Produção e divulgação no Instagram, Facebook, YouTube e TikTok.','auto','2026-12-18 00:59:05','2026-12-18 00:59:05'),
(1153,'ui',0,'107a3ade745cc5941cef4756ae07ddad','pt','Maior alcance e reservas','auto','2026-12-18 00:59:06','2026-12-18 00:59:06'),
(1154,'ui',0,'db69ffacf0af7cfcdcdec0b4da779132','pt','Aumente sua visibilidade, gere confiança e atraia mais clientes.','auto','2026-12-18 00:59:08','2026-12-18 00:59:08'),
(1155,'ui',0,'0afa5e3c5cbcc05688a1e1bb91fc00bc','pt','Estratégia personalizada','auto','2026-12-18 00:59:09','2026-12-18 00:59:09'),
(1156,'ui',0,'bd8e29cfa1b335001ef577edf00ddc8e','pt','um plano de acordo com seus objetivos e a estação.','auto','2026-12-18 00:59:11','2026-12-18 00:59:11'),
(1157,'ui',0,'e27f69a8eb8e81864a38e607067ec863','pt','Maior produção audiovisual','auto','2026-12-18 00:59:12','2026-12-18 00:59:12'),
(1158,'ui',0,'0957665a87b55c96d12ed7e4160ff97f','pt','mais vídeos, reels e coberturas especiais.','auto','2026-12-18 00:59:13','2026-12-18 00:59:13'),
(1159,'ui',0,'82de58851e5e94885b999d7994ba72fd','pt','Campanhas de alto impacto','auto','2026-12-18 00:59:14','2026-12-18 00:59:14'),
(1160,'ui',0,'b8ef99e0061be32516d9e5cca6fd83fd','pt','Divulgação em destaque na plataforma e nas nossas redes sociais.','auto','2026-12-18 00:59:16','2026-12-18 00:59:16'),
(1161,'ui',0,'2e597100d8517c6562383c38419bd3a8','pt','Acompanhamento contínuo','auto','2026-12-18 00:59:17','2026-12-18 00:59:17'),
(1162,'ui',0,'4b6592eeced9486a5481ddfd606ae611','pt','Assessoria estratégica e acompanhamento de resultados.','auto','2026-12-18 00:59:19','2026-12-18 00:59:19'),
(1163,'ui',0,'13b303a6c0d90897b5375ce901acc445','pt','Fléxivel','auto','2026-12-18 00:59:20','2026-12-18 00:59:20'),
(1164,'ui',0,'8b07d0caba9c6b76ed653e655ad377e3','pt','Reembolso integral ao cancelar com 1 dia ou mais de antecedência.','auto','2026-12-18 00:59:21','2026-12-18 00:59:21'),
(1165,'ui',0,'6f15e91f6b8fe5dd041b001239da112d','pt','Moderado','auto','2026-12-18 00:59:22','2026-12-18 00:59:22'),
(1166,'ui',0,'7679693292bf67870f2c474b66510171','pt','Reembolso de 100% com 5 dias ou mais; 50% entre 1 e 5 dias.','auto','2026-12-18 00:59:24','2026-12-18 00:59:24'),
(1167,'ui',0,'666f52811c1d1501d70f53f3e53c9942','pt','Estrita','auto','2026-12-18 00:59:25','2026-12-18 00:59:25'),
(1168,'ui',0,'47a353025387149392fc634bf15739c5','pt','Reembolso de 100% com 14 dias ou mais; 50% entre 7 e 14 dias.','auto','2026-12-18 00:59:26','2026-12-18 00:59:26'),
(1169,'ui',0,'c3502d7281554dd9ff6b7c89d4c56015','pt','Excelente','auto','2026-12-18 00:59:27','2026-12-18 00:59:27'),
(1170,'ui',0,'c3b8e5a5ce300ecd4b154e0eb5f75355','pt','Muito boa','auto','2026-12-18 00:59:28','2026-12-18 00:59:28'),
(1171,'ui',0,'f9f30171216ba18a407c63dad0e1b265','pt','Bueno','auto','2026-12-18 00:59:29','2026-12-18 00:59:29'),
(1172,'ui',0,'d2203cb1237cb6460cbad94564e39345','pt','Regular','auto','2026-12-18 00:59:30','2026-12-18 00:59:30'),
(1173,'ui',0,'0cbe717ccdb04605dc2ac51500bf573c','pt','Sofrivel','auto','2026-12-18 00:59:31','2026-12-18 00:59:31'),
(1175,'oferta',45,'descripcion','en','Rural accommodation listed on BioTour.','auto','2026-12-18 00:59:34','2026-12-18 00:59:34'),
(1177,'oferta',45,'descripcion','pt','Acomodação rural publicada no BioTour.','auto','2026-12-18 00:59:37','2026-12-18 00:59:37'),
(1178,'pagina_contenido',3,'cuerpo','pt','1º dia: chegada, mirante principal e uma caminhada tranquila pela margem do rio.\n\n2º dia: café da manhã com vista, descida até as piscinas naturais e retorno. Ideal para ir com a família; há chalés e um camping a poucos minutos da cachoeira.\n\nUse roupas que possam se molhar: a névoa da cachoeira não perdoa.','auto','2026-12-18 00:59:38','2026-12-18 00:59:38'),
(1179,'pagina_contenido',4,'titulo','pt','Alto Biobío: rafting e águas termais em três dias','auto','2026-12-18 00:59:40','2026-12-18 00:59:40'),
(1180,'pagina_contenido',4,'resumen','pt','Adrenalina no rio e descanso nas termas escondidas da cordilheira.','auto','2026-12-18 00:59:41','2026-12-18 00:59:41'),
(1181,'pagina_contenido',4,'cuerpo','pt','Um roteiro pensado para quem quer um pouco de tudo.\n\nPrimeiro dia de rafting guiado pelo rio Biobío, segundo dia de cavalgada pela cordilheira e encerramento nas termas. Recomenda-se um nível físico médio e reservar o rafting com antecedência.','auto','2026-12-18 00:59:42','2026-12-18 00:59:42'),
(1182,'pagina_contenido',5,'titulo','pt','Festa da Vindima 2027','auto','2026-12-18 00:59:44','2026-12-18 00:59:44'),
(1183,'pagina_contenido',5,'resumen','pt','Março no vale: colheita, gastronomia local e música ao vivo.','auto','2026-12-18 00:59:45','2026-12-18 00:59:45'),
(1184,'pagina_contenido',5,'cuerpo','pt','A vindima marca o fim do verão no Vale do Biobío.\n\nDurante o fim de semana, há degustações, culinária campestre e atividades para toda a família. Várias pequenas e médias empresas do BioTour preparam pacotes de hospedagem para esses dias.','auto','2026-12-18 00:59:46','2026-12-18 00:59:46'),
(1185,'pagina_contenido',6,'titulo','pt','Exposição de artesanato pewenche','auto','2026-12-18 00:59:48','2026-12-18 00:59:48'),
(1186,'pagina_contenido',6,'resumen','pt','Um encontro para conhecer o trabalho em madeira, lã e prata da região montanhosa.','auto','2026-12-18 00:59:49','2026-12-18 00:59:49'),
(1187,'pagina_contenido',6,'cuerpo','pt','Artesãs e artesãos da Cordilheira exibem e vendem seus trabalhos durante uma semana.\n\nÉ uma boa oportunidade para levar uma lembrança artesanal e conversar com quem mantém essas técnicas vivas.','auto','2026-12-18 00:59:50','2026-12-18 00:59:50'),
(1188,'plan',1,'nombre','pt','Presença digital','auto','2026-12-18 00:59:52','2026-12-18 00:59:52'),
(1189,'plan',1,'descripcion','pt','Seu empreendimento visível, reservável e sempre disponível no BioTour.','auto','2026-12-18 00:59:53','2026-12-18 00:59:53'),
(1190,'plan',2,'nombre','pt','Impulso BioTour','auto','2026-12-18 00:59:54','2026-12-18 00:59:54'),
(1191,'plan',2,'descripcion','pt','Presença na plataforma + divulgação mensal para atrair mais reservas e visitantes.','auto','2026-12-18 00:59:56','2026-12-18 00:59:56'),
(1192,'plan',3,'nombre','pt','BioTour personalizado','auto','2026-12-18 00:59:57','2026-12-18 00:59:57'),
(1193,'plan',3,'descripcion','pt','Uma solução completa, flexível e personalizada para impulsionar ao máximo o seu negócio.','auto','2026-12-18 00:59:58','2026-12-18 00:59:58'),
(1194,'ui',0,'6b11426b85c8758663b5ff9293dd2533','en','Host answer','auto','2026-12-17 22:41:54','2026-12-17 22:41:54'),
(1195,'ui',0,'6b11426b85c8758663b5ff9293dd2533','pt','Resposta do anfitrião','auto','2026-12-17 22:41:56','2026-12-17 22:41:56'),
(1196,'ui',0,'c2dd4ff36ce004d24ca66d5d4c4adb62','en','We only use essential cookies to make the site work. You can read more in our','auto','2026-12-18 03:51:33','2026-12-18 03:51:33'),
(1197,'ui',0,'af8918cffa61d5d0d061259e671984ce','en','Learn more about','auto','2026-12-18 03:51:34','2026-12-18 03:51:34'),
(1198,'ui',0,'dc9bfc2d60bc27c918d8df190804d5b2','en','Dining nearby in','auto','2026-12-18 03:51:35','2026-12-18 03:51:35'),
(1199,'ui',0,'c8dd5f282576c1798f05e236f1fab460','en','Activities to connect with the nature of Biobío, for all ages.','auto','2026-12-18 03:51:36','2026-12-18 03:51:36'),
(1200,'ui',0,'3bfae81cdcbd9a5b61304f0f4ecc50c9','en','BioTour is a regional tourism venture in the Biobío Region, founded by Catalina Carrasco.','auto','2026-12-18 03:51:38','2026-12-18 03:51:38'),
(1201,'ui',0,'980598da98d0123c995ce91d4c270cd1','en','We connect travelers with experiences, accommodations, and dining options from local small and medium-sized businesses, with standardized offerings, reliable availability, and traceable bookings. Today, we operate in the municipality of','auto','2026-12-18 03:51:39','2026-12-18 03:51:39'),
(1202,'ui',0,'2600fa9a4be55dd005d5c856a067a0d6','en','Biobío Province, and we continue to add destinations.','auto','2026-12-18 03:51:41','2026-12-18 03:51:41'),
(1203,'ui',0,'c41c680b0273d77df575a9fe184baf93','en','Tourism is alive and well in the Biobío Region','auto','2026-12-18 03:51:42','2026-12-18 03:51:42'),
(1204,'ui',0,'39daed5af05a2b1655592d1b061427d1','en','Answer these 5 questions, and we\'ll recommend experiences based on what you\'re looking for. At the end, you can talk directly with BioTour.','auto','2026-12-18 03:51:44','2026-12-18 03:51:44'),
(1205,'ui',0,'fbccdc39446e7887347073ae198baafc','en','Economy (up to $20,000)','auto','2026-12-18 03:51:45','2026-12-18 03:51:45'),
(1206,'ui',0,'853958608f6c67e97c27dadeada412ce','en','No Limit','auto','2026-12-18 03:51:46','2026-12-18 03:51:46'),
(1207,'ui',0,'b60c59488402057fde0185fb4d3c7c46','en','Recommendations based on your answers. You can adjust the filters or talk to BioTour.','auto','2026-12-18 03:51:47','2026-12-18 03:51:47'),
(1208,'ui',0,'c2dd4ff36ce004d24ca66d5d4c4adb62','pt','Usamos apenas cookies essenciais para o funcionamento do site. Você pode ler mais na nossa','auto','2026-12-18 03:51:52','2026-12-18 03:51:52'),
(1209,'ui',0,'af8918cffa61d5d0d061259e671984ce','pt','Mais informações','auto','2026-12-18 03:51:53','2026-12-18 03:51:53'),
(1210,'ui',0,'dc9bfc2d60bc27c918d8df190804d5b2','pt','Gastronomia nas proximidades em','auto','2026-12-18 03:51:54','2026-12-18 03:51:54'),
(1211,'ui',0,'c8dd5f282576c1798f05e236f1fab460','pt','Atrações para se conectar com a natureza do Biobío, para todas as idades.','auto','2026-12-18 03:51:55','2026-12-18 03:51:55'),
(1212,'ui',0,'3bfae81cdcbd9a5b61304f0f4ecc50c9','pt','A BioTour é uma empresa de turismo regional da Região do Biobío, fundada por Catalina Carrasco.','auto','2026-12-18 03:51:57','2026-12-18 03:51:57'),
(1213,'ui',0,'980598da98d0123c995ce91d4c270cd1','pt','Conectamos viajantes a experiências, acomodações e gastronomia de pequenas e médias empresas locais, com ofertas padronizadas, disponibilidade confiável e reservas rastreáveis. Hoje, atuamos no município de','auto','2026-12-18 03:51:58','2026-12-18 03:51:58'),
(1214,'ui',0,'2600fa9a4be55dd005d5c856a067a0d6','pt','Província de Biobío, e continuamos adicionando destinos.','auto','2026-12-18 03:52:00','2026-12-18 03:52:00'),
(1215,'ui',0,'c41c680b0273d77df575a9fe184baf93','pt','O turismo é vivido na Região do Biobío','auto','2026-12-18 03:52:01','2026-12-18 03:52:01'),
(1216,'ui',0,'39daed5af05a2b1655592d1b061427d1','pt','Responda a estas 5 perguntas e recomendaremos experiências de acordo com o que você está buscando. No final, você pode falar diretamente com a BioTour.','auto','2026-12-18 03:52:02','2026-12-18 03:52:02'),
(1217,'ui',0,'fbccdc39446e7887347073ae198baafc','pt','Econômico (até US$ 20.000)','auto','2026-12-18 03:52:04','2026-12-18 03:52:04'),
(1218,'ui',0,'853958608f6c67e97c27dadeada412ce','pt','Sem limite','auto','2026-12-18 03:52:05','2026-12-18 03:52:05'),
(1219,'ui',0,'b60c59488402057fde0185fb4d3c7c46','pt','Recomendações com base nas suas respostas. Você pode ajustar os filtros ou falar com a BioTour.','auto','2026-12-18 03:52:06','2026-12-18 03:52:06'),
(1220,'ui',0,'9213e8710abf1c313845a9d18d90a95f','en','My account','auto','2026-12-18 04:01:03','2026-12-18 04:01:03'),
(1221,'ui',0,'d9f0ae227ac0e4a63ba9141f372a1133','en','My profile','auto','2026-12-18 04:01:04','2026-12-18 04:01:04'),
(1222,'ui',0,'c147cde92fd232c6325a963908505a81','en','Update your personal details and your photo. This way, hosts will recognize you for your reservations.','auto','2026-12-18 04:01:05','2026-12-18 04:01:05'),
(1223,'ui',0,'0d71c31582973ca0e123220d4135307f','en','Your picture','auto','2026-12-18 04:01:06','2026-12-18 04:01:06'),
(1224,'ui',0,'e31769a97367d9667e82d1593d401b54','en','Change Photo','auto','2026-12-18 04:01:07','2026-12-18 04:01:07'),
(1225,'ui',0,'5528aef9aef5986af170b5f307ab7a7f','en','JPG, PNG, or WebP · max 3 MB.','auto','2026-12-18 04:01:09','2026-12-18 04:01:09'),
(1226,'ui',0,'31101694c8621118831d8f236f279dd8','en','The email cannot be changed.','auto','2026-12-18 04:01:11','2026-12-18 04:01:11'),
(1227,'ui',0,'f0aa1982f61314b9aab258c2f110ebab','en','Country','auto','2026-12-18 04:01:12','2026-12-18 04:01:12'),
(1228,'ui',0,'5c9951123079eb472f341b19ba68dbd5','en','Date of Birth','auto','2026-12-18 04:01:13','2026-12-18 04:01:13'),
(1229,'ui',0,'46687fe2f0fcd8a284f9eac31ff65b12','en','I would like to receive news and offers from BioTour by email.','auto','2026-12-18 04:01:15','2026-12-18 04:01:15'),
(1230,'ui',0,'270ca015c037064561c242fac2e8d7bb','en','Back','auto','2026-12-18 04:01:16','2026-12-18 04:01:16'),
(1231,'ui',0,'7d8ea649aab655065a5d7ff51d961171','en','Save Changes','auto','2026-12-18 04:01:17','2026-12-18 04:01:17'),
(1232,'ui',0,'b4ef07cd708b9692614c2fec6fe0124c','en','Change password','auto','2026-12-18 04:01:18','2026-12-18 04:01:18'),
(1233,'ui',0,'c02418429e66a88af689d38c21c91374','en','To change it, you need your current password. The new one must be at least 8 characters long.','auto','2026-12-18 04:01:20','2026-12-18 04:01:20'),
(1234,'ui',0,'d564d60a07fdd98644fa877087a728ed','en','Current password','auto','2026-12-18 04:01:21','2026-12-18 04:01:21'),
(1235,'ui',0,'d470909e633fb8d222ff58c4151692f6','en','Repeat new','auto','2026-12-18 04:01:22','2026-12-18 04:01:22'),
(1236,'ui',0,'c5a2ea8e920d7432ee8ca63afca04cd8','en','Update Password','auto','2026-12-18 04:01:24','2026-12-18 04:01:24'),
(1237,'ui',0,'9254ddcf188009f48ecf33fd2c84197a','en','Invite and win','auto','2026-12-18 04:01:25','2026-12-18 04:01:25'),
(1238,'ui',0,'cfafe63da23c7957807271db8821a2d9','en','Share your link. When someone creates their account from it, they are registered as your referral.','auto','2026-12-18 04:01:26','2026-12-18 04:01:26'),
(1239,'ui',0,'841e70072d9afc0a430f2df836019587','en','Referral Link ID','auto','2026-12-18 04:01:27','2026-12-18 04:01:27'),
(1240,'ui',0,'0816bda2dff55df50c17a48bb83dc377','en','Copy','auto','2026-12-18 04:01:28','2026-12-18 04:01:28'),
(1241,'ui',0,'e368108574c39bb24c9eacb358f68b83','en','Your code:','auto','2026-12-18 04:01:29','2026-12-18 04:01:29'),
(1242,'ui',0,'2726e7912b45a5abef26336a1b8e95e2','en','aforementioned','auto','2026-12-18 04:01:30','2026-12-18 04:01:30'),
(1243,'ui',0,'40617a8e1f34052a48696d30cd8e47e6','en','concerning','auto','2026-12-18 04:01:31','2026-12-18 04:01:31'),
(1244,'ui',0,'5c27c3cb945b95a3306e80393949ef01','en','BioTour Traveler Dashboard','auto','2026-12-18 04:01:33','2026-12-18 04:01:33'),
(1245,'ui',0,'92e562311fd45f1a072341b397b82532','en','My Reservations and Stays','auto','2026-12-18 04:01:34','2026-12-18 04:01:34'),
(1246,'ui',0,'a9c50ee1954fd67b8a766fdf61f8f733','en','Your reserved days appear marked in green (Ready) and orange (Pending).','auto','2026-12-18 04:01:35','2026-12-18 04:01:35'),
(1247,'ui',0,'67190928edf319a2253d8a5d4f91c249','en','New Booking','auto','2026-12-18 04:01:37','2026-12-18 04:01:37'),
(1248,'ui',0,'9ae833613d9899c63db6bad8b386e167','en','Total Bookings','auto','2026-12-18 04:01:38','2026-12-18 04:01:38'),
(1249,'ui',0,'bb6ec5752fa299959f5484018ebad960','en','Ready / Confirmed','auto','2026-12-18 04:01:40','2026-12-18 04:01:40'),
(1250,'ui',0,'b4188c1005d6392044c1cccb2229b164','en','Pending','auto','2026-12-18 04:01:41','2026-12-18 04:01:41'),
(1251,'ui',0,'818984bfa8705069651b31e81aaf4241','en','Bookings Calendar','auto','2026-12-18 04:01:42','2026-12-18 04:01:42'),
(1252,'ui',0,'33c4119cf7cd0e7ff3724998a5736ec5','en','Click on a marked day to see the details.','auto','2026-12-18 04:01:44','2026-12-18 04:01:44'),
(1253,'ui',0,'7a065d8d264a13ab77ef872a209009f2','en','Month','auto','2026-12-18 04:01:45','2026-12-18 04:01:45'),
(1254,'ui',0,'17f847524745fb513edb8c58ec8cbb3e','en','Ready / Confirmed','auto','2026-12-18 04:01:46','2026-12-18 04:01:46'),
(1255,'ui',0,'17fd638337290609a7ae308115a63611','en','Pending','auto','2026-12-18 04:01:47','2026-12-18 04:01:47'),
(1256,'ui',0,'91d1b3b5de085648b4700dd4971fe229','en','Mon','auto','2026-12-18 04:01:48','2026-12-18 04:01:48'),
(1257,'ui',0,'7ce6b2286a5396e614b8484105d277e0','en','Tues','auto','2026-12-18 04:01:49','2026-12-18 04:01:49'),
(1258,'ui',0,'be1c8c139a28fde77e29e15ab8f46682','en','We','auto','2026-12-18 04:01:50','2026-12-18 04:01:50'),
(1259,'ui',0,'5fda8aeaf23b28c6e1121938db1d4b24','en','Thusr','auto','2026-12-18 04:01:51','2026-12-18 04:01:51'),
(1260,'ui',0,'76047c05df5247fd2768a31484513fcf','en','Fri','auto','2026-12-18 04:01:52','2026-12-18 04:01:52'),
(1261,'ui',0,'010afcd796a533648c18bd4ac5fb326b','en','Sat','auto','2026-12-18 04:01:53','2026-12-18 04:01:53'),
(1262,'ui',0,'84ef5fffabcdb8a829bbdc54deaa3d79','en','Sun','auto','2026-12-18 04:01:54','2026-12-18 04:01:54'),
(1263,'ui',0,'dace8c5267d1ae1ffe2dc355a7b2c265','en','Go to booking','auto','2026-12-18 04:01:56','2026-12-18 04:01:56'),
(1264,'ui',0,'f5c3f75b66c3acd724f5ea7b9ab21950','en','Search reservations','auto','2026-12-18 04:01:57','2026-12-18 04:01:57'),
(1265,'ui',0,'7e9bbe048c1fb9f44287b3493a399db7','en','Code, listing, host, municipality or state...','auto','2026-12-18 04:01:58','2026-12-18 04:01:58'),
(1266,'ui',0,'476e7d19b5be911bd99a3de6c31771d1','en','Clear','auto','2026-12-18 04:01:59','2026-12-18 04:01:59'),
(1267,'ui',0,'09cc5e48a6809ae89b6347831ece98aa','en','There are no pending requests. Your approved reservations are still visible here.','auto','2026-12-18 04:02:00','2026-12-18 04:02:00'),
(1268,'ui',0,'e9d6e60f5e8d29ad3b19b49647f0bcc3','en','You have no bookings in this category','auto','2026-12-18 04:02:02','2026-12-18 04:02:02'),
(1269,'ui',0,'5e28962345d405112c36691fa374622d','en','Search accommodation','auto','2026-12-18 04:02:03','2026-12-18 04:02:03'),
(1270,'ui',0,'c4ee07e439e08ff548a3fbcd04e7405b','en','Code:','auto','2026-12-18 04:02:04','2026-12-18 04:02:04'),
(1271,'ui',0,'01275a90e217bee91d29cd33e185b95e','en','Hosted By','auto','2026-12-18 04:02:05','2026-12-18 04:02:05'),
(1272,'ui',0,'610f39b8f4d65fc39b208ebd72b3e40e','en','guests','auto','2026-12-18 04:02:06','2026-12-18 04:02:06'),
(1273,'ui',0,'5f65856c11b2b353cbced1ca3bd31b06','en','Keyword:','auto','2026-12-18 04:02:07','2026-12-18 04:02:07'),
(1274,'ui',0,'6d7a550de335ab193510ffeb985825d1','en','Time to pay:','auto','2026-12-18 04:02:08','2026-12-18 04:02:08'),
(1275,'ui',0,'95bc484a545ed499436f8bcf2e2a6031','en','remaining (until','auto','2026-12-18 04:02:10','2026-12-18 04:02:10'),
(1276,'ui',0,'4b5acd1ea4c8e9d17b03c870c0b6e744','en','The payment deadline has passed','auto','2026-12-18 04:02:11','2026-12-18 04:02:11'),
(1277,'ui',0,'d471148d24dffc003065783269f9ba90','en','Stay Rating','auto','2026-12-18 04:02:12','2026-12-18 04:02:12'),
(1278,'ui',0,'95d3aca86946fb16f9f67e4ce085622e','en','Rate from 1 to 5 stars','auto','2026-12-18 04:02:14','2026-12-18 04:02:14'),
(1279,'ui',0,'91f680dd21bd41ceb846ec125512a215','en','stars','auto','2026-12-18 04:02:16','2026-12-18 04:02:16'),
(1280,'ui',0,'aa87ddc5b4c24406d26ddad771ef44b0','en','estrella','auto','2026-12-18 04:02:17','2026-12-18 04:02:17'),
(1281,'ui',0,'da72e41a4e5357281a3d672e3fb2cd0c','en','Write about your experience at the property (optional)...','auto','2026-12-18 04:02:18','2026-12-18 04:02:18'),
(1282,'ui',0,'f2227fb37984b7d0a10b02e72c06648b','en','Photos (optional, up to 3)','auto','2026-12-18 04:02:19','2026-12-18 04:02:19'),
(1283,'ui',0,'4747ffed602fab141886019b8a316db7','en','JPG, PNG, or WebP · max 3 MB each.','auto','2026-12-18 04:02:21','2026-12-18 04:02:21'),
(1284,'ui',0,'c87c3e240b085fb754b57b1fc81a801b','en','Update Qualification','auto','2026-12-18 04:02:22','2026-12-18 04:02:22'),
(1285,'ui',0,'9ff1fc9e7626db0cf5e5c63c0dec5596','en','Submit Grade','auto','2026-12-18 04:02:23','2026-12-18 04:02:23'),
(1286,'ui',0,'41441361093be7cf6187100914cdac08','en','Pay / Upload receipt','auto','2026-12-18 04:02:24','2026-12-18 04:02:24'),
(1287,'ui',0,'7335abe62c720cee9b2079e336e0d3d9','en','The payment option is blocked when the booking is approved.','auto','2026-12-18 04:02:26','2026-12-18 04:02:26'),
(1288,'ui',0,'27a979fdf8c1852c644a73072c2dd5e1','en','Send message to the host','auto','2026-12-18 04:02:27','2026-12-18 04:02:27'),
(1289,'ui',0,'4f8715c0bff7dbd43ad581db52d43272','en','Add to Google Calendar','auto','2026-12-18 04:02:28','2026-12-18 04:02:28'),
(1290,'ui',0,'fb75b49f4647084c2ad4daac20cbbbab','en','Download voucher','auto','2026-12-18 04:02:29','2026-12-18 04:02:29'),
(1291,'ui',0,'00a38b7f9e977cb8581b4aa7ac9dbf16','en','Withdraw from Consideration','auto','2026-12-18 04:02:30','2026-12-18 04:02:30'),
(1292,'ui',0,'84932e8b07f4b8fc48c2d9b0984f5eea','en','Cancel request','auto','2026-12-18 04:02:31','2026-12-18 04:02:31'),
(1293,'ui',0,'618685e9e73ea05c033b6644c339208d','en','Cancel Application','auto','2026-12-18 04:02:33','2026-12-18 04:02:33'),
(1294,'ui',0,'ed6ea9dafdd0941ae64fa763eaa688ea','en','Booking pagination','auto','2026-12-18 04:02:34','2026-12-18 04:02:34'),
(1295,'ui',0,'203dfb8cf056cfa2d03a31c3bcb46341','en','Previous','auto','2026-12-18 04:02:35','2026-12-18 04:02:35'),
(1296,'ui',0,'1ffed09a945050b91aa1f46c7dd45087','en','Next','auto','2026-12-18 04:02:36','2026-12-18 04:02:36'),
(1297,'ui',0,'ee89e028576abbdb8f5e2922ffa6612b','en','January','auto','2026-12-18 04:02:37','2026-12-18 04:02:37'),
(1298,'ui',0,'5281601ba9e69765f3cc9698bdb672f2','en','February','auto','2026-12-18 04:02:38','2026-12-18 04:02:38'),
(1299,'ui',0,'3151090b16fde9e7ff044d7e165a7412','en','March','auto','2026-12-18 04:02:39','2026-12-18 04:02:39'),
(1300,'ui',0,'5e60b5ec40e89b36af60305c59be3a00','en','April','auto','2026-12-18 04:02:40','2026-12-18 04:02:40'),
(1301,'ui',0,'4ec3b69ed63112f7e8865f1e94706f35','en','May','auto','2026-12-18 04:02:41','2026-12-18 04:02:41'),
(1302,'ui',0,'10baa8b2e5f6bd44d6fc3845578df5e3','en','June','auto','2026-12-18 04:02:42','2026-12-18 04:02:42'),
(1303,'ui',0,'a084288bc6a0f07728af01f6b4dfe6d3','en','July','auto','2026-12-18 04:02:43','2026-12-18 04:02:43'),
(1304,'ui',0,'1df861fe51f457b17d0c4508e5cd42b6','en','August','auto','2026-12-18 04:02:44','2026-12-18 04:02:44'),
(1305,'ui',0,'6decc7a13941fd42daa4fbd69e65935f','en','September','auto','2026-12-18 04:02:45','2026-12-18 04:02:45'),
(1306,'ui',0,'7db10ce56f99e5425a2d429c7d394bdf','en','October','auto','2026-12-18 04:02:47','2026-12-18 04:02:47'),
(1307,'ui',0,'1a2a1340f3741e963834f82a364b3fee','en','November','auto','2026-12-18 04:02:48','2026-12-18 04:02:48'),
(1308,'ui',0,'748935a7655467c0132a01f4cc051685','en','December','auto','2026-12-18 04:02:49','2026-12-18 04:02:49'),
(1309,'ui',0,'63ef50cc53f0d953193e481e92340cb7','en','List','auto','2026-12-18 04:02:50','2026-12-18 04:02:50'),
(1310,'ui',0,'118a1d191d86ab8bc6484bfb29dbf9cb','en','Booking is not found.','auto','2026-12-18 04:02:51','2026-12-18 04:02:51'),
(1311,'ui',0,'c91d5407679a05a11605c50f90a0a2ca','en','reservations found.','auto','2026-12-18 04:02:52','2026-12-18 04:02:52'),
(1312,'ui',0,'9151c0eb84d96abb1f3c4d34f5b5758c','en','Exit','auto','2026-12-18 04:02:53','2026-12-18 04:02:53'),
(1313,'ui',0,'b8da6df14bf06283cbf588df6998722e','en','Dashboard','auto','2026-12-18 04:02:54','2026-12-18 04:02:54'),
(1314,'ui',0,'cdb407316c0534040de595e30fe24e3b','en','Traveler Dashboard','auto','2026-12-18 04:02:56','2026-12-18 04:02:56'),
(1315,'ui',0,'a814c5a3f97d00cc0a3ae02f4f9c95c7','en','Favorites','auto','2026-12-18 04:02:57','2026-12-18 04:02:57'),
(1316,'ui',0,'efc88d828a8038d29aef619b99394a50','en','Messages','auto','2026-12-18 04:02:58','2026-12-18 04:02:58'),
(1317,'ui',0,'6719ecc057861825601832a548e2de5e','en','Explore','auto','2026-12-18 04:02:59','2026-12-18 04:02:59'),
(1318,'ui',0,'12b21366d4aaa89eab173f106a9ddd2a','en','Entrepreneur Dashboard','auto','2026-12-18 04:03:00','2026-12-18 04:03:00'),
(1319,'ui',0,'843a1705f2f6b3227997e8aabb29304a','en','Reservations','auto','2026-12-18 04:03:01','2026-12-18 04:03:01'),
(1320,'ui',0,'c0aa9e9e8c4671d6ea987d31f0a04d2d','en','My Posts','auto','2026-12-18 04:03:02','2026-12-18 04:03:02'),
(1321,'ui',0,'f66aff29ba32abe0bbc83b1a84c15016','en','Statistics 10.5 7.7','auto','2026-12-18 04:03:03','2026-12-18 04:03:03'),
(1322,'ui',0,'5fe8e48c7e37ecbf7d4633d39b7bcf5f','en','Post','auto','2026-12-18 04:03:04','2026-12-18 04:03:04'),
(1323,'ui',0,'9213e8710abf1c313845a9d18d90a95f','pt','A minha conta','auto','2026-12-18 04:03:06','2026-12-18 04:03:06'),
(1324,'ui',0,'d9f0ae227ac0e4a63ba9141f372a1133','pt','O meu perfil','auto','2026-12-18 04:03:07','2026-12-18 04:03:07'),
(1325,'ui',0,'c147cde92fd232c6325a963908505a81','pt','Atualize seus dados pessoais e sua foto. Assim, os anfitriões reconhecem você nas suas reservas.','auto','2026-12-18 04:03:08','2026-12-18 04:03:08'),
(1326,'ui',0,'0d71c31582973ca0e123220d4135307f','pt','cade sua foto?','auto','2026-12-18 04:03:09','2026-12-18 04:03:09'),
(1327,'ui',0,'e31769a97367d9667e82d1593d401b54','pt','Mudar a foto','auto','2026-12-18 04:03:10','2026-12-18 04:03:10'),
(1328,'ui',0,'5528aef9aef5986af170b5f307ab7a7f','pt','JPG, PNG ou WebP · máx. 3 MB.','auto','2026-12-18 04:03:12','2026-12-18 04:03:12'),
(1329,'ui',0,'31101694c8621118831d8f236f279dd8','pt','O e-mail não pode ser alterado.','auto','2026-12-18 04:03:13','2026-12-18 04:03:13'),
(1330,'ui',0,'f0aa1982f61314b9aab258c2f110ebab','pt','País','auto','2026-12-18 04:03:14','2026-12-18 04:03:14'),
(1331,'ui',0,'5c9951123079eb472f341b19ba68dbd5','pt','Data de nascimento','auto','2026-12-18 04:03:15','2026-12-18 04:03:15'),
(1332,'ui',0,'46687fe2f0fcd8a284f9eac31ff65b12','pt','Quero receber novidades e ofertas da BioTour por e-mail.','auto','2026-12-18 04:03:16','2026-12-18 04:03:16'),
(1333,'ui',0,'270ca015c037064561c242fac2e8d7bb','pt','Voltar','auto','2026-12-18 04:03:17','2026-12-18 04:03:17'),
(1334,'ui',0,'7d8ea649aab655065a5d7ff51d961171','pt','Guardar alterações','auto','2026-12-18 04:03:18','2026-12-18 04:03:18'),
(1335,'ui',0,'b4ef07cd708b9692614c2fec6fe0124c','pt','Alterar palavra-passe','auto','2026-12-18 04:03:19','2026-12-18 04:03:19'),
(1336,'ui',0,'c02418429e66a88af689d38c21c91374','pt','Para alterá-la, você precisa da sua senha atual. A nova senha deve ter pelo menos 8 caracteres.','auto','2026-12-18 04:03:21','2026-12-18 04:03:21'),
(1337,'ui',0,'d564d60a07fdd98644fa877087a728ed','pt','Palavra-passe atual','auto','2026-12-18 04:03:22','2026-12-18 04:03:22'),
(1338,'ui',0,'d470909e633fb8d222ff58c4151692f6','pt','Repetir nova','auto','2026-12-18 04:03:23','2026-12-18 04:03:23'),
(1339,'ui',0,'c5a2ea8e920d7432ee8ca63afca04cd8','pt','Atualizar senha','auto','2026-12-18 04:03:24','2026-12-18 04:03:24'),
(1340,'ui',0,'9254ddcf188009f48ecf33fd2c84197a','pt','Convide e ganhe','auto','2026-12-18 04:03:26','2026-12-18 04:03:26'),
(1341,'ui',0,'cfafe63da23c7957807271db8821a2d9','pt','Compartilhe seu link. Quando alguém cria uma conta usando ele, a pessoa é registrada como sua indicação.','auto','2026-12-18 04:03:27','2026-12-18 04:03:27'),
(1342,'ui',0,'841e70072d9afc0a430f2df836019587','pt','Seu link de indicação','auto','2026-12-18 04:03:28','2026-12-18 04:03:28'),
(1343,'ui',0,'0816bda2dff55df50c17a48bb83dc377','pt','Copiar','auto','2026-12-18 04:03:29','2026-12-18 04:03:29'),
(1344,'ui',0,'e368108574c39bb24c9eacb358f68b83','pt','Seu código:','auto','2026-12-18 04:03:30','2026-12-18 04:03:30'),
(1345,'ui',0,'2726e7912b45a5abef26336a1b8e95e2','pt','referido','auto','2026-12-18 04:03:32','2026-12-18 04:03:32'),
(1346,'ui',0,'40617a8e1f34052a48696d30cd8e47e6','pt','indicados','auto','2026-12-18 04:03:33','2026-12-18 04:03:33'),
(1347,'ui',0,'5c27c3cb945b95a3306e80393949ef01','pt','Painel do Viajante BioTour','auto','2026-12-18 04:03:34','2026-12-18 04:03:34'),
(1348,'ui',0,'92e562311fd45f1a072341b397b82532','pt','Minhas reservas e estadias','auto','2026-12-18 04:03:36','2026-12-18 04:03:36'),
(1349,'ui',0,'a9c50ee1954fd67b8a766fdf61f8f733','pt','Seus dias reservados aparecem marcados em verde (Disponíveis) e laranja (Pendentes).','auto','2026-12-18 04:03:37','2026-12-18 04:03:37'),
(1350,'ui',0,'67190928edf319a2253d8a5d4f91c249','pt','Nova reserva','auto','2026-12-18 04:03:38','2026-12-18 04:03:38'),
(1351,'ui',0,'9ae833613d9899c63db6bad8b386e167','pt','Total Reservas','auto','2026-12-18 04:03:40','2026-12-18 04:03:40'),
(1352,'ui',0,'bb6ec5752fa299959f5484018ebad960','pt','Listas / Confirmadas','auto','2026-12-18 04:03:41','2026-12-18 04:03:41'),
(1353,'ui',0,'b4188c1005d6392044c1cccb2229b164','pt','Pendentes','auto','2026-12-18 04:03:42','2026-12-18 04:03:42'),
(1354,'ui',0,'818984bfa8705069651b31e81aaf4241','pt','Calendário das minhas reservas','auto','2026-12-18 04:03:43','2026-12-18 04:03:43'),
(1355,'ui',0,'33c4119cf7cd0e7ff3724998a5736ec5','pt','Clique em um dia marcado para ver os detalhes.','auto','2026-12-18 04:03:45','2026-12-18 04:03:45'),
(1356,'ui',0,'7a065d8d264a13ab77ef872a209009f2','pt','Mês','auto','2026-12-18 04:03:46','2026-12-18 04:03:46'),
(1357,'ui',0,'17f847524745fb513edb8c58ec8cbb3e','pt','Pronta / Confirmada','auto','2026-12-18 04:03:47','2026-12-18 04:03:47'),
(1358,'ui',0,'17fd638337290609a7ae308115a63611','pt','Pendente','auto','2026-12-18 04:03:48','2026-12-18 04:03:48'),
(1359,'ui',0,'91d1b3b5de085648b4700dd4971fe229','pt','Seg','auto','2026-12-18 04:03:49','2026-12-18 04:03:49'),
(1360,'ui',0,'7ce6b2286a5396e614b8484105d277e0','pt','Ter','auto','2026-12-18 04:03:50','2026-12-18 04:03:50'),
(1361,'ui',0,'be1c8c139a28fde77e29e15ab8f46682','pt','Qua','auto','2026-12-18 04:03:51','2026-12-18 04:03:51'),
(1362,'ui',0,'5fda8aeaf23b28c6e1121938db1d4b24','pt','Qui','auto','2026-12-18 04:03:52','2026-12-18 04:03:52'),
(1363,'ui',0,'76047c05df5247fd2768a31484513fcf','pt','Sex','auto','2026-12-18 04:03:53','2026-12-18 04:03:53'),
(1364,'ui',0,'010afcd796a533648c18bd4ac5fb326b','pt','Sáb','auto','2026-12-18 04:03:53','2026-12-18 04:03:53'),
(1365,'ui',0,'84ef5fffabcdb8a829bbdc54deaa3d79','pt','Dom','auto','2026-12-18 04:03:54','2026-12-18 04:03:54'),
(1366,'ui',0,'dace8c5267d1ae1ffe2dc355a7b2c265','pt','Ir para a reserva','auto','2026-12-18 04:03:56','2026-12-18 04:03:56'),
(1367,'ui',0,'f5c3f75b66c3acd724f5ea7b9ab21950','pt','Buscar reservas','auto','2026-12-18 04:03:57','2026-12-18 04:03:57'),
(1368,'ui',0,'7e9bbe048c1fb9f44287b3493a399db7','pt','Código, acomodação, anfitrião, município ou estado...','auto','2026-12-18 04:03:58','2026-12-18 04:03:58'),
(1369,'ui',0,'476e7d19b5be911bd99a3de6c31771d1','pt','Limpar','auto','2026-12-18 04:03:59','2026-12-18 04:03:59'),
(1370,'ui',0,'09cc5e48a6809ae89b6347831ece98aa','pt','Não há mais solicitações pendentes. Suas reservas aprovadas ainda estão visíveis aqui.','auto','2026-12-18 04:04:01','2026-12-18 04:04:01'),
(1371,'ui',0,'e9d6e60f5e8d29ad3b19b49647f0bcc3','pt','Você não tem reservas nesta categoria','auto','2026-12-18 04:04:02','2026-12-18 04:04:02'),
(1372,'ui',0,'5e28962345d405112c36691fa374622d','pt','Buscar acomodações','auto','2026-12-18 04:04:03','2026-12-18 04:04:03'),
(1373,'ui',0,'c4ee07e439e08ff548a3fbcd04e7405b','pt','Código:','auto','2026-12-18 04:04:04','2026-12-18 04:04:04'),
(1374,'ui',0,'01275a90e217bee91d29cd33e185b95e','pt','Máquina:','auto','2026-12-18 04:04:05','2026-12-18 04:04:05'),
(1375,'ui',0,'610f39b8f4d65fc39b208ebd72b3e40e','pt','Hóspedes','auto','2026-12-18 04:04:06','2026-12-18 04:04:06'),
(1376,'ui',0,'5f65856c11b2b353cbced1ca3bd31b06','pt','Palavra- Chave','auto','2026-12-18 04:04:07','2026-12-18 04:04:07'),
(1377,'ui',0,'6d7a550de335ab193510ffeb985825d1','pt','Prazo para pagar:','auto','2026-12-18 04:04:09','2026-12-18 04:04:09'),
(1378,'ui',0,'95bc484a545ed499436f8bcf2e2a6031','pt','restantes (até','auto','2026-12-18 04:04:10','2026-12-18 04:04:10'),
(1379,'ui',0,'4b5acd1ea4c8e9d17b03c870c0b6e744','pt','O prazo para pagar expirou','auto','2026-12-18 04:04:11','2026-12-18 04:04:11'),
(1380,'ui',0,'d471148d24dffc003065783269f9ba90','pt','Avaliação da estadia','auto','2026-12-18 04:04:12','2026-12-18 04:04:12'),
(1381,'ui',0,'51784a13b4f9253a74a673ab24a64ed8','en','Remove from favorites','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1382,'ui',0,'51784a13b4f9253a74a673ab24a64ed8','pt','Remover dos favoritos','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1383,'ui',0,'ad0d36f7df86ac53c0fcfeb81d0d25fa','en','Save to favorites','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1384,'ui',0,'ad0d36f7df86ac53c0fcfeb81d0d25fa','pt','Salvar nos favoritos','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1385,'ui',0,'00f5a7a2fb6ac91b694a5e832b1ac2ae','en','Book experience','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1386,'ui',0,'00f5a7a2fb6ac91b694a5e832b1ac2ae','pt','Reservar experiência','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1387,'ui',0,'231eb719f3621611a913572bddc4216e','en','day(s)','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1388,'ui',0,'231eb719f3621611a913572bddc4216e','pt','dia(s)','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1389,'ui',0,'2a55f726d019f5302d1c2f7ae04f5b8a','en','guest','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1390,'ui',0,'2a55f726d019f5302d1c2f7ae04f5b8a','pt','hóspede','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1391,'ui',0,'800124597df4e694054ed3e11a841467','en','Approximate location','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1392,'ui',0,'800124597df4e694054ed3e11a841467','pt','Localização aproximada','manual','2026-12-18 16:01:20','2026-12-18 16:01:20'),
(1393,'ui',0,'95d3aca86946fb16f9f67e4ce085622e','pt','Calificar 1 a 5 estrelas','auto','2026-12-18 13:17:46','2026-12-18 13:17:46'),
(1394,'ui',0,'91f680dd21bd41ceb846ec125512a215','pt','estrelas','auto','2026-12-18 13:17:46','2026-12-18 13:17:46'),
(1395,'ui',0,'aa87ddc5b4c24406d26ddad771ef44b0','pt','estrela','auto','2026-12-18 13:17:46','2026-12-18 13:17:46'),
(1396,'ui',0,'da72e41a4e5357281a3d672e3fb2cd0c','pt','Escreva sua experiência no alojamento (opcional)...','auto','2026-12-18 13:17:47','2026-12-18 13:17:47'),
(1397,'ui',0,'f2227fb37984b7d0a10b02e72c06648b','pt','Fotos (opcional, até 3)','auto','2026-12-18 13:17:47','2026-12-18 13:17:47'),
(1398,'ui',0,'4747ffed602fab141886019b8a316db7','pt','JPG, PNG ou WebP · máx 3 MB cada.','auto','2026-12-18 13:17:47','2026-12-18 13:17:47'),
(1399,'ui',0,'c87c3e240b085fb754b57b1fc81a801b','pt','Actualizar a Avaliação','auto','2026-12-18 13:17:47','2026-12-18 13:17:47'),
(1400,'ui',0,'9ff1fc9e7626db0cf5e5c63c0dec5596','pt','Enviar a Calificação','auto','2026-12-18 13:17:47','2026-12-18 13:17:47'),
(1401,'ui',0,'41441361093be7cf6187100914cdac08','pt','Pagar / subir comprobante','auto','2026-12-18 13:17:47','2026-12-18 13:17:47'),
(1402,'ui',0,'7335abe62c720cee9b2079e336e0d3d9','pt','A opção de pagamento fica bloqueada quando a reserva é aprovada.','auto','2026-12-18 13:17:48','2026-12-18 13:17:48'),
(1403,'ui',0,'27a979fdf8c1852c644a73072c2dd5e1','pt','Enviar a mensagem para o anfitrião','auto','2026-12-18 13:17:48','2026-12-18 13:17:48'),
(1404,'ui',0,'4f8715c0bff7dbd43ad581db52d43272','pt','Adicionar ao Google Calendar','auto','2026-12-18 13:17:48','2026-12-18 13:17:48'),
(1405,'ui',0,'fb75b49f4647084c2ad4daac20cbbbab','pt','Baixar comprobante','auto','2026-12-18 13:17:48','2026-12-18 13:17:48'),
(1406,'ui',0,'00a38b7f9e977cb8581b4aa7ac9dbf16','pt','Cancelar o pedido','auto','2026-12-18 13:17:48','2026-12-18 13:17:48'),
(1407,'ui',0,'84932e8b07f4b8fc48c2d9b0984f5eea','pt','Cancelar o Pedido','auto','2026-12-18 13:17:48','2026-12-18 13:17:48'),
(1408,'ui',0,'618685e9e73ea05c033b6644c339208d','pt','Cancelar Pedido','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1409,'ui',0,'ed6ea9dafdd0941ae64fa763eaa688ea','pt','Paginação de reservas','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1410,'ui',0,'203dfb8cf056cfa2d03a31c3bcb46341','pt','Anterior','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1411,'ui',0,'1ffed09a945050b91aa1f46c7dd45087','pt','Seguinte','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1412,'ui',0,'ee89e028576abbdb8f5e2922ffa6612b','pt','Janeiro','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1413,'ui',0,'5281601ba9e69765f3cc9698bdb672f2','pt','Fevereiro','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1414,'ui',0,'3151090b16fde9e7ff044d7e165a7412','pt','Março','auto','2026-12-18 13:17:49','2026-12-18 13:17:49'),
(1415,'ui',0,'5e60b5ec40e89b36af60305c59be3a00','pt','Abril','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1416,'ui',0,'4ec3b69ed63112f7e8865f1e94706f35','pt','Maio','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1417,'ui',0,'10baa8b2e5f6bd44d6fc3845578df5e3','pt','Junho','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1418,'ui',0,'a084288bc6a0f07728af01f6b4dfe6d3','pt','Julho','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1419,'ui',0,'1df861fe51f457b17d0c4508e5cd42b6','pt','Agosto','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1420,'ui',0,'6decc7a13941fd42daa4fbd69e65935f','pt','Setembro','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1421,'ui',0,'7db10ce56f99e5425a2d429c7d394bdf','pt','Outubro','auto','2026-12-18 13:17:50','2026-12-18 13:17:50'),
(1422,'ui',0,'1a2a1340f3741e963834f82a364b3fee','pt','Novembro','auto','2026-12-18 13:17:51','2026-12-18 13:17:51'),
(1423,'ui',0,'748935a7655467c0132a01f4cc051685','pt','Dezembro','auto','2026-12-18 13:17:51','2026-12-18 13:17:51'),
(1424,'ui',0,'63ef50cc53f0d953193e481e92340cb7','pt','Lista','auto','2026-12-18 13:17:51','2026-12-18 13:17:51'),
(1425,'ui',0,'118a1d191d86ab8bc6484bfb29dbf9cb','pt','reserva encontrada.','auto','2026-12-18 13:17:51','2026-12-18 13:17:51'),
(1426,'ui',0,'c91d5407679a05a11605c50f90a0a2ca','pt','reservas encontradas.','auto','2026-12-18 13:17:51','2026-12-18 13:17:51'),
(1427,'ui',0,'9151c0eb84d96abb1f3c4d34f5b5758c','pt','Sair','auto','2026-12-18 13:17:51','2026-12-18 13:17:51'),
(1428,'ui',0,'b8da6df14bf06283cbf588df6998722e','pt','Painel','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1429,'ui',0,'cdb407316c0534040de595e30fe24e3b','pt','Painel do Viagemro','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1430,'ui',0,'a814c5a3f97d00cc0a3ae02f4f9c95c7','pt','Favoritos','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1431,'ui',0,'efc88d828a8038d29aef619b99394a50','pt','Mensagens','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1432,'ui',0,'6719ecc057861825601832a548e2de5e','pt','Explorar','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1433,'ui',0,'12b21366d4aaa89eab173f106a9ddd2a','pt','Painel do Empreendedor','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1434,'ui',0,'843a1705f2f6b3227997e8aabb29304a','pt','Reservas','auto','2026-12-18 13:17:52','2026-12-18 13:17:52'),
(1435,'ui',0,'c0aa9e9e8c4671d6ea987d31f0a04d2d','pt','Minhas publicações','auto','2026-12-18 13:17:53','2026-12-18 13:17:53'),
(1436,'ui',0,'f66aff29ba32abe0bbc83b1a84c15016','pt','Estatísticas','auto','2026-12-18 13:17:53','2026-12-18 13:17:53'),
(1437,'ui',0,'5fe8e48c7e37ecbf7d4633d39b7bcf5f','pt','Publicar','auto','2026-12-18 13:17:53','2026-12-18 13:17:53'),
(1438,'ui',0,'9c64676d2f866cc0ba38b2eaeeb68998','pt','Ainda não tens conversas.','auto','2026-12-18 13:45:18','2026-12-18 13:45:18'),
(1439,'ui',0,'6769d75eda22aa83f40c3338f346d13c','pt','Selecione uma conversa para ver as mensagens.','auto','2026-12-18 13:45:18','2026-12-18 13:45:18'),
(1440,'ui',0,'9f31894ad1346d8b96717a5ab5976531','pt','Ainda não há mensagens. Ele escreve o primeiro!','auto','2026-12-18 13:45:19','2026-12-18 13:45:19'),
(1441,'ui',0,'1a3491227bf8b6cd0c6b603fb832afcc','pt','Escreva uma mensagem... (Enter envia · Shift+Enter salto de linha)','auto','2026-12-18 13:45:19','2026-12-18 13:45:19'),
(1442,'ui',0,'1d417939fefc4d73d55b188bc7f7c136','pt','Meus Favoritos','auto','2026-12-18 13:45:19','2026-12-18 13:45:19'),
(1443,'ui',0,'f938c68e0c1c1a3e10374854f584aee5','pt','As experiências que você guardaste para decidir mais tarde.','auto','2026-12-18 13:45:19','2026-12-18 13:45:19'),
(1444,'ui',0,'eb6f8f37ca3132fa98e462eb286bbf4f','pt','Saiba mais','auto','2026-12-18 13:45:19','2026-12-18 13:45:19'),
(1445,'ui',0,'a62e3bcd68b67ee02acd861f86230f91','pt','Ao se registrar, guardamos a versão e data de sua aceitação desta política. Você pode revogar o contato conosco.','auto','2026-12-18 13:45:20','2026-12-18 13:45:20'),
(1446,'ui',0,'a542b898626126e83b69f9fad8ab52f0','pt','Localização','auto','2026-12-18 13:45:20','2026-12-18 13:45:20'),
(1447,'ui',0,'816376d8a97956b725858a281207b9bb','pt','Se você usa \"Pessoa\", sua localização é usada apenas para ordenar resultados nessa consulta e','auto','2026-12-18 13:45:20','2026-12-18 13:45:20'),
(1448,'ui',0,'9c64676d2f866cc0ba38b2eaeeb68998','en','You don\'t have conversations yet.','auto','2026-12-18 13:45:22','2026-12-18 13:45:22'),
(1449,'ui',0,'6769d75eda22aa83f40c3338f346d13c','en','Select a conversation to see the messages.','auto','2026-12-18 13:45:22','2026-12-18 13:45:22'),
(1450,'ui',0,'9f31894ad1346d8b96717a5ab5976531','en','No messages yet. Write the first one!','auto','2026-12-18 13:45:22','2026-12-18 13:45:22'),
(1451,'ui',0,'1a3491227bf8b6cd0c6b603fb832afcc','en','Write a message... (Enter sends · Shift + Enter line jump)','auto','2026-12-18 13:45:23','2026-12-18 13:45:23'),
(1452,'ui',0,'1d417939fefc4d73d55b188bc7f7c136','en','My Favorites','auto','2026-12-18 13:45:23','2026-12-18 13:45:23'),
(1453,'ui',0,'f938c68e0c1c1a3e10374854f584aee5','en','The experiences you saved to decide later.','auto','2026-12-18 13:45:23','2026-12-18 13:45:23'),
(1454,'ui',0,'eb6f8f37ca3132fa98e462eb286bbf4f','en','Explore more','auto','2026-12-18 13:45:23','2026-12-18 13:45:23'),
(1455,'ui',0,'a62e3bcd68b67ee02acd861f86230f91','en','By registering you we keep the version and date of your acceptance of this policy. You can revoke it by contacting us.','auto','2026-12-18 13:45:24','2026-12-18 13:45:24'),
(1456,'ui',0,'a542b898626126e83b69f9fad8ab52f0','en','Location','auto','2026-12-18 13:45:24','2026-12-18 13:45:24'),
(1457,'ui',0,'816376d8a97956b725858a281207b9bb','en','If you use \"Near me,\" your location is used only to order results in that query and','auto','2026-12-18 13:45:24','2026-12-18 13:45:24'),
(1458,'ui',0,'19b51e2e79034fc67a6ac4fa81a38aef','en','Answer 5 questions and we will recommend experiences based on what you are looking for.','manual','2026-12-18 17:53:16',NULL),
(1459,'ui',0,'19b51e2e79034fc67a6ac4fa81a38aef','pt','Responda 5 perguntas e recomendaremos experiências de acordo com o que você procura.','manual','2026-12-18 17:53:16',NULL),
(1460,'ui',0,'206139a2f00860dcc19e66ed217f3fee','en','Chosen based on your interests. Adjust them in your account whenever you like.','manual','2026-12-18 17:53:16',NULL),
(1461,'ui',0,'206139a2f00860dcc19e66ed217f3fee','pt','Escolhidas de acordo com seus interesses. Ajuste-os na sua conta quando quiser.','manual','2026-12-18 17:53:16',NULL),
(1462,'ui',0,'6be60f825525ca9e19df6bcdca9110a3','en','Coming soon','manual','2026-12-18 17:53:16',NULL),
(1463,'ui',0,'6be60f825525ca9e19df6bcdca9110a3','pt','Em breve','manual','2026-12-18 17:53:16',NULL),
(1464,'ui',0,'8f48280eee3f9b39b652657f96be7d8a','en','We use only essential cookies for the site to work (session and security).','manual','2026-12-18 19:16:35',NULL),
(1465,'ui',0,'8f48280eee3f9b39b652657f96be7d8a','pt','Usamos apenas cookies essenciais para o funcionamento do site (sessão e segurança).','manual','2026-12-18 19:16:35',NULL),
(1466,'ui',0,'9844b652ac011dcd390419104454d9e5','en','Not specified','manual','2026-12-18 19:29:39',NULL),
(1467,'ui',0,'9844b652ac011dcd390419104454d9e5','pt','Não especificado','manual','2026-12-18 19:29:39',NULL),
(1468,'ui',0,'e1336732c49f4666609bb9e2a0c27114','en','Enter the number of people as a number; we are ignoring that value.','manual','2026-12-18 19:40:41',NULL),
(1469,'ui',0,'e1336732c49f4666609bb9e2a0c27114','pt','Informe o número de pessoas com um número; ignoramos esse dado.','manual','2026-12-18 19:40:41',NULL),
(1470,'ui',0,'ff8d4e610871149134b28c9876819310','en','The number of people must be at least 1; we are ignoring that value.','manual','2026-12-18 19:40:41',NULL),
(1471,'ui',0,'ff8d4e610871149134b28c9876819310','pt','O número de pessoas deve ser pelo menos 1; ignoramos esse dado.','manual','2026-12-18 19:40:41',NULL),
(1472,'ui',0,'2c7d78bdb7f23d09e43e37b0b08d501a','en','We limited the search to 30 people, the maximum per experience.','manual','2026-12-18 19:40:41',NULL),
(1473,'ui',0,'2c7d78bdb7f23d09e43e37b0b08d501a','pt','Limitamos a busca a 30 pessoas, o máximo por experiência.','manual','2026-12-18 19:40:41',NULL),
(1474,'ui',0,'55f18b5faa13c3909163ffdc2de12551','en','The chosen date has already passed; we are showing options anyway.','manual','2026-12-18 19:40:41',NULL),
(1475,'ui',0,'55f18b5faa13c3909163ffdc2de12551','pt','A data escolhida já passou; mostramos opções mesmo assim.','manual','2026-12-18 19:40:41',NULL),
(1476,'ui',0,'3f77acfba8a7fd6a7f0413f76fe82b48','en','We could not find experiences with those criteria. Try widening the budget or the category.','manual','2026-12-18 19:40:41',NULL),
(1477,'ui',0,'3f77acfba8a7fd6a7f0413f76fe82b48','pt','Não encontramos experiências com esses critérios. Tente ampliar o orçamento ou a categoria.','manual','2026-12-18 19:40:41',NULL);
/*!40000 ALTER TABLE `contenido_traduccion` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `conversacion`
--

DROP TABLE IF EXISTS `conversacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `conversacion` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `viajero_id` int(10) unsigned NOT NULL,
  `pyme_id` int(10) unsigned NOT NULL,
  `oferta_id` int(10) unsigned DEFAULT NULL,
  `asunto` varchar(150) DEFAULT NULL,
  `creada_en` datetime DEFAULT NULL,
  `actualizada_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `viajero_id_pyme_id_oferta_id` (`viajero_id`,`pyme_id`,`oferta_id`),
  KEY `conversacion_pyme_id_foreign` (`pyme_id`),
  KEY `conversacion_oferta_id_foreign` (`oferta_id`),
  CONSTRAINT `conversacion_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `conversacion_pyme_id_foreign` FOREIGN KEY (`pyme_id`) REFERENCES `pyme` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `conversacion_viajero_id_foreign` FOREIGN KEY (`viajero_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversacion`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `conversacion` WRITE;
/*!40000 ALTER TABLE `conversacion` DISABLE KEYS */;
INSERT INTO `conversacion` VALUES
(1,3,1,1,'Cabana ribera del Biobio','2026-11-17 20:40:59','2026-12-18 14:08:29'),
(3,8,14,34,'Kayak y pesca en la laguna','2026-12-06 05:40:48','2026-12-06 05:40:48'),
(4,7,13,31,'Ruta de sabores campesinos','2026-12-06 05:53:38','2026-12-07 03:28:22'),
(7,3,11,27,'Circuito de termas al aire libre','2026-12-10 18:15:56','2026-12-10 18:15:56');
/*!40000 ALTER TABLE `conversacion` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cuenta_bancaria`
--

DROP TABLE IF EXISTS `cuenta_bancaria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cuenta_bancaria` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pyme_id` int(10) unsigned NOT NULL,
  `banco` varchar(60) NOT NULL,
  `tipo_cuenta` varchar(20) NOT NULL,
  `numero_cuenta` varchar(30) NOT NULL,
  `titular` varchar(120) NOT NULL,
  `rut_titular` varchar(12) NOT NULL,
  `email_transferencia` varchar(150) DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `cuenta_bancaria_pyme_id_foreign` (`pyme_id`),
  CONSTRAINT `cuenta_bancaria_pyme_id_foreign` FOREIGN KEY (`pyme_id`) REFERENCES `pyme` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuenta_bancaria`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cuenta_bancaria` WRITE;
/*!40000 ALTER TABLE `cuenta_bancaria` DISABLE KEYS */;
INSERT INTO `cuenta_bancaria` VALUES
(1,1,'BancoEstado','Cuenta Vista','12345678','Cabañas del Rio Biobio SpA','76.123.456-7','pagos@cabanasdelrio.cl',1);
/*!40000 ALTER TABLE `cuenta_bancaria` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cupon`
--

DROP TABLE IF EXISTS `cupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cupon` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `descripcion` varchar(160) DEFAULT NULL,
  `tipo_descuento` varchar(10) NOT NULL DEFAULT 'porcentaje',
  `valor` int(10) unsigned NOT NULL DEFAULT 0,
  `minimo_compra` int(10) unsigned NOT NULL DEFAULT 0,
  `oferta_id` int(10) unsigned DEFAULT NULL,
  `usos_maximos` int(10) unsigned DEFAULT NULL,
  `usos_actuales` int(10) unsigned NOT NULL DEFAULT 0,
  `vigente_desde` date DEFAULT NULL,
  `vigente_hasta` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `cupon_oferta_id_foreign` (`oferta_id`),
  CONSTRAINT `cupon_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cupon`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cupon` WRITE;
/*!40000 ALTER TABLE `cupon` DISABLE KEYS */;
INSERT INTO `cupon` VALUES
(1,'BIENVENIDA10','10% en tu primera reserva','porcentaje',10,0,NULL,500,0,NULL,'2026-12-31',1,'2026-11-17 20:40:59'),
(2,'NATURALEZA15','15% en experiencias de naturaleza','porcentaje',15,20000,NULL,200,0,NULL,'2026-12-31',1,'2026-11-17 20:40:59'),
(3,'VERANO5000','$5.000 de descuento en reservas sobre $30.000','monto',5000,30000,NULL,100,0,NULL,'2026-12-31',1,'2026-11-17 20:40:59');
/*!40000 ALTER TABLE `cupon` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cupon_uso`
--

DROP TABLE IF EXISTS `cupon_uso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cupon_uso` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `cupon_id` int(10) unsigned NOT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `reserva_id` int(10) unsigned DEFAULT NULL,
  `monto_descontado` int(10) unsigned NOT NULL DEFAULT 0,
  `usado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cupon_uso_cupon_id_foreign` (`cupon_id`),
  KEY `cupon_uso_usuario_id_foreign` (`usuario_id`),
  CONSTRAINT `cupon_uso_cupon_id_foreign` FOREIGN KEY (`cupon_id`) REFERENCES `cupon` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cupon_uso_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cupon_uso`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cupon_uso` WRITE;
/*!40000 ALTER TABLE `cupon_uso` DISABLE KEYS */;
/*!40000 ALTER TABLE `cupon_uso` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `disponibilidad`
--

DROP TABLE IF EXISTS `disponibilidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `disponibilidad` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `oferta_id` int(10) unsigned NOT NULL,
  `fecha` date NOT NULL,
  `cupos_total` smallint(5) unsigned NOT NULL DEFAULT 1,
  `cupos_ocupados` smallint(5) unsigned NOT NULL DEFAULT 0,
  `precio_dia` int(10) unsigned DEFAULT NULL,
  `bloqueada` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `oferta_id_fecha` (`oferta_id`,`fecha`),
  CONSTRAINT `disponibilidad_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `disponibilidad`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `disponibilidad` WRITE;
/*!40000 ALTER TABLE `disponibilidad` DISABLE KEYS */;
/*!40000 ALTER TABLE `disponibilidad` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `dispositivo_push`
--

DROP TABLE IF EXISTS `dispositivo_push`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispositivo_push` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `token` varchar(255) NOT NULL,
  `plataforma` varchar(20) DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  `actualizado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `dispositivo_push_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dispositivo_push`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `dispositivo_push` WRITE;
/*!40000 ALTER TABLE `dispositivo_push` DISABLE KEYS */;
INSERT INTO `dispositivo_push` VALUES
(2,2,'ExponentPushToken[r8s2aUGF2rBeRInbPqxrF9]','android','2026-12-17 21:40:50','2026-12-17 21:40:50');
/*!40000 ALTER TABLE `dispositivo_push` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `estado`
--

DROP TABLE IF EXISTS `estado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estado` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `entidad` varchar(30) NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `entidad_codigo` (`entidad`,`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estado`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `estado` WRITE;
/*!40000 ALTER TABLE `estado` DISABLE KEYS */;
INSERT INTO `estado` VALUES
(1,'usuario','activo','Activo'),
(2,'usuario','inactivo','Inactivo'),
(3,'pyme','pendiente','Pendiente de aprobacion'),
(4,'pyme','activa','Activa'),
(5,'pyme','inactiva','Inactiva'),
(6,'oferta','borrador','Borrador'),
(7,'oferta','publicada','Publicada'),
(8,'oferta','inactiva','Inactiva'),
(9,'reserva','pendiente','Pendiente de pago'),
(10,'reserva','por_validar','Comprobante por validar'),
(11,'reserva','reservada','Reservada'),
(12,'reserva','expirada','Expirada'),
(13,'reserva','completada','Completada'),
(14,'reserva','cancelada','Cancelada'),
(15,'pago','por_validar','Por validar'),
(16,'pago','validado','Validado'),
(17,'pago','rechazado','Rechazado'),
(18,'comision','por_cobrar','Por cobrar'),
(19,'comision','cobrada','Cobrada'),
(20,'resena','pendiente','Pendiente de moderacion'),
(21,'resena','publicada','Publicada'),
(22,'resena','rechazada','Rechazada'),
(23,'solicitud_cambio','pendiente','Pendiente'),
(24,'solicitud_cambio','aprobada','Aprobada'),
(25,'solicitud_cambio','rechazada','Rechazada'),
(26,'notificacion','en_cola','En cola'),
(27,'notificacion','enviada','Enviada'),
(28,'notificacion','fallida','Fallida'),
(29,'notificacion','leida','Leida'),
(30,'pagina_contenido','borrador','Borrador'),
(31,'pagina_contenido','publicada','Publicada'),
(32,'resena','oculta','Oculta');
/*!40000 ALTER TABLE `estado` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `etiqueta`
--

DROP TABLE IF EXISTS `etiqueta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `etiqueta` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `etiqueta`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `etiqueta` WRITE;
/*!40000 ALTER TABLE `etiqueta` DISABLE KEYS */;
INSERT INTO `etiqueta` VALUES
(10,'Accesible'),
(15,'Aire acondicionado'),
(5,'Desayuno'),
(9,'Equipamiento'),
(4,'Estacionamiento'),
(7,'Fogon'),
(8,'Guia local'),
(1,'Pet friendly'),
(13,'Quincho'),
(3,'Tinaja'),
(14,'Traslado'),
(6,'Vista al rio'),
(2,'Wifi');
/*!40000 ALTER TABLE `etiqueta` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `favorito`
--

DROP TABLE IF EXISTS `favorito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorito` (
  `usuario_id` int(10) unsigned NOT NULL,
  `oferta_id` int(10) unsigned NOT NULL,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`usuario_id`,`oferta_id`),
  KEY `favorito_oferta_id_foreign` (`oferta_id`),
  CONSTRAINT `favorito_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `favorito_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorito`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `favorito` WRITE;
/*!40000 ALTER TABLE `favorito` DISABLE KEYS */;
INSERT INTO `favorito` VALUES
(8,33,'2026-12-07 22:50:07');
/*!40000 ALTER TABLE `favorito` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `oferta_id` int(10) unsigned NOT NULL,
  `subido_por` int(10) unsigned NOT NULL,
  `tipo` varchar(10) NOT NULL,
  `ruta` varchar(255) NOT NULL,
  `ruta_webp` varchar(255) DEFAULT NULL,
  `ruta_thumb_blur` varchar(255) DEFAULT NULL,
  `orden` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `media_oferta_id_foreign` (`oferta_id`),
  KEY `media_subido_por_foreign` (`subido_por`),
  CONSTRAINT `media_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `media_subido_por_foreign` FOREIGN KEY (`subido_por`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES
(11,10,1,'foto','ofertas/oferta-10.jpg',NULL,'ofertas/oferta-10_blur.jpg',0),
(12,10,1,'foto','ofertas/oferta-10-2.jpg',NULL,'ofertas/oferta-10-2_blur.jpg',1),
(13,10,1,'foto','ofertas/oferta-10-3.jpg',NULL,'ofertas/oferta-10-3_blur.jpg',2),
(17,2,1,'foto','ofertas/oferta-2.jpg',NULL,'ofertas/oferta-2_blur.jpg',0),
(18,2,1,'foto','ofertas/oferta-2-2.jpg',NULL,'ofertas/oferta-2-2_blur.jpg',1),
(19,2,1,'foto','ofertas/oferta-2-3.jpg',NULL,'ofertas/oferta-2-3_blur.jpg',2),
(20,3,1,'foto','ofertas/oferta-3.jpg',NULL,'ofertas/oferta-3_blur.jpg',0),
(21,3,1,'foto','ofertas/oferta-3-2.jpg',NULL,'ofertas/oferta-3-2_blur.jpg',1),
(22,3,1,'foto','ofertas/oferta-3-3.jpg',NULL,'ofertas/oferta-3-3_blur.jpg',2),
(23,4,1,'foto','ofertas/oferta-4.jpg',NULL,'ofertas/oferta-4_blur.jpg',0),
(24,4,1,'foto','ofertas/oferta-4-2.jpg',NULL,'ofertas/oferta-4-2_blur.jpg',1),
(25,4,1,'foto','ofertas/oferta-4-3.jpg',NULL,'ofertas/oferta-4-3_blur.jpg',2),
(26,5,1,'foto','ofertas/oferta-5.jpg',NULL,'ofertas/oferta-5_blur.jpg',0),
(27,5,1,'foto','ofertas/oferta-5-2.jpg',NULL,'ofertas/oferta-5-2_blur.jpg',1),
(28,5,1,'foto','ofertas/oferta-5-3.jpg',NULL,'ofertas/oferta-5-3_blur.jpg',2),
(29,6,1,'foto','ofertas/oferta-6.jpg',NULL,'ofertas/oferta-6_blur.jpg',0),
(30,6,1,'foto','ofertas/oferta-6-2.jpg',NULL,'ofertas/oferta-6-2_blur.jpg',1),
(31,6,1,'foto','ofertas/oferta-6-3.jpg',NULL,'ofertas/oferta-6-3_blur.jpg',2),
(32,7,1,'foto','ofertas/oferta-7.jpg',NULL,'ofertas/oferta-7_blur.jpg',0),
(33,7,1,'foto','ofertas/oferta-7-2.jpg',NULL,'ofertas/oferta-7-2_blur.jpg',1),
(34,7,1,'foto','ofertas/oferta-7-3.jpg',NULL,'ofertas/oferta-7-3_blur.jpg',2),
(35,8,1,'foto','ofertas/oferta-8.jpg',NULL,'ofertas/oferta-8_blur.jpg',0),
(36,8,1,'foto','ofertas/oferta-8-2.jpg',NULL,'ofertas/oferta-8-2_blur.jpg',1),
(37,8,1,'foto','ofertas/oferta-8-3.jpg',NULL,'ofertas/oferta-8-3_blur.jpg',2),
(38,9,1,'foto','ofertas/oferta-9.jpg',NULL,'ofertas/oferta-9_blur.jpg',0),
(39,9,1,'foto','ofertas/oferta-9-2.jpg',NULL,'ofertas/oferta-9-2_blur.jpg',1),
(40,9,1,'foto','ofertas/oferta-9-3.jpg',NULL,'ofertas/oferta-9-3_blur.jpg',2),
(42,1,1,'foto','ofertas/oferta-1.jpg',NULL,'ofertas/oferta-1_blur.jpg',0),
(43,1,1,'foto','ofertas/oferta-1-2.jpg',NULL,'ofertas/oferta-1-2_blur.jpg',1),
(44,1,1,'foto','ofertas/oferta-1-3.jpg',NULL,'ofertas/oferta-1-3_blur.jpg',2),
(62,27,1,'foto','ofertas/oferta-4.jpg',NULL,'ofertas/oferta-4_blur.jpg',0),
(63,28,1,'foto','ofertas/oferta-10.jpg',NULL,'ofertas/oferta-10_blur.jpg',0),
(64,29,1,'foto','ofertas/oferta-3.jpg',NULL,'ofertas/oferta-3_blur.jpg',0),
(65,30,1,'foto','ofertas/oferta-8.jpg',NULL,'ofertas/oferta-8_blur.jpg',0),
(66,31,1,'foto','ofertas/oferta-6.jpg',NULL,'ofertas/oferta-6_blur.jpg',0),
(67,32,1,'foto','ofertas/oferta-9.jpg',NULL,'ofertas/oferta-9_blur.jpg',0),
(68,33,1,'foto','ofertas/oferta-1.jpg',NULL,'ofertas/oferta-1_blur.jpg',0),
(69,34,1,'foto','ofertas/oferta-5.jpg',NULL,'ofertas/oferta-5_blur.jpg',0);
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `mensaje`
--

DROP TABLE IF EXISTS `mensaje`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensaje` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `conversacion_id` int(10) unsigned NOT NULL,
  `autor_id` int(10) unsigned NOT NULL,
  `cuerpo` text NOT NULL,
  `adjunto_ruta` varchar(255) DEFAULT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mensaje_autor_id_foreign` (`autor_id`),
  KEY `conversacion_id` (`conversacion_id`),
  CONSTRAINT `mensaje_autor_id_foreign` FOREIGN KEY (`autor_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mensaje_conversacion_id_foreign` FOREIGN KEY (`conversacion_id`) REFERENCES `conversacion` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensaje`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `mensaje` WRITE;
/*!40000 ALTER TABLE `mensaje` DISABLE KEYS */;
INSERT INTO `mensaje` VALUES
(1,1,3,'Hola! Me interesa esta experiencia. Admite mascotas y hay estacionamiento?',NULL,1,'2026-11-17 20:40:59'),
(2,1,2,'Hola! Si, es pet friendly y tenemos estacionamiento. Para cuantas personas seria?',NULL,1,'2026-11-17 20:42:59'),
(3,1,3,'Perfecto, seriamos 2 adultos y un perro. Gracias!',NULL,1,'2026-11-17 20:44:59'),
(8,4,7,'hola como vas\r\n\r\nhace tiempo','img/mensajes/089cddeb7a5bc882.jpg',0,'2026-12-06 05:55:40'),
(10,4,7,'Jdkd',NULL,0,'2026-12-07 03:28:22');
/*!40000 ALTER TABLE `mensaje` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-01-01-000001','App\\Database\\Migrations\\Catalogos','default','App',1794948058,1),
(2,'2026-01-01-000002','App\\Database\\Migrations\\Personas','default','App',1794948058,1),
(3,'2026-01-01-000003','App\\Database\\Migrations\\Oferta','default','App',1794948058,1),
(4,'2026-01-01-000004','App\\Database\\Migrations\\ReservaProvisional','default','App',1794948058,1),
(5,'2026-01-01-000005','App\\Database\\Migrations\\ComisionResenaCambios','default','App',1794948058,1),
(6,'2026-01-01-000006','App\\Database\\Migrations\\FavoritoContenidoAuditoria','default','App',1794948058,1),
(7,'2026-01-02-000001','App\\Database\\Migrations\\PerfilesViajeroAdmin','default','App',1794948058,1),
(8,'2026-01-02-000002','App\\Database\\Migrations\\PlanesCupones','default','App',1794948058,1),
(9,'2026-01-02-000003','App\\Database\\Migrations\\ReservaCodigoConfirmacion','default','App',1794948058,1),
(10,'2026-01-02-000004','App\\Database\\Migrations\\ParametroValor255','default','App',1794948058,1),
(11,'2026-01-02-000005','App\\Database\\Migrations\\PymePlan','default','App',1794948058,1),
(12,'2026-01-02-000006','App\\Database\\Migrations\\Mensajeria','default','App',1794948058,1),
(13,'2026-01-02-000007','App\\Database\\Migrations\\DatosRegistro','default','App',1794948059,1),
(14,'2026-01-02-000008','App\\Database\\Migrations\\ComunaImagen','default','App',1794949069,2),
(15,'2026-01-02-000009','App\\Database\\Migrations\\SolicitudPyme','default','App',1795792167,3),
(16,'2026-01-02-000010','App\\Database\\Migrations\\OfertaDisponible','default','App',1795793485,4),
(17,'2026-01-02-000011','App\\Database\\Migrations\\CalificacionesEstados','default','App',1795794858,5),
(18,'2026-01-02-000012','App\\Database\\Migrations\\ServiciosCabana','default','App',1795816615,6),
(19,'2026-01-02-000013','App\\Database\\Migrations\\CategoriasServicios','default','App',1795840750,7),
(20,'2026-01-02-000014','App\\Database\\Migrations\\UsuarioFacebookId','default','App',1795842839,8),
(21,'2026-01-02-000015','App\\Database\\Migrations\\PlanAMedida','default','App',1796356093,9),
(22,'2026-01-02-000016','App\\Database\\Migrations\\OfertaPoliticaCancelacion','default','App',1796358654,10),
(23,'2026-01-02-000017','App\\Database\\Migrations\\VentaPlan','default','App',1796530198,11),
(24,'2026-01-02-000018','App\\Database\\Migrations\\MensajeAdjunto','default','App',1796536269,12),
(25,'2026-01-03-000001','App\\Database\\Migrations\\RefreshTokenApi','default','App',1796594267,13),
(26,'2026-01-03-000002','App\\Database\\Migrations\\DispositivoPush','default','App',1796827023,14),
(27,'2026-01-03-000003','App\\Database\\Migrations\\ContenidoTraduccion','default','App',1796920570,15),
(28,'2026-01-03-000004','App\\Database\\Migrations\\PymeLegalTributario','default','App',1797005937,16),
(29,'2026-01-03-000005','App\\Database\\Migrations\\PymeDatosRegistro','default','App',1797289033,17),
(30,'2026-01-03-000006','App\\Database\\Migrations\\ResenaRespuesta','default','App',1797557024,18),
(31,'2026-01-03-000007','App\\Database\\Migrations\\PymeUbicacion','default','App',1797557226,19),
(32,'2026-01-03-000008','App\\Database\\Migrations\\UsuarioReferido','default','App',1797558465,20);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `notificacion`
--

DROP TABLE IF EXISTS `notificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacion` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `reserva_id` int(10) unsigned DEFAULT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `canal` varchar(12) NOT NULL,
  `plantilla` varchar(60) NOT NULL,
  `proveedor_msg_id` varchar(100) DEFAULT NULL,
  `respuesta` varchar(20) DEFAULT NULL,
  `enviada_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notificacion_usuario_id_foreign` (`usuario_id`),
  KEY `notificacion_reserva_id_foreign` (`reserva_id`),
  KEY `notificacion_estado_id_foreign` (`estado_id`),
  CONSTRAINT `notificacion_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `notificacion_reserva_id_foreign` FOREIGN KEY (`reserva_id`) REFERENCES `reserva` (`id`) ON UPDATE SET NULL,
  CONSTRAINT `notificacion_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacion`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `notificacion` WRITE;
/*!40000 ALTER TABLE `notificacion` DISABLE KEYS */;
/*!40000 ALTER TABLE `notificacion` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `oferta`
--

DROP TABLE IF EXISTS `oferta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `oferta` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pyme_id` int(10) unsigned NOT NULL,
  `categoria_id` smallint(5) unsigned NOT NULL,
  `comuna_id` smallint(5) unsigned NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `slug` varchar(180) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `capacidad` smallint(5) unsigned NOT NULL,
  `precio_base` int(10) unsigned NOT NULL,
  `unidad_precio` varchar(20) NOT NULL,
  `latitud` decimal(9,6) DEFAULT NULL,
  `longitud` decimal(9,6) DEFAULT NULL,
  `direccion_exacta` varchar(200) DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT 1,
  `politica_cancelacion` varchar(20) DEFAULT 'flexible',
  `es_ejemplo` tinyint(1) NOT NULL DEFAULT 0,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `oferta_pyme_id_foreign` (`pyme_id`),
  KEY `oferta_categoria_id_foreign` (`categoria_id`),
  KEY `oferta_comuna_id_foreign` (`comuna_id`),
  KEY `estado_id_comuna_id_categoria_id` (`estado_id`,`comuna_id`,`categoria_id`),
  CONSTRAINT `oferta_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`),
  CONSTRAINT `oferta_comuna_id_foreign` FOREIGN KEY (`comuna_id`) REFERENCES `comuna` (`id`),
  CONSTRAINT `oferta_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `oferta_pyme_id_foreign` FOREIGN KEY (`pyme_id`) REFERENCES `pyme` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oferta`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `oferta` WRITE;
/*!40000 ALTER TABLE `oferta` DISABLE KEYS */;
INSERT INTO `oferta` VALUES
(1,1,1,11,7,'cabana-ribera-del-biobio','Cabaña ribera del Biobío','Cabaña equipada a orillas del río Biobío, ideal para descansar en familia. Incluye tinaja caliente con vista al agua, terraza y quincho. Un refugio tranquilo rodeado de naturaleza, a pocos minutos del centro de Santa Bárbara.',6,45000,'noche',-37.666000,-72.016000,'Camino interior km 1, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(2,1,10,11,7,'camping-bosque-nativo','Camping Bosque Nativo','Camping entre bosque nativo con sitios amplios, fogones y baños. Perfecto para desconectarse, hacer senderismo y compartir una noche de estrellas junto al rio.',20,12000,'persona',-37.700000,-71.980000,'Camino interior km 2, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(3,1,10,11,7,'tour-rafting-alto-biobio','Tour rafting Alto Biobío','Aventura de rafting por los rapidos del Alto Biobío con guias certificados y todo el equipo de seguridad incluido. Una experiencia llena de adrenalina en uno de los rios mas hermosos del sur.',8,35000,'persona',-37.820000,-71.600000,'Camino interior km 3, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(4,1,6,11,7,'termas-escondidas','Termas escondidas','Jornada de relajacion en pozones de aguas termales naturales rodeados de cordillera. Incluye guia local que te llevara por el sendero hasta las termas.',10,18000,'persona',-37.760000,-71.700000,'Camino interior km 4, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(5,1,2,11,7,'cabalgata-cordillerana','Cabalgata cordillerana','Cabalgata guiada por senderos de montaña con vistas panoramicas de la precordillera. Apta para principiantes; incluye caballos mansos, equipo y guia baqueano.',6,28000,'persona',-37.780000,-71.650000,'Camino interior km 5, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(6,1,8,11,7,'ruta-gastronomica-campesina','Ruta gastronomica campesina','Recorrido por sabores locales: amasanderia, quesos de campo, miel y cocina a lena. Conoce a las familias productoras y disfruta una degustacion con productos de la zona.',12,22000,'persona',-37.670000,-72.020000,'Camino interior km 6, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(7,1,14,11,7,'hospedaje-familiar-santa-barbara','Hospedaje familiar Santa Bárbara','Hospedaje acogedor en el centro de Santa Bárbara, con desayuno casero incluido y habitaciones comodas. Atencion cercana y recomendaciones para recorrer la zona.',5,38000,'noche',-37.668000,-72.010000,'Camino interior km 7, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(8,1,5,11,7,'trekking-salto-del-rio','Trekking Salto del Rio','Caminata guiada hasta un salto de agua escondido entre el bosque. Dificultad media, ideal para amantes de la naturaleza y la fotografia.',15,15000,'persona',-37.730000,-71.720000,'Camino interior km 8, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(9,1,1,11,7,'dia-de-pesca-con-lugarenos','Día de pesca con lugareños','Jornada de pesca deportiva junto a lugareños que conocen los mejores puntos del rio. Incluye equipo, orientacion y la calidez de la gente del lugar.',4,30000,'persona',-37.690000,-71.990000,'Camino interior km 9, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(10,1,11,11,7,'tarde-de-relax-y-tinaja','Tarde de relax y tinaja','Tarde de descanso con tinaja caliente a lena y vista al rio. El plan perfecto para relajarse en pareja o con amigos despues de un dia de aventura.',4,25000,'persona',-37.665000,-72.018000,'Camino interior km 10, Santa Bárbara',1,'flexible',1,'2026-11-17 20:40:59'),
(27,11,6,14,7,'circuito-de-termas-al-aire-libre-1','Circuito de termas al aire libre','Experiencia de demostracion para los reportes del panel.',10,28000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(28,11,11,14,7,'tinajas-con-vista-a-la-cordillera-2','Tinajas con vista a la cordillera','Experiencia de demostracion para los reportes del panel.',10,22000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(29,12,10,2,7,'rafting-y-canopy-pehuenche-3','Rafting y canopy Pehuenche','Experiencia de demostracion para los reportes del panel.',10,35000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(30,12,5,2,7,'trekking-guiado-laguna-del-laja-4','Trekking guiado Laguna del Laja','Experiencia de demostracion para los reportes del panel.',10,18000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(31,13,8,1,7,'ruta-de-sabores-campesinos-5','Ruta de sabores campesinos','Experiencia de demostracion para los reportes del panel.',10,16000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(32,13,8,1,7,'cena-mapuche-con-productos-locales-6','Cena mapuche con productos locales','Experiencia de demostracion para los reportes del panel.',10,24000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(33,14,14,4,7,'domos-frente-a-la-laguna-7','Domos frente a la laguna','Experiencia de demostracion para los reportes del panel.',10,62000,'noche',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36'),
(34,14,1,4,7,'kayak-y-pesca-en-la-laguna-8','Kayak y pesca en la laguna','Experiencia de demostracion para los reportes del panel.',10,30000,'persona',NULL,NULL,NULL,1,'flexible',1,'2026-12-06 04:12:36');
/*!40000 ALTER TABLE `oferta` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `oferta_etiqueta`
--

DROP TABLE IF EXISTS `oferta_etiqueta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `oferta_etiqueta` (
  `oferta_id` int(10) unsigned NOT NULL,
  `etiqueta_id` smallint(5) unsigned NOT NULL,
  PRIMARY KEY (`oferta_id`,`etiqueta_id`),
  KEY `oferta_etiqueta_etiqueta_id_foreign` (`etiqueta_id`),
  CONSTRAINT `oferta_etiqueta_etiqueta_id_foreign` FOREIGN KEY (`etiqueta_id`) REFERENCES `etiqueta` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `oferta_etiqueta_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oferta_etiqueta`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `oferta_etiqueta` WRITE;
/*!40000 ALTER TABLE `oferta_etiqueta` DISABLE KEYS */;
INSERT INTO `oferta_etiqueta` VALUES
(1,1),
(2,1),
(1,2),
(7,2),
(1,3),
(10,3),
(2,4),
(6,5),
(7,5),
(1,6),
(10,6),
(2,7),
(3,8),
(4,8),
(5,8),
(6,8),
(8,8),
(9,8),
(3,9),
(5,9),
(8,9),
(9,9),
(7,10);
/*!40000 ALTER TABLE `oferta_etiqueta` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pagina_contenido`
--

DROP TABLE IF EXISTS `pagina_contenido`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagina_contenido` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tipo` varchar(20) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `resumen` varchar(300) DEFAULT NULL,
  `cuerpo` text DEFAULT NULL,
  `imagen_ruta` varchar(255) DEFAULT NULL,
  `estado_id` smallint(5) unsigned DEFAULT NULL,
  `publicado_en` datetime DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagina_contenido`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pagina_contenido` WRITE;
/*!40000 ALTER TABLE `pagina_contenido` DISABLE KEYS */;
INSERT INTO `pagina_contenido` VALUES
(1,'blog','demo-que-llevar-trekking-biobio','Qué llevar a un trekking por el Biobío','Una lista corta y honesta para que la primera salida a la cordillera no te pille desprevenido.','El Biobío cambia de clima en cuestión de horas, así que la regla de oro es ir por capas.\n\nLleva siempre agua de sobra, un cortaviento, protector solar y algo de comer con azúcar. El calzado importa más que la ropa: unas zapatillas con buena suela te salvan de la mayoría de los resbalones.\n\nY lo más importante: avisa a alguien por dónde vas a andar y a qué hora piensas volver.',NULL,31,'2026-11-20 10:00:00','2026-12-09 21:11:08'),
(2,'blog','demo-temporada-alta-reservar-antes','Temporada alta: por qué conviene reservar con tiempo','Entre enero y febrero las cabañas del sur vuelan. Te contamos cómo asegurar tu cupo.','Cada verano pasa lo mismo: las mejores experiencias se agotan semanas antes.\n\nEn BioTour reservas directo con el emprendedor, sin comisiones de por medio, así que el precio que ves es el que pagas. Si ya tienes fechas, deja tu solicitud y el anfitrión te confirmará la disponibilidad.',NULL,31,'2026-11-28 09:30:00','2026-12-09 21:11:08'),
(3,'ruta','demo-salto-del-laja-fin-de-semana','Salto del Laja en un fin de semana','Dos días para conocer uno de los saltos de agua más famosos de la región, sin apuro.','Día 1: llegada, mirador principal y una caminata suave por la ribera.\n\nDía 2: desayuno con vista, bajada a las pozas y regreso. Ideal para ir en familia; hay cabañas y camping a pocos minutos del salto.\n\nLleva ropa que se pueda mojar: la neblina del salto no perdona.',NULL,31,'2026-11-15 12:00:00','2026-12-09 21:11:08'),
(4,'ruta','demo-alto-biobio-rafting-y-termas','Alto Biobío: rafting y termas en tres días','Adrenalina en el río y descanso en las termas escondidas de la cordillera.','Una ruta pensada para quienes quieren un poco de todo.\n\nPrimer día de rafting guiado por el río Biobío, segundo día de cabalgata cordillerana y cierre en las termas. Se recomienda nivel físico medio y reservar el rafting con anticipación.',NULL,31,'2026-12-01 15:00:00','2026-12-09 21:11:08'),
(5,'evento','demo-fiesta-de-la-vendimia-2027','Fiesta de la Vendimia 2027','Marzo en el valle: cosecha, gastronomía local y música en vivo.','La vendimia marca el fin del verano en el valle del Biobío.\n\nDurante el fin de semana hay degustaciones, cocina de campo y actividades para toda la familia. Varias pymes de BioTour arman paquetes de alojamiento para esos días.',NULL,31,'2026-12-05 11:00:00','2026-12-09 21:11:08'),
(6,'evento','demo-muestra-artesania-pewenche','Muestra de artesanía pewenche','Un encuentro para conocer el trabajo en madera, lana y plata de la zona cordillerana.','Artesanas y artesanos de la cordillera muestran y venden su trabajo durante una semana.\n\nEs una buena oportunidad para llevar un recuerdo hecho a mano y conversar con quienes mantienen vivas estas técnicas.',NULL,31,'2026-12-07 16:00:00','2026-12-09 21:11:08');
/*!40000 ALTER TABLE `pagina_contenido` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pago`
--

DROP TABLE IF EXISTS `pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pago` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `reserva_id` int(10) unsigned NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `monto` int(10) unsigned NOT NULL,
  `comprobante_ruta` varchar(255) NOT NULL,
  `comprobante_hash` char(64) NOT NULL,
  `subido_en` datetime DEFAULT NULL,
  `validado_por` int(10) unsigned DEFAULT NULL,
  `validado_en` datetime DEFAULT NULL,
  `motivo_rechazo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pago_reserva_id_foreign` (`reserva_id`),
  KEY `pago_estado_id_foreign` (`estado_id`),
  CONSTRAINT `pago_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `pago_reserva_id_foreign` FOREIGN KEY (`reserva_id`) REFERENCES `reserva` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pago`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pago` WRITE;
/*!40000 ALTER TABLE `pago` DISABLE KEYS */;
INSERT INTO `pago` VALUES
(2,8,16,84000,'','','2025-12-13 19:57:00',1,'2025-12-13 19:57:00',NULL),
(3,10,16,22000,'','','2025-12-18 09:39:00',1,'2025-12-18 09:39:00',NULL),
(4,11,16,84000,'','','2026-01-10 18:04:00',1,'2026-01-10 18:04:00',NULL),
(5,12,16,56000,'','','2026-01-01 17:01:00',1,'2026-01-01 17:01:00',NULL),
(6,14,16,22000,'','','2026-02-22 14:12:00',1,'2026-02-22 14:12:00',NULL),
(7,15,16,112000,'','','2026-02-09 12:59:00',1,'2026-02-09 12:59:00',NULL),
(8,16,16,56000,'','','2026-02-06 08:44:00',1,'2026-02-06 08:44:00',NULL),
(9,17,16,22000,'','','2026-03-24 17:48:00',1,'2026-03-24 17:48:00',NULL),
(10,18,16,56000,'','','2026-03-01 15:21:00',1,'2026-03-01 15:21:00',NULL),
(11,19,16,112000,'','','2026-04-14 14:34:00',1,'2026-04-14 14:34:00',NULL),
(12,20,16,22000,'','','2026-04-05 17:43:00',1,'2026-04-05 17:43:00',NULL),
(13,21,16,44000,'','','2026-05-03 10:41:00',1,'2026-05-03 10:41:00',NULL),
(14,22,16,44000,'','','2026-05-26 18:13:00',1,'2026-05-26 18:13:00',NULL),
(15,23,16,66000,'','','2026-05-26 09:03:00',1,'2026-05-26 09:03:00',NULL),
(16,26,16,56000,'','','2026-06-27 08:21:00',1,'2026-06-27 08:21:00',NULL),
(17,27,16,44000,'','','2026-07-09 19:06:00',1,'2026-07-09 19:06:00',NULL),
(18,28,16,88000,'','','2026-07-20 18:47:00',1,'2026-07-20 18:47:00',NULL),
(19,29,16,28000,'','','2026-07-17 18:47:00',1,'2026-07-17 18:47:00',NULL),
(20,31,16,28000,'','','2026-08-15 14:23:00',1,'2026-08-15 14:23:00',NULL),
(21,32,16,28000,'','','2026-09-12 13:41:00',1,'2026-09-12 13:41:00',NULL),
(22,34,16,112000,'','','2026-10-05 09:32:00',1,'2026-10-05 09:32:00',NULL),
(23,35,16,56000,'','','2026-10-08 11:39:00',1,'2026-10-08 11:39:00',NULL),
(24,36,16,66000,'','','2026-11-11 11:05:00',1,'2026-11-11 11:05:00',NULL),
(25,37,16,66000,'','','2026-11-17 12:35:00',1,'2026-11-17 12:35:00',NULL),
(26,38,16,56000,'','','2026-11-22 13:30:00',1,'2026-11-22 13:30:00',NULL),
(27,39,16,35000,'','','2026-02-23 11:13:00',1,'2026-02-23 11:13:00',NULL),
(28,40,16,54000,'','','2026-02-14 19:03:00',1,'2026-02-14 19:03:00',NULL),
(29,41,16,72000,'','','2026-04-25 13:58:00',1,'2026-04-25 13:58:00',NULL),
(30,42,16,70000,'','','2026-04-06 12:58:00',1,'2026-04-06 12:58:00',NULL),
(31,43,16,18000,'','','2026-06-01 09:13:00',1,'2026-06-01 09:13:00',NULL),
(32,44,16,18000,'','','2026-06-22 09:23:00',1,'2026-06-22 09:23:00',NULL),
(33,46,16,72000,'','','2026-09-02 11:51:00',1,'2026-09-02 11:51:00',NULL),
(34,48,16,36000,'','','2026-10-21 11:46:00',1,'2026-10-21 11:46:00',NULL),
(35,49,16,70000,'','','2026-11-16 08:20:00',1,'2026-11-16 08:20:00',NULL),
(36,50,16,18000,'','','2026-11-16 14:36:00',1,'2026-11-16 14:36:00',NULL),
(37,52,16,16000,'','','2026-01-28 12:17:00',1,'2026-01-28 12:17:00',NULL),
(38,53,16,16000,'','','2026-01-11 15:37:00',1,'2026-01-11 15:37:00',NULL),
(39,55,16,48000,'','','2026-02-13 09:02:00',1,'2026-02-13 09:02:00',NULL),
(40,56,16,48000,'','','2026-02-14 09:58:00',1,'2026-02-14 09:58:00',NULL),
(41,57,16,96000,'','','2026-02-25 17:26:00',1,'2026-02-25 17:26:00',NULL),
(42,58,16,32000,'','','2026-03-13 19:26:00',1,'2026-03-13 19:26:00',NULL),
(43,59,16,16000,'','','2026-03-28 13:00:00',1,'2026-03-28 13:00:00',NULL),
(44,60,16,48000,'','','2026-03-07 12:57:00',1,'2026-03-07 12:57:00',NULL),
(45,61,16,64000,'','','2026-04-24 20:23:00',1,'2026-04-24 20:23:00',NULL),
(46,63,16,24000,'','','2026-05-21 17:52:00',1,'2026-05-21 17:52:00',NULL),
(47,64,16,24000,'','','2026-05-21 15:24:00',1,'2026-05-21 15:24:00',NULL),
(48,65,16,48000,'','','2026-06-17 08:09:00',1,'2026-06-17 08:09:00',NULL),
(49,67,16,24000,'','','2026-07-24 12:10:00',1,'2026-07-24 12:10:00',NULL),
(50,69,16,48000,'','','2026-07-15 08:38:00',1,'2026-07-15 08:38:00',NULL),
(51,70,16,48000,'','','2026-08-04 15:55:00',1,'2026-08-04 15:55:00',NULL),
(52,71,16,64000,'','','2026-08-06 09:07:00',1,'2026-08-06 09:07:00',NULL),
(53,72,16,32000,'','','2026-09-16 08:08:00',1,'2026-09-16 08:08:00',NULL),
(54,73,16,48000,'','','2026-09-17 13:02:00',1,'2026-09-17 13:02:00',NULL),
(55,74,16,16000,'','','2026-09-24 12:07:00',1,'2026-09-24 12:07:00',NULL),
(56,75,16,32000,'','','2026-10-17 19:29:00',1,'2026-10-17 19:29:00',NULL),
(57,76,16,96000,'','','2026-10-14 17:26:00',1,'2026-10-14 17:26:00',NULL),
(58,77,16,64000,'','','2026-10-01 18:48:00',1,'2026-10-01 18:48:00',NULL),
(59,78,16,48000,'','','2026-11-13 14:49:00',1,'2026-11-13 14:49:00',NULL),
(60,79,16,120000,'','','2025-12-11 16:44:00',1,'2025-12-11 16:44:00',NULL),
(61,81,16,60000,'','','2025-12-23 12:31:00',1,'2025-12-23 12:31:00',NULL),
(62,82,16,30000,'','','2025-12-10 20:52:00',1,'2025-12-10 20:52:00',NULL),
(63,83,16,124000,'','','2026-01-06 08:50:00',1,'2026-01-06 08:50:00',NULL),
(64,85,16,90000,'','','2026-01-19 08:32:00',1,'2026-01-19 08:32:00',NULL),
(65,86,16,90000,'','','2026-01-11 12:05:00',1,'2026-01-11 12:05:00',NULL),
(66,87,16,90000,'','','2026-02-16 15:42:00',1,'2026-02-16 15:42:00',NULL),
(67,88,16,30000,'','','2026-02-08 17:54:00',1,'2026-02-08 17:54:00',NULL),
(68,89,16,124000,'','','2026-02-28 17:14:00',1,'2026-02-28 17:14:00',NULL),
(69,90,16,186000,'','','2026-02-15 17:50:00',1,'2026-02-15 17:50:00',NULL),
(70,91,16,60000,'','','2026-03-18 19:15:00',1,'2026-03-18 19:15:00',NULL),
(71,92,16,90000,'','','2026-03-01 12:47:00',1,'2026-03-01 12:47:00',NULL),
(72,93,16,90000,'','','2026-03-08 08:59:00',1,'2026-03-08 08:59:00',NULL),
(73,95,16,30000,'','','2026-04-23 08:37:00',1,'2026-04-23 08:37:00',NULL),
(74,98,16,62000,'','','2026-07-02 17:48:00',1,'2026-07-02 17:48:00',NULL),
(75,99,16,60000,'','','2026-07-09 09:18:00',1,'2026-07-09 09:18:00',NULL),
(76,100,16,90000,'','','2026-07-22 19:23:00',1,'2026-07-22 19:23:00',NULL),
(77,101,16,62000,'','','2026-07-20 15:09:00',1,'2026-07-20 15:09:00',NULL),
(78,102,16,90000,'','','2026-08-26 08:58:00',1,'2026-08-26 08:58:00',NULL),
(79,103,16,30000,'','','2026-08-18 17:42:00',1,'2026-08-18 17:42:00',NULL),
(80,104,16,60000,'','','2026-09-04 12:29:00',1,'2026-09-04 12:29:00',NULL),
(81,105,16,60000,'','','2026-09-23 19:29:00',1,'2026-09-23 19:29:00',NULL),
(82,109,16,248000,'','','2026-10-28 19:26:00',1,'2026-10-28 19:26:00',NULL),
(83,110,16,90000,'','','2026-11-13 18:51:00',1,'2026-11-13 18:51:00',NULL),
(84,111,16,90000,'','','2026-11-25 13:35:00',1,'2026-11-25 13:35:00',NULL),
(85,113,16,45000,'','','2025-12-14 14:36:00',1,'2025-12-14 14:36:00',NULL),
(86,114,16,12000,'','','2025-12-21 15:10:00',1,'2025-12-21 15:10:00',NULL),
(87,115,16,15000,'','','2025-12-25 13:21:00',1,'2025-12-25 13:21:00',NULL),
(88,116,16,45000,'','','2025-12-01 15:44:00',1,'2025-12-01 15:44:00',NULL),
(89,117,16,12000,'','','2025-12-18 08:04:00',1,'2025-12-18 08:04:00',NULL),
(90,118,16,12000,'','','2026-01-12 19:38:00',1,'2026-01-12 19:38:00',NULL),
(91,119,16,120000,'','','2026-01-17 08:55:00',1,'2026-01-17 08:55:00',NULL),
(92,120,16,50000,'','','2026-01-19 14:33:00',1,'2026-01-19 14:33:00',NULL),
(93,121,16,88000,'','','2026-02-15 14:20:00',1,'2026-02-15 14:20:00',NULL),
(94,125,16,35000,'','','2026-03-19 08:18:00',1,'2026-03-19 08:18:00',NULL),
(95,127,16,12000,'','','2026-04-19 10:36:00',1,'2026-04-19 10:36:00',NULL),
(96,128,16,70000,'','','2026-05-22 12:07:00',1,'2026-05-22 12:07:00',NULL),
(97,129,16,114000,'','','2026-06-21 17:20:00',1,'2026-06-21 17:20:00',NULL),
(98,131,16,90000,'','','2026-07-03 10:20:00',1,'2026-07-03 10:20:00',NULL),
(99,132,16,60000,'','','2026-07-01 13:10:00',1,'2026-07-01 13:10:00',NULL),
(100,133,16,12000,'','','2026-07-10 16:09:00',1,'2026-07-10 16:09:00',NULL),
(101,134,16,70000,'','','2026-07-27 10:31:00',1,'2026-07-27 10:31:00',NULL),
(102,135,16,56000,'','','2026-08-01 08:56:00',1,'2026-08-01 08:56:00',NULL),
(103,136,16,90000,'','','2026-09-15 14:55:00',1,'2026-09-15 14:55:00',NULL),
(104,137,16,38000,'','','2026-09-22 08:19:00',1,'2026-09-22 08:19:00',NULL),
(105,138,16,135000,'','','2026-10-06 20:57:00',1,'2026-10-06 20:57:00',NULL),
(106,139,16,84000,'','','2026-10-10 19:38:00',1,'2026-10-10 19:38:00',NULL),
(107,140,16,140000,'','','2026-10-06 11:16:00',1,'2026-10-06 11:16:00',NULL),
(108,141,16,45000,'','','2026-11-09 20:38:00',1,'2026-11-09 20:38:00',NULL),
(109,142,16,60000,'','','2026-11-28 19:00:00',1,'2026-11-28 19:00:00',NULL);
/*!40000 ALTER TABLE `pago` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `parametro`
--

DROP TABLE IF EXISTS `parametro`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `parametro` (
  `clave` varchar(50) NOT NULL,
  `valor` varchar(255) DEFAULT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parametro`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `parametro` WRITE;
/*!40000 ALTER TABLE `parametro` DISABLE KEYS */;
INSERT INTO `parametro` VALUES
('aviso_activo','0','Mostrar el aviso destacado del portal (1 = si, 0 = no).'),
('aviso_enlace_texto','Explorar experiencias','Texto del enlace del aviso (opcional).'),
('aviso_enlace_url','buscar','Ruta interna del enlace del aviso (p. ej. buscar, planes).'),
('aviso_texto','Usa el cupón BIENVENIDA10 y obtén 10% de descuento en tu primera reserva.','Texto del aviso destacado del portal.'),
('comunas_ocultar_deshabilitadas','1','Ocultar comunas deshabilitadas del sitio (1) o mostrarlas como \"Proximamente\" (0).'),
('contacto_email','contacto@biotour.cl','Correo de contacto publico.'),
('contacto_whatsapp','56993055993','WhatsApp de BioTour (formato internacional sin +).'),
('cooldown_pyme_horas','5','Enfriamiento para volver a reservar con la MISMA pyme (horas).'),
('ocultar_ejemplos','0',NULL),
('plazo_pago_horas','2','Plazo de pago/confirmacion de la reserva antes de expirar (horas).'),
('plazo_validacion_horas','12','Plazo de validacion del comprobante por la pyme. Por confirmar.'),
('porcentaje_comision','10','Porcentaje de comision BioTour. Por confirmar: decision de BioTour.'),
('red_facebook','https://www.facebook.com/Biotourchile.cl','URL de Facebook (vacio = oculto).'),
('red_instagram','https://www.instagram.com/biotourchile.cl/','URL de Instagram (vacio = oculto).'),
('red_tiktok','https://www.tiktok.com/@biotourchile.cl','URL de TikTok (vacio = oculto).'),
('red_x','','URL de X / Twitter (vacio = oculto).'),
('red_youtube','','URL de YouTube (vacio = oculto).'),
('resenas_automatico','0','Moderacion de resenas: 0=manual, 1=automatica'),
('trial_dias','14',NULL),
('validacion_horario','Lunes a viernes de 9:00 a 18:00 h',NULL);
/*!40000 ALTER TABLE `parametro` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `plan`
--

DROP TABLE IF EXISTS `plan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `plan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(60) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `precio_mensual` int(10) unsigned NOT NULL DEFAULT 0,
  `a_medida` tinyint(1) DEFAULT 0,
  `destacado` tinyint(1) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `orden` smallint(5) unsigned NOT NULL DEFAULT 0,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `plan` WRITE;
/*!40000 ALTER TABLE `plan` DISABLE KEYS */;
INSERT INTO `plan` VALUES
(1,'emprende','Presencia Digital','Tu emprendimiento visible, reservable y siempre disponible en BioTour.',24990,0,0,1,0,'2026-11-17 20:40:59'),
(2,'crece','Impulso BioTour','Presencia en la plataforma + difusión mensual para atraer más reservas y visitantes.',119990,0,1,1,1,'2026-11-17 20:40:59'),
(3,'socio-biotour','BioTour a tu Medida','Una solución integral, flexible y personalizada para potenciar al máximo tu emprendimiento.',0,1,0,1,2,'2026-11-17 20:40:59');
/*!40000 ALTER TABLE `plan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `plan_beneficio`
--

DROP TABLE IF EXISTS `plan_beneficio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `plan_beneficio` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `plan_id` int(10) unsigned NOT NULL,
  `texto` varchar(160) NOT NULL,
  `orden` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `plan_beneficio_plan_id_foreign` (`plan_id`),
  CONSTRAINT `plan_beneficio_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plan_beneficio`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `plan_beneficio` WRITE;
/*!40000 ALTER TABLE `plan_beneficio` DISABLE KEYS */;
INSERT INTO `plan_beneficio` VALUES
(15,1,'Perfil completo: galería de fotos, descripción, servicios y ubicación.',0),
(16,1,'Gestiona tus reservas: recibe, confirma y administra desde tu calendario.',1),
(17,1,'Mayor visibilidad: sé parte de la red turística de BioTour y llega a más viajeros.',2),
(18,1,'Sin costo de comisión: recibe el 100% del valor de tus reservas.',3),
(19,2,'Todo lo del Plan 1: perfil, gestión de reservas, calendario y 0% de comisión.',0),
(20,2,'1 video mensual: producción y difusión en Instagram, Facebook, YouTube y TikTok.',1),
(21,2,'Mayor alcance y reservas: aumenta tu visibilidad, genera confianza y atrae más clientes.',2),
(22,3,'Estrategia personalizada: un plan según tus objetivos y temporada.',0),
(23,3,'Mayor producción audiovisual: más videos, reels y coberturas especiales.',1),
(24,3,'Campañas de alto impacto: difusión destacada en la plataforma y en nuestras redes.',2),
(25,3,'Acompañamiento continuo: asesoría estratégica y seguimiento de resultados.',3);
/*!40000 ALTER TABLE `plan_beneficio` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pyme`
--

DROP TABLE IF EXISTS `pyme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pyme` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `comuna_id` smallint(5) unsigned NOT NULL,
  `region` varchar(80) DEFAULT NULL,
  `plan_id` int(10) unsigned DEFAULT NULL,
  `nombre_fantasia` varchar(120) NOT NULL,
  `razon_social` varchar(150) DEFAULT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `telefono_contacto` varchar(20) NOT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `latitud` decimal(9,6) DEFAULT NULL,
  `longitud` decimal(9,6) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `aprobada_por` int(10) unsigned DEFAULT NULL,
  `aprobada_en` datetime DEFAULT NULL,
  `logo_ruta` varchar(255) DEFAULT NULL,
  `web` varchar(255) DEFAULT NULL,
  `sancion` varchar(20) DEFAULT 'ninguna',
  `sancion_motivo` varchar(255) DEFAULT NULL,
  `sancion_hasta` date DEFAULT NULL,
  `tipo_contribuyente` varchar(20) DEFAULT NULL,
  `inicio_actividades` tinyint(1) DEFAULT 0,
  `giro` varchar(150) DEFAULT NULL,
  `comprobante_ruta` varchar(255) DEFAULT NULL,
  `trial_fin` date DEFAULT NULL,
  `persona_tipo` varchar(10) DEFAULT NULL,
  `representante_legal` varchar(150) DEFAULT NULL,
  `rut_representante` varchar(20) DEFAULT NULL,
  `categoria_id` smallint(5) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`),
  KEY `pyme_estado_id_foreign` (`estado_id`),
  KEY `pyme_comuna_id_foreign` (`comuna_id`),
  CONSTRAINT `pyme_comuna_id_foreign` FOREIGN KEY (`comuna_id`) REFERENCES `comuna` (`id`),
  CONSTRAINT `pyme_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `pyme_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pyme`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pyme` WRITE;
/*!40000 ALTER TABLE `pyme` DISABLE KEYS */;
INSERT INTO `pyme` VALUES
(1,2,4,11,'',3,'Cabañas del Rio Biobío','Cabañas del Rio Biobío SpA','76.123.456-0','+56 9 2222 2222','Camino al rio km 3, Santa Bárbara',NULL,NULL,'Cabañas y experiencias a orillas del río Biobío en Santa Bárbara. Naturaleza, descanso y panoramas para toda la familia.',1,'2026-11-17 20:40:59',NULL,NULL,NULL,NULL,NULL,'empresa',1,NULL,NULL,NULL,'juridica',NULL,NULL,NULL),
(11,17,4,14,'',2,'Termas del Valle','Termas del Valle SpA','DEMO-70000001-1','56990000001','Direccion 1',NULL,NULL,'Emprendimiento de demostracion para reportes.',1,'2026-12-06 04:12:36',NULL,NULL,'ninguna',NULL,NULL,'no_formalizado',0,NULL,NULL,NULL,'juridica',NULL,NULL,NULL),
(12,18,4,2,'Biobío',1,'Aventura Pehuenche','Aventura Pehuenche SpA','DEMO-70000002-2','56990000002','Direccion 2',NULL,NULL,'Emprendimiento de demostracion para reportes.',1,'2026-12-06 04:12:36',NULL,NULL,'ninguna',NULL,NULL,'no_formalizado',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(13,19,4,1,'Biobío',2,'Sabores del Biobío','Sabores del Biobío SpA','DEMO-70000003-3','56990000003','Direccion 3',NULL,NULL,'Emprendimiento de demostracion para reportes.',1,'2026-12-06 04:12:36',NULL,NULL,'ninguna',NULL,NULL,'no_formalizado',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(14,20,4,4,'',3,'EcoLodge Laguna','EcoLodge Laguna SpA','70.000.004-4','56990000004','Direccion 4',NULL,NULL,'Emprendimiento de demostracion para reportes.',1,'2026-12-06 04:12:36',NULL,NULL,'ninguna',NULL,NULL,'empresa',1,NULL,NULL,NULL,'juridica',NULL,NULL,NULL);
/*!40000 ALTER TABLE `pyme` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `refresh_token`
--

DROP TABLE IF EXISTS `refresh_token`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `refresh_token` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `familia` char(32) NOT NULL,
  `expira_en` datetime NOT NULL,
  `revocado` tinyint(1) NOT NULL DEFAULT 0,
  `reemplazado_por` char(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  `usado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `usuario_id` (`usuario_id`),
  KEY `familia` (`familia`),
  CONSTRAINT `refresh_token_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `refresh_token`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `refresh_token` WRITE;
/*!40000 ALTER TABLE `refresh_token` DISABLE KEYS */;
INSERT INTO `refresh_token` VALUES
(3,7,'e0c330e5da6b9a61bcd8785337f22443fd9628cb171cf936e44d2b833cca18de','339f7686954b2ce1e16f65ba952fb7fe','2027-01-06 03:24:22',1,'70656b346ccee71b0cfcf4d356d8bf09ceca1fd9a23f33f0c59806c66730a839','okhttp/4.9.2','::1','2026-12-07 03:24:22','2026-12-07 03:36:23'),
(4,7,'70656b346ccee71b0cfcf4d356d8bf09ceca1fd9a23f33f0c59806c66730a839','339f7686954b2ce1e16f65ba952fb7fe','2027-01-06 03:36:23',1,NULL,'okhttp/4.9.2','::1','2026-12-07 03:36:23',NULL),
(6,7,'631ee8ac6e9c61373b301fc06c38743fcada05e69707df7609f5e613e2a18d21','d8154f96c53f4de3456036c60994be29','2027-01-06 21:06:09',0,NULL,'okhttp/4.9.2','::1','2026-12-07 21:06:09',NULL),
(7,8,'d1d33c8cd4fa9ef53fbe035cf9baf4e7d792586b6ee1382411c6f977ce417258','8084d755ad88f8ade2a92239ce32982b','2027-01-06 22:49:53',1,'7361409b3e8719f4a45b8082dbce70aef22210f47818c46859fba76e7bb59889','okhttp/4.9.2','::1','2026-12-07 22:49:53','2026-12-09 15:38:57'),
(8,2,'724f84cd0a0352821ce5de6e1d6e22d66bd0f7944343f271f31e1c24163f1c57','f7bf3d46841251db98b457a6053afcc4','2027-01-08 01:53:07',0,NULL,'curl/8.23.0','::1','2026-12-09 01:53:07',NULL),
(9,2,'ad7f5c34a599e3123bac378c82be96b579c7c63aa10be94c242fa5bef77005a2','6f029b7584a17b6fa271bbdef7081dd7','2027-01-08 01:53:15',0,NULL,'curl/8.23.0','::1','2026-12-09 01:53:15',NULL),
(10,2,'ef878e69726fd2a50ff16a8f307736a86ef695eee0c8421ae6d04b43024a6bdb','c32d8a947cf1bd512aee10743551a625','2027-01-08 01:53:39',0,NULL,'curl/8.23.0','::1','2026-12-09 01:53:39',NULL),
(11,2,'05ed952f7db8f5b0b101f7aa981313a098525577926a853527888924a25558dc','5995b0283f2f92624c40e8f178961ff8','2027-01-08 01:54:02',0,NULL,'curl/8.23.0','::1','2026-12-09 01:54:02',NULL),
(12,3,'d1d7d7baa03fd7bf2aeddf33183036628ce4292a4b6517f19cfe9ca76d55e64d','24e42a0273d2c790293efae6fa7c40d2','2027-01-08 01:54:04',0,NULL,'curl/8.23.0','::1','2026-12-09 01:54:04',NULL),
(13,2,'4a353dad332350971c569009ede565206b760abeb2d3c47a377602a400c753f3','58735f66bb3f8305750ab91c2abfcfe5','2027-01-08 02:54:33',0,NULL,'curl/8.23.0','::1','2026-12-09 02:54:33',NULL),
(14,17,'3391200c7e8f8e934d2f284e8215350c452710725350b6332b7ad3e038a36304','19aa8a76ac02e911c6591965608cf885','2027-01-08 02:54:34',0,NULL,'curl/8.23.0','::1','2026-12-09 02:54:34',NULL),
(15,18,'7e743a99bf2b0894a5a7f0f0cb4f081abb4a52e3615e9ef1ccd86d873183895e','e24f02e340e9870052f4e2a126a9cc90','2027-01-08 02:54:34',0,NULL,'curl/8.23.0','::1','2026-12-09 02:54:34',NULL),
(16,19,'f8c65526a33a088114b65f5bf040242493a02eb9df9729a26eea517d2a140f5d','4288c2df787e80764d58ad1e0ce6de7e','2027-01-08 02:54:35',0,NULL,'curl/8.23.0','::1','2026-12-09 02:54:35',NULL),
(17,20,'8ed3a19092146457301af641f2224d771996f6b99fa647ebfc8739d1ab6d1638','a90125ed95741464f513ed509d77be2c','2027-01-08 02:54:35',0,NULL,'curl/8.23.0','::1','2026-12-09 02:54:35',NULL),
(18,2,'7948d56b1fe83f30e54fc7c354966bcd725094a0d3790537dbb82f7ece81eba6','537f0eec1ac1c38332976572b5775889','2027-01-08 03:11:58',0,NULL,'curl/8.23.0','::1','2026-12-09 03:11:58',NULL),
(19,2,'3809798433d0e1c33845b15671c6882eb1bcc5ee97aef44e0c6e30ea308d5fa4','1b7ec7d921aff5790ac1e3f419b38aab','2027-01-08 03:47:53',0,NULL,'curl/8.23.0','::1','2026-12-09 03:47:53',NULL),
(20,2,'e4533b633d8da1de98aa3e799e9f8d860d9a0a88922b182a62319e6b46e6137d','a145d24cc71f1781d5bfe8ebc81fb6ed','2027-01-08 03:48:07',0,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 03:48:07',NULL),
(21,2,'e61534d2cc30b7223957f592378f641ee770a9e82d74bc767b8fffef31e6879e','92e19920fd353a8d5ead54228a120d29','2027-01-08 03:49:11',1,'ef62fbee5db9ab06a1857019ce1f397e9be273d846926a5176f729dc76cfb381','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 03:49:11','2026-12-09 03:56:24'),
(22,2,'ef62fbee5db9ab06a1857019ce1f397e9be273d846926a5176f729dc76cfb381','92e19920fd353a8d5ead54228a120d29','2027-01-08 03:56:24',1,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 03:56:24',NULL),
(23,2,'c49e09ff0aea63e07587e6225d133cbc66dad2eeee8b139f8622ed729e550b71','ebbacaef265d5a9e3249f156c2b95878','2027-01-08 04:02:38',1,'b0032a8706a035b21132cfd0a4bfcbe55f0f9c41f93fed1cdcf94786706d3d52','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 04:02:38','2026-12-09 04:06:01'),
(24,2,'b0032a8706a035b21132cfd0a4bfcbe55f0f9c41f93fed1cdcf94786706d3d52','ebbacaef265d5a9e3249f156c2b95878','2027-01-08 04:06:01',1,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 04:06:01',NULL),
(25,2,'b57d15cb92fd7580a467ff3807a75d736adba1fbcf2c33d1d608c47edfeaa19d','4461376c48ebb2b63c7422282be5a751','2027-01-08 04:07:50',1,'6237d8d2a00b9874466933c2c6157c00f4e7eba11a072657b1259e2162bfd512','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 04:07:50','2026-12-09 06:44:31'),
(26,2,'6237d8d2a00b9874466933c2c6157c00f4e7eba11a072657b1259e2162bfd512','4461376c48ebb2b63c7422282be5a751','2027-01-08 06:44:31',1,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 06:44:31',NULL),
(27,2,'a70e025a47e8ac530128ae62ee26372f46557efe0dfe3f529a375601f94577c1','191c1a137154b917a85645f745463fd9','2027-01-08 06:49:36',1,'db425b1a5332b2f310a33e278d81fa25d3d5c8df8f6f686fa4df60d4aca49ba7','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 06:49:36','2026-12-09 06:49:45'),
(28,2,'db425b1a5332b2f310a33e278d81fa25d3d5c8df8f6f686fa4df60d4aca49ba7','191c1a137154b917a85645f745463fd9','2027-01-08 06:49:45',0,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 06:49:45',NULL),
(29,2,'74503d11f6f9404cb1c00c291c3dc4a25b6c451f50e74cd6d05380128eeed743','3e3f77e37f0d615f51c7d23ce8b7602a','2027-01-08 15:37:37',1,'40e197b85ad4b78273cd7a9a4378a9d95201b22727df1861c05ed4ccb0991826','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 15:37:37','2026-12-09 17:57:28'),
(30,8,'7361409b3e8719f4a45b8082dbce70aef22210f47818c46859fba76e7bb59889','8084d755ad88f8ade2a92239ce32982b','2027-01-08 15:38:57',1,NULL,'okhttp/4.9.2','::1','2026-12-09 15:38:57',NULL),
(31,2,'bf2864dfdbffb54d884446fc1169eb10b5ca2e0f8c973c18772e341a42d7ca43','5edd0a9b02215f51207b51f04716487c','2027-01-08 17:00:49',1,'be551b91c8a3c788ccbc68e388a1575fff35c9ec26409779c4ba43d9a64b22b6','okhttp/4.9.2','::1','2026-12-09 17:00:49','2026-12-11 00:15:33'),
(32,3,'3eedd25acbfa2cdb4f3c741d38d5a206ce75d5c6e4db9af24be1a7d52a127299','bf4150648441531801ef6925ebbc1cc1','2027-01-08 17:01:18',1,'bba1e736827453a41a5590214c05fbac5df66b2c52c446d9f015c814b07ffd3f','okhttp/4.9.2','::1','2026-12-09 17:01:18','2026-12-10 18:15:38'),
(33,2,'40e197b85ad4b78273cd7a9a4378a9d95201b22727df1861c05ed4ccb0991826','3e3f77e37f0d615f51c7d23ce8b7602a','2027-01-08 17:57:28',1,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 17:57:28',NULL),
(34,2,'c0f52d89f1e47a2014d4b00812a04710c0af3e48a1ac4e1386a19ed5a58adaaa','a3273683a3097a17e55818d59ce12a66','2027-01-08 17:58:08',1,'cd982f321ae17a3f44d0922652e0553875237c127cbd0043f671da2c16b96c0d','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','::1','2026-12-09 17:58:08','2026-12-09 18:00:22'),
(35,2,'cd982f321ae17a3f44d0922652e0553875237c127cbd0043f671da2c16b96c0d','a3273683a3097a17e55818d59ce12a66','2027-01-08 18:00:22',1,'b96a6b45baaf6ecceb24fa88af74ec53810155db4381b81357789f2640179aa3','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','::1','2026-12-09 18:00:22','2026-12-09 18:47:10'),
(36,2,'4ca8d162f6dffea8e6dd4652af28f83200562c2fcd58df5eb2261b401b452b15','f0cba17f1a0c49e7bcb90a6e11ef0fe0','2027-01-08 18:01:57',1,'e5bbdc253031ba808b886f24bcce28c9d3c9a8b8c93dcda83e3bdda51f6131ed','Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','::1','2026-12-09 18:01:57','2026-12-09 18:04:34'),
(37,2,'e5bbdc253031ba808b886f24bcce28c9d3c9a8b8c93dcda83e3bdda51f6131ed','f0cba17f1a0c49e7bcb90a6e11ef0fe0','2027-01-08 18:04:34',1,'9e30d6c42cd177de2344f8b2222bbedbfb5fc15a8b5d5ab2bc6a40a84b76d9da','Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Mobile Safari/537.36','::1','2026-12-09 18:04:34','2026-12-09 18:48:41'),
(38,2,'b96a6b45baaf6ecceb24fa88af74ec53810155db4381b81357789f2640179aa3','a3273683a3097a17e55818d59ce12a66','2027-01-08 18:47:10',1,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','::1','2026-12-09 18:47:10',NULL),
(39,2,'9630a5e6cf474af13abd17b0ea722a500d6994857520954997d5f5f1c63401ee','909cf4bd3164a0ee639f5cee240d146c','2027-01-08 18:47:19',1,'623359a2a1b7acae05a6c28fc1ac4f16570764da9122f61c1d31a46181704aba','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','::1','2026-12-09 18:47:19','2026-12-09 20:40:11'),
(40,2,'9e30d6c42cd177de2344f8b2222bbedbfb5fc15a8b5d5ab2bc6a40a84b76d9da','f0cba17f1a0c49e7bcb90a6e11ef0fe0','2027-01-08 18:48:41',0,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/18.57950.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-09 18:48:41',NULL),
(41,2,'623359a2a1b7acae05a6c28fc1ac4f16570764da9122f61c1d31a46181704aba','909cf4bd3164a0ee639f5cee240d146c','2027-01-08 20:40:11',1,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','::1','2026-12-09 20:40:11',NULL),
(42,2,'44423d1520f2a62d16da68b83dc569e5e07dc22b6a1403af40d14be48a903a9e','cb6de8b29d651f13eca2446ccff61f86','2027-01-08 20:40:13',0,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','::1','2026-12-09 20:40:13',NULL),
(43,3,'bba1e736827453a41a5590214c05fbac5df66b2c52c446d9f015c814b07ffd3f','bf4150648441531801ef6925ebbc1cc1','2027-01-09 18:15:38',1,'96881ba3c14c9fef87f044ddd626a04b2ea48513006eb9a29955095f0b81fcc8','okhttp/4.9.2','::1','2026-12-10 18:15:38','2026-12-10 18:15:40'),
(44,3,'96881ba3c14c9fef87f044ddd626a04b2ea48513006eb9a29955095f0b81fcc8','bf4150648441531801ef6925ebbc1cc1','2027-01-09 18:15:40',1,'5f56e0ff45fbdd42a74bdbcb9a55b5ad2942da45adee6b41588a7730fa1456c9','okhttp/4.9.2','::1','2026-12-10 18:15:40','2026-12-11 00:32:49'),
(45,2,'be551b91c8a3c788ccbc68e388a1575fff35c9ec26409779c4ba43d9a64b22b6','5edd0a9b02215f51207b51f04716487c','2027-01-10 00:15:33',1,NULL,'okhttp/4.9.2','::1','2026-12-11 00:15:33',NULL),
(46,2,'cf4f6273d37e8b29435f420aa314bc1fb090054682c89ce512dffe7caf022d17','39994dc51985bd3ed9d370ee3bb4c28b','2027-01-10 00:15:54',1,'8c6dabcfaaac022522d4be28c94cd44f3d5b908481ba52fcf21ea65d8a6c8ec9','okhttp/4.9.2','::1','2026-12-11 00:15:54','2026-12-11 00:32:36'),
(47,2,'8c6dabcfaaac022522d4be28c94cd44f3d5b908481ba52fcf21ea65d8a6c8ec9','39994dc51985bd3ed9d370ee3bb4c28b','2027-01-10 00:32:36',0,NULL,'okhttp/4.9.2','::1','2026-12-11 00:32:36',NULL),
(48,3,'5f56e0ff45fbdd42a74bdbcb9a55b5ad2942da45adee6b41588a7730fa1456c9','bf4150648441531801ef6925ebbc1cc1','2027-01-10 00:32:49',1,'187e3aceb164edddafc5e08f29b5a97a04b43d1a2889bc0dcb18113d086e5d79','okhttp/4.9.2','::1','2026-12-11 00:32:49','2026-12-11 00:32:49'),
(49,3,'187e3aceb164edddafc5e08f29b5a97a04b43d1a2889bc0dcb18113d086e5d79','bf4150648441531801ef6925ebbc1cc1','2027-01-10 00:32:49',1,'fd3dee7649bbff05dae9dc4926e9af3489ed40300b7bd7253e65e0fcc7120b7c','okhttp/4.9.2','::1','2026-12-11 00:32:49','2026-12-17 20:34:52'),
(50,2,'b91d06435519fa14293b0049a325320153d50fafa0996dcf28f95e21f7e909a1','7775aaba2567aea0ea9ed91b6b256678','2027-01-14 21:24:54',1,'a3ead0156fd4f316d4597d6e6504486d740fc09c7df39b684738a664bbaef097','okhttp/4.9.2','::1','2026-12-15 21:24:54','2026-12-16 16:08:18'),
(51,2,'2a73b092f7166a7ba8be0804b37104e7bb86ce5f78a702ced4267d0c6e7b1ee5','ea817de49d40dc47c8e6f82cd62f53bb','2027-01-14 21:34:30',0,NULL,'curl/8.23.0','::1','2026-12-15 21:34:30',NULL),
(52,2,'566a03176915ed4b214f630f69109e7a127b360d9f27f0097c2a464ad92d855f','b2b7e189ec5df12504b2f8488b37785d','2027-01-14 21:34:45',0,NULL,'curl/8.23.0','::1','2026-12-15 21:34:45',NULL),
(53,2,'405c357bde5cf3469cc3c83821980dc7cb8aaaaf32865b50f434479765b838d6','c778923468effa16390a11a078aca558','2027-01-14 21:35:08',0,NULL,'curl/8.23.0','::1','2026-12-15 21:35:08',NULL),
(54,2,'8b70c064f91462ae34a74f67ac64ba5e9815091092f6b76845349706354986fe','f08ab5c1679a0addeafedac16cdf5367','2027-01-14 21:35:26',0,NULL,'curl/8.23.0','::1','2026-12-15 21:35:26',NULL),
(55,2,'e3c645f95db6639c057d107c7e815779bdaaa6ce44c65f8bb9e595bad37065bf','fd6765cdddaf697515d951b0a5ddde48','2027-01-14 22:12:13',0,NULL,'curl/8.23.0','::1','2026-12-15 22:12:13',NULL),
(56,2,'c16d50336f5ab63218215f5a44dec27577fc94424ff63bfc0503d1f68ff89925','88aae41fc06e0641a6dbcbfbea80929c','2027-01-14 22:17:50',0,NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/19.9903.1 Chrome/156.0.8078.129 Safari/537.36 MSIX','::1','2026-12-15 22:17:50',NULL),
(57,2,'a3ead0156fd4f316d4597d6e6504486d740fc09c7df39b684738a664bbaef097','7775aaba2567aea0ea9ed91b6b256678','2027-01-15 16:08:18',1,NULL,'okhttp/4.9.2','::1','2026-12-16 16:08:18',NULL),
(58,2,'8247726f4b8aa270b76eff10b67d83d45780f5880c0d21f70f718ff295132da2','a591fc97e2bddf97bfa6c1187b9951cf','2027-01-15 16:08:34',1,'4f94e290288364aaafab5bd558b90277cb23be68cee308cbb1b412c5306ee441','okhttp/4.9.2','::1','2026-12-16 16:08:34','2026-12-17 20:34:30'),
(59,2,'6ae448de7a54078168cd05189ce17b7fb371ceb379281df792a4571a01d7f75a','2a7b6ba0fa944461abdc87973ad40166','2027-01-16 19:50:13',0,NULL,'curl/8.23.0','::1','2026-12-17 19:50:13',NULL),
(60,2,'e75b9e2c306e20e75c12c001fb1c784afcde4c3aa4c2e08c510f8cd4dc46aae5','d2a6c811b2bc614010868a17c097a438','2027-01-16 19:52:06',0,NULL,'curl/8.23.0','::1','2026-12-17 19:52:06',NULL),
(61,2,'4f94e290288364aaafab5bd558b90277cb23be68cee308cbb1b412c5306ee441','a591fc97e2bddf97bfa6c1187b9951cf','2027-01-16 20:34:30',1,NULL,'okhttp/4.9.2','::1','2026-12-17 20:34:30',NULL),
(62,2,'b41969d5c24dae554190afda3cfa3927a7d09434fd33ebf27c12496938e9d3b4','5b8c26e542957626476ee8469c12edc5','2027-01-16 20:34:43',1,NULL,'okhttp/4.9.2','::1','2026-12-17 20:34:43',NULL),
(63,3,'fd3dee7649bbff05dae9dc4926e9af3489ed40300b7bd7253e65e0fcc7120b7c','bf4150648441531801ef6925ebbc1cc1','2027-01-16 20:34:52',1,'ccf0c597d060f4802937551f641ca62417896e9e9c3d1c4090b097fb47abbcaa','okhttp/4.9.2','::1','2026-12-17 20:34:52','2026-12-17 20:34:56'),
(64,3,'ccf0c597d060f4802937551f641ca62417896e9e9c3d1c4090b097fb47abbcaa','bf4150648441531801ef6925ebbc1cc1','2027-01-16 20:34:56',1,NULL,'okhttp/4.9.2','::1','2026-12-17 20:34:56',NULL),
(65,8,'f1fe4f4a3146cd71500aad0b7571f8c873b9da0475c85bc45fc0f1a1fa860c0c','bbf9eeedeebf051c604c0b8654405057','2027-01-16 20:35:07',1,NULL,'okhttp/4.9.2','::1','2026-12-17 20:35:07',NULL),
(66,7,'5fd132a4764df0c2a70a59430a8f9a2789effab70549041a9e653be5754d7998','6b936cf144dfd50eb3403d927ac556a0','2027-01-16 20:36:11',1,NULL,'okhttp/4.9.2','::1','2026-12-17 20:36:11',NULL),
(67,2,'d7e8dfa9e3dd29d6be4bbc2a009d1133f3e68518689b30f82318fbf74e712774','156463f43589bc9969c356d7d2f166f0','2027-01-16 20:42:09',0,NULL,'curl/8.23.0','::1','2026-12-17 20:42:09',NULL),
(68,2,'bdf876d725c6fe70eb3058834f7fdb2ddf9bd521b1d03060c36cfe207e3ecc86','b783beea9945109a4045e56dfe28cff3','2027-01-16 20:42:57',0,NULL,'curl/8.23.0','::1','2026-12-17 20:42:57',NULL),
(69,2,'301a11d804b00fd9a25b39d36b8b44a7f5075e60473b15f4ecf2d762e2169462','9894f410cd3201d40936d86cd6f5c58b','2027-01-16 20:45:30',0,NULL,'okhttp/4.9.2','::1','2026-12-17 20:45:30',NULL),
(70,8,'5aa1e8168e5414a047a0cdd0e558ba269104898f312a61282b7fc2194deaac7b','5d25551bf2fea0f32bff79e1a94d38bb','2027-01-16 20:45:44',1,'6e0b312ef834953b6ffc4002928a398841820f78c1122f51d315b93b77d640ff','okhttp/4.9.2','::1','2026-12-17 20:45:44','2026-12-17 21:41:34'),
(71,2,'ea70d45537f87f91c424f12172470a738631a2eb335e062fff7a89e094df2f23','0172f3088ffb2beadf7650f570064ebd','2027-01-16 21:40:48',0,NULL,'okhttp/4.9.2','::1','2026-12-17 21:40:48',NULL),
(72,8,'6e0b312ef834953b6ffc4002928a398841820f78c1122f51d315b93b77d640ff','5d25551bf2fea0f32bff79e1a94d38bb','2027-01-16 21:41:34',1,NULL,'okhttp/4.9.2','::1','2026-12-17 21:41:34',NULL),
(73,8,'249a624b5081f93ccab42a2d22c14ea4a90aba8a794ff62f04297532b9290184','da4ad9dee8adc92d1ea12cdf17954b17','2027-01-16 21:42:18',0,NULL,'okhttp/4.9.2','::1','2026-12-17 21:42:18',NULL);
/*!40000 ALTER TABLE `refresh_token` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `resena`
--

DROP TABLE IF EXISTS `resena`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `resena` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `reserva_id` int(10) unsigned NOT NULL,
  `autor_id` int(10) unsigned NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `estrellas` tinyint(3) unsigned NOT NULL,
  `comentario` text DEFAULT NULL,
  `respuesta` text DEFAULT NULL,
  `respuesta_en` datetime DEFAULT NULL,
  `revisada_por` int(10) unsigned DEFAULT NULL,
  `revisada_en` datetime DEFAULT NULL,
  `creada_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reserva_id_tipo` (`reserva_id`,`tipo`),
  KEY `resena_autor_id_foreign` (`autor_id`),
  KEY `resena_estado_id_foreign` (`estado_id`),
  CONSTRAINT `resena_autor_id_foreign` FOREIGN KEY (`autor_id`) REFERENCES `usuario` (`id`),
  CONSTRAINT `resena_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `resena_reserva_id_foreign` FOREIGN KEY (`reserva_id`) REFERENCES `reserva` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resena`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `resena` WRITE;
/*!40000 ALTER TABLE `resena` DISABLE KEYS */;
INSERT INTO `resena` VALUES
(1,1,3,'viajero_a_oferta',21,5,'Una experiencia increible, la atencion fue de primera y el lugar hermoso. Volveremos sin dudarlo.',NULL,NULL,1,'2026-11-17 20:40:59','2026-11-17 20:40:59'),
(2,2,3,'viajero_a_oferta',21,4,'Muy buen panorama en familia. La naturaleza del Biobio es espectacular.',NULL,NULL,1,'2026-12-04 18:20:10','2026-11-17 20:40:59'),
(3,3,3,'viajero_a_oferta',32,1,'Muy decepcionante. El tour salio tarde, el equipo estaba en mal estado y no hubo devolucion. No lo recomiendo.',NULL,NULL,1,'2026-12-18 01:10:51','2026-11-17 20:40:59'),
(4,4,3,'viajero_a_oferta',21,2,'Esperaba mas por el precio; faltaron algunos servicios ofrecidos.',NULL,NULL,1,'2026-11-17 20:40:59','2026-11-17 20:40:59'),
(5,5,3,'viajero_a_oferta',21,1,'Los caballos se veian descuidados y la guia nunca llego a la hora acordada. Una mala experiencia.',NULL,NULL,1,'2026-11-18 10:00:00','2026-11-18 09:30:00');
/*!40000 ALTER TABLE `resena` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `resena_evidencia`
--

DROP TABLE IF EXISTS `resena_evidencia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `resena_evidencia` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `resena_id` int(10) unsigned NOT NULL,
  `ruta` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `resena_evidencia_resena_id_foreign` (`resena_id`),
  CONSTRAINT `resena_evidencia_resena_id_foreign` FOREIGN KEY (`resena_id`) REFERENCES `resena` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resena_evidencia`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `resena_evidencia` WRITE;
/*!40000 ALTER TABLE `resena_evidencia` DISABLE KEYS */;
/*!40000 ALTER TABLE `resena_evidencia` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `reserva`
--

DROP TABLE IF EXISTS `reserva`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reserva` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(12) NOT NULL,
  `oferta_id` int(10) unsigned NOT NULL,
  `viajero_id` int(10) unsigned DEFAULT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `origen` varchar(12) NOT NULL DEFAULT 'plataforma',
  `codigo_confirmacion` varchar(20) DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `personas` smallint(5) unsigned NOT NULL,
  `monto_total` int(10) unsigned NOT NULL,
  `expira_en` datetime DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `reserva_oferta_id_foreign` (`oferta_id`),
  KEY `reserva_viajero_id_foreign` (`viajero_id`),
  KEY `reserva_estado_id_foreign` (`estado_id`),
  CONSTRAINT `reserva_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `reserva_oferta_id_foreign` FOREIGN KEY (`oferta_id`) REFERENCES `oferta` (`id`),
  CONSTRAINT `reserva_viajero_id_foreign` FOREIGN KEY (`viajero_id`) REFERENCES `usuario` (`id`) ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reserva`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `reserva` WRITE;
/*!40000 ALTER TABLE `reserva` DISABLE KEYS */;
INSERT INTO `reserva` VALUES
(1,'RBB000001',1,3,11,'plataforma','arbol','2026-11-17','2026-11-18',2,45000,NULL,'2026-11-17 20:40:59'),
(2,'RBB000002',2,3,11,'plataforma','rio','2026-11-18','2026-11-19',2,52000,NULL,'2026-11-17 20:40:59'),
(3,'RBB000003',3,3,13,'plataforma','bosque','2026-11-19','2026-11-20',2,59000,NULL,'2026-11-17 20:40:59'),
(4,'RBB000004',4,3,11,'plataforma','sendero','2026-11-20','2026-11-21',2,66000,NULL,'2026-11-17 20:40:59'),
(5,'RBB000005',5,3,13,'plataforma','montana','2026-11-21','2026-11-22',2,73000,NULL,'2026-11-17 20:40:59'),
(8,'DEMO00001',27,3,13,'demo','01CB72','2025-12-13','2025-12-14',3,84000,NULL,'2025-12-13 19:57:00'),
(9,'DEMO00002',28,6,9,'demo',NULL,'2025-12-02','2025-12-03',4,88000,NULL,'2025-12-02 15:42:00'),
(10,'DEMO00003',28,3,13,'demo','258DAC','2025-12-18','2025-12-19',1,22000,NULL,'2025-12-18 09:39:00'),
(11,'DEMO00004',27,6,13,'demo','389E9B','2026-01-10','2026-01-13',3,84000,NULL,'2026-01-10 18:04:00'),
(12,'DEMO00005',27,6,13,'demo','FAAC06','2026-01-01','2026-01-03',2,56000,NULL,'2026-01-01 17:01:00'),
(13,'DEMO00006',28,3,9,'demo',NULL,'2026-01-27','2026-01-29',2,44000,NULL,'2026-01-27 18:08:00'),
(14,'DEMO00007',28,8,13,'demo','F27A6D','2026-02-22','2026-02-25',1,22000,NULL,'2026-02-22 14:12:00'),
(15,'DEMO00008',27,7,13,'demo','63CD47','2026-02-09','2026-02-11',4,112000,NULL,'2026-02-09 12:59:00'),
(16,'DEMO00009',27,8,13,'demo','E3AE82','2026-02-06','2026-02-08',2,56000,NULL,'2026-02-06 08:44:00'),
(17,'DEMO00010',28,7,13,'demo','DC760F','2026-03-24','2026-03-26',1,22000,NULL,'2026-03-24 17:48:00'),
(18,'DEMO00011',27,8,13,'demo','262389','2026-03-01','2026-03-04',2,56000,NULL,'2026-03-01 15:21:00'),
(19,'DEMO00012',27,8,13,'demo','07AE50','2026-04-14','2026-04-15',4,112000,NULL,'2026-04-14 14:34:00'),
(20,'DEMO00013',28,6,13,'demo','3AFD88','2026-04-05','2026-04-06',1,22000,NULL,'2026-04-05 17:43:00'),
(21,'DEMO00014',28,3,11,'demo','916AFA','2026-05-03','2026-05-04',2,44000,NULL,'2026-05-03 10:41:00'),
(22,'DEMO00015',28,7,11,'demo','8802DF','2026-05-26','2026-05-28',2,44000,NULL,'2026-05-26 18:13:00'),
(23,'DEMO00016',28,8,13,'demo','DE3D2A','2026-05-26','2026-05-28',3,66000,NULL,'2026-05-26 09:03:00'),
(24,'DEMO00017',27,7,14,'demo',NULL,'2026-06-21','2026-06-22',4,112000,NULL,'2026-06-21 19:38:00'),
(25,'DEMO00018',27,3,14,'demo',NULL,'2026-06-07','2026-06-08',3,84000,NULL,'2026-06-07 09:44:00'),
(26,'DEMO00019',27,8,13,'demo','CB1D57','2026-06-27','2026-06-29',2,56000,NULL,'2026-06-27 08:21:00'),
(27,'DEMO00020',28,7,13,'demo','E91FE3','2026-07-09','2026-07-12',2,44000,NULL,'2026-07-09 19:06:00'),
(28,'DEMO00021',28,8,11,'demo','6037A0','2026-07-20','2026-07-21',4,88000,NULL,'2026-07-20 18:47:00'),
(29,'DEMO00022',27,8,13,'demo','CD1F76','2026-07-17','2026-07-19',1,28000,NULL,'2026-07-17 18:47:00'),
(30,'DEMO00023',28,3,9,'demo',NULL,'2026-08-27','2026-08-30',3,66000,NULL,'2026-08-27 08:16:00'),
(31,'DEMO00024',27,6,13,'demo','62A41A','2026-08-15','2026-08-17',1,28000,NULL,'2026-08-15 14:23:00'),
(32,'DEMO00025',27,3,13,'demo','A6D65D','2026-09-12','2026-09-13',1,28000,NULL,'2026-09-12 13:41:00'),
(33,'DEMO00026',27,6,14,'demo',NULL,'2026-10-02','2026-10-04',3,84000,NULL,'2026-10-02 11:13:00'),
(34,'DEMO00027',27,7,13,'demo','358A27','2026-10-05','2026-10-08',4,112000,NULL,'2026-10-05 09:32:00'),
(35,'DEMO00028',27,6,13,'demo','E4A8BF','2026-10-08','2026-10-09',2,56000,NULL,'2026-10-08 11:39:00'),
(36,'DEMO00029',28,3,13,'demo','F3816F','2026-11-11','2026-11-14',3,66000,NULL,'2026-11-11 11:05:00'),
(37,'DEMO00030',28,8,13,'demo','6A53BF','2026-11-17','2026-11-19',3,66000,NULL,'2026-11-17 12:35:00'),
(38,'DEMO00031',27,6,13,'demo','6579A5','2026-11-22','2026-11-24',2,56000,NULL,'2026-11-22 13:30:00'),
(39,'DEMO00032',29,3,13,'demo','F3DEE2','2026-02-23','2026-02-24',1,35000,NULL,'2026-02-23 11:13:00'),
(40,'DEMO00033',30,8,11,'demo','EA075F','2026-02-14','2026-02-17',3,54000,NULL,'2026-02-14 19:03:00'),
(41,'DEMO00034',30,7,13,'demo','2C9CFC','2026-04-25','2026-04-26',4,72000,NULL,'2026-04-25 13:58:00'),
(42,'DEMO00035',29,7,13,'demo','A8C468','2026-04-06','2026-04-09',2,70000,NULL,'2026-04-06 12:58:00'),
(43,'DEMO00036',30,8,11,'demo','57113A','2026-06-01','2026-06-02',1,18000,NULL,'2026-06-01 09:13:00'),
(44,'DEMO00037',30,8,13,'demo','33CC35','2026-06-22','2026-06-25',1,18000,NULL,'2026-06-22 09:23:00'),
(45,'DEMO00038',30,7,14,'demo',NULL,'2026-07-11','2026-07-14',3,54000,NULL,'2026-07-11 09:25:00'),
(46,'DEMO00039',30,7,13,'demo','345CC1','2026-09-02','2026-09-04',4,72000,NULL,'2026-09-02 11:51:00'),
(47,'DEMO00040',29,3,14,'demo',NULL,'2026-09-06','2026-09-08',3,105000,NULL,'2026-09-06 12:20:00'),
(48,'DEMO00041',30,6,13,'demo','477D68','2026-10-21','2026-10-22',2,36000,NULL,'2026-10-21 11:46:00'),
(49,'DEMO00042',29,6,11,'demo','43A87F','2026-11-16','2026-11-19',2,70000,NULL,'2026-11-16 08:20:00'),
(50,'DEMO00043',30,3,13,'demo','E22A36','2026-11-16','2026-11-19',1,18000,NULL,'2026-11-16 14:36:00'),
(51,'DEMO00044',31,7,9,'demo',NULL,'2026-01-16','2026-01-18',4,64000,NULL,'2026-01-16 20:40:00'),
(52,'DEMO00045',31,6,11,'demo','D86078','2026-01-28','2026-01-30',1,16000,NULL,'2026-01-28 12:17:00'),
(53,'DEMO00046',31,7,13,'demo','06AB41','2026-01-11','2026-01-14',1,16000,NULL,'2026-01-11 15:37:00'),
(54,'DEMO00047',31,6,9,'demo',NULL,'2026-01-26','2026-01-28',2,32000,NULL,'2026-01-26 10:57:00'),
(55,'DEMO00048',31,3,13,'demo','7DF07E','2026-02-13','2026-02-16',3,48000,NULL,'2026-02-13 09:02:00'),
(56,'DEMO00049',31,7,13,'demo','1A2C9A','2026-02-14','2026-02-15',3,48000,NULL,'2026-02-14 09:58:00'),
(57,'DEMO00050',32,7,11,'demo','F77842','2026-02-25','2026-02-28',4,96000,NULL,'2026-02-25 17:26:00'),
(58,'DEMO00051',31,8,13,'demo','62AC6E','2026-03-13','2026-03-15',2,32000,NULL,'2026-03-13 19:26:00'),
(59,'DEMO00052',31,7,13,'demo','4893A2','2026-03-28','2026-03-31',1,16000,NULL,'2026-03-28 13:00:00'),
(60,'DEMO00053',32,6,13,'demo','BC6EA7','2026-03-07','2026-03-10',2,48000,NULL,'2026-03-07 12:57:00'),
(61,'DEMO00054',31,3,13,'demo','A0AC8D','2026-04-24','2026-04-26',4,64000,NULL,'2026-04-24 20:23:00'),
(62,'DEMO00055',31,7,14,'demo',NULL,'2026-04-12','2026-04-13',3,48000,NULL,'2026-04-12 19:30:00'),
(63,'DEMO00056',32,3,13,'demo','EC46B4','2026-05-21','2026-05-24',1,24000,NULL,'2026-05-21 17:52:00'),
(64,'DEMO00057',32,3,13,'demo','BC0BDD','2026-05-21','2026-05-23',1,24000,NULL,'2026-05-21 15:24:00'),
(65,'DEMO00058',32,6,13,'demo','3C2E1D','2026-06-17','2026-06-18',2,48000,NULL,'2026-06-17 08:09:00'),
(66,'DEMO00059',32,7,9,'demo',NULL,'2026-06-20','2026-06-21',4,96000,NULL,'2026-06-20 08:02:00'),
(67,'DEMO00060',32,8,13,'demo','01288A','2026-07-24','2026-07-27',1,24000,NULL,'2026-07-24 12:10:00'),
(68,'DEMO00061',31,6,14,'demo',NULL,'2026-07-22','2026-07-25',1,16000,NULL,'2026-07-22 11:00:00'),
(69,'DEMO00062',31,6,13,'demo','29271B','2026-07-15','2026-07-18',3,48000,NULL,'2026-07-15 08:38:00'),
(70,'DEMO00063',32,6,13,'demo','8D895A','2026-08-04','2026-08-06',2,48000,NULL,'2026-08-04 15:55:00'),
(71,'DEMO00064',31,7,13,'demo','873CD0','2026-08-06','2026-08-08',4,64000,NULL,'2026-08-06 09:07:00'),
(72,'DEMO00065',31,3,13,'demo','ADD469','2026-09-16','2026-09-19',2,32000,NULL,'2026-09-16 08:08:00'),
(73,'DEMO00066',31,6,13,'demo','1DF2A4','2026-09-17','2026-09-20',3,48000,NULL,'2026-09-17 13:02:00'),
(74,'DEMO00067',31,8,13,'demo','C93EE5','2026-09-24','2026-09-25',1,16000,NULL,'2026-09-24 12:07:00'),
(75,'DEMO00068',31,7,13,'demo','B48E73','2026-10-17','2026-10-20',2,32000,NULL,'2026-10-17 19:29:00'),
(76,'DEMO00069',32,8,13,'demo','E8F97F','2026-10-14','2026-10-16',4,96000,NULL,'2026-10-14 17:26:00'),
(77,'DEMO00070',31,6,13,'demo','8BD761','2026-10-01','2026-10-04',4,64000,NULL,'2026-10-01 18:48:00'),
(78,'DEMO00071',32,8,13,'demo','8CF405','2026-11-13','2026-11-16',2,48000,NULL,'2026-11-13 14:49:00'),
(79,'DEMO00072',34,6,13,'demo','9C8E78','2025-12-11','2025-12-12',4,120000,NULL,'2025-12-11 16:44:00'),
(80,'DEMO00073',34,7,14,'demo',NULL,'2025-12-05','2025-12-06',4,120000,NULL,'2025-12-05 18:17:00'),
(81,'DEMO00074',34,8,13,'demo','8F3FF3','2025-12-23','2025-12-25',2,60000,NULL,'2025-12-23 12:31:00'),
(82,'DEMO00075',34,3,13,'demo','7B0BE0','2025-12-10','2025-12-11',1,30000,NULL,'2025-12-10 20:52:00'),
(83,'DEMO00076',33,7,11,'demo','ED5F9D','2026-01-06','2026-01-08',2,124000,NULL,'2026-01-06 08:50:00'),
(84,'DEMO00077',34,3,14,'demo',NULL,'2026-01-12','2026-01-15',1,30000,NULL,'2026-01-12 10:36:00'),
(85,'DEMO00078',34,8,13,'demo','2CE116','2026-01-19','2026-01-21',3,90000,NULL,'2026-01-19 08:32:00'),
(86,'DEMO00079',34,3,13,'demo','958E3E','2026-01-11','2026-01-14',3,90000,NULL,'2026-01-11 12:05:00'),
(87,'DEMO00080',34,8,13,'demo','588B04','2026-02-16','2026-02-18',3,90000,NULL,'2026-02-16 15:42:00'),
(88,'DEMO00081',34,3,13,'demo','9E6F69','2026-02-08','2026-02-11',1,30000,NULL,'2026-02-08 17:54:00'),
(89,'DEMO00082',33,3,11,'demo','EF088B','2026-02-28','2026-03-02',2,124000,NULL,'2026-02-28 17:14:00'),
(90,'DEMO00083',33,6,11,'demo','792A23','2026-02-15','2026-02-17',3,186000,NULL,'2026-02-15 17:50:00'),
(91,'DEMO00084',34,7,11,'demo','3E6E50','2026-03-18','2026-03-20',2,60000,NULL,'2026-03-18 19:15:00'),
(92,'DEMO00085',34,8,13,'demo','C2CE29','2026-03-01','2026-03-02',3,90000,NULL,'2026-03-01 12:47:00'),
(93,'DEMO00086',34,6,13,'demo','E9ABC5','2026-03-08','2026-03-09',3,90000,NULL,'2026-03-08 08:59:00'),
(94,'DEMO00087',34,6,14,'demo',NULL,'2026-04-23','2026-04-26',3,90000,NULL,'2026-04-23 14:05:00'),
(95,'DEMO00088',34,3,13,'demo','CC4E6C','2026-04-23','2026-04-25',1,30000,NULL,'2026-04-23 08:37:00'),
(96,'DEMO00089',33,6,14,'demo',NULL,'2026-05-08','2026-05-11',3,186000,NULL,'2026-05-08 10:22:00'),
(97,'DEMO00090',33,3,14,'demo',NULL,'2026-06-18','2026-06-20',1,62000,NULL,'2026-06-18 17:14:00'),
(98,'DEMO00091',33,6,13,'demo','D7E542','2026-07-02','2026-07-04',1,62000,NULL,'2026-07-02 17:48:00'),
(99,'DEMO00092',34,8,11,'demo','8243B4','2026-07-09','2026-07-10',2,60000,NULL,'2026-07-09 09:18:00'),
(100,'DEMO00093',34,3,13,'demo','A57C99','2026-07-22','2026-07-24',3,90000,NULL,'2026-07-22 19:23:00'),
(101,'DEMO00094',33,3,13,'demo','A5C5B0','2026-07-20','2026-07-22',1,62000,NULL,'2026-07-20 15:09:00'),
(102,'DEMO00095',34,7,13,'demo','2D167D','2026-08-26','2026-08-29',3,90000,NULL,'2026-08-26 08:58:00'),
(103,'DEMO00096',34,3,13,'demo','1957D5','2026-08-18','2026-08-20',1,30000,NULL,'2026-08-18 17:42:00'),
(104,'DEMO00097',34,3,13,'demo','5AFAE0','2026-09-04','2026-09-05',2,60000,NULL,'2026-09-04 12:29:00'),
(105,'DEMO00098',34,3,13,'demo','3C7A31','2026-09-23','2026-09-26',2,60000,NULL,'2026-09-23 19:29:00'),
(106,'DEMO00099',34,3,9,'demo',NULL,'2026-09-06','2026-09-09',3,90000,NULL,'2026-09-06 15:52:00'),
(107,'DEMO00100',33,6,14,'demo',NULL,'2026-09-06','2026-09-09',4,248000,NULL,'2026-09-06 09:56:00'),
(108,'DEMO00101',33,3,14,'demo',NULL,'2026-10-04','2026-10-06',2,124000,NULL,'2026-10-04 08:49:00'),
(109,'DEMO00102',33,7,13,'demo','CD261F','2026-10-28','2026-10-29',4,248000,NULL,'2026-10-28 19:26:00'),
(110,'DEMO00103',34,6,13,'demo','C97260','2026-11-13','2026-11-15',3,90000,NULL,'2026-11-13 18:51:00'),
(111,'DEMO00104',34,3,13,'demo','727D8E','2026-11-25','2026-11-27',3,90000,NULL,'2026-11-25 13:35:00'),
(112,'DEMO00105',33,3,14,'demo',NULL,'2026-11-20','2026-11-22',3,186000,NULL,'2026-11-20 16:00:00'),
(113,'DEMO00106',1,7,11,'demo','4B0C87','2025-12-14','2025-12-17',1,45000,NULL,'2025-12-14 14:36:00'),
(114,'DEMO00107',2,6,13,'demo','31CFFC','2025-12-21','2025-12-23',1,12000,NULL,'2025-12-21 15:10:00'),
(115,'DEMO00108',8,3,13,'demo','DDBAA5','2025-12-25','2025-12-28',1,15000,NULL,'2025-12-25 13:21:00'),
(116,'DEMO00109',1,7,11,'demo','7E27AF','2025-12-01','2025-12-04',1,45000,NULL,'2025-12-01 15:44:00'),
(117,'DEMO00110',2,6,11,'demo','A15BCD','2025-12-18','2025-12-21',1,12000,NULL,'2025-12-18 08:04:00'),
(118,'DEMO00111',2,7,13,'demo','D53D2E','2026-01-12','2026-01-14',1,12000,NULL,'2026-01-12 19:38:00'),
(119,'DEMO00112',9,6,13,'demo','9B48D7','2026-01-17','2026-01-20',4,120000,NULL,'2026-01-17 08:55:00'),
(120,'DEMO00113',10,6,13,'demo','0731B4','2026-01-19','2026-01-20',2,50000,NULL,'2026-01-19 14:33:00'),
(121,'DEMO00114',6,6,13,'demo','593C6A','2026-02-15','2026-02-18',4,88000,NULL,'2026-02-15 14:20:00'),
(122,'DEMO00115',6,3,9,'demo',NULL,'2026-02-19','2026-02-20',3,66000,NULL,'2026-02-19 18:16:00'),
(123,'DEMO00116',5,3,9,'demo',NULL,'2026-02-14','2026-02-15',2,56000,NULL,'2026-02-14 10:31:00'),
(124,'DEMO00117',4,7,9,'demo',NULL,'2026-03-19','2026-03-22',3,54000,NULL,'2026-03-19 14:19:00'),
(125,'DEMO00118',3,8,13,'demo','966A5B','2026-03-19','2026-03-21',1,35000,NULL,'2026-03-19 08:18:00'),
(126,'DEMO00119',7,7,9,'demo',NULL,'2026-04-13','2026-04-14',2,76000,NULL,'2026-04-13 14:01:00'),
(127,'DEMO00120',2,8,13,'demo','A20DB7','2026-04-19','2026-04-21',1,12000,NULL,'2026-04-19 10:36:00'),
(128,'DEMO00121',3,7,13,'demo','1194D8','2026-05-22','2026-05-23',2,70000,NULL,'2026-05-22 12:07:00'),
(129,'DEMO00122',7,8,11,'demo','ED7802','2026-06-21','2026-06-24',3,114000,NULL,'2026-06-21 17:20:00'),
(130,'DEMO00123',6,7,14,'demo',NULL,'2026-06-22','2026-06-25',2,44000,NULL,'2026-06-22 09:34:00'),
(131,'DEMO00124',1,6,13,'demo','D13D52','2026-07-03','2026-07-04',2,90000,NULL,'2026-07-03 10:20:00'),
(132,'DEMO00125',8,8,13,'demo','B599B3','2026-07-01','2026-07-03',4,60000,NULL,'2026-07-01 13:10:00'),
(133,'DEMO00126',2,7,13,'demo','CC2D57','2026-07-10','2026-07-11',1,12000,NULL,'2026-07-10 16:09:00'),
(134,'DEMO00127',3,6,13,'demo','61D03A','2026-07-27','2026-07-30',2,70000,NULL,'2026-07-27 10:31:00'),
(135,'DEMO00128',5,6,11,'demo','760492','2026-08-01','2026-08-04',2,56000,NULL,'2026-08-01 08:56:00'),
(136,'DEMO00129',1,3,13,'demo','34F976','2026-09-15','2026-09-18',2,90000,NULL,'2026-09-15 14:55:00'),
(137,'DEMO00130',7,7,11,'demo','8F7FDA','2026-09-22','2026-09-24',1,38000,NULL,'2026-09-22 08:19:00'),
(138,'DEMO00131',1,7,13,'demo','150E14','2026-10-06','2026-10-08',3,135000,NULL,'2026-10-06 20:57:00'),
(139,'DEMO00132',5,8,11,'demo','4D1763','2026-10-10','2026-10-12',3,84000,NULL,'2026-10-10 19:38:00'),
(140,'DEMO00133',3,3,11,'demo','4DB87A','2026-10-06','2026-10-07',4,140000,NULL,'2026-10-06 11:16:00'),
(141,'DEMO00134',8,6,11,'demo','7EC2E6','2026-11-09','2026-11-10',3,45000,NULL,'2026-11-09 20:38:00'),
(142,'DEMO00135',8,6,13,'demo','93AA7A','2026-11-28','2026-11-29',4,60000,NULL,'2026-11-28 19:00:00'),
(146,'RBBB21E89',1,7,9,'plataforma','cascada','2026-12-18','2026-12-21',5,135000,NULL,'2026-12-17 20:37:20'),
(147,'RBBA18F04',1,8,9,'plataforma','nativo','2026-12-25','2026-12-27',4,90000,NULL,'2026-12-17 20:46:26'),
(148,'RBB994877',1,8,9,'plataforma','montana','2026-12-22','2026-12-23',1,45000,NULL,'2026-12-17 20:48:46'),
(149,'RBB2D1C75',1,8,11,'plataforma','montana','2027-01-27','2027-01-28',1,45000,NULL,'2026-12-17 21:42:29'),
(151,'RBBC9F5AF',3,3,14,'plataforma','sendero','2099-01-01','2099-01-02',1,35000,'2026-12-18 21:04:31','2026-12-18 19:04:31'),
(152,'RBB6D58A7',3,3,14,'plataforma','arbol','2027-03-10','2027-03-11',1,35000,'2026-12-18 21:05:32','2026-12-18 19:05:32');
/*!40000 ALTER TABLE `reserva` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `reserva_dia`
--

DROP TABLE IF EXISTS `reserva_dia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reserva_dia` (
  `reserva_id` int(10) unsigned NOT NULL,
  `disponibilidad_id` int(10) unsigned NOT NULL,
  `cupos` smallint(5) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`reserva_id`,`disponibilidad_id`),
  KEY `reserva_dia_disponibilidad_id_foreign` (`disponibilidad_id`),
  CONSTRAINT `reserva_dia_disponibilidad_id_foreign` FOREIGN KEY (`disponibilidad_id`) REFERENCES `disponibilidad` (`id`),
  CONSTRAINT `reserva_dia_reserva_id_foreign` FOREIGN KEY (`reserva_id`) REFERENCES `reserva` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reserva_dia`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `reserva_dia` WRITE;
/*!40000 ALTER TABLE `reserva_dia` DISABLE KEYS */;
/*!40000 ALTER TABLE `reserva_dia` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol` (
  `id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES
(1,'viajero','Viajero'),
(2,'pyme','Pyme'),
(3,'administradora','Administradora BioTour');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `solicitud_cambio`
--

DROP TABLE IF EXISTS `solicitud_cambio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitud_cambio` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pyme_id` int(10) unsigned NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `entidad` varchar(30) NOT NULL,
  `entidad_id` int(10) unsigned NOT NULL,
  `datos_anteriores` text DEFAULT NULL,
  `datos_nuevos` text NOT NULL,
  `solicitado_por` int(10) unsigned NOT NULL,
  `solicitado_en` datetime DEFAULT NULL,
  `revisado_por` int(10) unsigned DEFAULT NULL,
  `revisado_en` datetime DEFAULT NULL,
  `comentario` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `solicitud_cambio_pyme_id_foreign` (`pyme_id`),
  KEY `solicitud_cambio_estado_id_foreign` (`estado_id`),
  KEY `solicitud_cambio_solicitado_por_foreign` (`solicitado_por`),
  CONSTRAINT `solicitud_cambio_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `solicitud_cambio_pyme_id_foreign` FOREIGN KEY (`pyme_id`) REFERENCES `pyme` (`id`),
  CONSTRAINT `solicitud_cambio_solicitado_por_foreign` FOREIGN KEY (`solicitado_por`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitud_cambio`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `solicitud_cambio` WRITE;
/*!40000 ALTER TABLE `solicitud_cambio` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitud_cambio` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `solicitud_pyme`
--

DROP TABLE IF EXISTS `solicitud_pyme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitud_pyme` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_fantasia` varchar(150) NOT NULL,
  `razon_social` varchar(150) DEFAULT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `comuna_id` int(10) unsigned DEFAULT NULL,
  `descripcion` text NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'pendiente',
  `comentario` varchar(255) DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  `revisado_por` int(10) unsigned DEFAULT NULL,
  `revisado_en` datetime DEFAULT NULL,
  `tipo_contribuyente` varchar(20) DEFAULT NULL,
  `inicio_actividades` tinyint(1) DEFAULT 0,
  `giro` varchar(150) DEFAULT NULL,
  `comprobante_ruta` varchar(255) DEFAULT NULL,
  `persona_tipo` varchar(10) DEFAULT NULL,
  `representante_legal` varchar(150) DEFAULT NULL,
  `rut_representante` varchar(20) DEFAULT NULL,
  `categoria_id` smallint(5) unsigned DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitud_pyme`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `solicitud_pyme` WRITE;
/*!40000 ALTER TABLE `solicitud_pyme` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitud_pyme` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rol_id` tinyint(3) unsigned NOT NULL,
  `estado_id` smallint(5) unsigned NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `codigo_referido` varchar(12) DEFAULT NULL,
  `referido_por` int(10) unsigned DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `google_id` varchar(64) DEFAULT NULL,
  `facebook_id` varchar(64) DEFAULT NULL,
  `intentos_fallidos` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL,
  `token_recuperacion` varchar(64) DEFAULT NULL,
  `token_expira` datetime DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  `sancion` varchar(20) DEFAULT 'ninguna',
  `sancion_motivo` varchar(255) DEFAULT NULL,
  `sancion_hasta` date DEFAULT NULL,
  `calificacion` decimal(2,1) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `google_id` (`google_id`),
  UNIQUE KEY `uq_codigo_referido` (`codigo_referido`),
  KEY `usuario_rol_id_foreign` (`rol_id`),
  KEY `usuario_estado_id_foreign` (`estado_id`),
  CONSTRAINT `usuario_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`id`),
  CONSTRAINT `usuario_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `rol` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES
(1,3,1,'Catalina','Carrasco','admin@biotour.cl',NULL,NULL,'+56 9 3055 9993','$2y$12$g4FghV0gOxpMj0IMyzAhbueKWjGfX0.0rlvhnWVT0X.uYb..LadSS',NULL,NULL,0,NULL,NULL,NULL,'2026-11-17 20:40:59','ninguna',NULL,NULL,NULL),
(2,2,1,'Cabañas del Rio Biobio',NULL,'pyme@biotour.cl',NULL,NULL,'+56 9 2222 2222','$2y$12$g4FghV0gOxpMj0IMyzAhbueKWjGfX0.0rlvhnWVT0X.uYb..LadSS',NULL,NULL,0,NULL,NULL,NULL,'2026-11-17 20:40:59','ninguna',NULL,NULL,NULL),
(3,1,1,'Viajero','BioTour','viajero@biotour.cl','53B654FF',NULL,NULL,'$2y$12$g4FghV0gOxpMj0IMyzAhbueKWjGfX0.0rlvhnWVT0X.uYb..LadSS',NULL,NULL,0,NULL,NULL,NULL,'2026-11-17 20:40:59','ninguna',NULL,NULL,5.0),
(6,1,1,'Bastian','Campos','bastiancampos255@gmail.com',NULL,NULL,'930629460',NULL,'116530760588650604779',NULL,0,NULL,NULL,NULL,'2026-11-17 20:44:09','ninguna',NULL,NULL,NULL),
(7,1,1,'Bastian','Campos','sergiobastiancampos@gmail.com',NULL,NULL,NULL,NULL,'109474737390631951726','1109879562088058',0,NULL,NULL,NULL,'2026-11-28 05:35:31','ninguna',NULL,NULL,NULL),
(8,1,1,'Bastian','Campos','bastiancampos2109@gmail.com',NULL,NULL,NULL,NULL,'113056402845528725240',NULL,0,NULL,NULL,NULL,'2026-12-04 18:05:08','ninguna',NULL,NULL,NULL),
(17,2,1,'Patricia','Soto','demo+pyme1@biotour.cl',NULL,NULL,NULL,'$2y$12$yc9AE.s8f5/82CUi23PyBOwq2X8FVpBEQQokiP.XuEWh0BPgtfX2G',NULL,NULL,0,NULL,NULL,NULL,'2026-12-06 04:12:36','ninguna',NULL,NULL,NULL),
(18,2,1,'Rodrigo','Nahuel','demo+pyme2@biotour.cl',NULL,NULL,NULL,'$2y$12$yc9AE.s8f5/82CUi23PyBOwq2X8FVpBEQQokiP.XuEWh0BPgtfX2G',NULL,NULL,0,NULL,NULL,NULL,'2026-12-06 04:12:36','ninguna',NULL,NULL,NULL),
(19,2,1,'Claudia','Fuentes','demo+pyme3@biotour.cl',NULL,NULL,NULL,'$2y$12$yc9AE.s8f5/82CUi23PyBOwq2X8FVpBEQQokiP.XuEWh0BPgtfX2G',NULL,NULL,0,NULL,NULL,NULL,'2026-12-06 04:12:36','ninguna',NULL,NULL,NULL),
(20,2,1,'Marcelo','Vidal','demo+pyme4@biotour.cl',NULL,NULL,NULL,'$2y$12$yc9AE.s8f5/82CUi23PyBOwq2X8FVpBEQQokiP.XuEWh0BPgtfX2G',NULL,NULL,0,NULL,NULL,NULL,'2026-12-06 04:12:36','ninguna',NULL,NULL,NULL),
(21,1,1,'iamwillbasty','','bastyyy678@gmail.com',NULL,NULL,NULL,NULL,'109212075392599415759',NULL,0,NULL,NULL,NULL,'2026-12-06 05:26:45','ninguna',NULL,NULL,NULL);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `venta_plan`
--

DROP TABLE IF EXISTS `venta_plan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `venta_plan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pyme_id` int(10) unsigned NOT NULL,
  `plan_id` int(10) unsigned NOT NULL,
  `monto` int(10) unsigned NOT NULL DEFAULT 0,
  `estado` varchar(20) NOT NULL DEFAULT 'pagado',
  `medio_pago` varchar(20) NOT NULL DEFAULT 'manual',
  `referencia` varchar(100) DEFAULT NULL,
  `periodo` char(7) DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pyme_id` (`pyme_id`),
  KEY `plan_id` (`plan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta_plan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `venta_plan` WRITE;
/*!40000 ALTER TABLE `venta_plan` DISABLE KEYS */;
INSERT INTO `venta_plan` VALUES
(1,11,2,119990,'pagado','manual',NULL,'2025-12','2025-12-05 10:00:00'),
(2,11,2,119990,'pagado','manual',NULL,'2026-01','2026-01-05 10:00:00'),
(3,11,2,119990,'pagado','manual',NULL,'2026-02','2026-02-05 10:00:00'),
(4,11,2,119990,'pagado','manual',NULL,'2026-03','2026-03-05 10:00:00'),
(5,11,2,119990,'pagado','manual',NULL,'2026-04','2026-04-05 10:00:00'),
(6,11,2,119990,'pagado','manual',NULL,'2026-05','2026-05-05 10:00:00'),
(7,11,2,119990,'pagado','mercado_pago',NULL,'2026-06','2026-06-05 10:00:00'),
(8,11,2,119990,'pagado','mercado_pago',NULL,'2026-07','2026-07-05 10:00:00'),
(9,11,2,119990,'pagado','mercado_pago',NULL,'2026-08','2026-08-05 10:00:00'),
(10,11,2,119990,'pagado','mercado_pago',NULL,'2026-09','2026-09-05 10:00:00'),
(11,11,2,119990,'pagado','mercado_pago',NULL,'2026-10','2026-10-05 10:00:00'),
(12,11,2,119990,'pagado','mercado_pago',NULL,'2026-11','2026-11-05 10:00:00'),
(13,12,1,24990,'pagado','manual',NULL,'2026-02','2026-02-05 10:00:00'),
(14,12,1,24990,'pagado','manual',NULL,'2026-03','2026-03-05 10:00:00'),
(15,12,1,24990,'pagado','manual',NULL,'2026-04','2026-04-05 10:00:00'),
(16,12,1,24990,'pagado','manual',NULL,'2026-05','2026-05-05 10:00:00'),
(17,12,1,24990,'pagado','mercado_pago',NULL,'2026-06','2026-06-05 10:00:00'),
(18,12,1,24990,'pagado','mercado_pago',NULL,'2026-07','2026-07-05 10:00:00'),
(19,12,1,24990,'pagado','mercado_pago',NULL,'2026-08','2026-08-05 10:00:00'),
(20,12,1,24990,'pagado','mercado_pago',NULL,'2026-09','2026-09-05 10:00:00'),
(21,12,1,24990,'pagado','mercado_pago',NULL,'2026-10','2026-10-05 10:00:00'),
(22,12,1,24990,'pagado','mercado_pago',NULL,'2026-11','2026-11-05 10:00:00'),
(23,13,2,119990,'pagado','manual',NULL,'2026-01','2026-01-05 10:00:00'),
(24,13,2,119990,'pagado','manual',NULL,'2026-02','2026-02-05 10:00:00'),
(25,13,2,119990,'pagado','manual',NULL,'2026-03','2026-03-05 10:00:00'),
(26,13,2,119990,'pagado','manual',NULL,'2026-04','2026-04-05 10:00:00'),
(27,13,2,119990,'pagado','manual',NULL,'2026-05','2026-05-05 10:00:00'),
(28,13,2,119990,'pagado','mercado_pago',NULL,'2026-06','2026-06-05 10:00:00'),
(29,13,2,119990,'pagado','mercado_pago',NULL,'2026-07','2026-07-05 10:00:00'),
(30,13,2,119990,'pagado','mercado_pago',NULL,'2026-08','2026-08-05 10:00:00'),
(31,13,2,119990,'pagado','mercado_pago',NULL,'2026-09','2026-09-05 10:00:00'),
(32,13,2,119990,'pagado','mercado_pago',NULL,'2026-10','2026-10-05 10:00:00'),
(33,13,2,119990,'pagado','mercado_pago',NULL,'2026-11','2026-11-05 10:00:00'),
(34,14,3,199990,'pagado','manual',NULL,'2025-12','2025-12-05 10:00:00'),
(35,14,3,199990,'pagado','manual',NULL,'2026-01','2026-01-05 10:00:00'),
(36,14,3,199990,'pagado','manual',NULL,'2026-02','2026-02-05 10:00:00'),
(37,14,3,199990,'pagado','manual',NULL,'2026-03','2026-03-05 10:00:00'),
(38,14,3,199990,'pagado','manual',NULL,'2026-04','2026-04-05 10:00:00'),
(39,14,3,199990,'pagado','manual',NULL,'2026-05','2026-05-05 10:00:00'),
(40,14,3,199990,'pagado','mercado_pago',NULL,'2026-06','2026-06-05 10:00:00'),
(41,14,3,199990,'pagado','mercado_pago',NULL,'2026-07','2026-07-05 10:00:00'),
(42,14,3,199990,'pagado','mercado_pago',NULL,'2026-08','2026-08-05 10:00:00'),
(43,14,3,199990,'pagado','mercado_pago',NULL,'2026-09','2026-09-05 10:00:00'),
(44,14,3,199990,'pagado','mercado_pago',NULL,'2026-10','2026-10-05 10:00:00'),
(45,14,3,199990,'pagado','mercado_pago',NULL,'2026-11','2026-11-05 10:00:00'),
(46,1,3,199990,'pagado','manual',NULL,'2025-12','2025-12-05 10:00:00'),
(47,1,3,199990,'pagado','manual',NULL,'2026-01','2026-01-05 10:00:00'),
(48,1,3,199990,'pagado','manual',NULL,'2026-02','2026-02-05 10:00:00'),
(49,1,3,199990,'pagado','manual',NULL,'2026-03','2026-03-05 10:00:00'),
(50,1,3,199990,'pagado','manual',NULL,'2026-04','2026-04-05 10:00:00'),
(51,1,3,199990,'pagado','manual',NULL,'2026-05','2026-05-05 10:00:00'),
(52,1,3,199990,'pagado','mercado_pago',NULL,'2026-06','2026-06-05 10:00:00'),
(53,1,3,199990,'pagado','mercado_pago',NULL,'2026-07','2026-07-05 10:00:00'),
(54,1,3,199990,'pagado','mercado_pago',NULL,'2026-08','2026-08-05 10:00:00'),
(55,1,3,199990,'pagado','mercado_pago',NULL,'2026-09','2026-09-05 10:00:00'),
(56,1,3,199990,'pagado','mercado_pago',NULL,'2026-10','2026-10-05 10:00:00'),
(57,1,3,199990,'pagado','mercado_pago',NULL,'2026-11','2026-11-05 10:00:00'),
(59,1,1,24990,'anulado','mercado_pago','MP-436793F829','2026-12','2026-12-18 14:07:11'),
(60,1,2,119990,'anulado','mercado_pago','MP-778A036423','2026-12','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `venta_plan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `viajero`
--

DROP TABLE IF EXISTS `viajero`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `viajero` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned NOT NULL,
  `documento` varchar(20) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `pais` varchar(60) NOT NULL DEFAULT 'Chile',
  `ciudad` varchar(80) DEFAULT NULL,
  `intereses` varchar(255) DEFAULT NULL,
  `avatar_ruta` varchar(255) DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  `recibir_novedades` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `viajero_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `viajero`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `viajero` WRITE;
/*!40000 ALTER TABLE `viajero` DISABLE KEYS */;
INSERT INTO `viajero` VALUES
(1,3,NULL,NULL,'Chile','Santa Bárbara','rio-y-lagos,aventura,relax','img/avatares/5d929cdc07fbb09d.png','2026-11-17 20:40:59',0),
(3,2,NULL,NULL,'Chile',NULL,NULL,NULL,'2026-11-17 20:41:55',0),
(4,6,NULL,'2004-09-21','Chile','Huepil','alojamientos,aventura,familia','https://lh3.googleusercontent.com/a/ACg8ocKOCkjx8v2X5CLvmIxT3xqA8BwWnU6K5gOlQ_Ibu186Aoa_r6Q=s96-c','2026-11-17 20:44:09',0),
(5,7,NULL,NULL,'Chile',NULL,NULL,'https://platform-lookaside.fbsbx.com/platform/profilepic/?asid=1109879562088058&height=200&width=200&ext=1798436132&hash=AfsVkQKkT02XLaMbhEkmnAqF','2026-11-28 05:35:31',0),
(6,8,NULL,NULL,'Chile',NULL,NULL,'https://lh3.googleusercontent.com/a/ACg8ocJKI46_jx4pPg-jYovLHD1AendFMADaL5gaay-YfO8dXTkpyYrN=s96-c','2026-12-04 18:05:09',0),
(7,21,NULL,NULL,'Chile',NULL,NULL,'https://lh3.googleusercontent.com/a/ACg8ocLoXH2QKAmC25_KJMbLWx8e7uTNq360huRwfAcdy0bJpothNLk=s96-c','2026-12-06 05:26:45',0);
/*!40000 ALTER TABLE `viajero` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed
