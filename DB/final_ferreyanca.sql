-- phpMyAdmin SQL Dump
-- version 5.2.2deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 05, 2025 at 07:49 PM
-- Server version: 11.8.3-MariaDB-0+deb13u1 from Debian
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `final_ferreyanca`
--

-- --------------------------------------------------------

--
-- Table structure for table `abonoscpp`
--

CREATE TABLE `abonoscpp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuenta_por_pagar_id` bigint(20) UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cuenta_bancaria_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `abonos_cpc`
--

CREATE TABLE `abonos_cpc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuenta_por_cobrar_id` bigint(20) UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `metodo_pago` varchar(255) NOT NULL,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `arqueos`
--

CREATE TABLE `arqueos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `monto_inicial` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ingresos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `egresos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `saldo_final` decimal(10,2) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `arqueo_de_cajas`
--

CREATE TABLE `arqueo_de_cajas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `monto_inicial` decimal(10,2) NOT NULL,
  `monto_final` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:163:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"ver-categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:15:\"crear-categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:16:\"editar-categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:18:\"eliminar-categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:11:\"ver-cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:13:\"crear-cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:14:\"editar-cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:16:\"eliminar-cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:10:\"ver-abonos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:12:\"crear-abonos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:17:\"ver-detalle-abono\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:14:\"ver-abonos-cpp\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:16:\"crear-abonos-cpp\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:21:\"ver-detalle-abono-cpp\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:11:\"ver-arqueos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:13:\"crear-arqueos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"calcular-arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:11:\"ver-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:13:\"crear-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:15:\"guardar-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:19:\"ver-detalle-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:14:\"editar-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:18:\"actualizar-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:16:\"eliminar-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:19:\"generar-pdf-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:19:\"pagar-saldo-compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:18:\"ver-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:20:\"crear-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:22:\"guardar-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:21:\"editar-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:25:\"actualizar-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:23:\"eliminar-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:22:\"filtrar-cuentas-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:25:\"ver-detalle-cuenta-cobrar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:17:\"ver-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:19:\"crear-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:21:\"guardar-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:20:\"editar-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:24:\"actualizar-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:22:\"eliminar-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:21:\"filtrar-cuentas-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:24:\"ver-detalle-cuenta-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:23:\"ver-abonos-cuenta-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:25:\"crear-abonos-cuenta-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:27:\"guardar-abonos-cuenta-pagar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:19:\"ver-detalles-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:21:\"crear-detalles-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:23:\"guardar-detalles-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:22:\"editar-detalles-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:26:\"actualizar-detalles-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:24:\"eliminar-detalles-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:18:\"ver-detalle-compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:11:\"ver-egresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:13:\"crear-egresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:15:\"guardar-egresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:14:\"editar-egresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:18:\"actualizar-egresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:16:\"eliminar-egresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:18:\"ver-detalle-egreso\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:13:\"ver-empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:15:\"crear-empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:17:\"guardar-empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:16:\"editar-empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:20:\"actualizar-empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:18:\"eliminar-empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:10:\"ver-gastos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:12:\"crear-gastos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:14:\"guardar-gastos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:13:\"editar-gastos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:17:\"actualizar-gastos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:15:\"eliminar-gastos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:16:\"ver-horas-extras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:18:\"crear-horas-extras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:20:\"guardar-horas-extras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:19:\"editar-horas-extras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:23:\"actualizar-horas-extras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:21:\"eliminar-horas-extras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:12:\"ver-ingresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:14:\"crear-ingresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:16:\"guardar-ingresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:15:\"editar-ingresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:81;a:4:{s:1:\"a\";i:82;s:1:\"b\";s:19:\"actualizar-ingresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:82;a:4:{s:1:\"a\";i:83;s:1:\"b\";s:17:\"eliminar-ingresos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:83;a:4:{s:1:\"a\";i:84;s:1:\"b\";s:10:\"ver-marcas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:84;a:4:{s:1:\"a\";i:85;s:1:\"b\";s:12:\"crear-marcas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:85;a:4:{s:1:\"a\";i:86;s:1:\"b\";s:14:\"guardar-marcas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:86;a:4:{s:1:\"a\";i:87;s:1:\"b\";s:13:\"editar-marcas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:87;a:4:{s:1:\"a\";i:88;s:1:\"b\";s:17:\"actualizar-marcas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:88;a:4:{s:1:\"a\";i:89;s:1:\"b\";s:15:\"eliminar-marcas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:89;a:4:{s:1:\"a\";i:90;s:1:\"b\";s:11:\"ver-nominas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:90;a:4:{s:1:\"a\";i:91;s:1:\"b\";s:13:\"crear-nominas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:91;a:4:{s:1:\"a\";i:92;s:1:\"b\";s:15:\"guardar-nominas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:92;a:4:{s:1:\"a\";i:93;s:1:\"b\";s:14:\"editar-nominas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:93;a:4:{s:1:\"a\";i:94;s:1:\"b\";s:18:\"actualizar-nominas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:94;a:4:{s:1:\"a\";i:95;s:1:\"b\";s:16:\"eliminar-nominas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:95;a:4:{s:1:\"a\";i:96;s:1:\"b\";s:18:\"ver-presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:96;a:4:{s:1:\"a\";i:97;s:1:\"b\";s:20:\"crear-presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:97;a:4:{s:1:\"a\";i:98;s:1:\"b\";s:22:\"guardar-presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:98;a:4:{s:1:\"a\";i:99;s:1:\"b\";s:21:\"editar-presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:99;a:4:{s:1:\"a\";i:100;s:1:\"b\";s:25:\"actualizar-presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:100;a:4:{s:1:\"a\";i:101;s:1:\"b\";s:23:\"eliminar-presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:101;a:4:{s:1:\"a\";i:102;s:1:\"b\";s:13:\"ver-productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:102;a:4:{s:1:\"a\";i:103;s:1:\"b\";s:15:\"crear-productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:103;a:4:{s:1:\"a\";i:104;s:1:\"b\";s:17:\"guardar-productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:104;a:4:{s:1:\"a\";i:105;s:1:\"b\";s:16:\"editar-productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:105;a:4:{s:1:\"a\";i:106;s:1:\"b\";s:20:\"actualizar-productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:106;a:4:{s:1:\"a\";i:107;s:1:\"b\";s:18:\"eliminar-productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:107;a:4:{s:1:\"a\";i:108;s:1:\"b\";s:15:\"ver-proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:108;a:4:{s:1:\"a\";i:109;s:1:\"b\";s:17:\"crear-proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:109;a:4:{s:1:\"a\";i:110;s:1:\"b\";s:19:\"guardar-proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:110;a:4:{s:1:\"a\";i:111;s:1:\"b\";s:18:\"editar-proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:111;a:4:{s:1:\"a\";i:112;s:1:\"b\";s:22:\"actualizar-proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:112;a:4:{s:1:\"a\";i:113;s:1:\"b\";s:20:\"eliminar-proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:113;a:4:{s:1:\"a\";i:114;s:1:\"b\";s:10:\"ver-saldos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:114;a:4:{s:1:\"a\";i:115;s:1:\"b\";s:17:\"ver-ajustes-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:115;a:4:{s:1:\"a\";i:116;s:1:\"b\";s:19:\"crear-ajustes-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:116;a:4:{s:1:\"a\";i:117;s:1:\"b\";s:20:\"editar-ajustes-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:117;a:4:{s:1:\"a\";i:118;s:1:\"b\";s:22:\"eliminar-ajustes-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:118;a:4:{s:1:\"a\";i:119;s:1:\"b\";s:9:\"ver-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:119;a:4:{s:1:\"a\";i:120;s:1:\"b\";s:11:\"crear-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:120;a:4:{s:1:\"a\";i:121;s:1:\"b\";s:12:\"editar-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:121;a:4:{s:1:\"a\";i:122;s:1:\"b\";s:14:\"eliminar-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:122;a:4:{s:1:\"a\";i:123;s:1:\"b\";s:17:\"ver-detalle-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:123;a:4:{s:1:\"a\";i:124;s:1:\"b\";s:13:\"ajustar-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:124;a:4:{s:1:\"a\";i:125;s:1:\"b\";s:21:\"ver-movimientos-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:125;a:4:{s:1:\"a\";i:126;s:1:\"b\";s:22:\"crear-movimiento-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:126;a:4:{s:1:\"a\";i:127;s:1:\"b\";s:23:\"editar-movimiento-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:127;a:4:{s:1:\"a\";i:128;s:1:\"b\";s:25:\"eliminar-movimiento-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:128;a:4:{s:1:\"a\";i:129;s:1:\"b\";s:28:\"ver-detalle-movimiento-stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:129;a:4:{s:1:\"a\";i:130;s:1:\"b\";s:11:\"ver-tiendas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:130;a:4:{s:1:\"a\";i:131;s:1:\"b\";s:12:\"crear-tienda\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:131;a:4:{s:1:\"a\";i:132;s:1:\"b\";s:13:\"editar-tienda\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:132;a:4:{s:1:\"a\";i:133;s:1:\"b\";s:15:\"eliminar-tienda\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:133;a:4:{s:1:\"a\";i:134;s:1:\"b\";s:21:\"cambiar-estado-tienda\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:134;a:4:{s:1:\"a\";i:135;s:1:\"b\";s:10:\"ver-ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:135;a:4:{s:1:\"a\";i:136;s:1:\"b\";s:11:\"crear-venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:136;a:4:{s:1:\"a\";i:137;s:1:\"b\";s:12:\"editar-venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:137;a:4:{s:1:\"a\";i:138;s:1:\"b\";s:14:\"eliminar-venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:138;a:4:{s:1:\"a\";i:139;s:1:\"b\";s:9:\"ver-venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:139;a:4:{s:1:\"a\";i:140;s:1:\"b\";s:17:\"generar-pdf-venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:140;a:4:{s:1:\"a\";i:141;s:1:\"b\";s:8:\"ver-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:141;a:4:{s:1:\"a\";i:142;s:1:\"b\";s:10:\"crear-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:142;a:4:{s:1:\"a\";i:143;s:1:\"b\";s:11:\"editar-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:143;a:4:{s:1:\"a\";i:144;s:1:\"b\";s:13:\"eliminar-role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:144;a:4:{s:1:\"a\";i:145;s:1:\"b\";s:8:\"ver-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:145;a:4:{s:1:\"a\";i:146;s:1:\"b\";s:10:\"crear-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:146;a:4:{s:1:\"a\";i:147;s:1:\"b\";s:11:\"editar-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:147;a:4:{s:1:\"a\";i:148;s:1:\"b\";s:13:\"eliminar-user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:148;a:4:{s:1:\"a\";i:149;s:1:\"b\";s:21:\"ver-cuentas-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:149;a:4:{s:1:\"a\";i:150;s:1:\"b\";s:23:\"crear-cuentas-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:150;a:4:{s:1:\"a\";i:151;s:1:\"b\";s:24:\"editar-cuentas-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:151;a:4:{s:1:\"a\";i:152;s:1:\"b\";s:26:\"eliminar-cuentas-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:152;a:4:{s:1:\"a\";i:153;s:1:\"b\";s:28:\"ver-conciliaciones-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:153;a:4:{s:1:\"a\";i:154;s:1:\"b\";s:30:\"crear-conciliaciones-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:154;a:4:{s:1:\"a\";i:155;s:1:\"b\";s:33:\"eliminar-conciliaciones-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:155;a:4:{s:1:\"a\";i:156;s:1:\"b\";s:33:\"exportar-conciliaciones-bancarias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:156;a:4:{s:1:\"a\";i:157;s:1:\"b\";s:25:\"ver-movimientos-bancarios\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:157;a:4:{s:1:\"a\";i:158;s:1:\"b\";s:27:\"crear-movimientos-bancarios\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:158;a:4:{s:1:\"a\";i:159;s:1:\"b\";s:28:\"editar-movimientos-bancarios\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:159;a:4:{s:1:\"a\";i:160;s:1:\"b\";s:30:\"eliminar-movimientos-bancarios\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:160;a:4:{s:1:\"a\";i:161;s:1:\"b\";s:28:\"exportar-reportes-bancos-pdf\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:161;a:4:{s:1:\"a\";i:162;s:1:\"b\";s:30:\"exportar-reportes-bancos-excel\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:162;a:4:{s:1:\"a\";i:163;s:1:\"b\";s:24:\"ver-dashboard-financiero\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"administrador\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:8:\"Vendedor\";s:1:\"c\";s:3:\"web\";}}}', 1762443986);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `caja_efectivo`
--

CREATE TABLE `caja_efectivo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `tipo_movimiento` enum('ingreso','egreso') NOT NULL,
  `concepto` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Electricidad', '2025-08-10 01:22:44', '2025-08-17 01:36:38'),
(2, 'Herrero', '2025-08-10 01:22:53', '2025-08-10 01:22:53'),
(3, 'Soldadores', '2025-08-10 01:23:01', '2025-08-10 01:23:01'),
(4, 'Jardines', '2025-08-17 01:36:56', '2025-08-20 20:49:39');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id`, `persona_id`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-08-10 01:30:16', '2025-08-10 01:30:16'),
(2, 4, '2025-08-20 20:55:44', '2025-08-20 20:55:44');

-- --------------------------------------------------------

--
-- Table structure for table `compras`
--

CREATE TABLE `compras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `impuesto` decimal(8,2) NOT NULL,
  `numero_comprobante` varchar(255) NOT NULL,
  `total` decimal(8,2) UNSIGNED NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `tipo_pago` enum('deposito_efectivo','yapy','ach','credito') DEFAULT NULL,
  `comprobante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proveedor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `egreso_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cuentas_por_pagar_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comprobantes`
--

CREATE TABLE `comprobantes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(50) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comprobantes`
--

INSERT INTO `comprobantes` (`id`, `tipo_comprobante`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Boleta', 1, NULL, NULL),
(2, 'Factura', 1, NULL, NULL),
(3, 'Boleta', 1, NULL, NULL),
(4, 'Factura', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `conciliaciones_bancarias`
--

CREATE TABLE `conciliaciones_bancarias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuenta_bancaria_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `saldo_libros` decimal(12,2) NOT NULL,
  `saldo_banco` decimal(12,2) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuentas_bancarias`
--

CREATE TABLE `cuentas_bancarias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre_banco` varchar(255) DEFAULT NULL,
  `numero_cuenta` varchar(255) NOT NULL,
  `tipo_cuenta` varchar(255) NOT NULL DEFAULT 'Corriente',
  `saldo_actual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `saldo_efectivo` decimal(12,2) NOT NULL DEFAULT 0.00,
  `saldo_ach` decimal(12,2) NOT NULL DEFAULT 0.00,
  `saldo_yappy` decimal(12,2) NOT NULL DEFAULT 0.00,
  `moneda` varchar(255) NOT NULL DEFAULT 'USD',
  `metodo_pago` enum('ACH','Yappy','Efectivo') NOT NULL DEFAULT 'ACH',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deposito_efectivo` decimal(15,2) NOT NULL DEFAULT 0.00,
  `ach` decimal(15,2) NOT NULL DEFAULT 0.00,
  `yapy` decimal(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuentas_por_cobrar`
--

CREATE TABLE `cuentas_por_cobrar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `saldo_pendiente` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuentas_por_pagar`
--

CREATE TABLE `cuentas_por_pagar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `compra_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proveedor_id` bigint(20) UNSIGNED NOT NULL,
  `monto_total` decimal(8,2) NOT NULL,
  `saldo_pendiente` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `compra_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detalle_proformas`
--

CREATE TABLE `detalle_proformas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proforma_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `impuesto` decimal(8,4) NOT NULL,
  `descuento` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detalle_venta_tienda`
--

CREATE TABLE `detalle_venta_tienda` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `detalle_venta_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documentos`
--

CREATE TABLE `documentos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documentos`
--

INSERT INTO `documentos` (`id`, `tipo_documento`, `created_at`, `updated_at`) VALUES
(1, 'DNI', NULL, NULL),
(2, 'Pasaporte', NULL, NULL),
(3, 'RUC', NULL, NULL),
(4, 'Carnet Extranjería', NULL, NULL),
(5, 'DNI', NULL, NULL),
(6, 'Pasaporte', NULL, NULL),
(7, 'RUC', NULL, NULL),
(8, 'Carnet Extranjería', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `egresos`
--

CREATE TABLE `egresos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `concepto` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `compra_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `empleados`
--

CREATE TABLE `empleados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `cedula` varchar(255) DEFAULT NULL COMMENT 'Cédula o identificación única',
  `cargo` varchar(255) DEFAULT NULL COMMENT 'Puesto o rol',
  `salario_base` decimal(10,2) NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_contratacion` date DEFAULT NULL COMMENT 'Fecha de inicio',
  `estado` varchar(255) NOT NULL DEFAULT 'activo' COMMENT 'activo, inactivo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `empleados`
--

INSERT INTO `empleados` (`id`, `nombre`, `cedula`, `cargo`, `salario_base`, `tienda_id`, `fecha_contratacion`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Alejandro Rangel', '23213213', 'Vendedor', 500.00, 1, '2025-08-18', 'Activo', '2025-08-19 01:50:43', '2025-08-19 02:25:31'),
(2, 'Josue Alibey Rangel', '45645687798', 'Vendedor', 500.00, 1, '2025-08-18', 'Activo', '2025-08-19 02:15:56', '2025-08-20 20:56:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `gastos`
--

CREATE TABLE `gastos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `concepto` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(255) DEFAULT NULL,
  `numero_documento` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado` varchar(255) NOT NULL DEFAULT 'pagado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `horas_extras`
--

CREATE TABLE `horas_extras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `empleado_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL COMMENT 'Fecha de las horas extras',
  `horas` decimal(5,2) NOT NULL COMMENT 'Cantidad de horas extras',
  `tarifa_hora_extra` decimal(10,2) NOT NULL COMMENT 'Tarifa por hora extra',
  `monto` decimal(10,2) NOT NULL COMMENT 'Monto total por horas extras',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ingresos`
--

CREATE TABLE `ingresos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `metodo_pago` enum('Efectivo','ACH','Yapy') NOT NULL DEFAULT 'Efectivo',
  `concepto` varchar(255) NOT NULL DEFAULT 'Sin concepto',
  `monto` decimal(10,2) NOT NULL,
  `venta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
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
-- Table structure for table `marcas`
--

CREATE TABLE `marcas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Promax', '2025-08-10 01:23:15', '2025-08-10 01:23:15'),
(2, 'China', '2025-08-10 01:23:24', '2025-08-20 20:50:03');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_02_18_003620_create_categorias_table', 1),
(5, '2025_02_18_003620_create_documentos_table', 1),
(6, '2025_02_18_003620_create_marcas_table', 1),
(7, '2025_02_18_003620_create_personas_table', 1),
(8, '2025_02_18_003620_create_presentaciones_table', 1),
(9, '2025_02_18_003621_create_clientes_table', 1),
(10, '2025_02_18_003621_create_comprobantes_table', 1),
(11, '2025_02_18_003621_create_empleados_table', 1),
(12, '2025_02_18_003621_create_productos_table', 1),
(13, '2025_02_18_003621_create_proveedores_table_new_relation', 1),
(14, '2025_02_18_003621_create_stock_table', 1),
(15, '2025_02_18_003622_create_compras_table', 1),
(16, '2025_02_18_003622_create_detalle_compras_table', 1),
(17, '2025_02_18_003622_create_proformas_table', 1),
(18, '2025_02_18_003622_create_ventas_table', 1),
(19, '2025_02_18_003623_create_cuentas_por_cobrar_table', 1),
(20, '2025_02_18_003623_create_detalle_proformas_table', 1),
(21, '2025_02_18_003623_create_egresos_table', 1),
(22, '2025_02_18_003623_create_ingresos_table', 1),
(23, '2025_02_18_003624_create_arqueo_de_cajas_table', 1),
(24, '2025_02_18_003624_create_gastos_table', 1),
(25, '2025_02_18_003624_create_nomina_table', 1),
(26, '2025_02_18_100000_create_detalle_ventas_table', 1),
(27, '2025_02_22_013723_add_presentacion_to_productos_table', 1),
(28, '2025_02_22_022113_add_estado_to_productos_table', 1),
(29, '2025_02_22_211030_add_stock_minimo_to_stock_table', 1),
(30, '2025_02_22_211209_create_stock_movimientos_table', 1),
(31, '2025_02_22_213037_create_tiendas_table', 1),
(32, '2025_02_22_214429_add_estado_to_tiendas_table', 1),
(33, '2025_02_22_223835_modify_stock_table_add_foreign_keys', 1),
(34, '2025_02_26_005513_add_tienda_id_to_stock_movimientos_table', 1),
(35, '2025_03_01_224745_create_cuentas_por_pagar_table', 1),
(36, '2025_03_03_161930_create_compra_producto_table', 1),
(37, '2025_03_03_162027_create_producto_venta_table', 1),
(38, '2025_03_03_223330_update_stock_movimientos_table', 1),
(39, '2025_03_04_160147_modify_personas_table', 1),
(40, '2025_03_04_162421_drop_numero_documento_from_documentos_table', 1),
(41, '2025_03_04_223659_rename_proveedore_id_to_proveedor_id_in_compras_table', 1),
(42, '2025_03_04_235802_modificar_compras_table', 1),
(43, '2025_03_05_001535_modificar_detalle_compras_table_v3', 1),
(44, '2025_03_05_001823_modificar_egresos_table', 1),
(45, '2025_03_05_003149_agregar_saldo_pendiente_a_cuentas_por_pagar', 1),
(46, '2025_03_05_003515_crear_tabla_abonos_cuentas_por_pagar', 1),
(47, '2025_03_07_020942_make_tienda_id_nullable_in_stock_table', 1),
(48, '2025_03_08_023454_update_foreign_key_on_cuentas_por_pagar_table', 1),
(49, '2025_03_08_205152_add_compra_id_to_cuentas_por_pagar_table', 1),
(50, '2025_03_13_011503_create_abonoscpp_table', 1),
(51, '2025_03_18_002450_add_fields_to_ventas_table', 1),
(52, '2025_03_18_003042_adjust_detalle_ventas_foreign_keys', 1),
(53, '2025_03_18_005350_adjust_cuentas_por_cobrar_table', 1),
(54, '2025_03_18_005557_add_venta_id_to_ingresos_table', 1),
(55, '2025_03_18_005639_create_abonos_cxc_table', 1),
(56, '2025_03_18_010207_drop_detalle_ventas_table', 1),
(57, '2025_03_18_022430_add_precio_venta_to_stock_table', 1),
(58, '2025_03_20_010955_create_venta_productos_table', 1),
(59, '2025_03_21_012647_create_arqueos_table', 1),
(60, '2025_03_21_191024_update_gastos_table_add_missing_fields', 1),
(61, '2025_03_21_195516_create_hora_extras_table', 1),
(62, '2025_03_21_200924_update_empleados_table_add_missing_fields', 1),
(63, '2025_03_21_201009_update_nomina_table_add_missing_fields', 1),
(64, '2025_03_22_174133_drop_abonos_cuentas_por_pagar_table', 1),
(65, '2025_03_22_194358_drop_compra_producto_table', 1),
(66, '2025_03_26_010802_add_default_value_to_concepto_in_ingresos', 1),
(67, '2025_03_28_171257_rename_abonos_cxc_to_abonos_cpc', 1),
(68, '2025_03_28_173145_create_stock_ajustes_table', 1),
(69, '2025_03_31_203154_update_detalle_ventas_table', 1),
(70, '2025_04_16_013421_alter_ventas_table_make_tienda_id_nullable', 1),
(71, '2025_04_16_013519_create_detalle_venta_tienda_table', 1),
(72, '2025_04_29_021939_create_personal_access_tokens_table', 1),
(73, '2025_07_12_170044_create_cuentas_bancarias_table', 1),
(74, '2025_07_12_170104_create_movimientos_bancarios_table', 1),
(75, '2025_07_12_170117_create_conciliaciones_bancarias_table', 1),
(76, '2025_07_12_204331_create_permission_tables', 1),
(77, '2025_07_15_010750_update_cuentas_bancarias_table', 2),
(78, '2025_07_18_003243_cuentas_contables', 3),
(80, '2025_08_13_210426_make_nombre_banco_nullable_in_cuentas_bancarias', 4),
(81, '2025_08_23_203308_update_metodo_pago_in_cuentas_bancarias', 5),
(82, '2025_08_25_214145_add_method_breakdown_to_cuentas_bancarias', 6),
(83, '2025_08_30_194941_add_metodo_pago_to_cuentas_bancarias_table', 7),
(84, '2025_08_30_195017_update_metodo_pago_data_in_cuentas_bancarias', 7),
(85, '2025_08_30_195152_update_cuentas_bancarias_tipos_pago_table', 7),
(86, '2025_09_06_203325_update_tipo_pago_enum_in_compras_table', 7),
(87, '2025_09_10_222920_2025_09_10_000000_fix_cuentas_por_pagar_y_abonos', 7),
(88, '2025_09_13_195226_add_cuenta_bancaria_id_to_abonoscpp_table', 8),
(89, '2025_10_02_172538_add_egreso_id_to_movimientos_bancarios', 9),
(90, '2025_10_02_210530_add_detalle_to_movimientos_bancarios_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Table structure for table `movimientos_bancarios`
--

CREATE TABLE `movimientos_bancarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuenta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cuenta_bancaria_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` enum('ingreso','egreso','transferencia') NOT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `monto` decimal(12,2) NOT NULL,
  `egreso_id` bigint(20) UNSIGNED DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha` date NOT NULL,
  `cuenta_destino_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nomina`
--

CREATE TABLE `nomina` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `empleado_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_fin` date NOT NULL,
  `salario_base` decimal(10,2) DEFAULT NULL COMMENT 'Salario base del período',
  `horas_extras` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Monto por horas extras',
  `total_pagado` decimal(10,2) NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL COMMENT 'Inicio del período'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'ver-categoria', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(2, 'crear-categoria', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(3, 'editar-categoria', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(4, 'eliminar-categoria', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(5, 'ver-cliente', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(6, 'crear-cliente', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(7, 'editar-cliente', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(8, 'eliminar-cliente', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(9, 'ver-abonos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(10, 'crear-abonos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(11, 'ver-detalle-abono', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(12, 'ver-abonos-cpp', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(13, 'crear-abonos-cpp', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(14, 'ver-detalle-abono-cpp', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(15, 'ver-arqueos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(16, 'crear-arqueos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(17, 'calcular-arqueo', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(18, 'ver-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(19, 'crear-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(20, 'guardar-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(21, 'ver-detalle-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(22, 'editar-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(23, 'actualizar-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(24, 'eliminar-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(25, 'generar-pdf-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(26, 'pagar-saldo-compras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(27, 'ver-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(28, 'crear-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(29, 'guardar-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(30, 'editar-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(31, 'actualizar-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(32, 'eliminar-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(33, 'filtrar-cuentas-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(34, 'ver-detalle-cuenta-cobrar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(35, 'ver-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(36, 'crear-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(37, 'guardar-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(38, 'editar-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(39, 'actualizar-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(40, 'eliminar-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(41, 'filtrar-cuentas-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(42, 'ver-detalle-cuenta-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(43, 'ver-abonos-cuenta-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(44, 'crear-abonos-cuenta-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(45, 'guardar-abonos-cuenta-pagar', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(46, 'ver-detalles-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(47, 'crear-detalles-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(48, 'guardar-detalles-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(49, 'editar-detalles-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(50, 'actualizar-detalles-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(51, 'eliminar-detalles-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(52, 'ver-detalle-compra', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(53, 'ver-egresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(54, 'crear-egresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(55, 'guardar-egresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(56, 'editar-egresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(57, 'actualizar-egresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(58, 'eliminar-egresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(59, 'ver-detalle-egreso', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(60, 'ver-empleados', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(61, 'crear-empleados', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(62, 'guardar-empleados', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(63, 'editar-empleados', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(64, 'actualizar-empleados', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(65, 'eliminar-empleados', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(66, 'ver-gastos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(67, 'crear-gastos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(68, 'guardar-gastos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(69, 'editar-gastos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(70, 'actualizar-gastos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(71, 'eliminar-gastos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(72, 'ver-horas-extras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(73, 'crear-horas-extras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(74, 'guardar-horas-extras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(75, 'editar-horas-extras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(76, 'actualizar-horas-extras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(77, 'eliminar-horas-extras', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(78, 'ver-ingresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(79, 'crear-ingresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(80, 'guardar-ingresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(81, 'editar-ingresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(82, 'actualizar-ingresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(83, 'eliminar-ingresos', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(84, 'ver-marcas', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(85, 'crear-marcas', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(86, 'guardar-marcas', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(87, 'editar-marcas', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(88, 'actualizar-marcas', 'web', '2025-07-13 01:52:41', '2025-07-13 01:52:41'),
(89, 'eliminar-marcas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(90, 'ver-nominas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(91, 'crear-nominas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(92, 'guardar-nominas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(93, 'editar-nominas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(94, 'actualizar-nominas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(95, 'eliminar-nominas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(96, 'ver-presentaciones', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(97, 'crear-presentaciones', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(98, 'guardar-presentaciones', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(99, 'editar-presentaciones', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(100, 'actualizar-presentaciones', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(101, 'eliminar-presentaciones', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(102, 'ver-productos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(103, 'crear-productos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(104, 'guardar-productos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(105, 'editar-productos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(106, 'actualizar-productos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(107, 'eliminar-productos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(108, 'ver-proveedores', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(109, 'crear-proveedores', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(110, 'guardar-proveedores', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(111, 'editar-proveedores', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(112, 'actualizar-proveedores', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(113, 'eliminar-proveedores', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(114, 'ver-saldos', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(115, 'ver-ajustes-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(116, 'crear-ajustes-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(117, 'editar-ajustes-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(118, 'eliminar-ajustes-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(119, 'ver-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(120, 'crear-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(121, 'editar-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(122, 'eliminar-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(123, 'ver-detalle-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(124, 'ajustar-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(125, 'ver-movimientos-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(126, 'crear-movimiento-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(127, 'editar-movimiento-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(128, 'eliminar-movimiento-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(129, 'ver-detalle-movimiento-stock', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(130, 'ver-tiendas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(131, 'crear-tienda', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(132, 'editar-tienda', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(133, 'eliminar-tienda', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(134, 'cambiar-estado-tienda', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(135, 'ver-ventas', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(136, 'crear-venta', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(137, 'editar-venta', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(138, 'eliminar-venta', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(139, 'ver-venta', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(140, 'generar-pdf-venta', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(141, 'ver-role', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(142, 'crear-role', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(143, 'editar-role', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(144, 'eliminar-role', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(145, 'ver-user', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(146, 'crear-user', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(147, 'editar-user', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(148, 'eliminar-user', 'web', '2025-07-13 01:52:42', '2025-07-13 01:52:42'),
(149, 'ver-cuentas-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(150, 'crear-cuentas-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(151, 'editar-cuentas-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(152, 'eliminar-cuentas-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(153, 'ver-conciliaciones-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(154, 'crear-conciliaciones-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(155, 'eliminar-conciliaciones-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(156, 'exportar-conciliaciones-bancarias', 'web', '2025-08-16 02:34:00', '2025-08-16 02:34:00'),
(157, 'ver-movimientos-bancarios', 'web', '2025-08-16 21:22:08', '2025-08-16 21:22:08'),
(158, 'crear-movimientos-bancarios', 'web', '2025-08-16 21:22:09', '2025-08-16 21:22:09'),
(159, 'editar-movimientos-bancarios', 'web', '2025-08-16 21:22:09', '2025-08-16 21:22:09'),
(160, 'eliminar-movimientos-bancarios', 'web', '2025-08-16 21:22:09', '2025-08-16 21:22:09'),
(161, 'exportar-reportes-bancos-pdf', 'web', '2025-08-16 21:22:09', '2025-08-16 21:22:09'),
(162, 'exportar-reportes-bancos-excel', 'web', '2025-08-16 21:22:09', '2025-08-16 21:22:09'),
(163, 'ver-dashboard-financiero', 'web', '2025-08-16 21:22:09', '2025-08-16 21:22:09');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personas`
--

CREATE TABLE `personas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(80) NOT NULL,
  `direccion` varchar(80) NOT NULL,
  `tipo_persona` varchar(20) NOT NULL,
  `estado` varchar(255) NOT NULL DEFAULT '1',
  `documento_id` bigint(20) UNSIGNED NOT NULL,
  `numero_documento` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personas`
--

INSERT INTO `personas` (`id`, `razon_social`, `direccion`, `tipo_persona`, `estado`, `documento_id`, `numero_documento`, `created_at`, `updated_at`) VALUES
(1, 'Imporkam', 'Juan Diaz', 'juridica', '1', 3, '2111', '2025-08-10 01:29:41', '2025-08-10 01:29:41'),
(2, 'ArielNuñez', 'Panama ciudad', 'natural', '1', 5, '123', '2025-08-10 01:30:16', '2025-08-19 01:50:14'),
(3, 'otroc', 'werwer', 'natural', '0', 7, '343wer', '2025-08-17 02:47:53', '2025-08-20 20:55:06'),
(4, 'asdasd', 'qweqwe', 'natural', '0', 5, 'fghfghfg', '2025-08-20 20:55:44', '2025-08-20 20:55:56');

-- --------------------------------------------------------

--
-- Table structure for table `presentaciones`
--

CREATE TABLE `presentaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `presentaciones`
--

INSERT INTO `presentaciones` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Cajas', '2025-08-10 01:23:37', '2025-08-17 02:43:55'),
(2, 'Rollo', '2025-08-10 01:23:46', '2025-08-10 01:23:46'),
(3, 'Unidades', '2025-08-10 01:23:55', '2025-08-20 20:50:27');

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_1` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_2` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_3` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_predeterminado` tinyint(4) NOT NULL DEFAULT 2,
  `descripcion` text DEFAULT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `marca_id` bigint(20) UNSIGNED NOT NULL,
  `presentacion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `img_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `nombre`, `costo`, `precio_1`, `precio_2`, `precio_3`, `precio_predeterminado`, `descripcion`, `categoria_id`, `marca_id`, `presentacion_id`, `img_path`, `created_at`, `updated_at`, `estado`) VALUES
(1, 'D004246', 'ALICATE DE PUNTA FORJADO MULTIFUNCIONAL - - $3.95', 0.00, 0.00, 0.00, 0.00, 2, NULL, 1, 1, 3, 'productos/NMf6jVS55G3lOxesadH3OQaqATkjllkBRH4o15kW.jpg', '2025-08-10 01:28:03', '2025-08-10 01:28:03', 1),
(2, 'AB001026', 'MANGUERA TRANSPARENTE REFORZADA 50MTS-164′ $22.00 -', 0.00, 0.00, 0.00, 0.00, 2, 'MANGUERA TRANSPARENTE REFORZADA', 4, 2, 2, 'productos/3Fp5unJSyil9635oxpEaekWx5yEbaMIsR6VMZvAZ.jpg', '2025-08-17 02:45:59', '2025-08-20 20:53:23', 1),
(3, 'C006599', 'CARBURADOR PARA HONDA GX390', 0.00, 0.00, 0.00, 0.00, 2, NULL, 4, 2, 3, 'productos/n4yMbazIAszTG9RcJwpvIOKokSPAOebOkJkJ9rb7.jpg', '2025-11-05 21:00:21', '2025-11-05 21:00:21', 1);

-- --------------------------------------------------------

--
-- Table structure for table `producto_venta`
--

CREATE TABLE `producto_venta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `descuento` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proformas`
--

CREATE TABLE `proformas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proveedores`
--

CREATE TABLE `proveedores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proveedores`
--

INSERT INTO `proveedores` (`id`, `persona_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-08-10 01:29:41', '2025-08-10 01:29:41'),
(2, 3, '2025-08-17 02:47:53', '2025-08-17 02:47:53');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'administrador', 'web', '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(2, 'Vendedor', 'web', '2025-08-16 02:36:47', '2025-08-16 02:36:47');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(83, 1),
(84, 1),
(85, 1),
(86, 1),
(87, 1),
(88, 1),
(89, 1),
(90, 1),
(91, 1),
(92, 1),
(93, 1),
(94, 1),
(95, 1),
(96, 1),
(97, 1),
(98, 1),
(99, 1),
(100, 1),
(101, 1),
(102, 1),
(103, 1),
(104, 1),
(105, 1),
(106, 1),
(107, 1),
(108, 1),
(109, 1),
(110, 1),
(111, 1),
(112, 1),
(113, 1),
(114, 1),
(115, 1),
(116, 1),
(117, 1),
(118, 1),
(119, 1),
(120, 1),
(121, 1),
(122, 1),
(123, 1),
(124, 1),
(125, 1),
(126, 1),
(127, 1),
(128, 1),
(129, 1),
(130, 1),
(131, 1),
(132, 1),
(133, 1),
(134, 1),
(135, 1),
(136, 1),
(137, 1),
(138, 1),
(139, 1),
(140, 1),
(141, 1),
(142, 1),
(143, 1),
(144, 1),
(145, 1),
(146, 1),
(147, 1),
(148, 1),
(149, 1),
(150, 1),
(151, 1),
(152, 1),
(153, 1),
(154, 1),
(155, 1),
(156, 1),
(157, 1),
(158, 1),
(159, 1),
(160, 1),
(161, 1),
(162, 1),
(163, 1),
(1, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(10, 2),
(11, 2),
(12, 2);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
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
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1eyyeswKTmhjVQTFqFAoPLFvrvKJbOBSwpCVLP9G', 1, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64; rv:140.0) Gecko/20100101 Firefox/140.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiczlVRUZvYzVWbFpic1VzYkR5YmY4UGlLNzc1eHFmczZ0VG51SXVIRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1762372119);

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `precio_venta` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stock_minimo` int(11) NOT NULL DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_ajustes`
--

CREATE TABLE `stock_ajustes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad_ajustada` int(11) NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_movimientos`
--

CREATE TABLE `stock_movimientos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `tipo` enum('entrada','salida','ajuste') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_movimiento` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tiendas`
--

CREATE TABLE `tiendas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiendas`
--

INSERT INTO `tiendas` (`id`, `nombre`, `direccion`, `created_at`, `updated_at`, `estado`) VALUES
(1, 'Deposito Apartamento', 'Parque Lefevre', '2025-08-10 01:24:30', '2025-08-10 01:24:30', 1),
(2, 'Pick Up Express', 'Plaza Concordia', '2025-08-10 01:24:41', '2025-08-10 01:24:41', 1),
(3, 'Pick Up Express 2', 'Villa Lucre', '2025-08-10 01:24:52', '2025-08-20 20:51:02', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Josue Rangel', 'josue@gmail.com', NULL, '$2y$12$AANzY5DDS373Ut6DUq//bOxwPrrzttX4SieqHg6dt6ZJXuikU6eOy', NULL, '2025-07-13 01:52:40', '2025-07-13 01:52:40'),
(3, 'Alejandro Rangel', 'ale@gmail.com', NULL, '$2y$12$N.P4slrVA.7DiCYKGI4w8eblilZDo9JaH2lTftSBZa7i4LNm6rJc2', NULL, '2025-08-16 02:37:30', '2025-08-16 02:37:30');

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `impuesto` decimal(8,2) NOT NULL,
  `numero_comprobante` varchar(255) NOT NULL,
  `tipo_pago` varchar(255) NOT NULL,
  `tienda_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total` decimal(8,2) NOT NULL,
  `monto_pagado` decimal(8,2) NOT NULL DEFAULT 0.00,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `comprobante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `venta_productos`
--

CREATE TABLE `venta_productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `impuesto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abonoscpp`
--
ALTER TABLE `abonoscpp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `abonoscpp_cuenta_por_pagar_id_foreign` (`cuenta_por_pagar_id`),
  ADD KEY `abonoscpp_cuenta_bancaria_id_foreign` (`cuenta_bancaria_id`);

--
-- Indexes for table `abonos_cpc`
--
ALTER TABLE `abonos_cpc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `abonos_cxc_cuenta_por_cobrar_id_foreign` (`cuenta_por_cobrar_id`);

--
-- Indexes for table `arqueos`
--
ALTER TABLE `arqueos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `arqueos_user_id_foreign` (`user_id`),
  ADD KEY `arqueos_tienda_id_foreign` (`tienda_id`);

--
-- Indexes for table `arqueo_de_cajas`
--
ALTER TABLE `arqueo_de_cajas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `caja_efectivo`
--
ALTER TABLE `caja_efectivo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_persona_id_unique` (`persona_id`);

--
-- Indexes for table `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compras_comprobante_id_foreign` (`comprobante_id`),
  ADD KEY `compras_proveedore_id_foreign` (`proveedor_id`),
  ADD KEY `compras_tienda_id_foreign` (`tienda_id`),
  ADD KEY `compras_egreso_id_foreign` (`egreso_id`),
  ADD KEY `compras_cuentas_por_pagar_id_foreign` (`cuentas_por_pagar_id`);

--
-- Indexes for table `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `conciliaciones_bancarias`
--
ALTER TABLE `conciliaciones_bancarias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conciliaciones_bancarias_cuenta_bancaria_id_foreign` (`cuenta_bancaria_id`);

--
-- Indexes for table `cuentas_bancarias`
--
ALTER TABLE `cuentas_bancarias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuentas_por_cobrar_cliente_id_foreign` (`cliente_id`),
  ADD KEY `cuentas_por_cobrar_venta_id_foreign` (`venta_id`);

--
-- Indexes for table `cuentas_por_pagar`
--
ALTER TABLE `cuentas_por_pagar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuentas_por_pagar_proveedor_id_foreign` (`proveedor_id`),
  ADD KEY `cuentas_por_pagar_compra_id_foreign` (`compra_id`);

--
-- Indexes for table `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_compras_compra_id_foreign` (`compra_id`),
  ADD KEY `detalle_compras_producto_id_foreign` (`producto_id`);

--
-- Indexes for table `detalle_proformas`
--
ALTER TABLE `detalle_proformas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_proformas_proforma_id_foreign` (`proforma_id`),
  ADD KEY `detalle_proformas_producto_id_foreign` (`producto_id`);

--
-- Indexes for table `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_ventas_producto_id_foreign` (`producto_id`),
  ADD KEY `detalle_ventas_venta_id_foreign` (`venta_id`);

--
-- Indexes for table `detalle_venta_tienda`
--
ALTER TABLE `detalle_venta_tienda`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_venta_tienda_detalle_venta_id_foreign` (`detalle_venta_id`),
  ADD KEY `detalle_venta_tienda_tienda_id_foreign` (`tienda_id`);

--
-- Indexes for table `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `egresos`
--
ALTER TABLE `egresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `egresos_compra_id_foreign` (`compra_id`);

--
-- Indexes for table `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `empleados_cedula_unique` (`cedula`),
  ADD KEY `empleados_tienda_id_foreign` (`tienda_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gastos_tienda_id_foreign` (`tienda_id`),
  ADD KEY `gastos_user_id_foreign` (`user_id`);

--
-- Indexes for table `horas_extras`
--
ALTER TABLE `horas_extras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `horas_extras_empleado_id_foreign` (`empleado_id`);

--
-- Indexes for table `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ingresos_venta_id_foreign` (`venta_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `movimientos_bancarios`
--
ALTER TABLE `movimientos_bancarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movimientos_bancarios_cuenta_bancaria_id_foreign` (`cuenta_bancaria_id`),
  ADD KEY `movimientos_bancarios_cuenta_destino_id_foreign` (`cuenta_destino_id`),
  ADD KEY `movimientos_bancarios_egreso_id_foreign` (`egreso_id`);

--
-- Indexes for table `nomina`
--
ALTER TABLE `nomina`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nomina_empleado_id_foreign` (`empleado_id`),
  ADD KEY `nomina_tienda_id_foreign` (`tienda_id`),
  ADD KEY `nomina_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personas_documento_id_foreign` (`documento_id`);

--
-- Indexes for table `presentaciones`
--
ALTER TABLE `presentaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productos_categoria_id_foreign` (`categoria_id`),
  ADD KEY `productos_marca_id_foreign` (`marca_id`),
  ADD KEY `productos_presentacion_id_foreign` (`presentacion_id`);

--
-- Indexes for table `producto_venta`
--
ALTER TABLE `producto_venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_venta_venta_id_foreign` (`venta_id`),
  ADD KEY `producto_venta_producto_id_foreign` (`producto_id`);

--
-- Indexes for table `proformas`
--
ALTER TABLE `proformas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proformas_cliente_id_foreign` (`cliente_id`);

--
-- Indexes for table `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proveedores_persona_id_unique` (`persona_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_producto_id_foreign` (`producto_id`),
  ADD KEY `stock_tienda_id_foreign` (`tienda_id`);

--
-- Indexes for table `stock_ajustes`
--
ALTER TABLE `stock_ajustes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_ajustes_producto_id_foreign` (`producto_id`),
  ADD KEY `stock_ajustes_usuario_id_foreign` (`usuario_id`);

--
-- Indexes for table `stock_movimientos`
--
ALTER TABLE `stock_movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_movimientos_producto` (`producto_id`),
  ADD KEY `fk_stock_movimientos_tienda` (`tienda_id`);

--
-- Indexes for table `tiendas`
--
ALTER TABLE `tiendas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventas_cliente_id_foreign` (`cliente_id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`),
  ADD KEY `ventas_comprobante_id_foreign` (`comprobante_id`),
  ADD KEY `ventas_tienda_id_foreign` (`tienda_id`);

--
-- Indexes for table `venta_productos`
--
ALTER TABLE `venta_productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_productos_venta_id_foreign` (`venta_id`),
  ADD KEY `venta_productos_producto_id_foreign` (`producto_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abonoscpp`
--
ALTER TABLE `abonoscpp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `abonos_cpc`
--
ALTER TABLE `abonos_cpc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `arqueos`
--
ALTER TABLE `arqueos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `arqueo_de_cajas`
--
ALTER TABLE `arqueo_de_cajas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `caja_efectivo`
--
ALTER TABLE `caja_efectivo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `compras`
--
ALTER TABLE `compras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `conciliaciones_bancarias`
--
ALTER TABLE `conciliaciones_bancarias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cuentas_bancarias`
--
ALTER TABLE `cuentas_bancarias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cuentas_por_pagar`
--
ALTER TABLE `cuentas_por_pagar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detalle_proformas`
--
ALTER TABLE `detalle_proformas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detalle_venta_tienda`
--
ALTER TABLE `detalle_venta_tienda`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documentos`
--
ALTER TABLE `documentos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `egresos`
--
ALTER TABLE `egresos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gastos`
--
ALTER TABLE `gastos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `horas_extras`
--
ALTER TABLE `horas_extras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `movimientos_bancarios`
--
ALTER TABLE `movimientos_bancarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nomina`
--
ALTER TABLE `nomina`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personas`
--
ALTER TABLE `personas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `presentaciones`
--
ALTER TABLE `presentaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `producto_venta`
--
ALTER TABLE `producto_venta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proformas`
--
ALTER TABLE `proformas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_ajustes`
--
ALTER TABLE `stock_ajustes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movimientos`
--
ALTER TABLE `stock_movimientos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tiendas`
--
ALTER TABLE `tiendas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `venta_productos`
--
ALTER TABLE `venta_productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `abonoscpp`
--
ALTER TABLE `abonoscpp`
  ADD CONSTRAINT `abonoscpp_cuenta_bancaria_id_foreign` FOREIGN KEY (`cuenta_bancaria_id`) REFERENCES `cuentas_bancarias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `abonoscpp_cuenta_por_pagar_id_foreign` FOREIGN KEY (`cuenta_por_pagar_id`) REFERENCES `cuentas_por_pagar` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `abonos_cpc`
--
ALTER TABLE `abonos_cpc`
  ADD CONSTRAINT `abonos_cxc_cuenta_por_cobrar_id_foreign` FOREIGN KEY (`cuenta_por_cobrar_id`) REFERENCES `cuentas_por_cobrar` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `arqueos`
--
ALTER TABLE `arqueos`
  ADD CONSTRAINT `arqueos_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `arqueos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compras_cuentas_por_pagar_id_foreign` FOREIGN KEY (`cuentas_por_pagar_id`) REFERENCES `cuentas_por_pagar` (`id`),
  ADD CONSTRAINT `compras_egreso_id_foreign` FOREIGN KEY (`egreso_id`) REFERENCES `egresos` (`id`),
  ADD CONSTRAINT `compras_proveedore_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compras_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`);

--
-- Constraints for table `conciliaciones_bancarias`
--
ALTER TABLE `conciliaciones_bancarias`
  ADD CONSTRAINT `conciliaciones_bancarias_cuenta_bancaria_id_foreign` FOREIGN KEY (`cuenta_bancaria_id`) REFERENCES `cuentas_bancarias` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  ADD CONSTRAINT `cuentas_por_cobrar_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `cuentas_por_cobrar_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cuentas_por_pagar`
--
ALTER TABLE `cuentas_por_pagar`
  ADD CONSTRAINT `cuentas_por_pagar_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cuentas_por_pagar_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `detalle_compras_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_compras_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Constraints for table `detalle_proformas`
--
ALTER TABLE `detalle_proformas`
  ADD CONSTRAINT `detalle_proformas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `detalle_proformas_proforma_id_foreign` FOREIGN KEY (`proforma_id`) REFERENCES `proformas` (`id`);

--
-- Constraints for table `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ventas_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detalle_venta_tienda`
--
ALTER TABLE `detalle_venta_tienda`
  ADD CONSTRAINT `detalle_venta_tienda_detalle_venta_id_foreign` FOREIGN KEY (`detalle_venta_id`) REFERENCES `detalle_ventas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_venta_tienda_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `egresos`
--
ALTER TABLE `egresos`
  ADD CONSTRAINT `egresos_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`);

--
-- Constraints for table `gastos`
--
ALTER TABLE `gastos`
  ADD CONSTRAINT `gastos_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `gastos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `horas_extras`
--
ALTER TABLE `horas_extras`
  ADD CONSTRAINT `horas_extras_empleado_id_foreign` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`);

--
-- Constraints for table `ingresos`
--
ALTER TABLE `ingresos`
  ADD CONSTRAINT `ingresos_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `movimientos_bancarios`
--
ALTER TABLE `movimientos_bancarios`
  ADD CONSTRAINT `movimientos_bancarios_cuenta_bancaria_id_foreign` FOREIGN KEY (`cuenta_bancaria_id`) REFERENCES `cuentas_bancarias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movimientos_bancarios_cuenta_destino_id_foreign` FOREIGN KEY (`cuenta_destino_id`) REFERENCES `cuentas_bancarias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `movimientos_bancarios_egreso_id_foreign` FOREIGN KEY (`egreso_id`) REFERENCES `egresos` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `nomina`
--
ALTER TABLE `nomina`
  ADD CONSTRAINT `nomina_empleado_id_foreign` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`),
  ADD CONSTRAINT `nomina_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `nomina_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `personas`
--
ALTER TABLE `personas`
  ADD CONSTRAINT `personas_documento_id_foreign` FOREIGN KEY (`documento_id`) REFERENCES `documentos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `productos_marca_id_foreign` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`),
  ADD CONSTRAINT `productos_presentacion_id_foreign` FOREIGN KEY (`presentacion_id`) REFERENCES `presentaciones` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `producto_venta`
--
ALTER TABLE `producto_venta`
  ADD CONSTRAINT `producto_venta_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_venta_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `proformas`
--
ALTER TABLE `proformas`
  ADD CONSTRAINT `proformas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);

--
-- Constraints for table `proveedores`
--
ALTER TABLE `proveedores`
  ADD CONSTRAINT `proveedores_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `stock_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`);

--
-- Constraints for table `stock_ajustes`
--
ALTER TABLE `stock_ajustes`
  ADD CONSTRAINT `stock_ajustes_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `stock_ajustes_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `stock_movimientos`
--
ALTER TABLE `stock_movimientos`
  ADD CONSTRAINT `fk_stock_movimientos_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_stock_movimientos_tienda` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `venta_productos`
--
ALTER TABLE `venta_productos`
  ADD CONSTRAINT `venta_productos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venta_productos_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
