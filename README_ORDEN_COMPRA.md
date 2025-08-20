# 🛒 Módulo de Orden de Compra - Golvil

## 📋 Descripción

El módulo de **Orden de Compra** permite gestionar pedidos de productos y telas a proveedores, con funcionalidades completas de CRUD, gestión de imágenes de recibos y cálculo automático de totales.

## 🏗️ Estructura del Módulo

### Archivos Principales:
- **`orden_compra.php`** - Interfaz principal del módulo
- **`assets/js/orden_compra.js`** - Lógica JavaScript del frontend
- **`api/orden_compra.php`** - API REST para operaciones CRUD
- **`database/orden_compra.sql`** - Script SQL para crear tablas

### APIs de Dependencias:
- **`api/clientes.php`** - Lista de clientes activos
- **`api/proveedores.php`** - Lista de proveedores activos
- **`api/productos.php`** - Lista de productos terminados
- **`api/telas.php`** - Lista de telas disponibles

## 🎯 Funcionalidades Principales

### 1. **Gestión de Órdenes**
- ✅ Crear nueva orden de compra
- ✅ Editar orden existente
- ✅ Eliminar orden
- ✅ Visualizar lista de órdenes con DataTables

### 2. **Selección de Entidades**
- ✅ **Cliente**: Select con autocompletado (Select2)
- ✅ **Proveedor**: Select con autocompletado (Select2)
- ✅ **Tipo de Producto**: Selector entre "Producto Terminado" y "Tela"

### 3. **Gestión de Productos**
- ✅ Agregar múltiples productos a la orden
- ✅ Selección dinámica según tipo (producto/tela)
- ✅ Cálculo automático de precios unitarios y subtotales
- ✅ Cálculo automático del total de la orden
- ✅ Eliminar productos individuales

### 4. **Gestión de Imágenes**
- ✅ Subir imagen del recibo (JPG, PNG, GIF)
- ✅ Vista previa de la imagen
- ✅ Validación de tamaño (máximo 5MB)
- ✅ Almacenamiento en `uploads/recibos/`

### 5. **Validaciones**
- ✅ Campos requeridos (cliente, proveedor, productos)
- ✅ Validación de cantidades y precios
- ✅ Validación de archivos de imagen

## 🗄️ Estructura de Base de Datos

### Tabla `orden_compra`
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- cliente_id (INT, FOREIGN KEY)
- proveedor_id (INT, FOREIGN KEY)
- total (DECIMAL(10,2))
- estado (ENUM: pendiente, aprobada, rechazada, completada)
- fecha (TIMESTAMP)
- recibo (VARCHAR(255))
- observaciones (TEXT)
- created_at, updated_at (TIMESTAMP)
```

### Tabla `orden_productos`
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- orden_id (INT, FOREIGN KEY)
- producto_id (INT)
- tipo_producto (ENUM: producto, tela)
- cantidad (INT)
- precio_unitario (DECIMAL(10,2))
- subtotal (DECIMAL(10,2))
- created_at (TIMESTAMP)
```

## 🚀 Instalación

### 1. **Crear Tablas de Base de Datos**
```sql
-- Ejecutar el script SQL
SOURCE database/orden_compra.sql;
```

### 2. **Crear Directorio de Uploads**
```bash
mkdir -p uploads/recibos
chmod 755 uploads/recibos
```

### 3. **Verificar Dependencias**
- ✅ Tabla `clientes` con registros
- ✅ Tabla `proveedores` con registros
- ✅ Tabla `productos` con registros
- ✅ Tabla `telas` con registros

## 📱 Interfaz de Usuario

### **Vista Principal**
- Lista de órdenes en DataTable
- Botón para crear nueva orden
- Acciones de editar/eliminar por orden

### **Modal de Orden**
- **Información Básica**: Cliente y proveedor (con autocompletado)
- **Selector de Tipo**: Botones para elegir entre producto o tela
- **Lista de Productos**: Agregar/eliminar productos dinámicamente
- **Cálculo de Total**: Total automático con botón de recalcular
- **Imagen del Recibo**: Upload con vista previa
- **Observaciones**: Campo de texto para notas adicionales

## 🔧 Tecnologías Utilizadas

### **Frontend**
- **Bootstrap 5** - Framework CSS responsivo
- **DataTables** - Tabla interactiva con paginación y búsqueda
- **Select2** - Selects con autocompletado y búsqueda
- **Font Awesome** - Iconos
- **JavaScript ES6+** - Lógica del frontend

### **Backend**
- **PHP 8+** - Lógica del servidor
- **MySQL** - Base de datos
- **PDO** - Conexión segura a base de datos
- **REST API** - Endpoints para operaciones CRUD

## 📊 Flujo de Trabajo

### **Crear Nueva Orden**
1. Usuario hace clic en "Nueva Orden"
2. Selecciona cliente y proveedor
3. Elige tipo de producto (producto terminado o tela)
4. Agrega productos con cantidades
5. El sistema calcula automáticamente totales
6. Sube imagen del recibo (opcional)
7. Agrega observaciones
8. Guarda la orden

### **Editar Orden**
1. Usuario hace clic en "Editar"
2. Se cargan los datos existentes
3. Modifica la información necesaria
4. Guarda los cambios

### **Eliminar Orden**
1. Usuario hace clic en "Eliminar"
2. Se muestra modal de confirmación
3. Al confirmar, se elimina la orden y sus productos

## 🎨 Personalización

### **Estilos CSS**
- Los estilos están en el archivo `orden_compra.php`
- Clases personalizadas para elementos específicos
- Diseño responsivo para móviles y tablets

### **Configuración de DataTables**
- Idioma en español
- Paginación de 25 registros por página
- Ordenamiento por fecha (más reciente primero)
- Columnas con anchos específicos

## 🔒 Seguridad

### **Autenticación**
- Verificación de sesión activa
- Verificación de permisos de usuario
- Solo usuarios admin/manager pueden acceder

### **Validación de Datos**
- Sanitización de entrada
- Validación de tipos de archivo
- Límites de tamaño de archivo
- Validación de campos requeridos

### **Logs de Actividad**
- Registro de todas las operaciones CRUD
- Trazabilidad de cambios
- Auditoría de acciones de usuario

## 🐛 Solución de Problemas

### **Error: "Tabla no encontrada"**
```sql
-- Ejecutar el script SQL
SOURCE database/orden_compra.sql;
```

### **Error: "Directorio de uploads no existe"**
```bash
mkdir -p uploads/recibos
chmod 755 uploads/recibos
```

### **Error: "Select2 no funciona"**
- Verificar que jQuery esté cargado antes de Select2
- Verificar que los archivos CSS y JS de Select2 estén incluidos

### **Error: "Imagen no se sube"**
- Verificar permisos del directorio `uploads/recibos`
- Verificar límite de tamaño de archivo en PHP
- Verificar que el tipo de archivo sea válido

## 📈 Mejoras Futuras

### **Funcionalidades Adicionales**
- [ ] Estados de aprobación con flujo de trabajo
- [ ] Notificaciones por email
- [ ] Reportes y estadísticas
- [ ] Integración con inventario
- [ ] Historial de cambios
- [ ] Exportación a PDF/Excel

### **Optimizaciones**
- [ ] Paginación del lado del servidor
- [ ] Cache de datos frecuentes
- [ ] Compresión de imágenes
- [ ] Búsqueda avanzada con filtros

## 📞 Soporte

Para soporte técnico o reportar problemas:
1. Verificar logs de error de PHP
2. Verificar logs de MySQL
3. Revisar permisos de archivos y directorios
4. Verificar que todas las dependencias estén instaladas

---

**Nota**: Este módulo requiere que las tablas `clientes`, `proveedores`, `productos` y `telas` existan y tengan datos para funcionar correctamente.
