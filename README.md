# 🚀 Golvil - Sistema de Gestión Web

**Golvil** es una aplicación web moderna desarrollada en PHP con MySQL, Bootstrap 5 y JavaScript ES6+, diseñada para proporcionar una plataforma robusta de gestión de usuarios y administración del sistema.

## ✨ Características Principales

### 🔐 Sistema de Autenticación
- **Login seguro** con validación de credenciales
- **Gestión de sesiones** con tokens únicos
- **Protección CSRF** para formularios
- **Logs de acceso** para auditoría
- **Roles de usuario** (Admin, Usuario)

### 📊 Dashboard Principal
- **Estadísticas en tiempo real** de usuarios
- **Actividad reciente** del sistema
- **Métricas clave** de rendimiento
- **Interfaz responsive** y moderna

### 👥 Gestión de Usuarios
- **CRUD completo** (Crear, Leer, Actualizar, Eliminar)
- **Tabla DataTables** con paginación, búsqueda y ordenamiento
- **Modales interactivos** para operaciones
- **Validación en tiempo real** de formularios
- **API REST** para operaciones AJAX

### 🔑 Generador de Contraseñas
- **Generación automática** de contraseñas seguras
- **Configuración personalizable** (longitud, tipos de caracteres)
- **Análisis de fortaleza** con puntuación y recomendaciones
- **Copia al portapapeles** con un clic
- **Interfaz intuitiva** y visual

### 🎨 Interfaz de Usuario
- **Diseño modular** con componentes reutilizables
- **Sidebar colapsible** para navegación
- **Header y footer** consistentes
- **Responsive design** para todos los dispositivos
- **Tema moderno** con gradientes y sombras

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 8.2+ con PDO para base de datos
- **Base de Datos**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Framework CSS**: Bootstrap 5.3+
- **Librerías JS**: DataTables, Font Awesome
- **Servidor Web**: Apache 2.4+ / Nginx

## 📋 Requisitos del Sistema

- **PHP**: 7.4 o superior
- **Extensiones PHP**: PDO, PDO_MySQL, OpenSSL, JSON
- **MySQL**: 5.7 o superior
- **Servidor Web**: Apache 2.4+ o Nginx
- **Navegador**: Chrome, Firefox, Safari, Edge (versiones modernas)

## 🚀 Instalación

### Opción 1: Instalación Automática (Recomendada)

1. **Clonar/Descargar** el proyecto en tu servidor web
2. **Acceder** a `http://tu-dominio/govilv2/install.php`
3. **Completar** el formulario de configuración de base de datos
4. **Ejecutar** la instalación automática
5. **Acceder** al sistema con las credenciales por defecto

### Opción 2: Instalación Manual

1. **Crear** la base de datos `golvil_db`
2. **Ejecutar** el script SQL en `database/schema.sql`
3. **Configurar** `config/database.php` con tus credenciales
4. **Configurar** el servidor web para apuntar al directorio

### Credenciales por Defecto

- **Usuario**: `admin`
- **Contraseña**: `admin123`

⚠️ **Importante**: Cambia la contraseña del administrador después de la primera instalación.

## 📁 Estructura del Proyecto

```
govilv2/
├── api/                    # APIs REST para operaciones AJAX
├── assets/                 # Archivos estáticos (CSS, JS, imágenes)
├── auth/                   # Sistema de autenticación
├── config/                 # Configuración del sistema
├── database/               # Scripts de base de datos
├── includes/               # Componentes reutilizables
├── img/                    # Imágenes del sistema
├── index.php              # Página de login
├── main.php               # Dashboard principal
├── usuarios.php           # Gestión de usuarios
├── password_generator.php # Generador de contraseñas
├── install.php            # Script de instalación
└── README.md              # Este archivo
```

## 🔧 Configuración

### Base de Datos
El sistema utiliza PDO para conexiones seguras a MySQL. Las configuraciones se encuentran en `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'golvil_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Seguridad
- **Hashing de contraseñas**: Bcrypt con costo 12
- **Protección CSRF**: Tokens únicos por sesión
- **Sanitización de entrada**: Limpieza automática de datos
- **Logs de auditoría**: Registro de todas las operaciones

## 📱 Uso del Sistema

### 1. Acceso al Sistema
- Navegar a la URL del proyecto
- Ingresar credenciales de usuario
- El sistema redirige al dashboard principal

### 2. Dashboard
- **Vista general** de estadísticas del sistema
- **Navegación rápida** a módulos principales
- **Información de sesión** del usuario actual

### 3. Gestión de Usuarios
- **Listar usuarios** en tabla DataTables
- **Crear usuarios** con modal de registro
- **Editar información** de usuarios existentes
- **Eliminar usuarios** con confirmación

### 4. Generador de Contraseñas
- **Configurar parámetros** (longitud, tipos de caracteres)
- **Generar contraseñas** seguras automáticamente
- **Evaluar fortaleza** con análisis detallado
- **Copiar al portapapeles** para uso inmediato

## 🔒 Seguridad

### Autenticación
- **Sesiones seguras** con tokens únicos
- **Timeout automático** de sesiones inactivas
- **Logs de acceso** para auditoría
- **Protección contra** ataques de fuerza bruta

### Autorización
- **Sistema de roles** (Admin, Usuario)
- **Control de acceso** basado en permisos
- **Validación de formularios** en servidor y cliente
- **Sanitización automática** de datos de entrada

## 🐛 Solución de Problemas

### Error 500 (Internal Server Error)
1. **Verificar** que PHP tenga permisos de escritura
2. **Revisar** logs de error del servidor web
3. **Confirmar** que las extensiones PHP estén habilitadas
4. **Verificar** la configuración de la base de datos

### Problemas de Conexión a Base de Datos
1. **Confirmar** que MySQL esté ejecutándose
2. **Verificar** credenciales en `config/database.php`
3. **Comprobar** que la base de datos exista
4. **Revisar** permisos del usuario de MySQL

### Problemas de Rendimiento
1. **Optimizar** consultas de base de datos
2. **Habilitar** caché del navegador
3. **Comprimir** archivos CSS y JavaScript
4. **Optimizar** imágenes del sistema

## 📞 Soporte

Para soporte técnico o reportar problemas:

1. **Revisar** la documentación del sistema
2. **Verificar** los logs de error
3. **Consultar** la sección de solución de problemas
4. **Contactar** al equipo de desarrollo

## 🔄 Actualizaciones

### Versión 1.0.0
- ✅ Sistema de autenticación completo
- ✅ Dashboard principal funcional
- ✅ Gestión de usuarios con CRUD
- ✅ Generador de contraseñas
- ✅ Interfaz responsive y moderna
- ✅ API REST para operaciones AJAX
- ✅ Sistema de roles y permisos
- ✅ Logs de auditoría y seguridad

## 📄 Licencia

Este proyecto está desarrollado para uso interno y educativo. Todos los derechos reservados.

---

**Desarrollado con ❤️ para Golvil**
