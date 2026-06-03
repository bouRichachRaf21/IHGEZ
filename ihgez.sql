-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2024 at 05:43 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ihgez`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Identifiant` int(11) NOT NULL,
  `NomPrenom` varchar(50) NOT NULL,
  `Password` varchar(200) NOT NULL,
  `Email` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Identifiant`, `NomPrenom`, `Password`, `Email`) VALUES
(1, 'Admin', '893e4213f07e0b1baf7a8c8a10baac25', 'admin@ihgez.com');

-- --------------------------------------------------------

--
-- Table structure for table `chambre`
--

CREATE TABLE `chambre` (
  `idChambre` int(11) NOT NULL,
  `typeChambre` varchar(50) NOT NULL,
  `prixChambre` int(11) NOT NULL,
  `idHotel` int(11) DEFAULT NULL,
  `imageChambre` varchar(255) NOT NULL,
  `Espace` int(11) NOT NULL,
  `Television` int(11) NOT NULL,
  `Terrasse` int(11) NOT NULL,
  `Lit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chambre`
--

INSERT INTO `chambre` (`idChambre`, `typeChambre`, `prixChambre`, `idHotel`, `imageChambre`, `Espace`, `Television`, `Terrasse`, `Lit`) VALUES
(3, '3', 720, 1, '62bcf905cb18d.jpg', 40, 1, 2, 5),
(5, '2', 450, 2, '62bcf95651893.jpg', 30, 1, 2, 1),
(7, '2', 720, 3, '62bcfa2d728d4.jpg', 30, 1, 1, 1),
(9, '2', 500, 4, '62bcfaf2081f4.jpg', 25, 1, 1, 1),
(11, '2', 550, 5, '62bcfb889b3a5.jpg', 30, 1, 1, 4),
(12, '1', 370, 6, '62bcfbdc6c907.jpg', 25, 1, 1, 1),
(44, '4', 0, 88, '62bd846fbc2ca.jpeg', 25, 1, 2, 2),
(77, '3', 1000, 177, '6658ac55e6dc7.jpg', 700, 1, 1, 4),
(102, '2', 515, 7, '62bcfc2b5644b.jpeg', 30, 1, 1, 1),
(103, '1', 465, 8, '62bcfc5d80d9d.jpg', 25, 1, 2, 1),
(104, '2', 874, 9, '62bcfc7ea7c76.jpg', 40, 1, 1, 1),
(105, '2', 390, 10, '62bcfca624a5b.jpg', 30, 1, 1, 4),
(106, '2', 560, 11, '62bcfcea28a62.jpg', 40, 1, 1, 1),
(107, '2', 800, 12, '62bcfd5dc1d98.jpeg', 40, 1, 1, 1),
(108, '1', 720, 13, '62bcfde606def.jpg', 25, 1, 1, 1),
(109, '2', 620, 14, '62bcfe5eaa7d6.jpg', 40, 1, 2, 1),
(110, '1', 650, 15, '62bcfebe791ca.jpg', 30, 1, 1, 1),
(111, '1', 950, 16, '62bcfef05b535.jpg', 40, 1, 2, 1),
(112, '2', 1020, 17, '62bcff14b5c69.jpg', 40, 1, 1, 4),
(113, '3', 1060, 18, '62bcff667781c.jpg', 40, 1, 1, 5),
(114, '2', 1100, 19, '62bcffb78df92.jpg', 30, 1, 1, 1),
(115, '2', 1000, 20, '62bcffdaaf76f.jpg', 25, 1, 2, 4),
(116, '1', 1120, 21, '62bd00dc73232.jpg', 30, 1, 2, 1),
(117, '2', 960, 22, '62bd0106cefc7.jpg', 30, 1, 1, 1),
(118, '3', 900, 23, '62bd015c07034.jpg', 40, 1, 2, 5),
(119, '2', 950, 24, '62bd0179b56a0.jpg', 30, 1, 1, 4),
(120, '2', 1260, 25, '62bd025e8f994.jpg', 30, 1, 1, 1),
(121, '2', 1312, 26, '62bd04803d89b.jpg', 30, 1, 1, 1),
(122, '2', 1420, 27, '62bd04e936267.jpg', 30, 1, 1, 1),
(123, '2', 1399, 28, '62bd05122b366.jpg', 30, 1, 2, 4),
(124, '2', 1280, 29, '62bd059a8aaf1.jpg', 25, 1, 1, 1),
(125, '1', 1260, 30, '62bd05d8829ea.jpg', 30, 1, 1, 1),
(126, '2', 1520, 31, '62bd06454fa6a.jpg', 30, 1, 1, 4),
(127, '2', 1420, 32, '62bd067eee01d.jpg', 40, 1, 2, 1),
(128, '1', 1569, 33, '62bd06bbd3114.jpg', 25, 1, 1, 1),
(129, '3', 1350, 34, '62bd06f9650d4.jpg', 40, 1, 1, 5),
(130, '2', 1465, 35, '62bd073f81780.jpg', 30, 1, 1, 1),
(131, '2', 1450, 36, '62bd07c3b370f.jpg', 30, 1, 1, 4),
(132, '1', 1759, 37, '62bd0822edb63.jpg', 30, 1, 1, 1),
(133, '2', 1789, 38, '62bd0869a8329.jpg', 40, 1, 1, 1),
(134, '1', 1820, 39, '62bd08856c061.jpg', 30, 1, 1, 1),
(135, '3', 1922, 40, '62bd09021d1ca.jpg', 60, 1, 1, 5),
(136, '2', 1999, 41, '62bd092285580.jpg', 45, 1, 2, 1),
(137, '2', 2001, 42, '62bd093f38f6e.jpg', 40, 1, 1, 1),
(200, '1', 200, 400, '6612c4a9702f5.png', 200, 1, 1, 1),
(201, '2', 200, 400, '6612c50db4a63.png', 150, 2, 2, 4);

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `idCl` int(11) NOT NULL,
  `cinCl` char(10) NOT NULL,
  `NomPrenom` varchar(150) NOT NULL,
  `dateNais` date NOT NULL,
  `adresseCl` varchar(250) NOT NULL,
  `villeCl` varchar(60) NOT NULL,
  `Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`idCl`, `cinCl`, `NomPrenom`, `dateNais`, `adresseCl`, `villeCl`, `Email`) VALUES
(5, 'DA102974', 'Achraf Bourich', '2003-11-24', 'Zaitoun', 'Meknes', 'bourich2121@gmail.com'),
(6, '', 'oussama el hajjami', '0000-00-00', '', '', 'bourich2020@gmail.com'),
(7, '', 'oussama el hajjami', '0000-00-00', '', '', 'oussama2024@gmail.com'),
(8, '', 'oussama el hajjami', '0000-00-00', '', '', 'elhajjami123@gamil.com'),
(9, '', 'hatim bourich', '0000-00-00', '', '', 'hatim321@gmail.com'),
(10, '', 'hidaya bourich', '0000-00-00', '', '', 'hidaya@gmail.com'),
(11, '', 'Zryah walid', '0000-00-00', '', '', 'walid@gmail.com'),
(12, '', 'hafida bourhim', '0000-00-00', '', '', 'hafida@gmail.com'),
(13, '', 'oussama el hajjami', '0000-00-00', '', '', 'oussamaelhajjami@gmail.com'),
(14, '', 'khaled Atmani', '0000-00-00', '', '', 'khaled@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `NomPrenom` varchar(50) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Phone` int(11) NOT NULL,
  `Message` varchar(300) NOT NULL,
  `idContact` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`NomPrenom`, `Email`, `Phone`, `Message`, `idContact`) VALUES
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'jfjgfhjfh', 6),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'fsdfsdf', 7),
('oussama el hajjami', 'oussamaelhajjami@gmail.com', 630871552, 'merci', 8),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'qqqqqqqqqq', 11),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'l3ez', 12),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'bbbbbbbbb', 13),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'ppppppppppppppppp', 14),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'ppppppppppppppppp', 15),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'ppppppppppppppppp', 16),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 's', 17),
('oussama el hajjami', 'achrafbourich1182@gmail.com', 773151132, 'wwwwwww', 18),
('oussama el hajjami', 'achrafbourich1182@gmail.com', 773151132, 'wwwwwww', 19),
('oussama el hajjami', 'achrafbourich1182@gmail.com', 773151132, 'wwwwwww', 20),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'qqqqqqqqqq', 21),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'qqqqqqqqqq', 22),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'ppppppppp', 23),
('hidaya bourich', 'hidaya@gmail.com', 111, '11111', 24),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, '1111111', 25),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, '1231234', 26),
('jawad hachlaf', 'jawad@gmail.com', 643694461, 'merci', 27),
('assia el fedaoui', 'assia@gmail.com', 643694461, 'merci', 28),
('jaouad hachlaf', 'jaouadhachlaf@gmail.com', 643694461, 'merci', 29),
('Achraf Bourich', 'achrafbourich1182@gmail.com', 643694461, 'merci', 30);

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `idHotel` int(11) NOT NULL,
  `NomHotel` varchar(75) DEFAULT NULL,
  `NbrEtoile` int(11) DEFAULT NULL,
  `VilleHotel` varchar(50) DEFAULT NULL,
  `PaysHotel` varchar(50) DEFAULT NULL,
  `ImageHotel` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`idHotel`, `NomHotel`, `NbrEtoile`, `VilleHotel`, `PaysHotel`, `ImageHotel`) VALUES
(1, 'Beach club', 4, 'Agadir', 'Maroc', '275874.jpg'),
(2, 'ARGANA', 5, 'Agadir', 'Maroc', '21864.png'),
(3, 'Hamilton', 3, 'Agadir', 'Maroc', '719700.jpg'),
(4, 'Dakhla camp', 5, 'Dakhla', 'Maroc', '81549.jpg'),
(5, 'Mansour Hotel', 4, 'Dakhla', 'Maroc', '378305.jpg'),
(6, 'Wow', 4, 'Dakhla', 'Maroc', '960409.jpg'),
(7, 'Blue Sea Le Printemps', 5, 'marrakech', 'Maroc', '193117.jpg'),
(8, 'Racine Hotel', 4, 'marrakech', 'Maroc', '768106.jpg'),
(9, 'Wazo', 5, 'marrakech', 'Maroc', '101559.jpg'),
(10, 'Hotel Malta', 4, 'Meknes', 'Maroc', '323082.jpg'),
(11, 'Tafilalet', 5, 'Meknes', 'Maroc', '137248.jpg'),
(12, 'Hotel Zaki', 5, 'Meknes', 'Maroc', '670012.jpg'),
(13, 'Ibis', 5, 'Tanger', 'Maroc', '696654.jpg'),
(14, 'kenzi solazur', 5, 'Tanger', 'Maroc', '614387.jpg'),
(15, 'Marina bay', 5, 'Tanger', 'Maroc', '576039.jpg'),
(16, 'Grand Mercure', 5, 'Ankara', 'Turquie', '229845.jpg'),
(17, 'New Park', 5, 'Ankara', 'Turquie', '910616.jpg'),
(18, 'Sinai Hotel', 3, 'Ankara', 'Turquie', '381145.jpg'),
(19, 'CVK Park Bosphorus', 5, 'Istanbul', 'Turquie', '126887.jpg'),
(20, 'LElysium Taksim', 5, 'Istanbul', 'Turquie', '644720.jpg'),
(21, 'Radisson Blu', 5, 'Istanbul', 'Turquie', '881051.jpg'),
(22, 'Park Dedeman', 5, 'Trabzon', 'Turquie', '353421.jpg'),
(23, 'TS Gold', 5, 'Trabzon', 'Turquie', '878117.jpg'),
(24, 'TS park', 5, 'Trabzon', 'Turquie', '725523.jpg'),
(25, 'hotel DA Vinci', 5, 'Milan', 'Italie', '375171.jpeg'),
(26, 'Dei Cavalieri', 4, 'Milan', 'Italie', '173109.jpeg'),
(27, 'La Ruche', 4, 'rome', 'Italia', '690929.jpeg'),
(28, 'Holiday inn Rome', 5, 'rome', 'Italia', '376625.jpeg'),
(29, 'Carlton sur le grand canal', 4, 'Venice', 'Italie', '958245.jpeg'),
(30, 'Hilton Molino Stoke venice', 5, 'Venice', 'Italie', '191511.jpeg'),
(31, 'Shinagawa Prince', 5, 'Tokyo', 'Japan', '834896.jpeg'),
(32, 'Sunroute Plaza Shinjuku', 4, 'Tokyo', 'Japan', '281739.jpeg'),
(33, 'Solaria Nishitetsu Hotel Kyoto Premier', 4, 'Kyoto', 'Japan', '29411.jpeg'),
(34, 'IL Verde Kyoto', 3, 'Kyoto', 'Japan', '185026.jpeg'),
(35, 'Grand Prince Hotel Hiroshima', 4, 'Hiroshima', 'Japan', '63288.jpeg'),
(36, 'CHISUN HOTEL HIROSHIMA', 3, 'Hiroshima', 'Japan', '11338.jpeg'),
(37, 'Nash Suites Hotel', 4, 'Geneve', 'Suisse', '499373.jpeg'),
(38, 'NH Geneva Airport', 4, 'Geneva', 'Suisse', '611897.jpeg'),
(39, 'H+ Hotel', 4, 'Zurich', 'Suisse', '418529.jpeg'),
(40, 'Sheraton Zurich Hotel', 4, 'Zurich', 'Suisse', '48130.jpeg'),
(41, 'schweizerhof', 5, 'Lucerne', 'Suisse', '18019.jpeg'),
(42, 'Holiday Inn Express-Luzern', 3, 'Lucerne', 'Suisse', '507332.jpeg'),
(67, 'TIZIMI', 5, 'MEknes', 'MAroc', '6666bd2f73102.jpg'),
(88, 'hotel test', 3, 'venice', 'Italia', '62bd842bc85b2.jpeg'),
(177, 'Hachlaf', 5, 'paris', 'Frace', '6658ac1492014.jpg'),
(1000, 'Ashraf', 5, 'Ifran', 'Maroc', '66576ce3002e3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `idReservation` int(11) NOT NULL,
  `dateDepart` date NOT NULL,
  `datefin` date NOT NULL,
  `idChambre` int(11) DEFAULT NULL,
  `Email` varchar(255) NOT NULL,
  `NomPrenom` varchar(200) NOT NULL,
  `CIN` varchar(10) NOT NULL,
  `Phone` int(11) NOT NULL,
  `Pays` varchar(200) NOT NULL,
  `Ville` varchar(200) NOT NULL,
  `Payer` varchar(50) NOT NULL,
  `Statut` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`idReservation`, `dateDepart`, `datefin`, `idChambre`, `Email`, `NomPrenom`, `CIN`, `Phone`, `Pays`, `Ville`, `Payer`, `Statut`) VALUES
(79, '2024-05-31', '2024-06-07', 109, 'jaouadhachlaf@gmail.com', 'jaouad hachlaf', 'DA1234432', 643694461, 'maroc', 'Meknes', 'Place', '1'),
(80, '2024-05-31', '2024-06-02', 77, 'jaouadhachlaf@gmail.com', 'jaouad hachlaf', 'DA102947', 643694461, 'maroc', 'Meknes', 'Place', '1'),
(81, '2024-06-01', '2024-06-07', 133, 'achrafbourich1182@gmail.com', 'Achraf Bourich', 'DA102947', 643694461, 'maroc', 'Meknes', 'Place', '0'),
(82, '2024-06-13', '2024-06-19', 122, 'achrafbourich1182@gmail.com', 'Achraf Bourich', 'DA1234432', 643694461, 'Maroc', 'Meknes', 'Place', NULL),
(83, '2024-06-12', '2024-06-18', 105, 'jaouadhachlaf@gmail.com', 'jawad hachlaf', 'DA1234432', 773151132, 'maroc', 'meknes', 'Place', NULL),
(84, '2024-06-19', '2024-06-27', 123, 'jawad@gmail.com', 'jawad hachlaf', 'DA213437', 773151132, 'Maroc', 'meknes', 'Place', NULL),
(85, '2024-06-11', '2024-06-19', 124, 'hachlaf@gmail.com', 'jawad hachlaf', 'DA213437', 773151132, 'maroc', 'meknes', 'Place', '0');

-- --------------------------------------------------------

--
-- Table structure for table `reset`
--

CREATE TABLE `reset` (
  `idreset` int(11) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Code` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reset`
--

INSERT INTO `reset` (`idreset`, `Email`, `Code`) VALUES
(1, 'iecxnre@gmail.com', 'CODE00'),
(2, 'admin@ihgez.com', 'CODE00'),
(3, 'zyad@gmail.com', 'p8VGKp'),
(4, 'hamza@gmail.com', 'CODE00'),
(5, 'bourich2121@gmail.com', 'CODE00'),
(6, 'bourich2020@gmail.com', 'CODE00'),
(7, 'oussama2024@gmail.com', 'CODE00'),
(8, 'elhajjami123@gamil.com', 'CODE00'),
(9, 'hatim321@gmail.com', 'CODE00'),
(10, 'hidaya@gmail.com', 'CODE00'),
(11, 'walid@gmail.com', 'CODE00'),
(12, 'hafida@gmail.com', 'CODE00'),
(13, 'oussamaelhajjami@gmail.com', 'CODE00'),
(14, 'khaled@gmail.com', 'CODE00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `iduser` int(11) NOT NULL,
  `NomPrenom` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `MDPuser` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`iduser`, `NomPrenom`, `Email`, `MDPuser`) VALUES
(5, 'Achraf Bourich', 'bourich2121@gmail.com', 'd9eff2de5a0e0e46efad7ba4ef2e8706'),
(6, 'oussama el hajjami', 'bourich2020@gmail.com', '8e34cd6bedab9f18eb47b6772d16dc95'),
(7, 'oussama el hajjami', 'oussama2024@gmail.com', '7d387f7e8ef7e46619aeea2146110967'),
(8, 'oussama el hajjami', 'elhajjami123@gamil.com', '25f9e794323b453885f5181f1b624d0b'),
(9, 'hatim bourich', 'hatim321@gmail.com', 'bb2d91d0fbbebe8719509ed0f865c63f'),
(10, 'hidaya bourich', 'hidaya@gmail.com', 'ef775988943825d2871e1cfa75473ec0'),
(11, 'Zryah walid', 'walid@gmail.com', '60de657654d7554cd65c02a1c3e869c0'),
(12, 'hafida bourhim', 'hafida@gmail.com', '552716452d9413ae42aa3e8b498c6655'),
(13, 'oussama el hajjami', 'oussamaelhajjami@gmail.com', '25f9e794323b453885f5181f1b624d0b'),
(14, 'khaled Atmani', 'khaled@gmail.com', 'ed2b1f468c5f915f3f1cf75d7068baae'),
(15, 'Achraf Bourich', 'khaled100@gmail.com', '$2y$12$IIT/LAboHTV7QKjAvOAPu.shPH1fYgvMcaiKVfOQ8uUgIRIkjnWX2'),
(16, 'hamza police', 'police@gmail.com', '$2y$12$AjAl4WW9SxpTzvU5VWnpReXmOtvOEnKOsK4xgg2LSVbbKIqMCWb0.'),
(17, 'hamza kebir', 'achrafbourich1182@gmail.com', '$2y$12$stt1GVVFPqZflaPL5d8dourQKOv2Ej0bYP/jqCP3nTwAZJlU4cSRy'),
(18, 'hatim bourich', 'ziyad@gmail.com', '$2y$12$jjYuA/srEarT0JWAgX2Jee.tV1dfzKoOBp1zYqFP.mJKtUZK4vjhi'),
(19, 'oussama el hajjami', 'elhajjami12@gmail.com', '$2y$12$H7M7VTsnBObG3grRqdcQVOwGX8koY1ehT96ekFghzOFwtQbZI1Y/.'),
(20, NULL, NULL, NULL),
(21, 'Achraf Bourich', 'pnl@gmail.com', '00000000'),
(22, 'Achraf Bourich', 'pll@gmail.com', '$2y$12$Mz3Qk/jRdOpCUACDz/FbvuCEWAYvdnulHqM1k2ig/0EqbUr77YRxq'),
(23, 'safae Bourich', 'safae@gmail.com', '$2y$12$uVa/LEDO9XoQtC6/k1GhZeA1NIha0xYYjpydVfdro34WElgL7kP3G'),
(24, 'khadija lklklk', 'khadija@gmail.com', '$2y$12$t20I5RdLjMFwZSOxWqC9i.VU.WEnMrlOonPOy2YmoI9/4/RKSh5ei'),
(25, 'Achraf Bourich', 'ztek123@gmail.com', '$2y$12$EDywhSKbkwDUv6MSKz/37upPfmuUkmi/OwXM4ae.OpON2KsBTYXJ2'),
(26, 'bourich Achraf', 'ewa@gmail.com', '$2y$12$eduptLHza0T1sOT6Zd5rXO.F3hcXsZpVRXB2ySKqn6kvgKDo/hE4C'),
(27, 'Nour el houda', 'nour@gmail.com', '$2y$12$dR9I3Glt4/Lt2ahVNF/wmOYeOWOG4ql4vs2VMpT7au7nm3FHFhmU2'),
(28, 'khlil ahouri', 'khalil@gmail.com', '$2y$12$3BG/hCaQ8vNjXDRvzcJ7pe3hMtblPvENNHLyFnEwPtkRdgpfxbyjG'),
(29, 'jawad hachlaf', 'jawad@gmail.com', '$2y$12$kgpWskFQ63XgUmjIY9zypuUzBPxk2snFUlKIvrbVKTSGWQk1.xZOu'),
(31, 'jaouad hachlaf', 'jaouadhachlaf@gmail.com', '$2y$12$/b38.Mdv8j1sWeg2cvoaS.3XKHbE3XV/oKSJRusmUZE07g8n.tF4u'),
(32, 'Nada EL jerari', 'nada12@gmail.com', '$2y$12$21Fmpk6APE7c8ZslR7S9QuIgzkg7IHmUFvKgRkyoFbImO/rGz84.W'),
(33, 'Jawad Hachlaf', 'hachlaf@gmail.com', '$2y$12$8vwo7cdkHJUN9lRwTLDzBe/Q7egit5OmCgiiUJ.sP5X0b4WbiXs8a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Identifiant`);

--
-- Indexes for table `chambre`
--
ALTER TABLE `chambre`
  ADD PRIMARY KEY (`idChambre`),
  ADD KEY `fk1` (`idHotel`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`idCl`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`idContact`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`idHotel`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`idReservation`),
  ADD KEY `fk3` (`idChambre`);

--
-- Indexes for table `reset`
--
ALTER TABLE `reset`
  ADD PRIMARY KEY (`idreset`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chambre`
--
ALTER TABLE `chambre`
  MODIFY `idChambre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2001;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `idCl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `idContact` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `idReservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `reset`
--
ALTER TABLE `reset`
  MODIFY `idreset` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
