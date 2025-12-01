-- =====================================================
-- ACTUALIZACIÓN SQL PARA AGREGAR CAMPO ROLE A USERS
-- =====================================================
-- Este script agrega el campo 'role' a la tabla users existente
-- Ejecutar este script si ya tienes la tabla users creada

-- Agregar columna role a la tabla users
ALTER TABLE `users` 
ADD COLUMN `role` ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente' AFTER `email`;

-- Crear un usuario administrador de ejemplo (opcional)
-- Cambiar el email y password según necesites
INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`, `updated_at`) 
VALUES (
    'Administrador',
    'admin@gimnasio.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'admin',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE `role` = 'admin';

-- Actualizar usuarios existentes a cliente si no tienen rol
UPDATE `users` SET `role` = 'cliente' WHERE `role` IS NULL OR `role` = '';

-- =====================================================
-- NOTAS:
-- 1. El password hash es para la contraseña "password"
-- 2. Puedes generar un nuevo hash con: php artisan tinker -> Hash::make('tu_password')
-- 3. Ajusta el email del administrador según necesites
-- =====================================================




