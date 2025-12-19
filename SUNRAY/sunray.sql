-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sunray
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
-- Table structure for table `all_lineups`
--

DROP TABLE IF EXISTS `all_lineups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `all_lineups` (
  `idall_lineups` int(11) NOT NULL AUTO_INCREMENT,
  `player_1` int(11) DEFAULT NULL,
  `player_2` int(11) DEFAULT NULL,
  `player_3` int(11) DEFAULT NULL,
  `sport` int(11) DEFAULT NULL,
  PRIMARY KEY (`idall_lineups`),
  UNIQUE KEY `idall_lineups_UNIQUE` (`idall_lineups`),
  KEY `player1_idx` (`player_1`),
  KEY `player2_idx` (`player_2`),
  KEY `player3_idx` (`player_3`),
  KEY `sport_idx_idx` (`sport`),
  CONSTRAINT `player1` FOREIGN KEY (`player_1`) REFERENCES `players` (`idplayers`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `player2` FOREIGN KEY (`player_2`) REFERENCES `players` (`idplayers`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `player3` FOREIGN KEY (`player_3`) REFERENCES `players` (`idplayers`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `sport_idx` FOREIGN KEY (`sport`) REFERENCES `sport` (`idsport`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `all_lineups`
--

LOCK TABLES `all_lineups` WRITE;
/*!40000 ALTER TABLE `all_lineups` DISABLE KEYS */;
INSERT INTO `all_lineups` VALUES (1,1,3,4,1),(3,1,3,4,1),(8,3,1,4,1),(14,10,12,13,1),(15,7,8,4,2),(16,9,1,4,5);
/*!40000 ALTER TABLE `all_lineups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `players`
--

DROP TABLE IF EXISTS `players`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `players` (
  `idplayers` int(11) NOT NULL AUTO_INCREMENT,
  `firstName` varchar(45) DEFAULT NULL,
  `lastName` varchar(45) DEFAULT NULL,
  `sport` int(11) DEFAULT NULL,
  `timesSelected` int(11) DEFAULT NULL,
  PRIMARY KEY (`idplayers`),
  UNIQUE KEY `idplayers_UNIQUE` (`idplayers`),
  KEY `sport_key_idx` (`sport`),
  CONSTRAINT `sport_key` FOREIGN KEY (`sport`) REFERENCES `sport` (`idsport`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `players`
--

LOCK TABLES `players` WRITE;
/*!40000 ALTER TABLE `players` DISABLE KEYS */;
INSERT INTO `players` VALUES (1,'Emir','Bekrija',1,3),(3,'Rijad','Ismailovic',1,2),(4,'Dino','Muslic',1,5),(6,'Emir','Bekri',NULL,0),(7,'Berin','Krso',NULL,0),(8,'Berin','Krsolinax',NULL,0),(9,'Hanan','Alic',NULL,0),(10,'AMil','gorancic',NULL,0),(12,'Adi','Sokolovic',NULL,0),(13,'Smail','jjj',NULL,0);
/*!40000 ALTER TABLE `players` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sport`
--

DROP TABLE IF EXISTS `sport`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sport` (
  `idsport` int(11) NOT NULL AUTO_INCREMENT,
  `sport` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idsport`),
  UNIQUE KEY `idsport_UNIQUE` (`idsport`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sport`
--

LOCK TABLES `sport` WRITE;
/*!40000 ALTER TABLE `sport` DISABLE KEYS */;
INSERT INTO `sport` VALUES (1,'Football'),(2,'Basketball'),(3,'Baseball'),(4,'Rugby'),(5,'Volleyball'),(6,'PingPong');
/*!40000 ALTER TABLE `sport` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-19 16:36:18
