-- ================================================================
-- Hotel Golden Center - Esquema de base de datos
-- Este archivo documenta las tablas que el código YA esperaba
-- encontrar (según las consultas del proyecto original) y agrega
-- la tabla `facturas`, que es nueva.
--
-- Si tu base de datos `hotelgolden` ya existe con estas tablas,
-- solo necesitas ejecutar la sección "TABLA NUEVA: facturas".
-- ================================================================

CREATE DATABASE IF NOT EXISTS hotelgolden CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotelgolden;

-- ---------------------------------------------------------------
-- Catálogos
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS TipoDocumento (
    id_TipoDocumento INT AUTO_INCREMENT PRIMARY KEY,
    tipoDocumento    VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO TipoDocumento (id_TipoDocumento, tipoDocumento) VALUES
    (1, 'Cédula'), (2, 'Pasaporte'), (3, 'Tarjeta de Identidad')
ON DUPLICATE KEY UPDATE tipoDocumento = VALUES(tipoDocumento);

CREATE TABLE IF NOT EXISTS Ciudad (
    id_Ciudad INT AUTO_INCREMENT PRIMARY KEY,
    ciudad    VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO Ciudad (id_Ciudad, ciudad) VALUES
    (1, 'Manizales'), (2, 'La Dorada'), (3, 'Bogotá')
ON DUPLICATE KEY UPDATE ciudad = VALUES(ciudad);

CREATE TABLE IF NOT EXISTS Rol (
    id_Rol INT AUTO_INCREMENT PRIMARY KEY,
    rol    VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO Rol (id_Rol, rol) VALUES
    (1, 'Admin'), (2, 'Recepcionista'), (3, 'Huesped')
ON DUPLICATE KEY UPDATE rol = VALUES(rol);

-- ---------------------------------------------------------------
-- Usuarios y roles
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuario (
    id_Usuario       INT AUTO_INCREMENT PRIMARY KEY,
    nombres          VARCHAR(100) NOT NULL,
    apellidos        VARCHAR(100) NOT NULL,
    id_TipoDocumento INT NOT NULL,
    n_Documento      VARCHAR(30) NOT NULL,
    id_Ciudad        INT NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,
    contraseña       VARCHAR(255) NOT NULL, -- hash de password_hash(), nunca texto plano
    FOREIGN KEY (id_TipoDocumento) REFERENCES TipoDocumento(id_TipoDocumento),
    FOREIGN KEY (id_Ciudad) REFERENCES Ciudad(id_Ciudad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuariorol (
    id_usuario INT NOT NULL,
    id_rol     INT NOT NULL,
    PRIMARY KEY (id_usuario),
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_Usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_rol) REFERENCES Rol(id_Rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------
-- Habitaciones e inventario
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS habitaciones (
    id_habitacion INT AUTO_INCREMENT PRIMARY KEY,
    habitacion    VARCHAR(50) NOT NULL,
    estado        VARCHAR(20) NOT NULL DEFAULT 'Disponible' -- 'Disponible' | 'Ocupada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS inventario (
    id_inventario INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(100) NOT NULL,
    referencia    VARCHAR(100),
    estado        VARCHAR(20) NOT NULL DEFAULT 'Disponible' -- 'Disponible' | 'En uso' | 'Dañado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------
-- Reservas
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reservas (
    id_reserva        INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario        INT NULL, -- NULL si el huésped no tiene cuenta (walk-in)
    nombre_huesped    VARCHAR(150) NOT NULL,
    documento_huesped VARCHAR(30) NOT NULL,
    telefono_huesped  VARCHAR(30),
    dia_entrada       DATE NOT NULL,
    dia_salida        DATE NOT NULL,
    n_personas        INT NOT NULL DEFAULT 1,
    estado            VARCHAR(20) NOT NULL DEFAULT 'Pendiente', -- Pendiente|Confirmada|Anulada|Convertida
    fecha_reserva     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_Usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reserva_habitaciones (
    id_reserva    INT NOT NULL,
    id_habitacion INT NOT NULL,
    PRIMARY KEY (id_reserva, id_habitacion),
    FOREIGN KEY (id_reserva) REFERENCES reservas(id_reserva) ON DELETE CASCADE,
    FOREIGN KEY (id_habitacion) REFERENCES habitaciones(id_habitacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------
-- TABLA NUEVA: facturas
-- Antes no existía. El módulo Admin/facturas de la carpeta original
-- estaba vacío; esta tabla es necesaria para que ese módulo funcione.
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS facturas (
    id_factura    INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva    INT NOT NULL,
    valor_total   DECIMAL(10,2) NOT NULL,
    fecha_emision DATE NOT NULL,
    estado        VARCHAR(20) NOT NULL DEFAULT 'Pendiente', -- Pendiente|Pagada|Anulada
    observaciones VARCHAR(255),
    FOREIGN KEY (id_reserva) REFERENCES reservas(id_reserva)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
