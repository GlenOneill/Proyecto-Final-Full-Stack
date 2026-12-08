-- Tabla para usuarios con contraseñas cifradas
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de planetas
CREATE TABLE IF NOT EXISTS planets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(30) NOT NULL UNIQUE,
  planet_order TINYINT NOT NULL,
  planet_type VARCHAR(40) NOT NULL,
  color_class VARCHAR(20) NOT NULL,
  diameter_km DECIMAL(12,2) NOT NULL,
  distance_from_sun_km DECIMAL(15,2) NOT NULL,
  orbital_period_days DECIMAL(12,2) NOT NULL,
  rotation_period_days DECIMAL(10,3) NOT NULL,
  average_temp_c DECIMAL(7,2) NOT NULL,
  moons SMALLINT NOT NULL DEFAULT 0,
  description TEXT NOT NULL,
  fun_fact TEXT NOT NULL,
  symbol VARCHAR(8) NOT NULL
);

-- Insertar usuario administrador por defecto (Usuario: admin | Contraseña: AdminPass123!)
INSERT INTO users (username, email, password) 
VALUES ('admin', 'admin@astroguide.com', '$2y$10$wE9S8N4aU4oP.M3oXwJ/9e13V7Xm11w43nNfC4.D2zJm5F8wO7y9K')
ON DUPLICATE KEY UPDATE username=username;