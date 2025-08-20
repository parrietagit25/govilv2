-- Script para crear las tablas de Orden de Compra - ADAPTADO A ESTRUCTURA ACTUAL
-- Ejecutar este script en MySQL para crear las tablas necesarias

USE golvil_db;

-- Tabla principal de órdenes de compra
CREATE TABLE IF NOT EXISTS orden_compra (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    proveedor_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado ENUM('pendiente', 'aprobada', 'rechazada', 'completada') DEFAULT 'pendiente',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    recibo VARCHAR(255) DEFAULT NULL,
    observaciones TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE RESTRICT,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE RESTRICT,
    INDEX idx_cliente_id (cliente_id),
    INDEX idx_proveedor_id (proveedor_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabla de productos de la orden (unificada para productos y telas)
CREATE TABLE IF NOT EXISTS orden_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orden_id INT NOT NULL,
    producto_id INT NOT NULL,
    tipo_producto ENUM('producto', 'tela') NOT NULL DEFAULT 'producto',
    talla VARCHAR(10) DEFAULT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (orden_id) REFERENCES orden_compra(id) ON DELETE CASCADE,
    INDEX idx_orden_id (orden_id),
    INDEX idx_producto_id (producto_id),
    INDEX idx_tipo_producto (tipo_producto),
    INDEX idx_talla (talla)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insertar algunos datos de ejemplo para órdenes de compra
INSERT INTO orden_compra (cliente_id, proveedor_id, total, estado, observaciones) VALUES 
(1, 1, 1500.00, 'pendiente', 'Orden de prueba para productos textiles'),
(2, 1, 2300.50, 'aprobada', 'Pedido de telas para confección'),
(3, 1, 890.75, 'completada', 'Productos terminados para venta');

-- Insertar productos de ejemplo para las órdenes
INSERT INTO orden_productos (orden_id, producto_id, tipo_producto, cantidad, precio_unitario, subtotal) VALUES 
(1, 3, 'producto', 2, 450.00, 900.00),  -- Pantalon Corto
(1, 3, 'tela', 10, 60.00, 600.00),      -- Tela Oxford
(2, 4, 'tela', 15, 85.50, 1282.50),     -- Tela Drill
(2, 5, 'producto', 3, 339.33, 1018.00), -- Faldas de Cuadros
(3, 6, 'producto', 1, 890.75, 890.75);  -- Faldas Plizadas

-- Comentarios sobre la estructura
-- 
-- La tabla orden_compra almacena la información principal de cada orden:
-- - cliente_id: Referencia al cliente (escuela) que solicita la orden
-- - proveedor_id: Referencia al proveedor que surtirá la orden
-- - total: Suma total de todos los productos de la orden
-- - estado: Estado actual de la orden (pendiente, aprobada, rechazada, completada)
-- - fecha: Fecha de creación de la orden
-- - recibo: Nombre del archivo de imagen del recibo (opcional)
-- - observaciones: Notas adicionales sobre la orden
--
-- La tabla orden_productos almacena los productos individuales de cada orden:
-- - orden_id: Referencia a la orden principal
-- - producto_id: ID del producto o tela (referencia a tabla productos o telas)
-- - tipo_producto: Indica si es 'producto' terminado o 'tela'
-- - cantidad: Cantidad solicitada
-- - precio_unitario: Precio por unidad
-- - subtotal: Cantidad * precio_unitario
--
-- Las relaciones están configuradas para mantener integridad referencial:
-- - Al eliminar una orden, se eliminan automáticamente sus productos
-- - No se puede eliminar un cliente o proveedor si tiene órdenes activas
