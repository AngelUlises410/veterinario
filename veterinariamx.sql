-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 22-09-2025 a las 03:45:37
-- Versión del servidor: 8.0.30
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `veterinariamx`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int NOT NULL,
  `id_mascota` int NOT NULL,
  `id_veterinario` int NOT NULL,
  `fecha` datetime NOT NULL,
  `motivo` text COLLATE utf8mb3_spanish_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_mascota`, `id_veterinario`, `fecha`, `motivo`) VALUES
(1, 1, 1, '2025-09-10 15:21:00', 'chequeo normal'),
(2, 2, 1, '2025-09-21 19:50:00', 'parbovirus');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `apellido_primero` varchar(50) COLLATE utf8mb3_spanish_ci NOT NULL,
  `apellido_segundo` varchar(50) COLLATE utf8mb3_spanish_ci NOT NULL,
  `direccion` varchar(200) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb3_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `apellido_primero`, `apellido_segundo`, `direccion`, `telefono`, `email`) VALUES
(1, 'gaby', 'garcia', 'Carrales', 'tesoem', '5533333333', 'gaby@hotmail.com'),
(2, 'kimtaejum', 'martinez', 'cruz', 'tokio', '5512121212', 'kim@hotmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id_empleado` int NOT NULL,
  `nombre_completo` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `edad` int NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `direccion` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `curp` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `nivel_estudios` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_salida` date NOT NULL,
  `estado_civil` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `nacionalidad` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `foto` varchar(3000) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id_empleado`, `nombre_completo`, `edad`, `fecha_nacimiento`, `direccion`, `curp`, `nivel_estudios`, `fecha_ingreso`, `fecha_salida`, `estado_civil`, `nacionalidad`, `foto`) VALUES
(2, 'Gabriela garcia', 30, '1992-04-27', 'plaza tepozanes', 'gabygarc0202', 'Universidad', '2025-08-18', '2025-08-19', 'Soltero(a)', 'Mexico', '68d0c51eef7c9_WhatsApp Image 2025-09-21 at 9.39.52 PM.jpeg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id_mascota` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `especie` varchar(50) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `raza` varchar(50) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `edad` varchar(50) COLLATE utf8mb3_spanish_ci NOT NULL,
  `foto` varchar(3000) COLLATE utf8mb3_spanish_ci NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` enum('Macho','Hembra') COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `id_cliente` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id_mascota`, `nombre`, `especie`, `raza`, `edad`, `foto`, `fecha_nacimiento`, `sexo`, `id_cliente`) VALUES
(1, 'chismoso', 'Perro', 'french poodle', '2', '68a66329064ea_osito.jpg', '2025-08-19', 'Macho', 1),
(2, 'geovillas', 'Perro', 'doberman', '3', '68d0ab1998468_IMG_6080.JPG', '2025-09-14', 'Macho', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tratamientos`
--

CREATE TABLE `tratamientos` (
  `id_tratamiento` int NOT NULL,
  `id_cita` int NOT NULL,
  `descripcion` text COLLATE utf8mb3_spanish_ci NOT NULL,
  `medicamentos` text COLLATE utf8mb3_spanish_ci,
  `costo` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `tratamientos`
--

INSERT INTO `tratamientos` (`id_tratamiento`, `id_cita`, `descripcion`, `medicamentos`, `costo`) VALUES
(1, 1, 'tomar agua, bañarlo pocas veces, tambien no bañarlo en las noches', 'parecetalol 500mg', 100.00),
(3, 2, 'inyecion para desparacitar por 2 semanas', 'insulina', 300.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL,
  `nombre_usuario` varchar(50) COLLATE utf8mb3_spanish_ci NOT NULL,
  `contrasena` varchar(255) COLLATE utf8mb3_spanish_ci NOT NULL,
  `rol` enum('admin','veterinario','recepcionista') COLLATE utf8mb3_spanish_ci DEFAULT 'veterinario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_usuario`, `contrasena`, `rol`) VALUES
(1, 'angelpreuss', '12345', 'admin'),
(2, 'gaby', '1234', 'recepcionista'),
(3, 'doctor', '12345', 'veterinario'),
(4, 'nuevo', 'nuevo', 'veterinario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `veterinarios`
--

CREATE TABLE `veterinarios` (
  `id_veterinario` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb3_spanish_ci NOT NULL,
  `especialidad` varchar(100) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb3_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Volcado de datos para la tabla `veterinarios`
--

INSERT INTO `veterinarios` (`id_veterinario`, `nombre`, `especialidad`, `telefono`, `email`) VALUES
(1, 'Alejandro Magno', 'pediatria', '5533333332', 'oyiye_hola@hotmail.com');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_historial_completo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_historial_completo` (
`nombre_cliente` varchar(100)
,`apellido_primero` varchar(50)
,`apellido_segundo` varchar(50)
,`nombre_mascota` varchar(100)
,`raza` varchar(50)
,`especie` varchar(50)
,`sexo` enum('Macho','Hembra')
,`id_cita` int
,`fecha` datetime
,`motivo` text
,`nombre_veterinario` varchar(100)
,`especialidad` varchar(100)
,`id_tratamiento` int
,`descripcion` text
,`medicamentos` text
,`costo` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_info_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_info_completa` (
`id_cliente` int
,`nombre_cliente` varchar(100)
,`apellido_primero` varchar(50)
,`apellido_segundo` varchar(50)
,`direccion` varchar(200)
,`telefono_cliente` varchar(20)
,`email_cliente` varchar(100)
,`id_mascota` int
,`nombre_mascota` varchar(100)
,`especie` varchar(50)
,`raza` varchar(50)
,`edad` varchar(50)
,`foto` varchar(3000)
,`fecha_nacimiento` date
,`sexo` enum('Macho','Hembra')
,`fk_id_cliente` int
,`id_cita` int
,`fk_id_mascota` int
,`fk_id_veterinario` int
,`fecha_cita` datetime
,`motivo` text
,`id_tratamiento` int
,`fk_id_cita` int
,`descripcion` text
,`medicamentos` text
,`costo` decimal(10,2)
,`id_veterinario` int
,`nombre_veterinario` varchar(100)
,`especialidad` varchar(100)
,`telefono_veterinario` varchar(20)
,`email_veterinario` varchar(100)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_historial_completo`
--
DROP TABLE IF EXISTS `vista_historial_completo`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `vista_historial_completo`  AS SELECT `clientes`.`nombre` AS `nombre_cliente`, `clientes`.`apellido_primero` AS `apellido_primero`, `clientes`.`apellido_segundo` AS `apellido_segundo`, `mascotas`.`nombre` AS `nombre_mascota`, `mascotas`.`raza` AS `raza`, `mascotas`.`especie` AS `especie`, `mascotas`.`sexo` AS `sexo`, `citas`.`id_cita` AS `id_cita`, `citas`.`fecha` AS `fecha`, `citas`.`motivo` AS `motivo`, `veterinarios`.`nombre` AS `nombre_veterinario`, `veterinarios`.`especialidad` AS `especialidad`, `tratamientos`.`id_tratamiento` AS `id_tratamiento`, `tratamientos`.`descripcion` AS `descripcion`, `tratamientos`.`medicamentos` AS `medicamentos`, `tratamientos`.`costo` AS `costo` FROM ((((`clientes` left join `mascotas` on((`mascotas`.`id_cliente` = `clientes`.`id_cliente`))) left join `citas` on((`citas`.`id_mascota` = `mascotas`.`id_mascota`))) left join `veterinarios` on((`citas`.`id_veterinario` = `veterinarios`.`id_veterinario`))) left join `tratamientos` on((`tratamientos`.`id_cita` = `citas`.`id_cita`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_info_completa`
--
DROP TABLE IF EXISTS `vista_info_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `vista_info_completa`  AS SELECT `clientes`.`id_cliente` AS `id_cliente`, `clientes`.`nombre` AS `nombre_cliente`, `clientes`.`apellido_primero` AS `apellido_primero`, `clientes`.`apellido_segundo` AS `apellido_segundo`, `clientes`.`direccion` AS `direccion`, `clientes`.`telefono` AS `telefono_cliente`, `clientes`.`email` AS `email_cliente`, `mascotas`.`id_mascota` AS `id_mascota`, `mascotas`.`nombre` AS `nombre_mascota`, `mascotas`.`especie` AS `especie`, `mascotas`.`raza` AS `raza`, `mascotas`.`edad` AS `edad`, `mascotas`.`foto` AS `foto`, `mascotas`.`fecha_nacimiento` AS `fecha_nacimiento`, `mascotas`.`sexo` AS `sexo`, `mascotas`.`id_cliente` AS `fk_id_cliente`, `citas`.`id_cita` AS `id_cita`, `citas`.`id_mascota` AS `fk_id_mascota`, `citas`.`id_veterinario` AS `fk_id_veterinario`, `citas`.`fecha` AS `fecha_cita`, `citas`.`motivo` AS `motivo`, `tratamientos`.`id_tratamiento` AS `id_tratamiento`, `tratamientos`.`id_cita` AS `fk_id_cita`, `tratamientos`.`descripcion` AS `descripcion`, `tratamientos`.`medicamentos` AS `medicamentos`, `tratamientos`.`costo` AS `costo`, `veterinarios`.`id_veterinario` AS `id_veterinario`, `veterinarios`.`nombre` AS `nombre_veterinario`, `veterinarios`.`especialidad` AS `especialidad`, `veterinarios`.`telefono` AS `telefono_veterinario`, `veterinarios`.`email` AS `email_veterinario` FROM ((((`clientes` left join `mascotas` on((`mascotas`.`id_cliente` = `clientes`.`id_cliente`))) left join `citas` on((`citas`.`id_mascota` = `mascotas`.`id_mascota`))) left join `tratamientos` on((`tratamientos`.`id_cita` = `citas`.`id_cita`))) left join `veterinarios` on((`citas`.`id_veterinario` = `veterinarios`.`id_veterinario`))) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_mascota` (`id_mascota`),
  ADD KEY `id_veterinario` (`id_veterinario`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id_mascota`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  ADD PRIMARY KEY (`id_tratamiento`),
  ADD KEY `id_cita` (`id_cita`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- Indices de la tabla `veterinarios`
--
ALTER TABLE `veterinarios`
  ADD PRIMARY KEY (`id_veterinario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `id_empleado` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id_mascota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  MODIFY `id_tratamiento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `veterinarios`
--
ALTER TABLE `veterinarios`
  MODIFY `id_veterinario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_veterinario`) REFERENCES `veterinarios` (`id_veterinario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD CONSTRAINT `mascotas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tratamientos`
--
ALTER TABLE `tratamientos`
  ADD CONSTRAINT `tratamientos_ibfk_1` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
