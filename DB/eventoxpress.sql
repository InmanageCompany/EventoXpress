-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2024 a las 17:38:43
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
-- Base de datos: `eventoxpress`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `id` int(4) NOT NULL,
  `name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'tipo disney'),
(2, 'JSDJASJAJASJASJASDJDSAJ'),
(3, 'PORRO'),
(4, 'tyhjuk'),
(5, 'tyhjuk'),
(6, 'tyhju'),
(7, 'shshhshs'),
(8, 'shshhshs'),
(9, 'shshhshs'),
(10, 'shshhshs'),
(11, 'dtravestis'),
(12, 'dtravestis'),
(13, 'anashe'),
(14, 'estación de tren');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `countries`
--

CREATE TABLE `countries` (
  `id` int(10) NOT NULL,
  `country_name` tinytext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `countries`
--

INSERT INTO `countries` (`id`, `country_name`) VALUES
(1, 'Argentina'),
(2, 'Bolivia'),
(3, 'Chile'),
(4, 'Paraguay'),
(5, 'Peru'),
(6, 'Uruguay');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `country_destination` varchar(255) DEFAULT NULL,
  `event_type` varchar(255) DEFAULT NULL,
  `age_restriction` varchar(10) DEFAULT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `event_category` varchar(255) DEFAULT NULL,
  `event_description` text DEFAULT NULL,
  `event_start_date` date DEFAULT NULL,
  `event_start_time` time DEFAULT NULL,
  `event_end_date` date DEFAULT NULL,
  `event_end_time` time DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `locality` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `available_tickets` int(11) DEFAULT NULL,
  `vip_tickets` int(11) DEFAULT NULL,
  `premium_tickets` int(11) DEFAULT NULL,
  `general_tickets` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `genders`
--

CREATE TABLE `genders` (
  `id` int(10) NOT NULL,
  `gender_name` tinytext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `genders`
--

INSERT INTO `genders` (`id`, `gender_name`) VALUES
(1, 'Femenino'),
(2, 'Masculino'),
(3, 'Otro'),
(4, 'Prefiero no decirlo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `locations`
--

CREATE TABLE `locations` (
  `id` int(4) NOT NULL,
  `country_id` int(10) NOT NULL,
  `locality` varchar(64) NOT NULL,
  `province` varchar(32) NOT NULL,
  `address` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `locations`
--

INSERT INTO `locations` (`id`, `country_id`, `locality`, `province`, `address`) VALUES
(1, 1, 'Parque chacabuco', '', 'calle caperucita 1181'),
(2, 1, 'montevideo', 'rio-negro', ' Santa Miria 2006'),
(3, 1, 'cañuelas', 'mendoza', 'Brasil, Portugal '),
(4, 1, 'montevideo', 'chubut', 'La Rioja '),
(5, 1, 'montevideo', 'mendoza', 'erctvyb'),
(6, 1, 'montevideo', 'mendoza', 'erctvyb'),
(7, 1, 'montevideo', 'mendoza', 'erctvyb'),
(8, 1, 'montevideo', 'mendoza', 'erctvyb'),
(9, 1, 'montevideo', 'mendoza', 'erctvyb'),
(10, 1, 'montevideo', 'mendoza', 'erctvyb'),
(11, 1, 'montevideo', 'mendoza', 'erctvyb'),
(12, 1, 'cañuelas', 'rio-negro', 'fdfdfdfdf'),
(13, 1, 'cañuelas', 'rio-negro', 'fdfdfdfdf23'),
(14, 1, 'montevideo', 'chubut', ' Valencia - Frente Bioparc'),
(15, 1, 'montevideo', 'chubut', 'Rioja - San Luis');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `type_venue`
--

CREATE TABLE `type_venue` (
  `id` int(4) NOT NULL,
  `name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `type_venue`
--

INSERT INTO `type_venue` (`id`, `name`) VALUES
(1, 'Publico'),
(2, 'Privado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(4) NOT NULL,
  `gender_id` int(10) NOT NULL,
  `country_id` int(10) NOT NULL,
  `full_name` text NOT NULL,
  `user_name` tinytext NOT NULL,
  `dni` int(16) NOT NULL,
  `email` varchar(32) NOT NULL,
  `birthdate` date DEFAULT NULL,
  `phone` int(16) NOT NULL,
  `photo` int(8) DEFAULT NULL,
  `password` varchar(32) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `deleted_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `gender_id`, `country_id`, `full_name`, `user_name`, `dni`, `email`, `birthdate`, `phone`, `photo`, `password`, `created_at`, `deleted_at`) VALUES
(1, 2, 2, 'ced', 'kira yoshikage', 12323, 'pe@gmail.com', '2004-12-09', 12323, NULL, 'mer', '2024-10-27', '2024-10-27'),
(2, 2, 1, 'ced', 'joseph joestar', 1237473, 'ningendurayo@gmail.com', '1986-09-05', 1147589, NULL, 'ker', '2024-10-27', '2024-10-27'),
(3, 2, 5, 'ced', 'dio brando', 1237473, 'zawarudo@gmail.com', '1986-09-05', 1147589, NULL, 'konodioda', '2024-10-27', '2024-10-27'),
(4, 4, 1, 'sansan', 'sansan', 23344556, 'sansan223@gmail.com', '2222-02-22', 1123232233, NULL, 'sansansan', '2024-11-25', '2024-11-25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venues`
--

CREATE TABLE `venues` (
  `id` int(4) NOT NULL,
  `type_venue_id` int(4) NOT NULL,
  `user_id` int(4) NOT NULL,
  `category_id` int(4) NOT NULL,
  `locations_id` int(4) NOT NULL,
  `description` varchar(6000) NOT NULL,
  `beginning` date NOT NULL,
  `ending` date NOT NULL,
  `image` varchar(255) NOT NULL,
  `name` varchar(64) NOT NULL,
  `suitable_for_all_audiences` int(2) NOT NULL,
  `created_at` tinyint(1) NOT NULL DEFAULT current_timestamp(),
  `deleted_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `venues`
--

INSERT INTO `venues` (`id`, `type_venue_id`, `user_id`, `category_id`, `locations_id`, `description`, `beginning`, `ending`, `image`, `name`, `suitable_for_all_audiences`, `created_at`, `deleted_at`) VALUES
(13, 1, 4, 13, 14, 'sdasdasdsad', '2093-02-22', '1099-01-22', 'views/img/uploads/wos.jpg', 'WONDER_LAND EN VALENCIA', 0, 127, '2024-11-27'),
(14, 1, 4, 14, 15, 'COntraseña', '1009-02-01', '1005-02-13', 'views/img/uploads/guidara_blanca.jpg', 'CONFERENCIA', 0, 127, '2024-11-27');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indices de la tabla `genders`
--
ALTER TABLE `genders`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `locations_id_countries` (`country_id`);

--
-- Indices de la tabla `type_venue`
--
ALTER TABLE `type_venue`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gender_id` (`gender_id`),
  ADD KEY `country_id` (`country_id`);

--
-- Indices de la tabla `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_id_venues` (`user_id`),
  ADD KEY `typeVenueId_id_venues` (`type_venue_id`),
  ADD KEY `categoryId_id_venues` (`category_id`),
  ADD KEY `locationsId_id_venues` (`locations_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `genders`
--
ALTER TABLE `genders`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `type_venue`
--
ALTER TABLE `type_venue`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `venues`
--
ALTER TABLE `venues`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `locations`
--
ALTER TABLE `locations`
  ADD CONSTRAINT `countries_id_locations` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `countries_id_users` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `genders_id_users` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `venues`
--
ALTER TABLE `venues`
  ADD CONSTRAINT `categoryId_id_venues` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `locationsId_id_venues` FOREIGN KEY (`locations_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `typeVenueId_id_venues` FOREIGN KEY (`type_venue_id`) REFERENCES `type_venue` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `users_id_venues` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
