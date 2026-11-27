CREATE DATABASE IF NOT EXISTS `ed3_videojuegos`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `ed3_videojuegos`;

CREATE TABLE IF NOT EXISTS `user` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(30) NOT NULL,
    `email` VARCHAR(254) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `videogame` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `platform` VARCHAR(100) NOT NULL,
    `genre` VARCHAR(100) NOT NULL,
    `stock` INT UNSIGNED NOT NULL DEFAULT 0,
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (`id`),
    CONSTRAINT `chk_videogame_price_nonnegative` CHECK (`price` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `user` (`id`, `name`, `phone`, `email`, `password`)
VALUES (
    1,
    'Administrador',
    '+527771234567',
    'admin@videojuegos123.com',
    '$2y$10$46a5gH3HzuLequxu74dig..k.DKXq.8pBKmPn1fQO9.nVSIXZeDI6'
);

INSERT IGNORE INTO `videogame` (`id`, `title`, `platform`, `genre`, `stock`, `price`)
VALUES
    (1, 'Aventura Digital', 'PC', 'Aventura', 8, 699.00),
    (2, 'Carrera Infinita', 'Consola', 'Carreras', 5, 849.50),
    (3, 'Estrategia Galáctica', 'PC', 'Estrategia', 3, 599.99);
