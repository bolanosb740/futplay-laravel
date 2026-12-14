-- FUTPLAY - Base de datos inicial (MySQL/MariaDB)
-- Compatible con phpMyAdmin / XAMPP y Laravel
-- Esta es una reconstrucción funcional basada en el modelo recordado del proyecto.
-- Revise y ajuste los campos antes de usarla en producción.

CREATE DATABASE IF NOT EXISTS futplay
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE futplay;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS asignaciones_arbitros;
DROP TABLE IF EXISTS partidos;
DROP TABLE IF EXISTS inscripciones;
DROP TABLE IF EXISTS jugadores;
DROP TABLE IF EXISTS equipos;
DROP TABLE IF EXISTS torneos;
DROP TABLE IF EXISTS perfiles_arbitros;
DROP TABLE IF EXISTS perfiles_entrenadores;
DROP TABLE IF EXISTS perfiles_organizadores;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS roles;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(40) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rol_id BIGINT UNSIGNED NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    tipo_documento VARCHAR(20) NULL,
    numero_documento VARCHAR(30) NULL UNIQUE,
    correo VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(25) NULL,
    password VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) NULL,
    estado ENUM('activo','inactivo','pendiente') NOT NULL DEFAULT 'activo',
    email_verificado_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_roles FOREIGN KEY (rol_id) REFERENCES roles(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE perfiles_organizadores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NOT NULL UNIQUE,
    nombre_organizacion VARCHAR(150) NULL,
    descripcion TEXT NULL,
    CONSTRAINT fk_organizadores_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE perfiles_entrenadores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NOT NULL UNIQUE,
    experiencia VARCHAR(100) NULL,
    CONSTRAINT fk_entrenadores_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE perfiles_arbitros (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NOT NULL UNIQUE,
    licencia VARCHAR(80) NULL,
    experiencia VARCHAR(100) NULL,
    CONSTRAINT fk_arbitros_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE torneos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organizador_id BIGINT UNSIGNED NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    modalidad ENUM('futbol_11','microfutbol','futsal','otra') NOT NULL DEFAULT 'microfutbol',
    ubicacion VARCHAR(200) NULL,
    fecha_inicio DATE NULL,
    fecha_fin DATE NULL,
    max_equipos INT UNSIGNED NULL,
    premio VARCHAR(255) NULL,
    reglamento TEXT NULL,
    estado ENUM('borrador','inscripciones','en_curso','finalizado','cancelado') NOT NULL DEFAULT 'borrador',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_torneos_organizador FOREIGN KEY (organizador_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_torneos_estado (estado),
    INDEX idx_torneos_fechas (fecha_inicio, fecha_fin)
) ENGINE=InnoDB;

CREATE TABLE equipos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entrenador_id BIGINT UNSIGNED NULL,
    nombre VARCHAR(120) NOT NULL,
    nombre_corto VARCHAR(30) NULL,
    escudo VARCHAR(255) NULL,
    barrio VARCHAR(100) NULL,
    localidad VARCHAR(100) NULL,
    ciudad VARCHAR(100) NULL DEFAULT 'Bogotá',
    descripcion TEXT NULL,
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_equipos_entrenador FOREIGN KEY (entrenador_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_equipos_nombre (nombre)
) ENGINE=InnoDB;

CREATE TABLE jugadores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id BIGINT UNSIGNED NULL UNIQUE,
    equipo_id BIGINT UNSIGNED NULL,
    dorsal TINYINT UNSIGNED NULL,
    posicion VARCHAR(40) NULL,
    fecha_nacimiento DATE NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_jugadores_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_jugadores_equipo FOREIGN KEY (equipo_id) REFERENCES equipos(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_jugadores_equipo (equipo_id)
) ENGINE=InnoDB;

CREATE TABLE inscripciones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    torneo_id BIGINT UNSIGNED NOT NULL,
    equipo_id BIGINT UNSIGNED NOT NULL,
    fecha_inscripcion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente','aceptada','rechazada','retirada') NOT NULL DEFAULT 'pendiente',
    observaciones VARCHAR(500) NULL,
    UNIQUE KEY uq_inscripcion_torneo_equipo (torneo_id, equipo_id),
    CONSTRAINT fk_inscripciones_torneo FOREIGN KEY (torneo_id) REFERENCES torneos(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_inscripciones_equipo FOREIGN KEY (equipo_id) REFERENCES equipos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_inscripciones_estado (estado)
) ENGINE=InnoDB;

CREATE TABLE partidos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    torneo_id BIGINT UNSIGNED NOT NULL,
    equipo_local_id BIGINT UNSIGNED NOT NULL,
    equipo_visitante_id BIGINT UNSIGNED NOT NULL,
    fecha_hora DATETIME NULL,
    escenario VARCHAR(200) NULL,
    goles_local TINYINT UNSIGNED NULL,
    goles_visitante TINYINT UNSIGNED NULL,
    estado ENUM('programado','en_juego','finalizado','aplazado','cancelado') NOT NULL DEFAULT 'programado',
    fase VARCHAR(50) NULL,
    observaciones TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_partidos_torneo FOREIGN KEY (torneo_id) REFERENCES torneos(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_partidos_local FOREIGN KEY (equipo_local_id) REFERENCES equipos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_partidos_visitante FOREIGN KEY (equipo_visitante_id) REFERENCES equipos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_partidos_equipos_diferentes CHECK (equipo_local_id <> equipo_visitante_id),
    INDEX idx_partidos_torneo_fecha (torneo_id, fecha_hora),
    INDEX idx_partidos_estado (estado)
) ENGINE=InnoDB;

CREATE TABLE asignaciones_arbitros (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    partido_id BIGINT UNSIGNED NOT NULL,
    arbitro_id BIGINT UNSIGNED NOT NULL,
    rol_en_partido VARCHAR(50) NOT NULL DEFAULT 'principal',
    asignado_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_partido_arbitro_rol (partido_id, arbitro_id, rol_en_partido),
    CONSTRAINT fk_asignaciones_partido FOREIGN KEY (partido_id) REFERENCES partidos(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_asignaciones_arbitro FOREIGN KEY (arbitro_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Roles base
INSERT INTO roles (nombre, descripcion) VALUES
('administrador', 'Administración general de FUTPLAY'),
('organizador', 'Gestiona y crea torneos'),
('arbitro', 'Arbitra partidos asignados'),
('entrenador', 'Gestiona un equipo'),
('jugador', 'Participa como jugador');

CREATE TABLE IF NOT EXISTS password_reset_tokens (
  email VARCHAR(150) NOT NULL PRIMARY KEY,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE equipos
  ADD COLUMN categoria VARCHAR(30) NOT NULL DEFAULT 'libre' AFTER nombre_corto,
  ADD COLUMN max_jugadores TINYINT UNSIGNED NOT NULL DEFAULT 22 AFTER categoria,
  ADD COLUMN entrenador_tipo_documento ENUM('T.I.','C.C.') NULL AFTER descripcion,
  ADD COLUMN entrenador_numero_documento VARCHAR(20) NULL AFTER entrenador_tipo_documento,
  ADD COLUMN entrenador_correo VARCHAR(150) NULL AFTER entrenador_numero_documento,
  ADD COLUMN entrenador_telefono VARCHAR(25) NULL AFTER entrenador_correo,
  ADD UNIQUE KEY uq_equipo_entrenador_categoria (entrenador_id, categoria);

  DROP TABLE IF EXISTS solicitudes_equipo;

CREATE TABLE solicitudes_equipo (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  equipo_id BIGINT UNSIGNED NOT NULL,
  usuario_id BIGINT UNSIGNED NOT NULL,
  nombres VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  anio_nacimiento SMALLINT UNSIGNED NOT NULL,
  tipo_documento ENUM('T.I.','C.C.') NOT NULL,
  numero_documento VARCHAR(20) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(25) NOT NULL,
  estado ENUM('pendiente','aceptada','rechazada','cancelada') NOT NULL DEFAULT 'pendiente',
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_solicitud_equipo_usuario (equipo_id, usuario_id),
  KEY idx_solicitudes_estado (estado),
  CONSTRAINT fk_solicitudes_equipo FOREIGN KEY (equipo_id) REFERENCES equipos (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_solicitudes_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;