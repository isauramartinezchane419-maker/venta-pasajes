-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-11-2026 a las 07:03:57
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
-- Base de datos: `venta-pasajes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boletos`
--

CREATE TABLE `boletos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `salida_id` bigint(20) UNSIGNED NOT NULL,
  `asiento` varchar(255) NOT NULL,
  `precio` decimal(8,2) NOT NULL,
  `estado` varchar(255) NOT NULL DEFAULT 'Confirmado',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `boletos`
--

INSERT INTO `boletos` (`id`, `venta_id`, `salida_id`, `asiento`, `precio`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 5, '27', 100.00, 'Confirmado', '2026-11-09 18:55:00', '2026-11-09 18:55:00'),
(2, 2, 4, '27', 15.00, 'Confirmado', '2026-11-09 19:02:14', '2026-11-09 19:02:14'),
(3, 3, 5, '14', 100.00, 'Confirmado', '2026-11-09 21:22:06', '2026-11-09 21:22:06'),
(4, 4, 5, '23', 100.00, 'Confirmado', '2026-11-09 22:17:59', '2026-11-09 22:17:59'),
(5, 5, 5, '31', 100.00, 'Confirmado', '2026-11-09 22:21:03', '2026-11-09 22:21:03'),
(6, 6, 5, '32', 100.00, 'Confirmado', '2026-11-09 22:26:50', '2026-11-09 22:26:50'),
(7, 7, 5, '3', 100.00, 'Confirmado', '2026-11-14 04:40:34', '2026-11-14 04:40:34'),
(8, 8, 7, '1', 100.00, 'Confirmado', '2026-11-14 09:07:24', '2026-11-14 09:07:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `buses`
--

CREATE TABLE `buses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unidad` varchar(255) NOT NULL,
  `placa` varchar(255) NOT NULL,
  `marca` varchar(255) NOT NULL,
  `capacidad` varchar(255) NOT NULL,
  `piso` varchar(255) NOT NULL DEFAULT 'Piso Único / Regular 2+2',
  `estado` varchar(255) NOT NULL DEFAULT 'Operativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `buses`
--

INSERT INTO `buses` (`id`, `unidad`, `placa`, `marca`, `capacidad`, `piso`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Unidad #102', 'ABC-123', 'Scania G450', '32 Pasajeros', 'Piso Único / Regular 2+2', 'Operativo', '2026-09-08 21:17:01', '2026-09-08 21:17:01'),
(2, 'Unidad #104', 'XYZ-789', 'Volvo B450R', '32 Pasajeros', 'Piso Único / Regular 2+2', 'Operativo', '2026-09-08 21:17:01', '2026-09-08 21:17:01'),
(3, 'Unidad #108', 'FGH-456', 'Mercedes-Benz O500', '32 Pasajeros', 'Piso Único / Regular 2+2', 'Operativo', '2026-09-08 21:17:01', '2026-11-14 07:57:52'),
(4, 'Unidad #15', 'ABC-105', 'MERCEDES-BENZ', '32 Pasajeros', 'Piso Único / Regular 2+2', 'Operativo', '2026-09-08 21:17:37', '2026-11-14 09:20:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('transportes-america-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:6:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:11:\"descripcion\";s:1:\"d\";s:6:\"modulo\";s:1:\"e\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:12:{i:0;a:6:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"admin.home\";s:1:\"c\";s:31:\"Ver Dashboard / Panel Principal\";s:1:\"d\";s:9:\"Dashboard\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:6:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"admin.ventas\";s:1:\"c\";s:28:\"Taquilla de Venta de Pasajes\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:6:{s:1:\"a\";i:3;s:1:\"b\";s:20:\"admin.ventas.listado\";s:1:\"c\";s:31:\"Ver Listado de Pasajes Emitidos\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:6:{s:1:\"a\";i:4;s:1:\"b\";s:19:\"admin.ventas.ticket\";s:1:\"c\";s:39:\"Imprimir / Generar Comprobante Térmico\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:4;a:6:{s:1:\"a\";i:5;s:1:\"b\";s:19:\"admin.ventas.anular\";s:1:\"c\";s:23:\"Anular Venta de Pasajes\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:6:{s:1:\"a\";i:6;s:1:\"b\";s:14:\"admin.clientes\";s:1:\"c\";s:30:\"Gestionar Clientes / Pasajeros\";s:1:\"d\";s:8:\"Clientes\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:6;a:6:{s:1:\"a\";i:7;s:1:\"b\";s:13:\"admin.salidas\";s:1:\"c\";s:29:\"Gestionar Salidas Programadas\";s:1:\"d\";s:15:\"Rutas y Salidas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:6:{s:1:\"a\";i:8;s:1:\"b\";s:11:\"admin.rutas\";s:1:\"c\";s:33:\"Gestionar Rutas Interprovinciales\";s:1:\"d\";s:15:\"Rutas y Salidas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:6:{s:1:\"a\";i:9;s:1:\"b\";s:11:\"admin.buses\";s:1:\"c\";s:24:\"Gestionar Flota de Buses\";s:1:\"d\";s:15:\"Rutas y Salidas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:6:{s:1:\"a\";i:10;s:1:\"b\";s:14:\"admin.usuarios\";s:1:\"c\";s:18:\"Gestionar Usuarios\";s:1:\"d\";s:15:\"Administración\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:6:{s:1:\"a\";i:11;s:1:\"b\";s:11:\"admin.roles\";s:1:\"c\";s:26:\"Gestionar Roles y Permisos\";s:1:\"d\";s:15:\"Administración\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:6:{s:1:\"a\";i:12;s:1:\"b\";s:21:\"admin.reportes.ventas\";s:1:\"c\";s:38:\"Ver Reportes y Estadísticas de Ventas\";s:1:\"d\";s:8:\"Reportes\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"ADMIN\";s:1:\"e\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:8:\"VENDEDOR\";s:1:\"e\";s:3:\"web\";}}}', 1794718350);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(255) NOT NULL DEFAULT 'DNI',
  `documento` varchar(255) NOT NULL,
  `nombres` varchar(255) NOT NULL,
  `apellidos` varchar(255) DEFAULT NULL,
  `celular` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `estado` varchar(255) NOT NULL DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `tipo_documento`, `documento`, `nombres`, `apellidos`, `celular`, `email`, `direccion`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'DNI', '72849102', 'Carlos Alberto', 'Mendoza Rivas', '987654321', 'carlos.mendoza@gmail.com', 'Av. Javier Prado 1450, San Isidro', 'Activo', '2026-09-08 21:26:49', '2026-09-08 21:26:49'),
(6, 'DNI', '7732229633', 'asdf', 'asd', NULL, NULL, NULL, 'Activo', '2026-11-14 07:54:27', '2026-11-14 07:54:43'),
(7, 'DNI', '77322290', 'jhgfd', '', NULL, NULL, NULL, 'Activo', '2026-11-14 09:07:24', '2026-11-14 09:07:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_07_212101_create_permission_tables', 1),
(5, '2026_09_07_212604_add_user_estado_to_users_table', 2),
(6, '2026_09_08_100001_create_buses_table', 3),
(7, '2026_09_08_100002_create_rutas_table', 3),
(8, '2026_09_08_100003_create_salidas_table', 3),
(9, '2026_09_08_100004_create_clientes_table', 4),
(10, '2026_11_09_000001_create_ventas_and_boletos_tables', 5),
(11, '2026_11_09_204751_add_descripcion_and_modulo_to_permissions_table', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `modulo` varchar(255) DEFAULT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `descripcion`, `modulo`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin.home', 'Ver Dashboard Principal', 'Dashboard', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(2, 'admin.ventas', 'Taquilla de Venta de Pasajes', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(3, 'admin.ventas.listado', 'Ver Listado de Pasajes Emitidos', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(4, 'admin.ventas.ticket', 'Imprimir Comprobante Térmico (Ticket)', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(5, 'admin.ventas.anular', 'Anular Venta de Pasajes', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(6, 'admin.clientes', 'Administrar Clientes y Pasajeros', 'Clientes', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(7, 'admin.salidas', 'Administrar Salidas Programadas', 'Rutas y Salidas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(8, 'admin.rutas', 'Administrar Rutas Interprovinciales', 'Rutas y Salidas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(9, 'admin.buses', 'Administrar Flota de Buses', 'Rutas y Salidas', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(10, 'admin.usuarios', 'Administrar Usuarios', 'Administración', 'web', '2026-11-10 01:48:56', '2026-11-14 09:58:01'),
(11, 'admin.roles', 'Administrar Roles y Permisos', 'Administración', 'web', '2026-11-14 09:44:39', '2026-11-14 09:58:01'),
(12, 'admin.reportes.ventas', 'Ver Reportes y Estadísticas de Ventas', 'Reportes', 'web', '2026-11-14 09:44:39', '2026-11-14 09:58:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'ADMIN', 'web', '2026-09-08 02:29:39', '2026-11-10 02:39:24'),
(2, 'VENDEDOR', 'web', '2026-09-08 02:29:39', '2026-11-10 02:48:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(6, 1),
(6, 2),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rutas`
--

CREATE TABLE `rutas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `origen` varchar(255) NOT NULL,
  `destino` varchar(255) NOT NULL,
  `duracion` varchar(255) NOT NULL,
  `distancia` varchar(255) NOT NULL,
  `precio_base` decimal(8,2) NOT NULL,
  `estado` varchar(255) NOT NULL DEFAULT 'Activa',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rutas`
--

INSERT INTO `rutas` (`id`, `origen`, `destino`, `duracion`, `distancia`, `precio_base`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Espinar', 'Cusco', '6 Horas', '560 km', 50.00, 'Activa', '2026-09-08 21:16:57', '2026-11-09 18:37:48'),
(2, 'Espinar', 'Arequipa', '16 Horas', '1015 km', 70.00, 'Activa', '2026-09-08 21:16:57', '2026-11-09 18:38:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salidas`
--

CREATE TABLE `salidas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `ruta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bus_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ruta_nombre` varchar(255) DEFAULT NULL,
  `bus_nombre` varchar(255) DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora_salida` varchar(255) NOT NULL,
  `hora_llegada` varchar(255) NOT NULL,
  `precio` decimal(8,2) NOT NULL,
  `chofer` varchar(255) DEFAULT NULL,
  `estado` varchar(255) NOT NULL DEFAULT 'Programado',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `salidas`
--

INSERT INTO `salidas` (`id`, `codigo`, `ruta_id`, `bus_id`, `ruta_nombre`, `bus_nombre`, `fecha`, `hora_salida`, `hora_llegada`, `precio`, `chofer`, `estado`, `created_at`, `updated_at`) VALUES
(4, 'SAL-1004', 1, 3, 'Espinar -> Cusco', 'Unidad #108 (FGH-456)', '2026-11-06', '23:00', '01:33', 15.00, NULL, 'Programado', '2026-11-06 06:29:05', '2026-11-09 19:15:11'),
(5, 'SAL-1002', 2, 4, 'Espinar -> Arequipa', 'Unidad #15 (ABC-105)', '2026-11-09', '14:00', '14:00', 100.00, 'frra', 'Finalizado', '2026-11-09 18:54:31', '2026-11-14 08:53:06'),
(7, 'SAL-1006', 2, 4, 'Espinar -> Arequipa', 'Unidad #15 (ABC-105)', '2026-11-14', '14:00', '14:00', 100.00, 'frra', 'Finalizado', '2026-11-14 08:53:06', '2026-11-14 09:07:39'),
(8, 'SAL-1008', 2, 4, 'Espinar -> Arequipa', 'Unidad #15 (ABC-105)', '2026-11-14', '14:00', '14:00', 100.00, 'frra', 'Programado', '2026-11-14 09:07:39', '2026-11-14 09:07:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0srZLFyZ2Wftrpt3zojkmMPJzO2CUmzISiAFuJct', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJhaHpWSWFmcHBTUmY5Qnd3d2FFaDZBVWk3SFdYZjdqdmRodTl6Qk9mIjtzOjc6InN1Y2Nlc3MiO3M6MzY6IlJvbCBDQUpFUk8gYWN0dWFsaXphZG8gZXhpdG9zYW1lbnRlLiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjE6e2k6MDtzOjc6InN1Y2Nlc3MiO319fQ==', 1794631319),
('3fJYUoIGO43hD9dsPmgCi32wOoAi0n9jkneDTUNH', 1, '127.0.0.1', 'Symfony', 'YTozOntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJNNXhsUlVQeXhqWDVoZXVNSGlzNEFxbDJkcjVUWWR2SGg0VW9sSVVQIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794632743),
('DLiD2Gl0Wxyw8BYAoya1QT31FpFWbNORLY3SVKKB', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJyckFDVHdPNEZWMTBuSFNsNWh5aWRpVmpDZlhwcVVHWnFYNDhYVmtGIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMjoiaHR0cDovL2xvY2FsaG9zdC9yb2xlcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4ucm9sZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794633588),
('etiSFbpOVwEQbCwMTbnjJnC5INvGMnYqRUTyvPzE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZlVFdkEwdUNWSVNocnV1aWpabzhFQ2t3QXF6TWxwU1JHZmZ0anBobCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC92ZW50YXMvbGlzdGFkbyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4udmVudGFzLmxpc3RhZG8iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1794634308),
('nCKXQieMuVLsGE6qqOrCwd3fqqNaZ19rsautj106', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiIyRUxSdzhJRkJFOFI0YTFmT3U5SjZZQlZ1S1A5YzFmSXZGWmJMaXJkIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMjoiaHR0cDovL2xvY2FsaG9zdC9yb2xlcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4ucm9sZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794631257),
('nXBV0oHKoIlNki31j5smSjuUwC7aj5qXn1Ptz7vJ', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiI5U1dteGZVSHM2VlVDSmpNQWxWd05MMzBUYnVxc3NUMTRGYnRscTVKIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyOToiaHR0cDovL2xvY2FsaG9zdC9yb2xlcy9jcmVhdGUiO3M6NToicm91dGUiO3M6MTg6ImFkbWluLnJvbGVzLmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1794632403),
('okKuGfeO4xy3rICTgUVBA5ssoc8XkA1MPCgLmX8U', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJNVEZ3bHlOVFR5M3pFWmcwZ2Zxd3BQa3FWMUFnVDVleGQ2V3lvc3JlIjtzOjc6InN1Y2Nlc3MiO3M6NDQ6IlJvbCBTVVBFUlZJU09SX1RFU1QgcmVnaXN0cmFkbyBleGl0b3NhbWVudGUuIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MTp7aTowO3M6Nzoic3VjY2VzcyI7fX19', 1794631432),
('sBlBcZf4jC8lw8B4dKNoUhkxy4oKUu64z91h4You', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiI4N29JQUJDUXlhQ3NHcnJGQThlWUhZelhOdHl2bVBBMFc4SnhaNzFsIjtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMjoiaHR0cDovL2xvY2FsaG9zdC9yb2xlcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4ucm9sZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794631822),
('UVC1ZAVn7pFH7ZKluqqID4bzLYCaJyPkx9dCRKfV', 1, '127.0.0.1', 'Symfony', 'YTozOntzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NjoiX3Rva2VuIjtzOjQwOiJvOUlIaDc1MEtnbVhqdUdJRkpmTHBsZTg0V3VCd3psdmI1MmVVcFJ6IjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1794633124);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `estado` varchar(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `user`, `email`, `email_verified_at`, `password`, `estado`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin', 'admin@pasajes.com', NULL, '$2y$12$t7q0wfEZJIxU8edzD6LgUOLp4npCCZUsfYZC.dNBHsqtSgm8igPmG', '1', NULL, '2026-09-08 02:29:40', '2026-09-08 02:29:40'),
(3, 'Carlos Mendoza', 'vendedor', 'VENDEDOR@pasajes.com', NULL, '$2y$12$ONgwC94wpW/EMK/P.RYPXORXVpg25aX2SAlIXOz01rdEYRBkz.7Bq', '1', NULL, '2026-11-14 10:03:29', '2026-11-14 10:03:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `salida_id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dni_pasajero` varchar(255) NOT NULL,
  `nombre_pasajero` varchar(255) NOT NULL,
  `metodo_pago` varchar(255) NOT NULL DEFAULT 'Efectivo',
  `total` decimal(8,2) NOT NULL DEFAULT 0.00,
  `estado` varchar(255) NOT NULL DEFAULT 'Confirmado',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `codigo`, `salida_id`, `cliente_id`, `user_id`, `dni_pasajero`, `nombre_pasajero`, `metodo_pago`, `total`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'PAS-00001', 5, NULL, 1, '8765432', 'asdf', 'Plin', 100.00, 'Confirmado', '2026-11-09 18:55:00', '2026-11-09 18:55:00'),
(2, 'PAS-00002', 4, NULL, 1, '8765432', 'qwert', 'Yape', 15.00, 'Confirmado', '2026-11-09 19:02:14', '2026-11-09 19:02:14'),
(3, 'PAS-00003', 5, NULL, 1, '8765432', 'asdf', 'Efectivo', 100.00, 'Confirmado', '2026-11-09 21:22:06', '2026-11-09 21:22:06'),
(4, 'PAS-00004', 5, NULL, 1, '8765432', 'qwert', 'Efectivo', 100.00, 'Confirmado', '2026-11-09 22:17:59', '2026-11-09 22:17:59'),
(5, 'PAS-00005', 5, NULL, 1, '8765432', 'qwert', 'Efectivo', 100.00, 'Confirmado', '2026-11-09 22:21:03', '2026-11-09 22:21:03'),
(6, 'PAS-00006', 5, NULL, 1, '77322290', 'franklin condori', 'Yape', 100.00, 'Confirmado', '2026-11-09 22:26:50', '2026-11-09 22:26:50'),
(7, 'PAS-00007', 5, NULL, 1, '77322290', 'qwert', 'Efectivo', 100.00, 'Confirmado', '2026-11-14 04:40:34', '2026-11-14 04:40:34'),
(8, 'PAS-00008', 7, 7, 1, '77322290', 'jhgfd', 'Efectivo', 100.00, 'Confirmado', '2026-11-14 09:07:24', '2026-11-14 09:07:24');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `boletos`
--
ALTER TABLE `boletos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `boletos_venta_id_foreign` (`venta_id`),
  ADD KEY `boletos_salida_id_foreign` (`salida_id`);

--
-- Indices de la tabla `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `buses_placa_unique` (`placa`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_documento_unique` (`documento`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indices de la tabla `rutas`
--
ALTER TABLE `rutas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `salidas`
--
ALTER TABLE `salidas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `salidas_codigo_unique` (`codigo`),
  ADD KEY `salidas_ruta_id_foreign` (`ruta_id`),
  ADD KEY `salidas_bus_id_foreign` (`bus_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_user_unique` (`user`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ventas_codigo_unique` (`codigo`),
  ADD KEY `ventas_salida_id_foreign` (`salida_id`),
  ADD KEY `ventas_cliente_id_foreign` (`cliente_id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `boletos`
--
ALTER TABLE `boletos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `buses`
--
ALTER TABLE `buses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `rutas`
--
ALTER TABLE `rutas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `salidas`
--
ALTER TABLE `salidas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `boletos`
--
ALTER TABLE `boletos`
  ADD CONSTRAINT `boletos_salida_id_foreign` FOREIGN KEY (`salida_id`) REFERENCES `salidas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `boletos_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `salidas`
--
ALTER TABLE `salidas`
  ADD CONSTRAINT `salidas_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `salidas_ruta_id_foreign` FOREIGN KEY (`ruta_id`) REFERENCES `rutas` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_salida_id_foreign` FOREIGN KEY (`salida_id`) REFERENCES `salidas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
