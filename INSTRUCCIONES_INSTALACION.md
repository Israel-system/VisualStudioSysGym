# Instrucciones de Instalación y Configuración

## 📋 Pasos para Configurar el Sistema

### 1. Configurar Base de Datos

#### Opción A: Usar Migraciones de Laravel (Recomendado)
```bash
# 1. Configurar .env con tus datos de base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña

# 2. Ejecutar migraciones
php artisan migrate

# 3. (Opcional) Ejecutar seeder con datos de ejemplo
php artisan db:seed
```

#### Opción B: Usar el Script SQL Directo
```bash
# 1. Crear la base de datos en MySQL
CREATE DATABASE nombre_de_tu_base_de_datos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 2. Importar el archivo SQL
mysql -u tu_usuario -p nombre_de_tu_base_de_datos < BASE_DE_DATOS_SQL.sql

# O desde phpMyAdmin:
# - Seleccionar la base de datos
# - Ir a "Importar"
# - Seleccionar el archivo BASE_DE_DATOS_SQL.sql
# - Ejecutar
```

### 2. Configurar Autenticación

```bash
# Instalar Laravel Breeze (recomendado para proyectos simples)
composer require laravel/breeze --dev
php artisan breeze:install
npm install && npm run build
php artisan migrate

# O usar Laravel Jetstream (para proyectos más complejos)
composer require laravel/jetstream
php artisan jetstream:install livewire
npm install && npm run build
php artisan migrate
```

### 3. Verificar Configuración

```bash
# Limpiar caché
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Verificar rutas
php artisan route:list

# Verificar que no hay errores
php artisan about
```

### 4. Crear Usuario Administrador

```bash
# Usar Tinker
php artisan tinker

# En Tinker, ejecutar:
User::create([
    'name' => 'Administrador',
    'email' => 'admin@gimnasio.com',
    'password' => Hash::make('password123'),
]);
```

### 5. Probar el Sistema

1. **Acceder al sistema:**
   - URL: `http://localhost/MiProyecto/public`
   - Login: `admin@gimnasio.com`
   - Password: `password123`

2. **Probar funcionalidades:**
   - ✅ Navegar por las páginas públicas
   - ✅ Enviar formulario de contacto
   - ✅ Acceder al panel de administración
   - ✅ Crear/editar/eliminar miembros
   - ✅ Crear/editar/eliminar clases
   - ✅ Crear/editar/eliminar entrenadores

---

## 🔧 Configuración Adicional

### Variables de Entorno (.env)

```env
APP_NAME="Extreme Body Gym"
APP_ENV=local
APP_KEY=base64:... (generar con php artisan key:generate)
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gimnasio_db
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@gimnasio.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Permisos de Storage

```bash
# En Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# En Windows (XAMPP), generalmente no es necesario
```

---

## 📝 Notas Importantes

1. **Base de Datos:**
   - El script SQL incluye datos de ejemplo
   - Las migraciones crean las tablas vacías
   - Puedes usar cualquiera de los dos métodos

2. **Autenticación:**
   - Las rutas de admin están protegidas con middleware `auth`
   - Necesitas tener usuarios en la tabla `users`
   - El sistema usa la autenticación estándar de Laravel

3. **Rutas:**
   - Todas las rutas están configuradas en `routes/web.php`
   - Las rutas de admin requieren autenticación
   - Las rutas públicas no requieren login

4. **Modelos:**
   - Todos los modelos tienen relaciones configuradas
   - Los métodos helper están implementados
   - Las validaciones están en los controladores

---

## 🐛 Solución de Problemas

### Error: "Table doesn't exist"
```bash
# Ejecutar migraciones
php artisan migrate
```

### Error: "Class not found"
```bash
# Limpiar caché y regenerar autoload
composer dump-autoload
php artisan config:clear
```

### Error: "Route not found"
```bash
# Limpiar caché de rutas
php artisan route:clear
php artisan route:cache
```

### Error de conexión a base de datos
- Verificar credenciales en `.env`
- Verificar que MySQL esté corriendo
- Verificar que la base de datos exista

---

## ✅ Checklist de Instalación

- [ ] Base de datos creada
- [ ] Migraciones ejecutadas o SQL importado
- [ ] Archivo `.env` configurado
- [ ] Autenticación configurada (Breeze/Jetstream)
- [ ] Usuario administrador creado
- [ ] Permisos de storage configurados
- [ ] Caché limpiado
- [ ] Sistema probado y funcionando

---

**¡Listo para usar!** 🎉




