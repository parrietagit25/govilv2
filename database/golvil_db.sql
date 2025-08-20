-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-08-2025 a las 07:43:56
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
-- Base de datos: `golvil_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `fecha_log` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `telefono`, `direccion`, `email`, `descripcion`, `status`, `fecha_log`) VALUES
(2, 'Buen Pastor', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(3, 'Academia Hossana', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(4, 'Colegio la Salle', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(5, 'Carlos A. Mendoza', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(6, 'Escuela Profesional', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(7, 'Republica de Haiti', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(8, 'Fuente de Agua Viva', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(9, 'Homero Ayala', NULL, NULL, '', 'Primer Ciclo', 1, '2025-07-27 14:47:27'),
(10, 'IPT Transismica', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(11, 'Normal de Santiago', NULL, NULL, '', 'Primer Ciclo- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(12, 'Octavio Mendez Pereira', NULL, NULL, '', 'Primaria - Primer Ciclo', 1, '2025-07-27 14:47:27'),
(13, 'Instituto Marina Mercante', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(14, 'Febres Cordero', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(15, 'Gumercinda Paez', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(16, 'Mexico Panamá', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(17, 'Reina Torres de Arauz', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(18, 'Gabriela Mistral', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(19, 'Centro Bilingüe Emerson', NULL, NULL, '', 'primaria', 1, '2025-07-27 14:47:27'),
(20, 'Maria Auxiliadora', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(21, 'Colegio Montelimar', NULL, NULL, '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(22, 'IPTC Capira', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(23, 'Instituto Juan Demostenes Arosemena', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(24, 'San Jose Malambo', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(25, 'San Vicente Padre de Jesus', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(26, 'Stella Sierra', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(27, 'William Sheaspeare', NULL, NULL, '', 'Primaria - Primer Ciclo', 1, '2025-07-27 14:47:27'),
(28, 'Belisario  Perez Villar', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(29, 'San Martin de Porres', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(30, 'San Ignacio Loyola', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(31, 'Santa Rita', NULL, NULL, '', 'Segundo Ciclo', 1, '2025-07-27 14:47:27'),
(32, 'Evelio Dolores Carizo', NULL, NULL, '', 'Primaria', 1, '2025-07-27 14:47:27'),
(33, 'Agustiniano', '', '', '', 'Primaria- Segundo Ciclo', 1, '2025-07-27 14:47:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `status` enum('success','failed','blocked') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `ip_address`, `user_agent`, `status`, `created_at`) VALUES
(1, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'success', '2025-08-19 23:29:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_compra`
--

CREATE TABLE `orden_compra` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `proveedor_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('pendiente','aprobada','rechazada','completada') DEFAULT 'pendiente',
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `recibo` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `orden_compra`
--

INSERT INTO `orden_compra` (`id`, `cliente_id`, `proveedor_id`, `total`, `estado`, `fecha`, `recibo`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 33, 1, 4350.00, 'pendiente', '2025-08-20 04:07:56', 'recibo_1_1755662876.jpg', 'bla bla', '2025-08-20 04:07:56', '2025-08-20 04:07:56'),
(2, 16, 1, 8347.69, 'pendiente', '2025-08-20 04:16:10', 'recibo_2_1755663370.jpg', 'telas compradas', '2025-08-20 04:16:10', '2025-08-20 04:16:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_productos`
--

CREATE TABLE `orden_productos` (
  `id` int(11) NOT NULL,
  `orden_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `tipo_producto` enum('producto','tela') NOT NULL DEFAULT 'producto',
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `talla` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `orden_productos`
--

INSERT INTO `orden_productos` (`id`, `orden_id`, `producto_id`, `tipo_producto`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `talla`) VALUES
(1, 1, 21, 'producto', 150, 5.00, 750.00, '2025-08-20 04:07:56', '12'),
(2, 1, 9, 'producto', 200, 3.00, 600.00, '2025-08-20 04:07:56', '12'),
(3, 1, 10, 'producto', 500, 6.00, 3000.00, '2025-08-20 04:07:56', 'XL'),
(4, 2, 17, 'producto', 2041, 4.09, 8347.69, '2025-08-20 04:16:10', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `stat` int(1) NOT NULL,
  `fecha_log` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `stat`, `fecha_log`) VALUES
(3, 'Pantalon Corto', 1, '2025-07-27 18:17:21'),
(4, 'Pantalon Largo', 1, '2025-07-27 18:17:21'),
(5, 'Faldas de Cuadros', 1, '2025-07-27 18:17:21'),
(6, 'Faldas Plizadas', 1, '2025-07-27 18:17:21'),
(7, 'Faldas secundaria', 1, '2025-07-27 18:17:21'),
(8, 'Faldas Primarias', 1, '2025-07-27 18:17:21'),
(9, 'Camisas Blancas Manga Corta', 1, '2025-07-27 18:17:21'),
(10, 'Camisas Blancas Manga Larga', 1, '2025-07-27 18:17:21'),
(11, 'Chompas Blancas', 1, '2025-07-27 18:17:21'),
(12, 'Chompa Kaky Gris y Azul', 1, '2025-07-27 18:17:21'),
(13, 'Camisas Estilo Militar manga Corta', 1, '2025-07-27 18:17:21'),
(14, 'Camisas estilo Militar manga Larga', 1, '2025-07-27 18:17:21'),
(15, 'Camisas Estilo Agropecuario manga Corta', 1, '2025-07-27 18:17:21'),
(16, 'Camisas estilo agropecuario manga Larga', 1, '2025-07-27 18:17:21'),
(17, 'Batas de Laboratorios', 1, '2025-07-27 18:17:21'),
(18, 'Corbatas', 1, '2025-07-27 18:17:21'),
(19, 'Polos', 1, '2025-07-27 18:17:21'),
(20, 'Thisher', 1, '2025-07-27 18:17:21'),
(21, 'Buzos', 1, '2025-07-27 18:17:21'),
(22, 'Medias', 1, '2025-07-27 18:17:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `telefono`, `email`, `direccion`, `descripcion`, `status`, `fecha_registro`) VALUES
(1, 'agencias donlang, s.a.', '2635073', 'lydia.langshaw@gmail.com', 'china', 'vende piezas terminadas ', 1, '2025-08-03 13:52:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `system_config`
--

CREATE TABLE `system_config` (
  `id` int(11) NOT NULL,
  `config_key` varchar(100) NOT NULL,
  `config_value` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `system_config`
--

INSERT INTO `system_config` (`id`, `config_key`, `config_value`, `description`, `updated_at`) VALUES
(1, 'app_name', 'Golvil', 'Nombre de la aplicación', '2025-08-19 23:11:28'),
(2, 'app_version', '1.0.0', 'Versión de la aplicación', '2025-08-19 23:11:28'),
(3, 'maintenance_mode', 'false', 'Modo mantenimiento', '2025-08-19 23:11:28'),
(4, 'session_timeout', '3600', 'Tiempo de sesión en segundos', '2025-08-19 23:11:28'),
(5, 'max_login_attempts', '5', 'Máximo intentos de login', '2025-08-19 23:11:28'),
(6, 'password_min_length', '6', 'Longitud mínima de contraseña', '2025-08-19 23:11:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `telas`
--

CREATE TABLE `telas` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `stat` int(1) NOT NULL,
  `fecha_log` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `telas`
--

INSERT INTO `telas` (`id`, `descripcion`, `stat`, `fecha_log`) VALUES
(3, 'Tela Oxford', 1, '2025-07-28 04:45:50'),
(4, 'Tela Drill', 1, '2025-07-28 04:45:50'),
(5, 'Tela Sutin', 1, '2025-07-28 04:45:50'),
(6, 'Tela Varias', 1, '2025-07-28 04:45:50'),
(7, 'Tela Scal', 1, '2025-07-28 04:45:50'),
(8, 'Tela Reptod', 1, '2025-07-28 04:45:50'),
(9, 'Tmil Rayas', 1, '2025-07-28 04:45:50'),
(10, 'Tela Spandex', 1, '2025-07-28 04:45:50'),
(11, 'Tela Falla', 1, '2025-07-28 04:45:50'),
(12, 'T500 Rayas', 1, '2025-07-28 04:45:50'),
(13, 'Tela Twill', 1, '2025-07-28 04:45:50'),
(14, 'Tela Gabardina', 1, '2025-07-28 04:45:50'),
(15, 'Tela Kiana', 1, '2025-07-28 04:45:50'),
(16, 'T TCA2', 1, '2025-07-28 04:45:50'),
(17, 'Tela Nano', 1, '2025-07-28 04:45:50'),
(18, 'Tela Canadiense', 1, '2025-07-28 04:45:50'),
(19, 'Tela Monseur', 1, '2025-07-28 04:45:50'),
(20, 'Tela Dacron', 1, '2025-07-28 04:45:50'),
(21, 'Tela Forro', 1, '2025-07-28 04:45:50'),
(22, 'Tela Tchile', 1, '2025-07-28 04:45:50'),
(23, 'Patito de Gallina', 1, '2025-07-28 04:45:50'),
(24, 'Papel Plote', 1, '2025-07-28 04:45:50'),
(25, 'Tela ladrillo', 1, '2025-07-28 04:45:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','user','manager') DEFAULT 'user',
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `profile_image` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `session_token` varchar(64) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `role`, `status`, `profile_image`, `phone`, `address`, `session_token`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$qpsY4GdOGhCbbK2kgPSbye2hqnvvRY4lcF8qe.jFq0WM9ARAyA6sa', 'admin@golvil.com', 'Administrador del Sistema', 'admin', 'active', NULL, NULL, NULL, '89c6f61359d0166967c71044e0e7f8dd367b3f23402d429d0000522b662224ed', '2025-08-19 18:29:17', '2025-08-19 23:11:27', '2025-08-19 23:43:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_activity_log`
--

CREATE TABLE `user_activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `user_activity_log`
--

INSERT INTO `user_activity_log` (`id`, `user_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'login', 'Inicio de sesión exitoso', '127.0.0.1', NULL, '2025-08-19 23:37:21'),
(2, 1, 'create_user', 'Usuario de prueba creado', '127.0.0.1', NULL, '2025-08-19 23:37:21'),
(3, 1, 'create_user', 'Usuario creado: admin321', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-19 23:42:14'),
(4, 1, 'update_user', 'Usuario actualizado: josejose', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-19 23:43:02'),
(5, 1, 'update_user', 'Usuario actualizado: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-19 23:43:17'),
(6, 1, 'delete_user', 'Usuario eliminado: admin321', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-19 23:43:21'),
(7, 1, 'create_order', 'Orden de compra #1 creada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-20 04:07:56'),
(8, 1, 'create_order', 'Orden de compra #2 creada', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-20 04:16:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_id` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_login_logs_user_status` (`user_id`,`status`);

--
-- Indices de la tabla `orden_compra`
--
ALTER TABLE `orden_compra`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cliente_id` (`cliente_id`),
  ADD KEY `idx_proveedor_id` (`proveedor_id`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indices de la tabla `orden_productos`
--
ALTER TABLE `orden_productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orden_id` (`orden_id`),
  ADD KEY `idx_producto_id` (`producto_id`),
  ADD KEY `idx_tipo_producto` (`tipo_producto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `system_config`
--
ALTER TABLE `system_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `config_key` (`config_key`);

--
-- Indices de la tabla `telas`
--
ALTER TABLE `telas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_users_created_at` (`created_at`),
  ADD KEY `idx_users_updated_at` (`updated_at`);

--
-- Indices de la tabla `user_activity_log`
--
ALTER TABLE `user_activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indices de la tabla `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_last_activity` (`last_activity`),
  ADD KEY `idx_user_sessions_user_activity` (`user_id`,`last_activity`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `orden_compra`
--
ALTER TABLE `orden_compra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `orden_productos`
--
ALTER TABLE `orden_productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `system_config`
--
ALTER TABLE `system_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `telas`
--
ALTER TABLE `telas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `user_activity_log`
--
ALTER TABLE `user_activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `orden_compra`
--
ALTER TABLE `orden_compra`
  ADD CONSTRAINT `orden_compra_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `orden_compra_ibfk_2` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`);

--
-- Filtros para la tabla `orden_productos`
--
ALTER TABLE `orden_productos`
  ADD CONSTRAINT `orden_productos_ibfk_1` FOREIGN KEY (`orden_id`) REFERENCES `orden_compra` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `user_activity_log`
--
ALTER TABLE `user_activity_log`
  ADD CONSTRAINT `user_activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
