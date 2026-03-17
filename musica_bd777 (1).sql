-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3308
-- Tiempo de generación: 17-03-2026 a las 16:38:33
-- Versión del servidor: 8.4.7
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `musica_bd777`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `albumes`
--

DROP TABLE IF EXISTS `albumes`;
CREATE TABLE IF NOT EXISTS `albumes` (
  `idAlbum` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `selloDiscografico` varchar(150) DEFAULT NULL,
  `portada` varchar(255) DEFAULT NULL COMMENT 'Nombre del archivo de imagen de la portada del álbum',
  `descripcion` text,
  `fechaLanzamiento` date DEFAULT NULL,
  `idGeneroPrincipal` int DEFAULT NULL,
  `idUsuario` int NOT NULL COMMENT 'Usuario propietario del álbum',
  `idInterprete` int DEFAULT NULL,
  PRIMARY KEY (`idAlbum`),
  KEY `idGeneroPrincipal` (`idGeneroPrincipal`),
  KEY `fk_albumes_usuario` (`idUsuario`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `albumes`
--

INSERT INTO `albumes` (`idAlbum`, `titulo`, `selloDiscografico`, `portada`, `descripcion`, `fechaLanzamiento`, `idGeneroPrincipal`, `idUsuario`, `idInterprete`) VALUES
(1, 'Los Diablitos del Vallenato', 'ADM', '1763437340_BINOMIO.webp', 'XCCC', '1994-01-01', 1, 1, 1),
(5, 'Un Verano Sin Ti', 'Rimas Entertainment', '1763702630_Bad-Bunny.webp', 'Carta de amor al verano caribeño.', '2022-01-01', 3, 0, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

DROP TABLE IF EXISTS `calificaciones`;
CREATE TABLE IF NOT EXISTS `calificaciones` (
  `idCalificacion` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int DEFAULT NULL,
  `idCancion` int DEFAULT NULL,
  `calificacion` decimal(2,1) DEFAULT NULL,
  `comentario` text,
  `fechaCalificacion` date DEFAULT NULL,
  `horaCalificacion` time DEFAULT NULL,
  PRIMARY KEY (`idCalificacion`),
  KEY `idUsuario` (`idUsuario`),
  KEY `idCancion` (`idCancion`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`idCalificacion`, `idUsuario`, `idCancion`, `calificacion`, `comentario`, `fechaCalificacion`, `horaCalificacion`) VALUES
(1, 1, 1, 4.0, 'Es muy buena canción', '2025-11-11', '01:20:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `canciones`
--

DROP TABLE IF EXISTS `canciones`;
CREATE TABLE IF NOT EXISTS `canciones` (
  `idCancion` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `duracion` time DEFAULT NULL,
  `tempoBPM` int DEFAULT NULL,
  `idioma` varchar(50) DEFAULT NULL,
  `esInstrumental` tinyint(1) DEFAULT '0',
  `fechaLanzamiento` date DEFAULT NULL,
  `idAlbumOriginal` int DEFAULT NULL,
  `idGenero` int DEFAULT NULL,
  `idInterpretePrincipal` int DEFAULT NULL,
  `idUsuario` int NOT NULL COMMENT 'Usuario propietario de la canción',
  `numeroPista` int DEFAULT NULL COMMENT 'Número de pista en el álbum.',
  `idreproducciones` int NOT NULL DEFAULT '0' COMMENT 'Contador total de reproducciones',
  `archivo_audio` varchar(255) DEFAULT NULL COMMENT 'Ruta del archivo de audio',
  PRIMARY KEY (`idCancion`),
  KEY `idAlbumOriginal` (`idAlbumOriginal`),
  KEY `idGenero` (`idGenero`),
  KEY `idInterpretePrincipal` (`idInterpretePrincipal`),
  KEY `idreproducciones` (`idreproducciones`),
  KEY `fk_canciones_usuario` (`idUsuario`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `canciones`
--

INSERT INTO `canciones` (`idCancion`, `titulo`, `duracion`, `tempoBPM`, `idioma`, `esInstrumental`, `fechaLanzamiento`, `idAlbumOriginal`, `idGenero`, `idInterpretePrincipal`, `idUsuario`, `numeroPista`, `idreproducciones`, `archivo_audio`) VALUES
(1, 'Test Song Updated', '00:03:45', 120, 'Español', 1, '2023-01-01', 1, 1, 1, 1, 1, 10, ''),
(4, 'Un Verano Sin Ti', '00:02:28', 188, 'Español', 0, '2022-04-06', 5, 3, 4, 0, 21, 0, NULL),
(8, 'Efecto', '00:03:33', 149, 'Español', 0, '2022-04-06', 5, 3, 4, 0, 11, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generos`
--

DROP TABLE IF EXISTS `generos`;
CREATE TABLE IF NOT EXISTS `generos` (
  `idGenero` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `idUsuario` int NOT NULL COMMENT 'Usuario propietario del género',
  PRIMARY KEY (`idGenero`),
  KEY `fk_generos_usuario` (`idUsuario`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `generos`
--

INSERT INTO `generos` (`idGenero`, `nombre`, `descripcion`, `idUsuario`) VALUES
(1, 'Vallenato', 'Género tradicional de la costa Caribe colombiana.', 1),
(2, 'Bachata', 'Género musical bailable de República Dominicana.', 1),
(3, 'Reggaeton', 'Música de origen caribeño con ritmo sincopado.', 1),
(4, 'Música Clásica', 'Corriente musical basada en tradiciones europeas.', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `interpretes`
--

DROP TABLE IF EXISTS `interpretes`;
CREATE TABLE IF NOT EXISTS `interpretes` (
  `idInterprete` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `añoLanzamiento` year DEFAULT NULL,
  `añoRetiro` year DEFAULT NULL,
  `tipoInterprete` enum('Solista','Banda','Dúo','Otro') DEFAULT 'Otro',
  `idGeneroPrincipal` int DEFAULT NULL,
  `idUsuario` int NOT NULL COMMENT 'Usuario propietario del intérprete',
  `nombreArtistico` varchar(255) NOT NULL DEFAULT '',
  `nombreReal` varchar(255) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `biografia` text,
  `foto` varchar(255) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fechaActualizacion` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idInterprete`),
  KEY `idGeneroPrincipal` (`idGeneroPrincipal`),
  KEY `fk_interpretes_usuario` (`idUsuario`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `interpretes`
--

INSERT INTO `interpretes` (`idInterprete`, `nombre`, `añoLanzamiento`, `añoRetiro`, `tipoInterprete`, `idGeneroPrincipal`, `idUsuario`, `nombreArtistico`, `nombreReal`, `pais`, `biografia`, `foto`, `fechaCreacion`, `fechaActualizacion`) VALUES
(1, 'Luar la L', NULL, NULL, 'Otro', 3, 1, 'Luar la L', 'Luis l', 'Cuba', 'Apasionado por la música.', '', '2026-01-10 15:20:09', '2026-01-10 15:20:09'),
(3, 'Miguel Duran Jr', NULL, NULL, 'Otro', 1, 1, 'Miguel Duran Jr', 'Miguel Duran Junior', 'Colombia', 'Apasionado con la música del pueblo.', 'interprete_691f389d3d45a.jpeg', '2026-01-10 15:20:09', '2026-01-10 15:20:09'),
(4, 'Bad Bunny', NULL, NULL, 'Otro', 3, 1, 'Bad Bunny', 'Benito Antonio Martínez Ocasio', 'Puerto Rico', 'Cantante y productor puertorriqueño.', 'interprete_691ff0c175d3a.jpeg', '2026-01-10 15:20:09', '2026-01-10 15:20:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reproducciones`
--

DROP TABLE IF EXISTS `reproducciones`;
CREATE TABLE IF NOT EXISTS `reproducciones` (
  `idReproduccion` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int DEFAULT NULL,
  `idCancion` int DEFAULT NULL,
  `fechaReproduccion` date DEFAULT NULL,
  `horaReproduccion` time DEFAULT NULL,
  `segundosReproducidos` int DEFAULT NULL,
  PRIMARY KEY (`idReproduccion`),
  KEY `idUsuario` (`idUsuario`),
  KEY `idCancion` (`idCancion`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `reproducciones`
--

INSERT INTO `reproducciones` (`idReproduccion`, `idUsuario`, `idCancion`, `fechaReproduccion`, `horaReproduccion`, `segundosReproducidos`) VALUES
(1, 1, 1, '2025-11-11', '01:21:00', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `nombres` varchar(100) DEFAULT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `sexo` enum('Masculino','Femenino','Otro') DEFAULT 'Otro',
  `fechaNacimiento` date DEFAULT NULL,
  `paisNacimiento` varchar(100) DEFAULT NULL,
  `paisResidencia` varchar(100) DEFAULT NULL,
  `idioma` varchar(50) DEFAULT NULL,
  `fechaRegistro` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `email`, `contraseña`, `nombres`, `apellidos`, `sexo`, `fechaNacimiento`, `paisNacimiento`, `paisResidencia`, `idioma`, `fechaRegistro`) VALUES
(1, 'vergara@gmail.com', '$2y$10$9C8lVTOBE62JurNQBzbZnO4qZL/iLmEJ7nDoxU0QBTPToQImpNhLe', 'Luis Eduardo', 'Vergara', 'Masculino', '2006-03-12', 'Colombia', 'Ovejas-Sucre', 'Español', '2025-11-10 16:13:43'),
(2, 'maria@gmail.com', '$2y$10$Mz6nKhQwZMKV0ngujNhjfuES5G8nZHyAvju49vmbxhwGfy0VMC6a2', 'Maria', 'Oviedo', 'Otro', '4444-03-23', 'Colombia', 'Colombia', 'Español', '2025-11-18 21:25:44');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
