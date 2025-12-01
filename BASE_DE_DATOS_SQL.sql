-- =====================================================
-- SCRIPT SQL PARA BASE DE DATOS DEL GIMNASIO
-- Sistema de Gestión de Gimnasio - Extreme Body
-- =====================================================

-- Crear base de datos (ajustar nombre según necesidad)
-- CREATE DATABASE IF NOT EXISTS gimnasio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE gimnasio_db;

-- =====================================================
-- TABLA: usuarios (ya existe en Laravel por defecto)
-- =====================================================
-- Esta tabla ya está creada por Laravel, pero aquí está la estructura de referencia

-- =====================================================
-- TABLA: miembros
-- =====================================================
CREATE TABLE IF NOT EXISTS `miembros` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_expiracion` date DEFAULT NULL,
  `estado` enum('activo','inactivo','expirado') NOT NULL DEFAULT 'activo',
  `id_membresia` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `miembros_email_unique` (`email`),
  UNIQUE KEY `miembros_id_membresia_unique` (`id_membresia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA: entrenadores
-- =====================================================
CREATE TABLE IF NOT EXISTS `entrenadores` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `especialidades` json DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `estado` enum('disponible','en_clase','fuera_de_turno') NOT NULL DEFAULT 'disponible',
  `foto` varchar(255) DEFAULT NULL,
  `biografia` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `entrenadores_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA: clases
-- =====================================================
CREATE TABLE IF NOT EXISTS `clases` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `entrenador_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dia_semana` varchar(255) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `capacidad_maxima` int(11) NOT NULL DEFAULT 20,
  `capacidad_actual` int(11) NOT NULL DEFAULT 0,
  `tipo` varchar(255) DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clases_entrenador_id_foreign` (`entrenador_id`),
  CONSTRAINT `clases_entrenador_id_foreign` FOREIGN KEY (`entrenador_id`) REFERENCES `entrenadores` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA: contactos
-- =====================================================
CREATE TABLE IF NOT EXISTS `contactos` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA: inscripciones
-- =====================================================
CREATE TABLE IF NOT EXISTS `inscripciones` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `miembro_id` bigint(20) UNSIGNED NOT NULL,
  `clase_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_inscripcion` date NOT NULL,
  `estado` enum('activa','cancelada','completada') NOT NULL DEFAULT 'activa',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inscripciones_miembro_id_clase_id_fecha_inscripcion_unique` (`miembro_id`,`clase_id`,`fecha_inscripcion`),
  KEY `inscripciones_clase_id_foreign` (`clase_id`),
  CONSTRAINT `inscripciones_miembro_id_foreign` FOREIGN KEY (`miembro_id`) REFERENCES `miembros` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inscripciones_clase_id_foreign` FOREIGN KEY (`clase_id`) REFERENCES `clases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- DATOS DE EJEMPLO (OPCIONAL)
-- =====================================================

-- Insertar entrenadores de ejemplo
INSERT INTO `entrenadores` (`nombre`, `email`, `telefono`, `especialidades`, `fecha_ingreso`, `estado`, `biografia`, `created_at`, `updated_at`) VALUES
('Anna Lee', 'annalee@greengym.com', '(123) 456-7890', '["Yoga", "Pilates"]', '2021-02-15', 'disponible', 'Instructora certificada de Yoga y Pilates con más de 10 años de experiencia.', NOW(), NOW()),
('Mark Johnson', 'mark.j@greengym.com', '(234) 567-8901', '["HIIT", "Fuerza"]', '2020-05-10', 'disponible', 'Especialista en entrenamiento de alta intensidad y fuerza.', NOW(), NOW()),
('Chloe Davis', 'chloedavis@greengym.com', '(345) 678-9012', '["Spinning", "Cardio"]', '2022-08-22', 'disponible', 'Instructora de ciclismo indoor y entrenamiento cardiovascular.', NOW(), NOW()),
('Mike Ross', 'mike.r@greengym.com', '(456) 789-0123', '["CrossFit", "Levantamiento"]', '2019-11-01', 'disponible', 'Entrenador certificado de CrossFit y levantamiento de pesas.', NOW(), NOW());

-- Insertar clases de ejemplo
INSERT INTO `clases` (`nombre`, `descripcion`, `entrenador_id`, `dia_semana`, `hora_inicio`, `hora_fin`, `capacidad_maxima`, `capacidad_actual`, `tipo`, `activa`, `created_at`, `updated_at`) VALUES
('Yoga Flow', 'Clase de yoga vinyasa flow para todos los niveles', 1, 'Martes', '09:00:00', '10:00:00', 20, 18, 'Yoga', 1, NOW(), NOW()),
('HIIT Circuito', 'Entrenamiento de alta intensidad por intervalos', 2, 'Martes', '11:00:00', '11:45:00', 15, 15, 'HIIT', 1, NOW(), NOW()),
('Spinning', 'Ciclismo indoor con música energética', 3, 'Martes', '13:00:00', '13:50:00', 25, 20, 'Spinning', 1, NOW(), NOW()),
('CrossFit', 'Entrenamiento funcional de alta intensidad', 4, 'Martes', '17:30:00', '18:30:00', 12, 12, 'CrossFit', 1, NOW(), NOW()),
('Pilates Reformer', 'Pilates con máquina reformer', 1, 'Miércoles', '08:00:00', '09:00:00', 10, 8, 'Pilates', 1, NOW(), NOW());

-- Insertar miembros de ejemplo
INSERT INTO `miembros` (`nombre`, `email`, `telefono`, `fecha_ingreso`, `fecha_expiracion`, `estado`, `id_membresia`, `created_at`, `updated_at`) VALUES
('Elena Rodriguez', 'elena.r@example.com', '(555) 123-4567', '2023-03-15', '2025-03-15', 'activo', 'GG-84321', NOW(), NOW()),
('Carlos Mendez', 'carlos.m@example.com', '(555) 234-5678', '2023-01-20', '2024-01-20', 'activo', 'GG-91234', NOW(), NOW()),
('Sofia Martinez', 'sofia.m@example.com', '(555) 345-6789', '2022-11-10', '2024-11-10', 'activo', 'GG-75643', NOW(), NOW());

-- =====================================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- =====================================================

-- Índice para búsquedas por estado en miembros
CREATE INDEX `idx_miembros_estado` ON `miembros` (`estado`);

-- Índice para búsquedas por fecha en miembros
CREATE INDEX `idx_miembros_fecha_ingreso` ON `miembros` (`fecha_ingreso`);

-- Índice para búsquedas por tipo en clases
CREATE INDEX `idx_clases_tipo` ON `clases` (`tipo`);

-- Índice para búsquedas por día y hora en clases
CREATE INDEX `idx_clases_dia_hora` ON `clases` (`dia_semana`, `hora_inicio`);

-- Índice para búsquedas por estado en entrenadores
CREATE INDEX `idx_entrenadores_estado` ON `entrenadores` (`estado`);

-- Índice para contactos no leídos
CREATE INDEX `idx_contactos_leido` ON `contactos` (`leido`);

-- =====================================================
-- VISTAS ÚTILES (OPCIONAL)
-- =====================================================

-- Vista de miembros activos
CREATE OR REPLACE VIEW `vista_miembros_activos` AS
SELECT * FROM `miembros`
WHERE `estado` = 'activo' 
AND (`fecha_expiracion` IS NULL OR `fecha_expiracion` >= CURDATE());

-- Vista de clases con cupos disponibles
CREATE OR REPLACE VIEW `vista_clases_disponibles` AS
SELECT 
    c.*,
    e.nombre AS entrenador_nombre,
    (c.capacidad_maxima - c.capacidad_actual) AS cupos_disponibles
FROM `clases` c
LEFT JOIN `entrenadores` e ON c.entrenador_id = e.id
WHERE c.activa = 1
AND c.capacidad_actual < c.capacidad_maxima;

-- Vista de inscripciones con detalles
CREATE OR REPLACE VIEW `vista_inscripciones_detalle` AS
SELECT 
    i.*,
    m.nombre AS miembro_nombre,
    m.email AS miembro_email,
    c.nombre AS clase_nombre,
    c.dia_semana,
    c.hora_inicio,
    c.hora_fin
FROM `inscripciones` i
INNER JOIN `miembros` m ON i.miembro_id = m.id
INNER JOIN `clases` c ON i.clase_id = c.id;

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS ÚTILES (OPCIONAL)
-- =====================================================

-- Procedimiento para actualizar capacidad actual de una clase
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS `actualizar_capacidad_clase`(IN clase_id INT)
BEGIN
    UPDATE `clases` 
    SET `capacidad_actual` = (
        SELECT COUNT(*) 
        FROM `inscripciones` 
        WHERE `clase_id` = clase_id 
        AND `estado` = 'activa'
        AND `fecha_inscripcion` >= CURDATE()
    )
    WHERE `id` = clase_id;
END //
DELIMITER ;

-- Procedimiento para marcar miembros expirados
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS `marcar_miembros_expirados`()
BEGIN
    UPDATE `miembros`
    SET `estado` = 'expirado'
    WHERE `fecha_expiracion` < CURDATE()
    AND `estado` = 'activo';
END //
DELIMITER ;

-- =====================================================
-- TRIGGERS (OPCIONAL)
-- =====================================================

-- Trigger para actualizar capacidad cuando se crea una inscripción
DELIMITER //
CREATE TRIGGER IF NOT EXISTS `trg_inscripcion_insert` 
AFTER INSERT ON `inscripciones`
FOR EACH ROW
BEGIN
    UPDATE `clases` 
    SET `capacidad_actual` = `capacidad_actual` + 1
    WHERE `id` = NEW.clase_id;
END //
DELIMITER ;

-- Trigger para actualizar capacidad cuando se elimina una inscripción
DELIMITER //
CREATE TRIGGER IF NOT EXISTS `trg_inscripcion_delete` 
AFTER DELETE ON `inscripciones`
FOR EACH ROW
BEGIN
    UPDATE `clases` 
    SET `capacidad_actual` = GREATEST(0, `capacidad_actual` - 1)
    WHERE `id` = OLD.clase_id;
END //
DELIMITER ;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================

-- NOTAS:
-- 1. Este script crea todas las tablas necesarias para el sistema
-- 2. Incluye datos de ejemplo para pruebas
-- 3. Incluye índices para optimizar consultas
-- 4. Incluye vistas útiles para reportes
-- 5. Incluye procedimientos almacenados y triggers opcionales
-- 6. Ajusta los nombres de base de datos según tu configuración
-- 7. Ejecuta este script después de configurar tu base de datos en Laravel




