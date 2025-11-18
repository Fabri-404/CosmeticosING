-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 18-11-2025 a las 02:07:31
-- Versión del servidor: 8.4.3
-- Versión de PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cosmeticos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int NOT NULL,
  `id_cliente` int NOT NULL,
  `id_producto` int DEFAULT NULL,
  `id_servicio` int DEFAULT NULL,
  `cantidad` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`id`, `id_cliente`, `id_producto`, `id_servicio`, `cantidad`) VALUES
(1, 1, 1, 1, 5),
(2, 2, 2, 3, 3),
(3, 3, 3, 5, 3),
(4, 10, 4, 6, 2),
(5, 10, 5, 2, 1),
(6, 10, 3, 5, 2),
(9, 10, 1, NULL, 1),
(10, 10, 2, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id` int NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `rol` enum('admin','cliente') DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id`, `nombre`, `apellido`, `email`, `password`, `rol`) VALUES
(1, 'Juan', 'Pérez', 'juan.perez@example.com', 'password123', 'cliente'),
(2, 'Ana', 'García', 'ana.garcia@example.com', 'password123', 'admin'),
(3, 'Carlos', 'López', 'carlos.lopez@example.com', 'password123', 'cliente'),
(4, 'María', 'Rodríguez', 'maria.rodriguez@example.com', 'password123', 'cliente'),
(5, 'Luis', 'Martínez', 'luis.martinez@example.com', 'password123', 'cliente'),
(6, 'Fabricio', 'Poma', 'fab.oliver.e@gmail.com', '$2y$10$G498Sa.ynfg97jgdYLhLY.pGGqk6.hUNDP9kso7vYO0gCP8gbpMXC', 'cliente'),
(7, 'Pepe', 'Poma', 'Pepe@admin.com', '$2y$10$LeriVhlBYgZ7QADN8aO8guWJAb1JFdJUc5Kp.lbsADiLl41GuLSv6', 'admin'),
(8, 'Pepe', 'Grillo', 'Grillo@admin.com', '$2y$10$mCEzB3HGHdaByNFTKC2wE.JGDIXXytiFUJ8axhjRgZBLAuExNqjKi', 'admin'),
(9, 'Wily', 'Wonka', 'wilywonka123@admin.com', '$2y$10$wHEJxW95PVUeWSn2ZnaMee8HNXQv79vdMFCVSCvJOimuIxEKVLwBy', 'admin'),
(10, 'Jeraldine', 'Jimenes', 'jeral@gmail.com', '$2y$10$gzCkUQZCErLyKVxs1LuwVO0TyFDYFf61ieyovhLHWoSy8fPKOnvC6', 'cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consulta`
--

CREATE TABLE `consulta` (
  `id` int NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_producto` int DEFAULT NULL,
  `mensaje` text NOT NULL,
  `captcha` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `consulta`
--

INSERT INTO `consulta` (`id`, `nombre`, `apellido`, `email`, `id_producto`, `mensaje`, `captcha`) VALUES
(1, 'Fabricio', 'Echeverría', 'fabricio.echeverria@example.com', 1, '¿Este producto es apto para piel sensible?', 'ABC123'),
(2, 'Marcela', 'Choque', 'marcela.choque@example.com', 2, '¿Hay descuentos para compras al por mayor?', 'DEF456'),
(3, 'Hernán', 'Cárdenas', 'hernan.cardenas@example.com', 3, '¿Cada cuánto tiempo hay reposición de stock?', 'GHI789'),
(4, 'Susana', 'Ramos', 'susana.ramos@example.com', 4, '¿Se puede combinar con otros productos de la línea?', 'JKL012'),
(5, 'Carlos', 'Lopez', 'carlos.lopez@example.com', 5, '¿Este producto contiene ingredientes naturales?', 'MNO345'),
(6, 'Fabr', 'Poma', 'fab.oliver.e@gmail.com', 2, 'Tuve un problema con la compra', '61edfb'),
(7, 'Fabricio', 'Poma', 'fab.oliver.e@gmail.com', 2, 'Consulta rápida', 'qqq');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id` int NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `nombre_producto` varchar(100) NOT NULL,
  `categoria` varchar(150) NOT NULL,
  `fecha_lanzamiento` date NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id`, `imagen`, `nombre_producto`, `categoria`, `fecha_lanzamiento`, `precio`) VALUES
(1, '1.png', 'Crema Facial Hidratante', 'Cuidado Facial', '2024-10-25', 150.00),
(2, '2.png', 'Labial Matte', 'Maquillaje', '2025-01-24', 20.00),
(3, '3.png', 'Perfume Floral', 'Perfumería', '2024-08-14', 50.00),
(4, '4.png', 'Sérum Antiarrugas', 'Cuidado Facial', '2024-09-20', 120.00),
(5, '5.png', 'Mascarilla Capilar', 'Cuidado Capilar', '2024-11-30', 30.00),
(6, 'eve1.jpg', 'Exfoliante Corporal', 'Cuidado Corporal', '2024-11-15', 12.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id` int NOT NULL,
  `nombre_proveedor` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `id_producto` int NOT NULL,
  `mensaje_producto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id`, `nombre_proveedor`, `email`, `telefono`, `id_producto`, `mensaje_producto`) VALUES
(1, 'Juan Pérez', 'juan.perez@example.com', '789456123', 1, 'Nuevo lanzamiento de crema facial hidratante'),
(2, 'Ana García', 'ana.garcia@example.com', '789456124', 2, 'Labiales matte disponibles en stock'),
(3, 'Carlos López', 'carlos.lopez@example.com', '789456125', 3, 'Perfumes florales de edición limitada'),
(4, 'María Rodríguez', 'maria.rodriguez@example.com', '789456126', 4, 'Sérums antiarrugas disponibles'),
(5, 'Luis Martínez', 'luis.martinez@example.com', '789456127', 5, 'Mascarillas capilares en promoción');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_adicional`
--

CREATE TABLE `servicio_adicional` (
  `id` int NOT NULL,
  `codigo_producto` int NOT NULL,
  `servicio` varchar(150) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `caracteristicas` text,
  `precio` decimal(10,2) NOT NULL DEFAULT '0.00',
  `detalle` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `servicio_adicional`
--

INSERT INTO `servicio_adicional` (`id`, `codigo_producto`, `servicio`, `img`, `caracteristicas`, `precio`, `detalle`) VALUES
(1, 1, 'Envío Express', 'img_vip.jpg', 'Entrega rápida y segura', 15.00, 'Entrega en 24 horas con seguimiento'),
(2, 1, 'Envoltorio de regalo', 'img_estacionamiento.jpg', 'Presentación especial para regalo', 5.00, 'Incluye caja y cinta decorativa'),
(3, 2, 'Muestras Gratis', 'img_recuerdos.jpg', 'Incluye muestras de otros productos', 0.00, 'Recibe productos adicionales para probar en casa'),
(4, 3, 'Asesoría Personal', 'img_guia.jpg', 'Guía de uso del producto', 10.00, 'Incluye recomendaciones personalizadas de uso'),
(5, 4, 'Traducción de instrucciones', 'img_traductor.jpg', 'Instrucciones en varios idiomas', 8.00, 'Manual de uso traducido y adaptado a tu idioma'),
(6, 5, 'Acceso a tutoriales', 'img_sala_privada.jpg', 'Tutoriales de uso del producto', 20.00, 'Acceso a videos y guías para sacar máximo provecho');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_servicio` (`id_servicio`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `consulta`
--
ALTER TABLE `consulta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `servicio_adicional`
--
ALTER TABLE `servicio_adicional`
  ADD PRIMARY KEY (`id`),
  ADD KEY `codigo_producto` (`codigo_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `consulta`
--
ALTER TABLE `consulta`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `servicio_adicional`
--
ALTER TABLE `servicio_adicional`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id`),
  ADD CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`),
  ADD CONSTRAINT `carrito_ibfk_3` FOREIGN KEY (`id_servicio`) REFERENCES `servicio_adicional` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `consulta`
--
ALTER TABLE `consulta`
  ADD CONSTRAINT `consulta_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`);

--
-- Filtros para la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD CONSTRAINT `proveedor_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id`);

--
-- Filtros para la tabla `servicio_adicional`
--
ALTER TABLE `servicio_adicional`
  ADD CONSTRAINT `servicio_adicional_ibfk_1` FOREIGN KEY (`codigo_producto`) REFERENCES `producto` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
