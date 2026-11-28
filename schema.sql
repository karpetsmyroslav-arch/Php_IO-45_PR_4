CREATE DATABASE IF NOT EXISTS practicum4 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE practicum4;

CREATE TABLE IF NOT EXISTS plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    watering_interval_days INT NOT NULL,
    last_watered_at DATE NOT NULL
);


INSERT INTO plants (name, watering_interval_days, last_watered_at) VALUES
('Імператорський Терранський золотий фікус', 7, '2026-11-18'),
('Калібанська блакитна', 10, '2026-11-25'),
('Троянда Сангвінія', 14, '2026-11-10');