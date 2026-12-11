-- =====================================================================
-- Base de Datos MySQL: TratoSano · Convivencia Escolar
-- Autor: Jaime Yosef Baez Medina
-- Compatible con phpMyAdmin de InfinityFree y servidores locales (XAMPP/Laragon)
-- =====================================================================
-- NOTA PARA INFINITYFREE:
-- Crea primero la base de datos desde tu panel de InfinityFree,
-- selecciónala en phpMyAdmin y luego importa este archivo.
--
-- Si pruebas en tu PC (XAMPP/Laragon), puedes descomentar las 2 líneas siguientes:
-- CREATE DATABASE IF NOT EXISTS tratosano_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE tratosano_db;
CREATE DATABASE if not EXISTS tratosano_db;
USE tratosano_db;

CREATE TABLE IF NOT EXISTS respuestas_tratosano (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    grado VARCHAR(50) NOT NULL,
    como_te_sientes VARCHAR(60) NOT NULL,
    has_visto_acoso VARCHAR(60) NOT NULL,
    donde_ocurre VARCHAR(80) NOT NULL,
    a_quien_acudir VARCHAR(80) NOT NULL,
    que_mejorar VARCHAR(100) NOT NULL,
    comentario TEXT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla independiente para límite de envíos (guarda solo hash SHA-256 y timestamp Unix,
-- sin IP en texto plano ni relación con respuestas_tratosano para conservar el anonimato).
CREATE TABLE IF NOT EXISTS control_envios_tratosano (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip_hash CHAR(64) NOT NULL,
    enviado_ts INT UNSIGNED NOT NULL,
    INDEX idx_ip_ts (ip_hash, enviado_ts)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
