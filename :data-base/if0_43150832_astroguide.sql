-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sql312.infinityfree.com
-- Generation Time: Dec 07, 2026 at 09:04 PM
-- Server version: 11.8.10-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43150832_astroguide`
--

-- --------------------------------------------------------

--
-- Table structure for table `planets`
--

CREATE TABLE `planets` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `planet_order` tinyint(4) NOT NULL,
  `planet_type` varchar(40) NOT NULL,
  `color_class` varchar(20) NOT NULL,
  `diameter_km` decimal(12,2) NOT NULL,
  `distance_from_sun_km` decimal(15,2) NOT NULL,
  `orbital_period_days` decimal(12,2) NOT NULL,
  `rotation_period_days` decimal(10,3) NOT NULL,
  `average_temp_c` decimal(7,2) NOT NULL,
  `moons` smallint(6) NOT NULL DEFAULT 0,
  `description` mediumtext NOT NULL,
  `fun_fact` mediumtext NOT NULL,
  `symbol` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `planets`
--

INSERT INTO `planets` (`id`, `name`, `planet_order`, `planet_type`, `color_class`, `diameter_km`, `distance_from_sun_km`, `orbital_period_days`, `rotation_period_days`, `average_temp_c`, `moons`, `description`, `fun_fact`, `symbol`) VALUES
(1, 'Mercurio', 1, 'Terrestre', 'mercury', 4879.00, 57900000.00, 88.00, 58.600, 167.00, 0, 'Mercurio es el planeta más pequeño y cercano al Sol. Su superficie rocosa está colmada de cráteres debido a que carece de una atmósfera densa que frene los impactos. Al estar tan cerca del Sol, experimenta las fluctuaciones térmicas más extremas de todo el sistema solar, oscilando entre temperaturas abrasadoras de día y frío glacial de noche.', 'Un año en Mercurio (su traslación) dura apenas 88 días terrestres, pero su rotación es tan lenta que un día solar dura 176 días terrestres; es decir, ¡su día es más largo que su año!', '☿'),
(2, 'Venus', 2, 'Terrestre', 'venus', 12104.00, 108200000.00, 225.00, 243.000, 464.00, 0, 'Venus es el segundo planeta del sistema solar, un mundo telúrico envuelto por una espesa atmósfera tóxica de dióxido de carbono y densas nubes de ácido sulfúrico. Su potente efecto invernadero desbocado atrapa el calor solar de forma permanente, convirtiéndolo en el cuerpo celeste más caliente de todos, superando incluso a Mercurio.', 'Venus es el objeto natural más brillante del cielo nocturno después de la Luna y posee una rotación retrógrada única: gira sobre su eje en dirección opuesta a la de casi todos los demás planetas, haciendo que el Sol salga por el oeste y se ponga por el este.', '♀'),
(3, 'Tierra', 3, 'Terrestre', 'earth', 12742.00, 149600000.00, 365.25, 1.000, 15.00, 1, 'La Tierra es nuestro hogar y el tercer planeta desde el Sol. Es el único mundo conocido en el cosmos que alberga vida gracias a su privilegiada distancia orbital que permite la existencia de agua líquida en superficie, una atmósfera rica en nitrógeno y oxígeno, y un campo magnético global que nos protege de la radiación cósmica.', 'Aproximadamente el 71% de la superficie terrestre está cubierta por océanos de agua líquida y es el único planeta del sistema solar cuyo nombre no proviene de la mitología grecorromana.', '⊕'),
(4, 'Marte', 4, 'Terrestre', 'mars', 6779.00, 227900000.00, 687.00, 1.030, -65.00, 2, 'Marte, el planeta rojo, debe su característico color al óxido de hierro (herrumbre) que impregna su regolito superficial. Su geología muestra valles fluviales secos, antiguos lagos y gigantescos volcanes extintos, lo que demuestra que en su pasado primigenio fue un mundo cálido y húmedo capaz de albergar agua líquida.', 'En Marte se alza el Olympus Mons, un volcán escudo colosal que se eleva a más de 22 kilómetros de altura, triplicando la elevación del monte Everest y convirtiéndolo en la montaña más alta detectada en el sistema solar.', '♂'),
(5, 'Júpiter', 5, 'Gigante gaseoso', 'jupiter', 139820.00, 778600000.00, 4333.00, 0.410, -110.00, 95, 'Júpiter es el coloso del sistema solar, un gigante gaseoso compuesto principalmente de hidrógeno y helio que supera dos veces y media la masa combinada de todos los demás planetas juntos. Su atmósfera dinámica exhibe bandas de nubes coloridas y tormentas perpetuas.', 'La icónica Gran Mancha Roja de Júpiter es una tormenta anticiclónica titánica que lleva activa al menos 300 años y es tan inmensamente grande que en su interior cabría nuestro planeta Tierra sin problemas.', '♃'),
(6, 'Saturno', 6, 'Gigante gaseoso', 'saturn', 116460.00, 1433500000.00, 10759.00, 0.450, -140.00, 146, 'Saturno es el sexto planeta y el segundo gigante gaseoso en tamaño, célebre universalmente por su deslumbrante y complejo sistema de anillos principales. Estos anillos están formados por miles de millones de partículas de hielo de agua pura, rocas y polvo cósmico.', 'Saturno tiene una densidad física excepcionalmente baja: si se encontrara un océano de agua lo suficientemente grande como para contenerlo, el planeta entero flotaría como si fuera una pelota de goma.', '♄'),
(7, 'Urano', 7, 'Gigante helado', 'uranus', 50724.00, 2872500000.00, 30687.00, 0.720, -195.00, 28, 'Urano es un gigantesco mundo helado de tonalidad cian pálida compuesto por un interior rico en fluidos pesados (agua, amoníaco y metano) sobre un pequeño núcleo rocoso. Su característica más extraña es su inclinación axial extrema de casi 98 grados, lo que provoca que literalmente orbite \"rodando\" de lado.', 'Debido a su inclinación lateral única, cada uno de los polos de Urano experimenta veranos e inviernos oscuros y continuos que duran nada menos que 42 años terrestres cada uno.', '♅'),
(8, 'Neptuno', 8, 'Gigante helado', 'neptune', 49244.00, 4495100000.00, 60190.00, 0.670, -200.00, 16, 'Neptuno es el octavo y más distante planeta del sistema solar en promedio. Es un mundo helado, oscuro y azotado por vientos supersónicos huracanados que mueven nubes congeladas de metano a través de su atmósfera azul ultrarcida.', 'Neptuno es el único planeta del sistema solar que no pudo ser descubierto mediante observaciones ópticas directas iniciales, sino que fue predicho y localizado primero mediante complejos cálculos matemáticos en 1846.', '♆');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@astroguide.com', '$2y$10$wE9S8N4aU4oP.M3oXwJ/9e13V7Xm11w43nNfC4.D2zJm5F8wO7y9K', '2026-10-29 04:04:59'),
(2, 'GlenFuentes', 'glenfuentes@gmail.com', '$2y$12$IEkP7h.WqZvBIsFOP0Tnm.qOcQeVc.C/CkArdAU8mbekSHYXqBvtS', '2026-10-29 04:50:57'),
(3, '1234', 'glenfuentescruz@gmail.com', '$2y$12$G7TugS5bMbYbLEhqhHA/ouMb5gx70PXnuJYnso4.duW0VvNoI7ySe', '2026-10-29 04:51:39'),
(4, 'villa', 'vilsalys@live.com', '$2y$12$Cn97UgxQk.yKwrqZ7jogOeY6Xqndy5C./jdfxf8io6dgKnpV76DnO', '2026-10-31 20:38:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `planets`
--
ALTER TABLE `planets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `planets`
--
ALTER TABLE `planets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;