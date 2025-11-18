-- Actualización de la base de datos cosmeticos para TicketXPress
-- Ejecuta este archivo para adaptar la BD a tu proyecto

USE `cosmeticos`;

-- 1. Crear tabla evento si no existe
CREATE TABLE IF NOT EXISTS `evento` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `ubicacion` varchar(200) NOT NULL,
  `fecha_evento` date NOT NULL,
  `hora` time NOT NULL,
  `descripcion` text,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 2. Crear tabla servicios si no existe
CREATE TABLE IF NOT EXISTS `servicios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `servicios_adicionales` varchar(200) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `caracteristicas` text,
  `precio` decimal(10,2) NOT NULL,
  `detalle` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 3. Crear tabla atencion si no existe
CREATE TABLE IF NOT EXISTS `atencion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `id_evento` int NOT NULL,
  `mensaje` text NOT NULL,
  `captcha` varchar(10) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_atencion_evento` (`id_evento`),
  CONSTRAINT `fk_atencion_evento` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 4. Crear tabla vender si no existe
CREATE TABLE IF NOT EXISTS `vender` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `evento_mensaje` text NOT NULL,
  `estado` enum('pendiente','aceptado','rechazado') NOT NULL DEFAULT 'pendiente',
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_vender_cliente` (`id_usuario`),
  CONSTRAINT `fk_vender_cliente` FOREIGN KEY (`id_usuario`) REFERENCES `cliente` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 5. Crear nueva tabla carrito_eventos (para no perder los datos del carrito de productos)
CREATE TABLE IF NOT EXISTS `carrito_eventos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_evento` int NOT NULL,
  `id_servicio` int DEFAULT NULL,
  `cantidad` int NOT NULL DEFAULT 1,
  `fecha_agregado` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_carrito_eventos_cliente` (`id_usuario`),
  KEY `fk_carrito_eventos_evento` (`id_evento`),
  KEY `fk_carrito_eventos_servicio` (`id_servicio`),
  CONSTRAINT `fk_carrito_eventos_cliente` FOREIGN KEY (`id_usuario`) REFERENCES `cliente` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_carrito_eventos_evento` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_carrito_eventos_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 6. Insertar algunos eventos de prueba
INSERT INTO `evento` (`titulo`, `precio`, `imagen`, `ubicacion`, `fecha_evento`, `hora`, `descripcion`, `estado`) VALUES
('Concierto Rock en Vivo', 150.00, 'concierto_rock.jpg', 'Estadio Nacional, Lima', '2025-12-15', '20:00:00', 'El mejor concierto de rock del año', 'activo'),
('Festival de Música Electrónica', 200.00, 'festival_edm.jpg', 'Costa Verde, Lima', '2025-12-20', '18:00:00', 'Festival de música electrónica con los mejores DJs', 'activo'),
('Teatro: Romeo y Julieta', 80.00, 'teatro_romeo.jpg', 'Teatro Municipal, Lima', '2025-12-10', '19:00:00', 'Obra clásica de Shakespeare', 'activo');

-- 7. Insertar algunos servicios de prueba
INSERT INTO `servicios` (`servicios_adicionales`, `img`, `caracteristicas`, `precio`, `detalle`) VALUES
('Acceso VIP', 'vip.jpg', 'Área exclusiva con mejor vista', 100.00, 'Incluye acceso a zona VIP con asientos preferenciales'),
('Estacionamiento', 'parking.jpg', 'Estacionamiento seguro', 20.00, 'Espacio reservado en parqueadero oficial del evento'),
('Paquete de Bebidas', 'bebidas.jpg', '3 bebidas incluidas', 30.00, 'Incluye 3 bebidas de tu elección durante el evento'),
('Meet & Greet', 'meet.jpg', 'Conoce a los artistas', 250.00, 'Sesión exclusiva con los artistas antes del show');

COMMIT;
