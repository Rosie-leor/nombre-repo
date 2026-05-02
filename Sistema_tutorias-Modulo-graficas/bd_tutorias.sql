-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-04-2026 a las 20:23:41
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_tutorias`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno`
--

CREATE TABLE `alumno` (
  `id_alumno` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_tutor` int(11) DEFAULT NULL,
  `matricula` varchar(20) NOT NULL,
  `id_carrera` int(11) NOT NULL,
  `id_semestre` int(11) NOT NULL,
  `id_sede` int(11) NOT NULL,
  `grupo` varchar(4) NOT NULL,
  `mat_cursadas` int(11) NOT NULL,
  `mat_aprobadas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumno`
--

INSERT INTO `alumno` (`id_alumno`, `id_usuario`, `id_tutor`, `matricula`, `id_carrera`, `id_semestre`, `id_sede`, `grupo`, `mat_cursadas`, `mat_aprobadas`) VALUES
(1, 1, 1, '252Z0427', 1, 1, 1, '01UA', 0, 0),
(2, 2, 1, '252Z0557', 1, 1, 1, '01UA', 0, 0),
(3, 3, 1, '252Z0528', 1, 1, 1, '01UA', 0, 0),
(4, 4, 1, '252Z0005', 1, 1, 1, '01UA', 0, 0),
(5, 5, 1, '252Z0006', 1, 1, 1, '01UA', 0, 0),
(6, 6, 1, '252Z0007', 1, 1, 1, '01UA', 0, 0),
(7, 7, 1, '252Z0416', 1, 1, 1, '01UA', 0, 0),
(8, 8, 1, '252Z0008', 1, 1, 1, '01UA', 0, 0),
(9, 9, 1, '252Z0009', 1, 1, 1, '01UA', 0, 0),
(10, 10, 1, '252Z0010', 1, 1, 1, '01UA', 0, 0),
(11, 11, 1, '252Z0041', 1, 1, 1, '01UA', 0, 0),
(12, 12, 1, '252Z0011', 1, 1, 1, '01UA', 0, 0),
(13, 13, 1, '252Z0012', 1, 1, 1, '01UA', 0, 0),
(14, 14, 1, '252Z0013', 1, 1, 1, '01UA', 0, 0),
(15, 15, 1, '252Z0428', 1, 1, 1, '01UA', 0, 0),
(16, 16, 1, '252Z0014', 1, 1, 1, '01UA', 0, 0),
(17, 17, 1, '252Z0015', 1, 1, 1, '01UA', 0, 0),
(18, 18, 1, '252Z0016', 1, 1, 1, '01UA', 0, 0),
(19, 19, 1, '252Z0017', 1, 1, 1, '01UA', 0, 0),
(20, 20, 1, '252Z0019', 1, 1, 1, '01UA', 0, 0),
(21, 21, 1, '252Z0020', 1, 1, 1, '01UA', 0, 0),
(22, 22, 1, '252Z0021', 1, 1, 1, '01UA', 0, 0),
(23, 23, 1, '252Z0022', 1, 1, 1, '01UA', 0, 0),
(24, 24, 1, '252Z0024', 1, 1, 1, '01UA', 0, 0),
(25, 25, 1, '252Z0055', 1, 1, 1, '01UA', 0, 0),
(26, 26, 1, '252Z0055', 1, 1, 1, '01UA', 0, 0),
(27, 27, 1, '252Z0026', 1, 1, 1, '01UA', 0, 0),
(28, 28, 1, '252Z0053', 1, 1, 1, '01UA', 0, 0),
(29, 29, 1, '252Z0030', 1, 1, 1, '01UA', 0, 0),
(30, 30, 1, '252Z0031', 1, 1, 1, '01UA', 0, 0),
(31, 31, 1, '252Z0032', 1, 1, 1, '01UA', 0, 0),
(32, 32, 1, '252Z0052', 1, 1, 1, '01UA', 0, 0),
(33, 33, 1, '252Z0426', 1, 1, 1, '01UA', 0, 0),
(34, 34, 1, '252Z0527', 1, 1, 1, '01UA', 0, 0),
(35, 35, 1, '252Z0033', 1, 1, 1, '01UA', 0, 0),
(36, 36, 1, '252Z0034', 1, 1, 1, '01UA', 0, 0),
(37, 37, 1, '252Z0036', 1, 1, 1, '01UA', 0, 0),
(38, 38, 1, '252Z0037', 1, 1, 1, '01UA', 0, 0),
(39, 39, 1, '252Z0038', 1, 1, 1, '01UA', 0, 0),
(48, 48, 2, '252Z0004', 1, 1, 2, '01UA', 0, 0),
(49, 49, 2, '252Z0054', 1, 1, 2, '01UA', 0, 0),
(50, 50, 2, '252Z0075', 1, 1, 2, '01UA', 0, 0),
(51, 51, 2, '252Z0076', 1, 1, 2, '01UA', 0, 0),
(52, 52, 2, '252Z0077', 1, 1, 2, '01UA', 0, 0),
(53, 53, 2, '252Z0078', 1, 1, 2, '01UA', 0, 0),
(54, 54, 2, '252Z0079', 1, 1, 2, '01UA', 0, 0),
(55, 55, 2, '252Z0080', 1, 1, 2, '01UA', 0, 0),
(56, 56, 2, '252Z0081', 1, 1, 2, '01UA', 0, 0),
(57, 57, 2, '252Z0082', 1, 1, 2, '01UA', 0, 0),
(58, 58, 2, '252Z0083', 1, 1, 2, '01UA', 0, 0),
(59, 59, 2, '252Z0084', 1, 1, 2, '01UA', 0, 0),
(60, 60, 2, '252Z0085', 1, 1, 2, '01UA', 0, 0),
(61, 61, 2, '252Z0421', 1, 1, 2, '01UA', 0, 0),
(62, 62, 2, '252Z0422', 1, 1, 2, '01UA', 0, 0),
(63, 63, 2, '252Z0423', 1, 1, 2, '01UA', 0, 0),
(64, 64, 2, '252Z0424', 1, 1, 2, '01UA', 0, 0),
(65, 65, 2, '252Z0425', 1, 1, 2, '01UA', 0, 0),
(66, 66, 2, '252Z0525', 1, 1, 2, '01UA', 0, 0),
(67, 67, 2, '252Z0526', 1, 1, 2, '01UA', 0, 0),
(68, 68, 2, '252Z0597', 1, 1, 2, '01UA', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno_materia`
--

CREATE TABLE `alumno_materia` (
  `id_alumno` int(11) NOT NULL,
  `id_materia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumno_materia`
--

INSERT INTO `alumno_materia` (`id_alumno`, `id_materia`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(4, 5),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(5, 5),
(6, 1),
(6, 2),
(6, 3),
(6, 4),
(6, 5),
(7, 1),
(7, 2),
(7, 3),
(7, 4),
(7, 5),
(8, 1),
(8, 2),
(8, 3),
(8, 4),
(8, 5),
(9, 1),
(9, 2),
(9, 3),
(9, 4),
(9, 5),
(10, 1),
(10, 2),
(10, 3),
(10, 4),
(10, 5),
(11, 1),
(11, 2),
(11, 3),
(11, 4),
(11, 5),
(12, 1),
(12, 2),
(12, 3),
(12, 4),
(12, 5),
(13, 1),
(13, 2),
(13, 3),
(13, 4),
(13, 5),
(14, 1),
(14, 2),
(14, 3),
(14, 4),
(14, 5),
(15, 1),
(15, 2),
(15, 3),
(15, 4),
(15, 5),
(16, 1),
(16, 2),
(16, 3),
(16, 4),
(16, 5),
(17, 1),
(17, 2),
(17, 3),
(17, 4),
(17, 5),
(18, 1),
(18, 2),
(18, 3),
(18, 4),
(18, 5),
(19, 1),
(19, 2),
(19, 3),
(19, 4),
(19, 5),
(20, 1),
(20, 2),
(20, 3),
(20, 4),
(20, 5),
(21, 1),
(21, 2),
(21, 3),
(21, 4),
(21, 5),
(22, 1),
(22, 2),
(22, 3),
(22, 4),
(22, 5),
(23, 1),
(23, 2),
(23, 3),
(23, 4),
(23, 5),
(24, 1),
(24, 2),
(24, 3),
(24, 4),
(24, 5),
(25, 1),
(25, 2),
(25, 3),
(25, 4),
(25, 5),
(26, 1),
(26, 2),
(26, 3),
(26, 4),
(26, 5),
(27, 1),
(27, 2),
(27, 3),
(27, 4),
(27, 5),
(28, 1),
(28, 2),
(28, 3),
(28, 4),
(28, 5),
(29, 1),
(29, 2),
(29, 3),
(29, 4),
(29, 5),
(30, 1),
(30, 2),
(30, 3),
(30, 4),
(30, 5),
(31, 1),
(31, 2),
(31, 3),
(31, 4),
(31, 5),
(32, 1),
(32, 2),
(32, 3),
(32, 4),
(32, 5),
(33, 1),
(33, 2),
(33, 3),
(33, 4),
(33, 5),
(34, 1),
(34, 2),
(34, 3),
(34, 4),
(34, 5),
(35, 1),
(35, 2),
(35, 3),
(35, 4),
(35, 5),
(36, 1),
(36, 2),
(36, 3),
(36, 4),
(36, 5),
(37, 1),
(37, 2),
(37, 3),
(37, 4),
(37, 5),
(38, 1),
(38, 2),
(38, 3),
(38, 4),
(38, 5),
(39, 1),
(39, 2),
(39, 3),
(39, 4),
(39, 5),
(48, 1),
(48, 2),
(48, 3),
(48, 4),
(48, 5),
(49, 1),
(49, 2),
(49, 3),
(49, 4),
(49, 5),
(50, 1),
(50, 2),
(50, 3),
(50, 4),
(50, 5),
(51, 1),
(51, 2),
(51, 3),
(51, 4),
(51, 5),
(52, 1),
(52, 2),
(52, 3),
(52, 4),
(52, 5),
(53, 1),
(53, 2),
(53, 3),
(53, 4),
(53, 5),
(54, 1),
(54, 2),
(54, 3),
(54, 4),
(54, 5),
(55, 1),
(55, 2),
(55, 3),
(55, 4),
(55, 5),
(56, 1),
(56, 2),
(56, 3),
(56, 4),
(56, 5),
(57, 1),
(57, 2),
(57, 3),
(57, 4),
(57, 5),
(58, 1),
(58, 2),
(58, 3),
(58, 4),
(58, 5),
(59, 1),
(59, 2),
(59, 3),
(59, 4),
(59, 5),
(60, 1),
(60, 2),
(60, 3),
(60, 4),
(60, 5),
(61, 1),
(61, 2),
(61, 3),
(61, 4),
(61, 5),
(62, 1),
(62, 2),
(62, 3),
(62, 4),
(62, 5),
(63, 1),
(63, 2),
(63, 3),
(63, 4),
(63, 5),
(64, 1),
(64, 2),
(64, 3),
(64, 4),
(64, 5),
(65, 1),
(65, 2),
(65, 3),
(65, 4),
(65, 5),
(66, 1),
(66, 2),
(66, 3),
(66, 4),
(66, 5),
(67, 1),
(67, 2),
(67, 3),
(67, 4),
(67, 5),
(68, 1),
(68, 2),
(68, 3),
(68, 4),
(68, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `canalizaciones`
--

CREATE TABLE `canalizaciones` (
  `id_canalizacion` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `id_materia` int(11) NOT NULL,
  `id_maestro` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `estatus` enum('Pendiente','En proceso','Atendida','Finalizada') NOT NULL,
  `documento` varchar(255) DEFAULT NULL,
  `leido` tinyint(1) DEFAULT 0,
  `id_periodo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `canalizaciones`
--

INSERT INTO `canalizaciones` (`id_canalizacion`, `id_alumno`, `id_materia`, `id_maestro`, `fecha`, `motivo`, `estatus`, `documento`, `leido`, `id_periodo`) VALUES
(35, 1, 1, 1, '2026-03-09', 'Faltas', 'Atendida', NULL, 1, 1),
(36, 51, 2, 1, '2026-04-11', 'Falta de asistencia a clases', 'Pendiente', NULL, 0, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carreras`
--

CREATE TABLE `carreras` (
  `id_carrera` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carreras`
--

INSERT INTO `carreras` (`id_carrera`, `nombre`) VALUES
(1, 'Ingenieria en Sistemas Computacionales'),
(2, 'Ingenieria Industrial'),
(3, 'Ingenieria en Administracion '),
(4, 'Ingenieria Ambiental '),
(5, 'Ingenieria Industrias Alimentarias '),
(6, 'Ingenieria en Tecnologias de Informacion y la Comunicacion'),
(7, 'Ingenieria en Innovacion Agricola');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `coordinador_tutorias`
--

CREATE TABLE `coordinador_tutorias` (
  `id_coordinador` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `coordinador_tutorias`
--

INSERT INTO `coordinador_tutorias` (`id_coordinador`, `id_usuario`) VALUES
(1, 40);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formularios`
--

CREATE TABLE `formularios` (
  `id_formulario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `formularios`
--

INSERT INTO `formularios` (`id_formulario`, `nombre`) VALUES
(1, 'Formulario de Identificación'),
(2, 'Formulario Familiar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestro`
--

CREATE TABLE `maestro` (
  `id_maestro` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_tutor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestro`
--

INSERT INTO `maestro` (`id_maestro`, `id_usuario`, `id_tutor`) VALUES
(1, 43, 1),
(2, 44, 1),
(3, 45, 1),
(4, 46, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestro_materia`
--

CREATE TABLE `maestro_materia` (
  `id_maestro` int(11) NOT NULL,
  `id_materia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestro_materia`
--

INSERT INTO `maestro_materia` (`id_maestro`, `id_materia`) VALUES
(1, 1),
(1, 2),
(2, 3),
(3, 4),
(4, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materia`
--

CREATE TABLE `materia` (
  `id_materia` int(11) NOT NULL,
  `nombre_materia` varchar(100) NOT NULL,
  `unidades` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materia`
--

INSERT INTO `materia` (`id_materia`, `nombre_materia`, `unidades`) VALUES
(1, 'Fundamentos de Programacion', NULL),
(2, 'Fundamentos de Investigacion', NULL),
(3, 'Taller de Etica', NULL),
(4, 'Matematicas discretas', NULL),
(5, 'Taller de Administracion', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_canalizacion` int(11) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `leida` tinyint(1) DEFAULT 0,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodos`
--

CREATE TABLE `periodos` (
  `id_periodo` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `periodo actual` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_campos`
--

CREATE TABLE `respuestas_campos` (
  `id` int(11) NOT NULL,
  `id_respuesta` int(11) NOT NULL,
  `campo` varchar(100) NOT NULL,
  `valor` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas_campos`
--

INSERT INTO `respuestas_campos` (`id`, `id_respuesta`, `campo`, `valor`) VALUES
(394, 9, 'carrera', 'Ingenieria en sistemas computacionales'),
(395, 9, 'numero_control', '252Z0427'),
(396, 9, 'semestre', '1'),
(397, 9, 'fecha', '2025-03-09'),
(398, 9, 'apellido_paterno', 'Amado'),
(399, 9, 'apellido_materno', 'Cruz'),
(400, 9, 'nombres', 'Estrella'),
(401, 9, 'sexo', 'Femenino'),
(402, 9, 'correo', 'estrellaamadocruz@gmail.com'),
(403, 9, 'tel_domicilio', '7835811153'),
(404, 9, 'celular1', '7831138749'),
(405, 9, 'celular2', '7831145698'),
(406, 9, 'fecha_nacimiento', '2003-11-07'),
(407, 9, 'lugar_nacimiento', 'Tuxpan'),
(408, 9, 'estado_civil', 'Soltero'),
(409, 9, 'domicilio', 'Adolfo Ruiz Cortines - Tuxpan '),
(410, 9, 'escolaridad', 'Preparatoria'),
(411, 9, 'institucion', 'Cetmar'),
(412, 9, 'becado', 'Si'),
(413, 9, 'tipo_beca', 'Federal'),
(414, 9, 'trabaja', 'No'),
(415, 9, 'empresa', 'Ninguna'),
(416, 9, 'horario_trabajo', 'Ninguno'),
(417, 9, 'escolaridad_padre', 'Primaria'),
(418, 9, 'escolaridad_madre', 'Secundaria'),
(419, 9, 'padre_vive', 'Vive'),
(420, 9, 'madre_vive', 'Vive'),
(421, 9, 'contacto_emergencia', 'Madre 7835811153'),
(422, 10, 'familiar_nombre', 'Estrella Amado Cruz'),
(423, 10, 'familiar_carrera', 'Ingenieria en sistema computacionales'),
(424, 10, 'familiar_estatura', '1.60'),
(425, 10, 'familiar_peso', '60'),
(426, 10, 'familiar_fecha_nacimiento', '2003-11-07'),
(427, 10, 'familiar_sexo', 'Femenino'),
(428, 10, 'familiar_edad', '20'),
(429, 10, 'familiar_estado_civil', 'Soltero'),
(430, 10, 'familiar_trabaja', 'No'),
(431, 10, 'familiar_lugar_nacimiento', 'Tuxpan'),
(432, 10, 'familiar_domicilio', 'Adolfo Ruiz Cortines - Tuxpan'),
(433, 10, 'familiar_telefono', '78345627384'),
(434, 10, 'familiar_cp', '92770'),
(435, 10, 'familiar_email', 'estrellaamadocruz@gmail.com'),
(436, 10, 'familiar_tipo_vivienda', 'Casa'),
(437, 10, 'familiar_propiedad_vivienda', 'Propia'),
(438, 10, 'familiar_personas_viven', '2 Mama y Papa'),
(439, 10, 'familiar_padre_nombre', 'Fabian Amado Lopez'),
(440, 10, 'familiar_padre_edad', '50'),
(441, 10, 'familiar_padre_trabaja', 'Si'),
(442, 10, 'familiar_padre_profesion', 'Herrero'),
(443, 10, 'familiar_padre_tipo_trabajo', 'Tiempo completo'),
(444, 10, 'familiar_padre_telefono', '7831138704'),
(445, 10, 'familiar_padre_domicilio', 'Adolfo Ruiz Cortinez'),
(446, 10, 'familiar_madre_nombre', 'Rosa Cruz Chavez'),
(447, 10, 'familiar_madre_edad', '45'),
(448, 10, 'familiar_madre_trabaja', 'No'),
(449, 10, 'familiar_madre_profesion', 'Ama de casa'),
(450, 10, 'familiar_madre_tipo_trabajo', 'Libre'),
(451, 10, 'familiar_madre_telefono', '7834567122'),
(452, 10, 'familiar_madre_domicilio', 'Adolfo Ruiz Cortinez'),
(453, 10, 'familiar_ingresos_familia', '2000'),
(454, 10, 'familiar_ingreso_personal', '500'),
(455, 10, 'familiar_primaria', 'Lazaro Cardenas del Rio'),
(456, 10, 'familiar_secundaria', 'Secundaria Tecnica N85'),
(457, 10, 'familiar_bachillerato', 'Cetmar'),
(458, 10, 'familiar_superiores', 'ITSAT'),
(459, 10, 'familiar_deficiencia', 'No'),
(460, 10, 'familiar_tipo_deficiencia', 'Otra'),
(461, 10, 'psico_manos_pies', 'nunca'),
(462, 10, 'psico_vientre', 'nunca'),
(463, 10, 'psico_cabeza', 'nunca'),
(464, 10, 'psico_equilibrio', 'nunca'),
(465, 10, 'psico_fatiga', 'nunca'),
(466, 10, 'psico_vista_oido', 'nunca'),
(467, 10, 'psico_dormir', 'nunca'),
(468, 10, 'psico_pesadillas', 'nunca'),
(469, 10, 'psico_incontinencia', 'nunca'),
(470, 10, 'familiar_relacion_familiar', 'Buena'),
(471, 10, 'familiar_dificultades_familia', 'Ninguna'),
(472, 10, 'familiar_actitud_familia', 'Amorosa'),
(473, 10, 'familiar_relacion_padre', 'Bien'),
(474, 10, 'familiar_actitud_padre', 'Amable'),
(475, 10, 'familiar_relacion_madre', 'Bien'),
(476, 10, 'familiar_actitud_madre', 'Amable'),
(477, 10, 'familiar_relacion_hermanos', 'Bien, amable '),
(478, 10, 'familiar_afectividad', 'Madre'),
(479, 10, 'familiar_afectividad_motivo', 'Cariño maternal'),
(480, 10, 'familiar_responsable_educacion', 'Mama'),
(481, 10, 'familiar_influencia_carrera', 'Nadie'),
(482, 10, 'familiar_ambiente_familiar', 'Ninguno'),
(483, 10, 'relacion_companeros', 'Buena'),
(484, 10, 'motivo_companeros', 'Tenemos personalidades parecidas'),
(485, 10, 'relacion_amigos', 'Buena'),
(486, 10, 'pareja', 'No'),
(487, 10, 'relacion_pareja', 'No tengo'),
(488, 10, 'relacion_profesores', 'Buena'),
(489, 10, 'relacion_autoridades', 'Buena'),
(490, 10, 'tiempo_libre', 'Jugar videojeugos'),
(491, 10, 'actividad_recreativa', 'Pintar'),
(492, 10, 'puntual', 'mucho'),
(493, 10, 'puntual_obs', ''),
(494, 10, 'timido', 'poco'),
(495, 10, 'timido_obs', ''),
(496, 10, 'alegre', 'mucho'),
(497, 10, 'alegre_obs', ''),
(498, 10, 'agresivo', 'poco'),
(499, 10, 'agresivo_obs', ''),
(500, 10, 'abierto', 'poco'),
(501, 10, 'abierto_obs', ''),
(502, 10, 'reflexivo', 'poco'),
(503, 10, 'reflexivo_obs', ''),
(504, 10, 'constante', 'poco'),
(505, 10, 'constante_obs', ''),
(506, 10, 'optimista', 'poco'),
(507, 10, 'optimista_obs', ''),
(508, 10, 'impulsivo', 'poco'),
(509, 10, 'impulsivo_obs', ''),
(510, 10, 'silencioso', 'poco'),
(511, 10, 'silencioso_obs', ''),
(512, 10, 'generoso', 'mucho'),
(513, 10, 'generoso_obs', ''),
(514, 10, 'inquieto', 'poco'),
(515, 10, 'inquieto_obs', ''),
(516, 10, 'cambios_humor', 'poco'),
(517, 10, 'cambios_humor_obs', ''),
(518, 10, 'dominante', 'poco'),
(519, 10, 'dominante_obs', ''),
(520, 10, 'egoista', 'poco'),
(521, 10, 'egoista_obs', ''),
(522, 10, 'sumiso', 'poco'),
(523, 10, 'sumiso_obs', ''),
(524, 10, 'confiado', 'poco'),
(525, 10, 'confiado_obs', ''),
(526, 10, 'imaginativo', 'poco'),
(527, 10, 'imaginativo_obs', ''),
(528, 10, 'iniciativa', 'poco'),
(529, 10, 'iniciativa_obs', ''),
(530, 10, 'sociable', 'poco'),
(531, 10, 'sociable_obs', ''),
(532, 10, 'responsable', 'poco'),
(533, 10, 'responsable_obs', ''),
(534, 10, 'perseverante', 'poco'),
(535, 10, 'perseverante_obs', ''),
(536, 10, 'motivado', 'poco'),
(537, 10, 'motivado_obs', ''),
(538, 10, 'activo', 'poco'),
(539, 10, 'activo_obs', ''),
(540, 10, 'independiente', 'poco'),
(541, 10, 'independiente_obs', ''),
(542, 10, 'psico_ideal', 'Mas tolerante'),
(543, 10, 'psico_ayuda_tareas', 'No'),
(544, 10, 'psico_problemas', 'No'),
(545, 10, 'psico_rendimiento', 'Bueno'),
(546, 10, 'psico_asignaturas_actuales', 'Matematicas, Base de datos y  Programacion'),
(547, 10, 'psico_favorita', 'Matematicas'),
(548, 10, 'psico_sobresaliente', 'Matematicas'),
(549, 10, 'psico_desagrada', 'Programacion'),
(550, 10, 'psico_bajo_promedio', 'Base de datos'),
(551, 10, 'psico_motivo_tecnologico', 'Por la carrera'),
(552, 10, 'psico_promedio', '90'),
(553, 10, 'psico_reprobadas', 'Ninguna'),
(554, 10, 'vida_planes', 'Trabajar'),
(555, 10, 'vida_metas', 'Comprar una casa'),
(556, 10, 'vida_entrevistador', 'Tania Turrubiates Lopez'),
(557, 11, 'carrera', 'ISC'),
(558, 11, 'numero_control', '222z0090'),
(559, 11, 'semestre', '8'),
(560, 11, 'fecha', '2026-03-18'),
(561, 11, 'apellido_paterno', 'Hernandez'),
(562, 11, 'apellido_materno', 'Vargas'),
(563, 11, 'nombres', 'fcd'),
(564, 11, 'sexo', ''),
(565, 11, 'correo', ''),
(566, 11, 'tel_domicilio', ''),
(567, 11, 'celular1', ''),
(568, 11, 'celular2', ''),
(569, 11, 'fecha_nacimiento', ''),
(570, 11, 'lugar_nacimiento', ''),
(571, 11, 'estado_civil', ''),
(572, 11, 'domicilio', ''),
(573, 11, 'escolaridad', ''),
(574, 11, 'institucion', ''),
(575, 11, 'tipo_beca', ''),
(576, 11, 'empresa', ''),
(577, 11, 'horario_trabajo', ''),
(578, 11, 'escolaridad_padre', ''),
(579, 11, 'escolaridad_madre', ''),
(580, 11, 'padre_vive', ''),
(581, 11, 'madre_vive', ''),
(582, 11, 'contacto_emergencia', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_formulario`
--

CREATE TABLE `respuestas_formulario` (
  `id` int(11) NOT NULL,
  `id_canalizacion` int(11) NOT NULL,
  `seccion` enum('maestro','tutor','coordinador') NOT NULL,
  `pregunta_key` varchar(100) NOT NULL,
  `pregunta_text` text NOT NULL,
  `respuesta` text DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `rol` varchar(50) DEFAULT NULL,
  `actualizado_en` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas_formulario`
--

INSERT INTO `respuestas_formulario` (`id`, `id_canalizacion`, `seccion`, `pregunta_key`, `pregunta_text`, `respuesta`, `usuario_id`, `rol`, `actualizado_en`, `creado_en`) VALUES
(721, 35, 'maestro', 'nombre_tutor', 'Nombre tutor', 'Tania Turrubiates Lopez', 1, 'maestro', '2026-03-09 21:24:38', '2026-03-09 21:24:38'),
(722, 35, 'maestro', 'fecha', 'Fecha', '2026-03-09', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(723, 35, 'maestro', 'carrera', 'Carrera', 'Ingeniería en Sistemas Computacionales', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(724, 35, 'maestro', 'plan_estudios', 'Plan estudios', 'ISC-2023XOYOTITLA', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(725, 35, 'maestro', 'semestre', 'Semestre', '1°', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(726, 35, 'maestro', 'tipo_alumno', 'Tipo alumno', 'Nuevo ingreso', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(727, 35, 'maestro', 'tipo_tutoria', 'Tipo tutoria', 'Individual', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(728, 35, 'maestro', 'grupal_detalle', 'Grupal detalle', '', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(729, 35, 'maestro', 'individual_detalle', 'Individual detalle', 'Estrella Amado Cruz', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(730, 35, 'maestro', 'problematica', 'Problematica', 'Faltas', 1, 'maestro', '2026-03-09 21:24:39', '2026-03-09 21:24:39'),
(731, 35, 'tutor', 'objetivos', 'Objetivos', 'kakakak', 1, 'tutor', '2026-03-10 10:11:41', '2026-03-10 10:11:41'),
(732, 35, 'tutor', 'acciones', 'Acciones', 'akakak', 1, 'tutor', '2026-03-10 10:11:41', '2026-03-10 10:11:41'),
(733, 35, 'tutor', 'calendarizacion', 'Calendarizacion', 'jsjsjs', 1, 'tutor', '2026-03-10 10:11:41', '2026-03-10 10:11:41'),
(734, 35, 'coordinador', 'evaluacion', 'Evaluacion', 'mmmmm', 40, 'coordinador', '2026-03-10 10:13:43', '2026-03-10 10:13:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_formulario_alumno`
--

CREATE TABLE `respuestas_formulario_alumno` (
  `id_respuesta` int(11) NOT NULL,
  `id_formulario` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `completado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas_formulario_alumno`
--

INSERT INTO `respuestas_formulario_alumno` (`id_respuesta`, `id_formulario`, `id_usuario`, `fecha`, `completado`) VALUES
(9, 1, 1, '2026-03-10 02:23:08', 1),
(10, 2, 1, '2026-03-10 02:57:16', 1),
(11, 1, 2, '2026-03-18 17:06:34', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sedes`
--

CREATE TABLE `sedes` (
  `id_sede` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sedes`
--

INSERT INTO `sedes` (`id_sede`, `nombre`) VALUES
(1, 'Xoyotitla'),
(2, 'Alamo'),
(3, 'Tuxpan');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `semestres`
--

CREATE TABLE `semestres` (
  `id_semestre` int(11) NOT NULL,
  `numero` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `semestres`
--

INSERT INTO `semestres` (`id_semestre`, `numero`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutor`
--

CREATE TABLE `tutor` (
  `id_tutor` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_coordinador` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tutor`
--

INSERT INTO `tutor` (`id_tutor`, `id_usuario`, `id_coordinador`) VALUES
(1, 69, 1),
(2, 41, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tipo` enum('alumno','maestro','tutor','coordinador') NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `primera_vez` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `tipo`, `nombre`, `apellidos`, `correo`, `primera_vez`) VALUES
(1, '252Z0427', '$2y$10$i/cCaX5tz.kk5IVTcOIGhujXY28Y1BfqVTPPhruu83caGvuZD5RuC', 'alumno', 'Estrella', 'Amado Cruz', NULL, 1),
(2, '252Z0557', '$2y$10$IWdhWZRPl18qcWngIlyrYevF6SeRxreulUIMuI2NT0GbeFv8x6Dzu', 'alumno', 'Karla Yaretzi', 'Andrade Hernandez', NULL, 1),
(3, '252Z0528', '$2y$10$MxX38uUmkcupfcy.OyUyQuOW0MwIXFKrW4wEMnPm.lvD96CEPjafC', 'alumno', 'Julio Eduardo', 'Arguelles Osorio', NULL, 1),
(4, '252Z0005', '$2y$10$yITHv/XvP0aKVLtW192Qf.Y/T7DQL0THSjRWpD5Kjj8vm7J/pKIhi', 'alumno', 'Luis David', 'Casados Dominguez', NULL, 1),
(5, '252Z0006', '$2y$10$PNt5cdgKwBKHNd8OqC6uo.QIi45h3og2tqylhqjp6jfK6pSX0qcKa', 'alumno', 'Luis Fernando', 'Castelan Cruz', NULL, 1),
(6, '252Z0007', '$2y$10$yJs9wl40WXF8qv/Ypi.zzuANL4f.XLMFWBuwIMWpJmR60zhRg.93e', 'alumno', 'Jose Diego', 'Castillo Muñoz', NULL, 1),
(7, '252Z0416', '$2y$10$Vvi0k/.Q8Q/SMG2d1j5MwO/IrMFQH5KKQXsEQMty6RCFT2R5aeTg6', 'alumno', 'Gael Antonio', 'Cruz Barrios', NULL, 1),
(8, '252Z0008', '$2y$10$AYqTkt1YEt5mCnBtOiQsjeYkyFdF3YJT3kZynC9uf2.guLrBhIfOO', 'alumno', 'Juan Pablo', 'Cruz Franco', NULL, 1),
(9, '252Z0009', '$2y$10$FHo6mgF2tGr8hgwBr27sgebS9iF1eU1/pCumym.8xIm0idpFyhov.', 'alumno', 'Andry Sugey', 'Cuevas Solis', NULL, 1),
(10, '252Z0010', '$2y$10$5VMdqL6mUgvGEaTKLlykzOddmtx/YXyVAMcund.JMQWg5yHRa2ZpK', 'alumno', 'Paul Antonino', 'Diliegros Alfonso', NULL, 1),
(11, '252Z0041', '$2y$10$.gmSAcsv.edfrSzuboQzXeGe57FrHimYUs.zPRHDt20iK/.taL70S', 'alumno', 'Abraham Emmanuel', 'Espinoza Sanchez', NULL, 1),
(12, '252Z0011', '$2y$10$V.0HpvF9o2uLFqa0TUetAeCi1qcu/5Sb12.eh0B/oD0Xg6wbLLC96', 'alumno', 'Erika Jocelin', 'Felix Pastrana', NULL, 1),
(13, '252Z0012', '$2y$10$.JkqL.A1U04IGdcVlxV15O9qAaEc3voMNqdmqwasFE6iThUHD39uO', 'alumno', 'Daniela', 'Garcia Escalante', NULL, 1),
(14, '252Z0013', '$2y$10$cuz0PVf43mCYxGXWZYkVsuSmmewiD5OJVaOnyGo8yMeLsSts344Yu', 'alumno', 'Alexnder', 'Garcia Ramirez', NULL, 1),
(15, '252Z0428', '$2y$10$XgHQ3JPNwj46Z7jd2LV4WuEAe3cye4Zh4vrl5L39hx0GUpK5pyo6a', 'alumno', 'Rosa Alejandra', 'Hernandez Cortes', NULL, 1),
(16, '252Z0014', '$2y$10$GUohoqEX6ClarTOozEhd3ONqdhwg4Y9d11uCZFt74tGYe6M1w9kXq', 'alumno', 'Oliver Andros', 'Hernandez Garcia', NULL, 1),
(17, '252Z0015', '$2y$10$R9LOm/zkF0UxhMmbFMYP2.qUww9E/Qzjkc13x.ro5EPPafb1LaCaq', 'alumno', 'Valeria Emily', 'Hernandez Palacios', NULL, 1),
(18, '252Z0016', '$2y$10$2vFVvVBnDMV4qDl5G9MPJ.wilIslchr7U3sr.KefSUedCcf8pxKCa', 'alumno', 'Angel de Jesus', 'Juarez Roman', NULL, 1),
(19, '252Z0017', '$2y$10$HraSeeCJKof7vNAYLBF5cenRZAiYGSN0dn55.9zydhNWoNbNlC.2C', 'alumno', 'Gael Amaury', 'Lara Villegas', NULL, 1),
(20, '252Z0019', '$2y$10$yXH2fCXXAk40.nhY.IcyPeANNN36zfhNqFm4u5QTq9pxe9qYcfJAi', 'alumno', 'Ares Emmanuel', 'Lopez Silva', NULL, 1),
(21, '252Z0020', '$2y$10$bVXgemE2Fg0/MCEonQ/JxeYS3W.tuNuKVStALyDdjfuKa.OcNQ/DO', 'alumno', 'Genaro Emmanuel', 'Mariano Ordoñez', NULL, 1),
(22, '252Z0021', '$2y$10$oHzMdggYzDxiVXoRHo6HYeo0viFbDQ1NYTfaSxD/QiSjQFDQhHNCG', 'alumno', 'Emmanuel', 'Melo Trejo', NULL, 1),
(23, '252Z0022', '$2y$10$ElywJ4/BZa8y./eX1tRtu.3pDWTKcd9BcZxzJ1TLFd4K2E5QI250i', 'alumno', 'Joseph', 'Mendez Foglia', NULL, 1),
(24, '252Z0024', '$2y$10$NZxt13753cFGBVNQVwOvGOrw8Bh4pJr1IQ9xau2lVGGBNKctPGGzC', 'alumno', 'Angel Yamil', 'Montelongo Loaiza', NULL, 1),
(25, '252Z0055', '$2y$10$qHZTW3gOFuM359.ExqNmVusb4tsNrB8P71pyMbgcILsX1NKiTaRhm', 'alumno', 'Fernanda Ariday', 'Morales Garcia', NULL, 1),
(26, '252Z0025', '$2y$10$YIxHdX5wR3raOnnbZ3IOu.1ik/p5p.qGQAEmCtZivwFKhQ9v4H6fi', 'alumno', 'Justin Octavio', 'Muñiz Villegas', NULL, 1),
(27, '252Z0026', '$2y$10$lx/L4LbtzOVcC6naCjAXhOukI4dDRj6jN.jZ4YWE99eTvZUwWiQiO', 'alumno', 'Sergio', 'Obando Cruz', NULL, 1),
(28, '252Z0053', '$2y$10$b7tsnVgypYUjb.y14n4cTOXrI6CRxXanHtpS.tjaNm68PxMxE2v2C', 'alumno', 'Gabriel Eugenio', 'Ramirez Cruz', NULL, 1),
(29, '252Z0030', '$2y$10$NO7kK5UNzAtDdPKhO5ydae3kiMtVilXxrgMxYmZqxtvKYddalGozC', 'alumno', 'Jose Eduardo', 'Reyes Celestino', NULL, 1),
(30, '252Z0031', '$2y$10$33Ga7ECBJ23PkmgRI3gBlelG28.sFWr4jOCmZmmfMKND89bF7KAmq', 'alumno', 'JesusGabriel', 'Robles Mar', NULL, 1),
(31, '252Z0032', '$2y$10$vf/6EY7axbDk940/ZA9gk.CVQ8baiYfBLnkx9th.p.ihzQXObrCG2', 'alumno', 'Enrique', 'Rodriguez Rufino', NULL, 1),
(32, '252Z0052', '$2y$10$DMo9zTQQXzH7DVcyodI0FuaHOKoVx/VMX40M5Nz7ASbsVxog6Kham', 'alumno', 'Judith Monserrat', 'Rojas Hernandez', NULL, 1),
(33, '252Z0426', '$2y$10$7bBJvxRtJ4ioNjKwwy7L7eZ6ck1sYvWKfowy8tkawPD40grVH.HNK', 'alumno', 'Juan Pablo', 'Sanchez Guerra', NULL, 1),
(34, '252Z0527', '$2y$10$G0owrfHuNxtqY367ca0nM.m/UfhVZdBHxy.CT.hxSYvxmldgTFcLW', 'alumno', 'Francisco Javier', 'Santiag Gutierrez', NULL, 1),
(35, '252Z0033', '$2y$10$4t.DyoC7driQi3q3mjO/0.nu43Ta9cf0c1tqWhthz7K.V2KG9ZXW6', 'alumno', 'Karla Lizath', 'Sosa Bautista', NULL, 1),
(36, '252Z0034', '$2y$10$0.5Kl4zccFsZOy7Gyz9nxO5XrnLecWg25/JSurKJqX7wnU4/Ou5qS', 'alumno', 'Jose Maria', 'Tomas Reyes', NULL, 1),
(37, '252Z0036', '$2y$10$A.3/VN.NKoeoriRNdUR7puQuPDqdy8/Ury/ZPl5koKOmWUs9CBGX6', 'alumno', 'Franklin Iran', 'Valencia Torres', NULL, 1),
(38, '252Z0037', '$2y$10$WASIqv9xzdXjBxGxZPU41.g7e6uxmsMRmakkJPR9AFRz1HmpiSiQe', 'alumno', 'Kevin Yair', 'Vazquez Amaro', NULL, 1),
(39, '252Z0038', '$2y$10$11iSXhCvCX4c51IeJWgFZ.H9NEJ0SEjolQKQcuUlBgaZ./KVBeiNy', 'alumno', 'Osvaldo Yael', 'Vicencio Cruz', NULL, 1),
(40, '04', '$2y$10$cXBadKxL7gXNS4hZGjd/MeXXtMV83LYJs29GAOC64ON2hNtyCepG.', 'coordinador', 'Esmeralda', 'Marquez', NULL, 1),
(41, '05', '$2y$10$z9s2ttjeFPxFVlxtm3.D1.51YMXIfs2zJ0udV.goOI4DYE9agvy1y', 'tutor', 'Tania', 'Turrubiates Lopez', 'tania.tl@alamo.tecnm.mx', 1),
(43, '06', '$2y$10$w3vzH1K9yolgqu2lRf5OWuMDmAIBPFvbSZDxwyrMWSV4Tsf4tTYEu', 'maestro', 'Dalia', 'Dominguez Diaz', NULL, 1),
(44, '07', '$2y$10$bQKh7AzmF5.I6KlYXNWor.h9RUuHz1Tu6lOU0dpTfRnllLU4FQ3em', 'maestro', 'Alejandro', 'Villanueva Ceron', NULL, 1),
(45, '08', '$2y$10$W6HX/iuFxbbbdVq6iayi9ugDNeIeSXLKrlyCcON9nLL/kQqQZkRVS', 'maestro', 'Silverio', 'Ramirez Martinez', NULL, 1),
(46, '09', '$2y$10$s4Hs2FsS1G0mKmjv56hXDONPBvFBMRPD.p4a3JoNQKHyxYU/zJ87u', 'maestro', 'Janeth', 'Olivares Cruz', NULL, 1),
(48, '252Z0004', '$2y$10$FPF6x8yUCtH2XW0M/ZWu4uxn2zrsLxOod14ceKSt2/vRW4hpup6b2', 'alumno', 'Roberto Daniel', 'Camacho Rodriguez', NULL, 1),
(49, '252Z0054', '$2y$10$pU9WLzwJMPr7xlrku7kI7.LpT64XrDf7zeE7X5Lx4Ls3mFQXz.2LC', 'alumno', 'Juan Emanuel', 'Cruz Martinez', NULL, 1),
(50, '252Z0075', '$2y$10$nakqnSFUXv78Xv1R8CDdveC4ZWGeR4E7w3n0s52qJe50j0t/GRo4u', 'alumno', 'Ana Isabel', 'Aguilar Cruz', NULL, 1),
(51, '252Z0076', '$2y$10$Fw9MLVqf/dqlz/bSerZH5OoEk/8rNuzIEYYBOsI2/CjebWYc1uSpG', 'alumno', 'Katya Suleima', 'Ambrocio Guzman', NULL, 1),
(52, '252Z0077', '$2y$10$gygYP4ULM7P69oGzYd1Kn.D2N/ApnyLx1IO2yJuNK9Ivj832EEHqS', 'alumno', 'Estefania', 'Coronado Orozco', NULL, 1),
(53, '252Z0078', '$2y$10$iF2HK1J.2CQpQX4iGOo86.Z2w63eNK1ohjUvUB70QBjqic1z4xmqy', 'alumno', 'Brayan Yurem', 'De la Cruz Hernandez', NULL, 1),
(54, '252Z0079', '$2y$10$a5259RjO84grx9SabZPSI.86s1wuD5Ye6y8zKDXe8853TUalhVEt6', 'alumno', 'Sara Isabel', 'Hernandez Casiano', NULL, 1),
(55, '252Z0080', '$2y$10$T1gmLCgmdkQvFOxcfAX5sOHrYQhnrpeg2SWf0gj9rXK9ByxXDo2hC', 'alumno', 'Roberto', 'Hernandez Cruz', NULL, 1),
(56, '252Z0081', '$2y$10$k3l89CzbLg/x/1cUS07gYO4e6pWPluLTJDrJkicVKvP6wakgaq7b6', 'alumno', 'Ramiro', 'Martinez Cruz', NULL, 1),
(57, '252Z0082', '$2y$10$JkJQZQSSKLYFFirKEkRREuThZw3FBmQXWMmaohnY4jqqf.bLlBjAK', 'alumno', 'Alberto', 'Palacios Martinez', NULL, 1),
(58, '252Z0083', '$2y$10$eflAb./ov0k4o3VInjKhvOE9G1IRFXFSofmKITK/bzgleoFqgO/si', 'alumno', 'Alvaro', 'Savedra Bautista', NULL, 1),
(59, '252Z0084', '$2y$10$D48pPIPaXEWn9g4ou2V3GOzbhvnVwf39I2OefcK4p0PthLwut5COW', 'alumno', 'Pedro', 'Santiago De la Cruz', NULL, 1),
(60, '252Z0085', '$2y$10$bVanNJEZiffjqCvz39EBn.clPP9czC3U/yNLGrS4lv74.SH/7tckW', 'alumno', 'Gael Antonio', 'Cruz Barrios', NULL, 1),
(61, '252Z0421', '$2y$10$n6md9OgGMkkYNHo5iQaJdOmC4Lx68MAvOifUx9HpAzWnGQqgVueK.', 'alumno', 'Cesar', 'Juarez Villegas', NULL, 1),
(62, '252Z0422', '$2y$10$GxdXfk8VuR0d6GSPzczMPuhv2Fk2deA2MkLtiHyhyAwjPP/afY.Z2', 'alumno', 'Lizeth Angelica', 'Jimenez Medina', NULL, 1),
(63, '252Z0423', '$2y$10$NLZtMcF95ifbKNVHDii07eAsmzzpKSGFrjxXSguJKAhR2rydvcswu', 'alumno', 'Magali', 'Hernandez Hernandez', NULL, 1),
(64, '252Z0424', '$2y$10$Yc46Meb0kOpe3SnCB52gp.mgQajXCaWN0MPkbje2Bk9YZ50u/e.si', 'alumno', 'Miguel Angel', 'Gomez De la Cruz', NULL, 1),
(65, '252Z0425', '$2y$10$fCbKjrZkfeYow55iDric/OE3Mk8sYRFxBiSxluGEo8zqYdZjgZ88.', 'alumno', 'Brayan Antonio', 'Torres Del Angel', NULL, 1),
(66, '252Z0525', '$2y$10$k2nBQu2r1aHM9J7UOngwpeQgqKSJPgfoqoD1k2lNBuRp3oSSP839G', 'alumno', 'Jesus Antonio', 'Sanchez Vite', NULL, 1),
(67, '252Z0526', '$2y$10$GEOJgcrO2hS5dyvviOOpf.3JqYpUQ28X64rQdIuXY.wceSsAPnuGW', 'alumno', 'Erick Clemente', 'Cruz Herrera', NULL, 1),
(68, '252Z0597', '$2y$10$syH/fmWUillS5h1pdgGtkOIioUTpNfgyxHcpZiFXORRzMR6cvxu4G', 'alumno', 'Roque', 'Juncal Mondragon', NULL, 1),
(69, '10', '$2y$10$Cg1nqiSOTZY7MJg5cUPz6e.42hnNUsyo.ubBEfVOxuStsFRU6Rm1q', 'tutor', 'Nicolasa', 'Hernandez Sosa', 'nicolasa.hs@alamo.tecnm.mx', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`id_alumno`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_tutor` (`id_tutor`),
  ADD KEY `id_carrera` (`id_carrera`),
  ADD KEY `id_semestre` (`id_semestre`),
  ADD KEY `id_sede` (`id_sede`);

--
-- Indices de la tabla `alumno_materia`
--
ALTER TABLE `alumno_materia`
  ADD PRIMARY KEY (`id_alumno`,`id_materia`),
  ADD KEY `id_materia` (`id_materia`);

--
-- Indices de la tabla `canalizaciones`
--
ALTER TABLE `canalizaciones`
  ADD PRIMARY KEY (`id_canalizacion`),
  ADD KEY `id_alumno` (`id_alumno`),
  ADD KEY `id_materia` (`id_materia`),
  ADD KEY `id_maestro` (`id_maestro`);

--
-- Indices de la tabla `carreras`
--
ALTER TABLE `carreras`
  ADD PRIMARY KEY (`id_carrera`);

--
-- Indices de la tabla `coordinador_tutorias`
--
ALTER TABLE `coordinador_tutorias`
  ADD PRIMARY KEY (`id_coordinador`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `formularios`
--
ALTER TABLE `formularios`
  ADD PRIMARY KEY (`id_formulario`);

--
-- Indices de la tabla `maestro`
--
ALTER TABLE `maestro`
  ADD PRIMARY KEY (`id_maestro`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_tutor` (`id_tutor`);

--
-- Indices de la tabla `maestro_materia`
--
ALTER TABLE `maestro_materia`
  ADD PRIMARY KEY (`id_maestro`,`id_materia`),
  ADD KEY `id_materia` (`id_materia`);

--
-- Indices de la tabla `materia`
--
ALTER TABLE `materia`
  ADD PRIMARY KEY (`id_materia`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_canalizacion` (`id_canalizacion`);

--
-- Indices de la tabla `periodos`
--
ALTER TABLE `periodos`
  ADD PRIMARY KEY (`id_periodo`);

--
-- Indices de la tabla `respuestas_campos`
--
ALTER TABLE `respuestas_campos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_respuesta` (`id_respuesta`);

--
-- Indices de la tabla `respuestas_formulario`
--
ALTER TABLE `respuestas_formulario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_respuesta` (`id_canalizacion`,`seccion`,`pregunta_key`);

--
-- Indices de la tabla `respuestas_formulario_alumno`
--
ALTER TABLE `respuestas_formulario_alumno`
  ADD PRIMARY KEY (`id_respuesta`),
  ADD KEY `id_formulario` (`id_formulario`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `sedes`
--
ALTER TABLE `sedes`
  ADD PRIMARY KEY (`id_sede`);

--
-- Indices de la tabla `semestres`
--
ALTER TABLE `semestres`
  ADD PRIMARY KEY (`id_semestre`);

--
-- Indices de la tabla `tutor`
--
ALTER TABLE `tutor`
  ADD PRIMARY KEY (`id_tutor`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumno`
--
ALTER TABLE `alumno`
  MODIFY `id_alumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT de la tabla `canalizaciones`
--
ALTER TABLE `canalizaciones`
  MODIFY `id_canalizacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `carreras`
--
ALTER TABLE `carreras`
  MODIFY `id_carrera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `coordinador_tutorias`
--
ALTER TABLE `coordinador_tutorias`
  MODIFY `id_coordinador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `formularios`
--
ALTER TABLE `formularios`
  MODIFY `id_formulario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `maestro`
--
ALTER TABLE `maestro`
  MODIFY `id_maestro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `materia`
--
ALTER TABLE `materia`
  MODIFY `id_materia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `periodos`
--
ALTER TABLE `periodos`
  MODIFY `id_periodo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `respuestas_campos`
--
ALTER TABLE `respuestas_campos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=583;

--
-- AUTO_INCREMENT de la tabla `respuestas_formulario`
--
ALTER TABLE `respuestas_formulario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=735;

--
-- AUTO_INCREMENT de la tabla `respuestas_formulario_alumno`
--
ALTER TABLE `respuestas_formulario_alumno`
  MODIFY `id_respuesta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `sedes`
--
ALTER TABLE `sedes`
  MODIFY `id_sede` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `semestres`
--
ALTER TABLE `semestres`
  MODIFY `id_semestre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `tutor`
--
ALTER TABLE `tutor`
  MODIFY `id_tutor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD CONSTRAINT `alumno_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `alumno_ibfk_2` FOREIGN KEY (`id_tutor`) REFERENCES `tutor` (`id_tutor`),
  ADD CONSTRAINT `alumno_ibfk_3` FOREIGN KEY (`id_carrera`) REFERENCES `carreras` (`id_carrera`),
  ADD CONSTRAINT `alumno_ibfk_4` FOREIGN KEY (`id_semestre`) REFERENCES `semestres` (`id_semestre`),
  ADD CONSTRAINT `alumno_ibfk_5` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id_sede`);

--
-- Filtros para la tabla `alumno_materia`
--
ALTER TABLE `alumno_materia`
  ADD CONSTRAINT `alumno_materia_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id_alumno`),
  ADD CONSTRAINT `alumno_materia_ibfk_2` FOREIGN KEY (`id_materia`) REFERENCES `materia` (`id_materia`);

--
-- Filtros para la tabla `canalizaciones`
--
ALTER TABLE `canalizaciones`
  ADD CONSTRAINT `canalizaciones_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id_alumno`),
  ADD CONSTRAINT `canalizaciones_ibfk_2` FOREIGN KEY (`id_materia`) REFERENCES `materia` (`id_materia`),
  ADD CONSTRAINT `canalizaciones_ibfk_3` FOREIGN KEY (`id_maestro`) REFERENCES `maestro` (`id_maestro`);

--
-- Filtros para la tabla `coordinador_tutorias`
--
ALTER TABLE `coordinador_tutorias`
  ADD CONSTRAINT `coordinador_tutorias_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `maestro`
--
ALTER TABLE `maestro`
  ADD CONSTRAINT `maestro_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `maestro_ibfk_2` FOREIGN KEY (`id_tutor`) REFERENCES `tutor` (`id_tutor`);

--
-- Filtros para la tabla `maestro_materia`
--
ALTER TABLE `maestro_materia`
  ADD CONSTRAINT `maestro_materia_ibfk_1` FOREIGN KEY (`id_maestro`) REFERENCES `maestro` (`id_maestro`),
  ADD CONSTRAINT `maestro_materia_ibfk_2` FOREIGN KEY (`id_materia`) REFERENCES `materia` (`id_materia`);

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `notificaciones_ibfk_2` FOREIGN KEY (`id_canalizacion`) REFERENCES `canalizaciones` (`id_canalizacion`);

--
-- Filtros para la tabla `respuestas_campos`
--
ALTER TABLE `respuestas_campos`
  ADD CONSTRAINT `respuestas_campos_ibfk_1` FOREIGN KEY (`id_respuesta`) REFERENCES `respuestas_formulario_alumno` (`id_respuesta`);

--
-- Filtros para la tabla `respuestas_formulario_alumno`
--
ALTER TABLE `respuestas_formulario_alumno`
  ADD CONSTRAINT `respuestas_formulario_alumno_ibfk_1` FOREIGN KEY (`id_formulario`) REFERENCES `formularios` (`id_formulario`),
  ADD CONSTRAINT `respuestas_formulario_alumno_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `tutor`
--
ALTER TABLE `tutor`
  ADD CONSTRAINT `tutor_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
