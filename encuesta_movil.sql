CREATE DATABASE IF NOT EXISTS encuesta_movil CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE encuesta_movil;
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE aplicaciones (
    id_app INT AUTO_INCREMENT PRIMARY KEY,
    nombre_app VARCHAR(80) NOT NULL UNIQUE,
    categoria ENUM('productiva', 'no_productiva') NOT NULL,
    activa TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE encuestas (
    id_encuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NULL,
    rango_edad ENUM('13-17', '18-24', '25-34', '35-44', '45+') NOT NULL,
    nivel_academico ENUM('Primaria', 'Secundaria', 'Preparatoria', 'Universidad', 'Posgrado', 'Otro') NOT NULL,
    genero ENUM('Femenino', 'Masculino', 'No binario', 'Prefiero no decirlo', 'Otro') NOT NULL,
    fecha_respuesta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_encuesta_usuario FOREIGN KEY (id_usuario) 
        REFERENCES usuarios(id_usuario) ON DELETE SET NULL ON UPDATE CASCADE
);
CREATE TABLE detalle_encuesta (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_encuesta INT NOT NULL,
    id_app INT NOT NULL,
    horas_uso DECIMAL(4,2) NOT NULL CHECK (horas_uso >= 0 AND horas_uso <= 24),
    CONSTRAINT fk_detalle_encuesta FOREIGN KEY (id_encuesta) 
        REFERENCES encuestas(id_encuesta) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_detalle_app FOREIGN KEY (id_app) 
        REFERENCES aplicaciones(id_app) ON DELETE RESTRICT ON UPDATE CASCADE
);
INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES 
('Administrador General', 'admin@encuesta.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
INSERT INTO aplicaciones (nombre_app, categoria, activa) VALUES
('TikTok', 'no_productiva', 1),
('Instagram', 'no_productiva', 1),
('YouTube', 'no_productiva', 1),
('Google Classroom', 'productiva', 1),
('Notion', 'productiva', 1),
('Duolingo', 'productiva', 1);
select * from aplicaciones;
INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES 
('Administrador General', 'mateogonzales900@gmail.com', 'mclarens2022', 'admin');
delete  from usuarios where id_usuario = 6;
