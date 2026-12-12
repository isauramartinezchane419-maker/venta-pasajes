-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-12-2026 a las 02:20:43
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
(7, 7, 5, '1', 100.00, 'Confirmado', '2026-11-14 04:35:42', '2026-11-14 04:35:42'),
(8, 8, 5, '2', 100.00, 'Confirmado', '2026-11-14 04:36:00', '2026-11-14 04:36:00'),
(9, 9, 5, '3', 100.00, 'Confirmado', '2026-11-14 04:38:18', '2026-11-14 04:38:18'),
(10, 10, 5, '26', 100.00, 'Confirmado', '2026-11-14 04:38:54', '2026-11-14 04:38:54'),
(11, 11, 5, '30', 100.00, 'Confirmado', '2026-11-14 04:40:07', '2026-11-14 04:40:07'),
(12, 12, 5, '24', 100.00, 'Confirmado', '2026-11-14 04:42:44', '2026-11-14 04:42:44'),
(13, 13, 6, '17', 70.00, 'Confirmado', '2026-11-14 11:52:08', '2026-11-14 11:52:08'),
(14, 14, 6, '13', 70.00, 'Confirmado', '2026-11-14 12:08:53', '2026-11-14 12:08:53'),
(15, 15, 6, '6', 70.00, 'Confirmado', '2026-11-14 12:14:40', '2026-11-14 12:14:40'),
(16, 16, 6, '3', 70.00, 'Confirmado', '2026-11-15 03:36:53', '2026-11-15 03:36:53'),
(17, 17, 7, '1', 70.00, 'Confirmado', '2026-12-03 21:22:08', '2026-12-03 21:22:08'),
(18, 18, 5, '13', 100.00, 'Confirmado', '2026-12-03 21:24:23', '2026-12-03 21:24:23'),
(19, 19, 8, '6', 70.00, 'Confirmado', '2026-12-03 21:59:36', '2026-12-03 21:59:36'),
(20, 20, 8, '5', 70.00, 'Confirmado', '2026-12-07 21:56:59', '2026-12-07 21:56:59'),
(21, 21, 8, '13', 70.00, 'Confirmado', '2026-12-07 22:01:13', '2026-12-07 22:01:13'),
(22, 22, 9, '13', 35.00, 'Confirmado', '2026-12-08 21:51:13', '2026-12-08 21:51:13'),
(23, 23, 4, '19', 15.00, 'Confirmado', '2026-12-08 23:19:05', '2026-12-08 23:19:05'),
(24, 24, 4, '15', 15.00, 'Confirmado', '2026-12-08 23:19:44', '2026-12-08 23:19:44'),
(25, 25, 9, '1', 35.00, 'Confirmado', '2026-12-08 23:30:31', '2026-12-08 23:30:31'),
(26, 26, 10, '2', 35.00, 'Confirmado', '2026-12-09 05:10:52', '2026-12-09 05:10:52'),
(27, 27, 11, '9', 35.00, 'Confirmado', '2026-12-10 20:13:56', '2026-12-10 20:13:56'),
(28, 28, 24, '5', 45.00, 'Confirmado', '2026-12-10 20:17:55', '2026-12-10 20:17:55');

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
(3, 'Unidad #108', 'FGH-456', 'Mercedes-Benz O500', '32 Pasajeros', 'Piso Único / Regular 2+2', 'En Mantenimiento', '2026-09-08 21:17:01', '2026-09-08 21:17:01'),
(4, 'Unidad #15', 'ABC-105', 'MERCEDES-BENZ', '32 Pasajeros', 'Piso Único / Regular 2+2', 'Operativo', '2026-09-08 21:17:37', '2026-09-08 21:17:37');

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
('transportes-america-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:6:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:11:\"descripcion\";s:1:\"d\";s:6:\"modulo\";s:1:\"e\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:10:{i:0;a:6:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"admin.home\";s:1:\"c\";s:31:\"Ver Dashboard / Panel Principal\";s:1:\"d\";s:9:\"Dashboard\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:6:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"admin.ventas\";s:1:\"c\";s:28:\"Taquilla de Venta de Pasajes\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:6:{s:1:\"a\";i:3;s:1:\"b\";s:20:\"admin.ventas.listado\";s:1:\"c\";s:31:\"Ver Listado de Pasajes Emitidos\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:6:{s:1:\"a\";i:4;s:1:\"b\";s:19:\"admin.ventas.ticket\";s:1:\"c\";s:39:\"Imprimir / Generar Comprobante Térmico\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:6:{s:1:\"a\";i:5;s:1:\"b\";s:19:\"admin.ventas.anular\";s:1:\"c\";s:23:\"Anular Venta de Pasajes\";s:1:\"d\";s:6:\"Ventas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:6:{s:1:\"a\";i:6;s:1:\"b\";s:14:\"admin.clientes\";s:1:\"c\";s:30:\"Gestionar Clientes / Pasajeros\";s:1:\"d\";s:8:\"Clientes\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:5:{s:1:\"a\";i:7;s:1:\"b\";s:13:\"admin.salidas\";s:1:\"c\";s:29:\"Gestionar Salidas Programadas\";s:1:\"d\";s:15:\"Rutas y Salidas\";s:1:\"e\";s:3:\"web\";}i:7;a:6:{s:1:\"a\";i:8;s:1:\"b\";s:11:\"admin.rutas\";s:1:\"c\";s:33:\"Gestionar Rutas Interprovinciales\";s:1:\"d\";s:15:\"Rutas y Salidas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:6:{s:1:\"a\";i:9;s:1:\"b\";s:11:\"admin.buses\";s:1:\"c\";s:24:\"Gestionar Flota de Buses\";s:1:\"d\";s:15:\"Rutas y Salidas\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:9;a:6:{s:1:\"a\";i:10;s:1:\"b\";s:14:\"admin.usuarios\";s:1:\"c\";s:29:\"Gestionar Usuarios y Permisos\";s:1:\"d\";s:15:\"Administración\";s:1:\"e\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"ADMIN\";s:1:\"e\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:8:\"VENDEDOR\";s:1:\"e\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:8:\"VENDEROR\";s:1:\"e\";s:3:\"web\";}}}', 1797001131);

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
(5, 'DNI', '77322290', 'franklin condori', '', NULL, NULL, NULL, 'Activo', '2026-11-09 22:26:50', '2026-11-09 22:26:50'),
(6, 'DNI', '76345t3456', 'asdfg', '', NULL, NULL, NULL, 'Activo', '2026-11-14 04:35:42', '2026-11-14 04:35:42'),
(7, 'DNI', '7432123', 'gfds', '', NULL, NULL, NULL, 'Activo', '2026-11-14 04:42:44', '2026-11-14 04:42:44'),
(8, 'DNI', '60730000', 'isaura Martinez chañe', '', NULL, NULL, NULL, 'Activo', '2026-11-14 11:52:08', '2026-11-14 11:52:08'),
(9, 'DNI', '70678910', 'Fernando Qquenaya Quispe', '', NULL, NULL, NULL, 'Activo', '2026-11-15 03:36:53', '2026-11-15 03:36:53'),
(10, 'DNI', '67348923', 'Cristian Calle Huaylla', '', NULL, NULL, NULL, 'Activo', '2026-12-03 21:59:36', '2026-12-03 21:59:36'),
(12, 'DNI', '74675890', 'Sofia Martinez chañe', '', NULL, NULL, NULL, 'Activo', '2026-12-08 21:51:13', '2026-12-08 21:51:13'),
(13, 'DNI', '09876757', 'Nohelia Marizol Huaracha Saico', '', NULL, NULL, NULL, 'Activo', '2026-12-08 23:30:31', '2026-12-08 23:30:31'),
(14, 'DNI', '67382939', 'Solano', '', NULL, NULL, NULL, 'Activo', '2026-12-09 05:10:52', '2026-12-09 05:10:52'),
(15, 'DNI', '75884899', 'juan', NULL, NULL, NULL, NULL, 'Activo', '2026-12-10 20:17:55', '2026-12-10 20:19:31');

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
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4);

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
(1, 'admin.home', 'Ver Dashboard / Panel Principal', 'Dashboard', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(2, 'admin.ventas', 'Taquilla de Venta de Pasajes', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(3, 'admin.ventas.listado', 'Ver Listado de Pasajes Emitidos', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(4, 'admin.ventas.ticket', 'Imprimir / Generar Comprobante Térmico', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(5, 'admin.ventas.anular', 'Anular Venta de Pasajes', 'Ventas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(6, 'admin.clientes', 'Gestionar Clientes / Pasajeros', 'Clientes', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(7, 'admin.salidas', 'Gestionar Salidas Programadas', 'Rutas y Salidas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(8, 'admin.rutas', 'Gestionar Rutas Interprovinciales', 'Rutas y Salidas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(9, 'admin.buses', 'Gestionar Flota de Buses', 'Rutas y Salidas', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56'),
(10, 'admin.usuarios', 'Gestionar Usuarios y Permisos', 'Administración', 'web', '2026-11-10 01:48:56', '2026-11-10 01:48:56');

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
(2, 'VENDEDOR', 'web', '2026-09-08 02:29:39', '2026-11-10 02:48:13'),
(3, 'VENDEROR', 'web', '2026-11-14 11:47:31', '2026-11-14 11:47:31');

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
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(8, 1),
(9, 1),
(9, 2),
(9, 3),
(10, 1);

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
(2, 'Espinar', 'Arequipa', '16 Horas', '1015 km', 70.00, 'Activa', '2026-09-08 21:16:57', '2026-11-09 18:38:12'),
(5, 'ESPINAR', 'CUSCO', '6 horas', '460km', 45.00, 'Activa', '2026-12-08 20:24:36', '2026-12-08 20:24:36'),
(6, 'ESPINAR', 'CUSCO', '6', '500km', 45.00, 'Activa', '2026-12-10 20:01:38', '2026-12-10 20:01:38'),
(7, 'ESPINAR', 'CUSCO', '4', '500km', 45.00, 'Activa', '2026-12-10 20:14:56', '2026-12-10 20:14:56');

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
(5, 'SAL-1002', 2, 4, 'Espinar ➔ Arequipa', 'Unidad #15 [ABC-105]', '2026-11-09', '14:00', '14:00', 100.00, 'frra', 'Finalizado', '2026-11-09 18:54:31', '2026-12-08 20:16:36'),
(6, 'SAL-1003', NULL, 2, 'junin -> puno', 'Unidad #104 (XYZ-789)', '2026-11-13', '18:47', '21:50', 70.00, 'gs', 'Finalizado', '2026-11-14 04:47:27', '2026-12-03 04:13:33'),
(7, 'SAL-1007', NULL, 2, 'junin -> puno', 'Unidad #104 (XYZ-789)', '2026-12-02', '18:47', '21:50', 70.00, 'gs', 'Finalizado', '2026-12-03 04:13:33', '2026-12-03 21:26:33'),
(8, 'SAL-1008', NULL, 2, 'junin -> puno', 'Unidad #104 (XYZ-789)', '2026-12-03', '18:47', '21:50', 70.00, 'gs', 'Finalizado', '2026-12-03 21:26:33', '2026-12-08 20:10:32'),
(9, 'SAL-1009', 1, 2, 'Espinar ➔ Cusco', 'Unidad #104 [XYZ-789]', '2026-12-09', '18:47', '21:50', 35.00, 'Mario Quispe', 'Finalizado', '2026-12-08 20:10:32', '2026-12-09 04:51:24'),
(10, 'SAL-1010', 1, 2, 'Espinar ➔ Cusco', 'Unidad #104 [XYZ-789]', '2026-12-08', '18:47', '21:50', 35.00, 'Mario Quispe', 'Finalizado', '2026-12-09 04:51:24', '2026-12-10 19:59:05'),
(11, 'SAL-1011', 1, 2, 'Espinar ➔ Cusco', 'Unidad #104 [XYZ-789]', '2026-12-10', '18:47', '21:50', 35.00, 'Mario Quispe', 'Programado', '2026-12-10 19:59:05', '2026-12-10 19:59:05'),
(23, 'SAL-1001', 5, 1, 'ESPINAR ➔ CUSCO', 'Unidad #102 [ABC-123]', '2026-12-10', '04:05', '05:04', 45.00, 'Mario Quispe', 'Finalizado', '2026-12-10 20:09:03', '2026-12-10 20:13:09'),
(24, 'SAL-1024', 5, 1, 'ESPINAR ➔ CUSCO', 'Unidad #102 [ABC-123]', '2026-12-10', '04:05', '05:04', 45.00, 'Mario Quispe', 'Programado', '2026-12-10 20:13:09', '2026-12-10 20:13:09');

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
('bpFDe84gqdhBit3uya7ZHFiTEujXbeKp9WDhFQ4i', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoic25QZ0dmV2RIdk1OdlFsMVlKZXVPUkF4eDFidUZEblNyUUFxUlViSyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jbGllbnRlcyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uY2xpZW50ZXMuaW5kZXgiO31zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1796916159),
('oS7X4Ojh9XeegUC0YMwIhcDLMirGAoHM3zFeGCuk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN1B2MG9weEJ6RUdsbnQyWmFBc1V2TDFZTGtYZVhMUW1MZXExRnpobSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796912495);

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
(3, 'jose', 'vendedor', 'vendedor@pasajes.com', NULL, '$2y$12$EmPUw0LvzYRoM0amJR8MPudQ.oMe1EcWBgLk8SEjWsQJ4/lM2.iOS', '1', NULL, '2026-11-14 04:51:58', '2026-11-14 04:51:58'),
(4, 'Maria', 'maria', 'Maria@pasajes.com', NULL, '$2y$12$jCg8aYRY1Lo/Xe8Q1BWSr.Yz9Feoj4oN84bTM9TVuKRsa0TRXLSPC', '1', NULL, '2026-12-08 20:45:04', '2026-12-08 20:45:04');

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
(6, 'PAS-00006', 5, 5, 1, '77322290', 'franklin condori', 'Yape', 100.00, 'Confirmado', '2026-11-09 22:26:50', '2026-11-09 22:26:50'),
(7, 'PAS-00007', 5, 6, 1, '76345t3456', 'asdfg', 'Yape', 100.00, 'Confirmado', '2026-11-14 04:35:42', '2026-11-14 04:35:42'),
(8, 'PAS-00008', 5, 6, 1, '76345t3456', 'asdfg', 'Yape', 100.00, 'Confirmado', '2026-11-14 04:36:00', '2026-11-14 04:36:00'),
(9, 'PAS-00009', 5, 6, 1, '76345t3456', 'asdfg', 'Yape', 100.00, 'Confirmado', '2026-11-14 04:38:18', '2026-11-14 04:38:18'),
(10, 'PAS-00010', 5, 6, 1, '76345t3456', 'asdfg', 'Yape', 100.00, 'Confirmado', '2026-11-14 04:38:54', '2026-11-14 04:38:54'),
(11, 'PAS-00011', 5, 6, 1, '76345t3456', 'asdfg', 'Efectivo', 100.00, 'Confirmado', '2026-11-14 04:40:07', '2026-11-14 04:40:07'),
(12, 'PAS-00012', 5, 7, 1, '7432123', 'gfds', 'Yape', 100.00, 'Confirmado', '2026-11-14 04:42:44', '2026-11-14 04:42:44'),
(13, 'PAS-00013', 6, 8, 3, '60730000', 'isaura Martinez chañe', 'Efectivo', 70.00, 'Confirmado', '2026-11-14 11:52:08', '2026-11-14 11:52:08'),
(14, 'PAS-00014', 6, 8, 3, '60730000', 'isaura Martinez chañe', 'Yape', 70.00, 'Confirmado', '2026-11-14 12:08:53', '2026-11-14 12:08:53'),
(15, 'PAS-00015', 6, 8, 3, '60730000', 'isaura Martinez chañe', 'Yape', 70.00, 'Confirmado', '2026-11-14 12:14:40', '2026-11-14 12:14:40'),
(16, 'PAS-00016', 6, 9, 1, '70678910', 'Fernando Qquenaya Quispe', 'Efectivo', 70.00, 'Confirmado', '2026-11-15 03:36:53', '2026-11-15 03:36:53'),
(17, 'PAS-00017', 7, 9, 1, '70678910', 'Fernando Qquenaya Quispe', 'Efectivo', 70.00, 'Confirmado', '2026-12-03 21:22:08', '2026-12-03 21:22:08'),
(18, 'PAS-00018', 5, 8, 1, '60730000', 'isaura Martinez chañe', 'Yape', 100.00, 'Confirmado', '2026-12-03 21:24:23', '2026-12-03 21:24:23'),
(19, 'PAS-00019', 8, 10, 1, '67348923', 'Cristian Calle Huaylla', 'Tarjeta', 70.00, 'Confirmado', '2026-12-03 21:59:36', '2026-12-03 21:59:36'),
(20, 'PAS-00020', 8, NULL, 1, '674893905342', 'wendy', 'Yape', 70.00, 'Confirmado', '2026-12-07 21:56:59', '2026-12-07 21:56:59'),
(21, 'PAS-00021', 8, NULL, 1, '674893905342', 'wendy', 'Tarjeta', 70.00, 'Confirmado', '2026-12-07 22:01:13', '2026-12-07 22:01:13'),
(22, 'PAS-00022', 9, 12, 1, '74675890', 'Sofia Martinez chañe', 'Yape', 35.00, 'Confirmado', '2026-12-08 21:51:13', '2026-12-08 21:51:13'),
(23, 'PAS-00023', 4, 8, 1, '60730000', 'isaura Martinez chañe', 'Efectivo', 15.00, 'Confirmado', '2026-12-08 23:19:05', '2026-12-08 23:19:05'),
(24, 'PAS-00024', 4, 6, 1, '76345t3456', 'asdfg', 'Yape', 15.00, 'Confirmado', '2026-12-08 23:19:44', '2026-12-08 23:19:44'),
(25, 'PAS-00025', 9, 13, 1, '09876757', 'Nohelia Marizol Huaracha Saico', 'Transferencia', 35.00, 'Confirmado', '2026-12-08 23:30:31', '2026-12-08 23:30:31'),
(26, 'PAS-00026', 10, 14, 1, '67382939', 'Solano', 'Yape', 35.00, 'Confirmado', '2026-12-09 05:10:52', '2026-12-09 05:10:52'),
(27, 'PAS-00027', 11, 8, 1, '60730000', 'isaura Martinez chañe', 'Efectivo', 35.00, 'Confirmado', '2026-12-10 20:13:56', '2026-12-10 20:13:56'),
(28, 'PAS-00028', 24, 15, 1, '75884899', 'Carlos', 'Yape', 45.00, 'Confirmado', '2026-12-10 20:17:55', '2026-12-10 20:17:55');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `buses`
--
ALTER TABLE `buses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `rutas`
--
ALTER TABLE `rutas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `salidas`
--
ALTER TABLE `salidas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
