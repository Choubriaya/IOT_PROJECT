
CREATE DATABASE IF NOT EXISTS iot_platform;
USE iot_platform;

-- create tables
-- TABLE 1 : LOCATIONS
CREATE TABLE
    locations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name  nVARCHAR(100) NOT NULL,
        address VARCHAR(255) NOT NULL,
        description TEXT
    );

-- insertion de la fake data     
INSERT INTO locations (name, address, description)
VALUES
('Marrakech', 'Guéliz, Marrakech', 'Site principal'),
('Safi', 'Centre ville, Safi', 'Site secondaire'),
('Casablanca', 'Sidi Maarouf, Casablanca', 'Site industrielle'),
('Agadir', 'Centre-ville, Agadir', 'Site de surveillance agricole'),
('Rabat', 'Hay Riad, Rabat', 'Site administratif intelligent'),
('Tanger', 'Zone industrielle, Tanger', 'Site industriel'),
('Fès', 'Centre-ville, Fès', 'Site de surveillance environnementale');

-- TABLE 2 : DEVICES
CREATE TABLE
    devices (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        serial_number VARCHAR(100) NOT NULL UNIQUE,
        status VARCHAR(50) NOT NULL,
        location_id INT NOT NULL,
        FOREIGN KEY (location_id) REFERENCES locations (id)  ON DELETE CASCADE 
    );
-- insertion de la fake data 
INSERT INTO devices (name, serial_number, location_id, status)
VALUES
('Capteur de temperature intelligent', 'SN001', 1, 'En ligne'),
('Capteur d humidité', 'SN002', 2, 'En ligne'),
('Passerelle intelligente', 'SN003', 2, 'Hors ligne'),
('Capteur de qualité de l air', 'SN004', 3, 'En ligne'),
('Station météo', 'SN005', 1, 'En maintenance'),
('Caméra intelligente', 'SN006', 1, 'En ligne'),
('Système de surveillance', 'SN007', 2, 'Hors ligne'),
('Détecteur de fumée', 'SN008', 2, 'En ligne'),
('Capteur de luminosité', 'SN009', 3, 'En maintenance'),
('Caméra de sécurité', 'SN010', 1, 'En ligne'),
('Station de surveillance', 'SN011', 2, 'En ligne'),
('Détecteur de gaz', 'SN012', 3, 'Hors ligne'),
('Capteur de température', 'SN013', 4, 'En ligne'),
('Capteur d humidité', 'SN014', 4, 'En maintenance'),
('Station météo', 'SN015', 4, 'En ligne'),
('Caméra intelligente', 'SN016', 5, 'Hors ligne'),
('Détecteur de fumée', 'SN017', 5, 'En ligne'),
('Capteur industriel', 'SN018', 6, 'En maintenance'),
('Système de surveillance', 'SN019', 6, 'En ligne'),
('Passerelle IoT', 'SN020', 6, 'Hors ligne'),
('Capteur de luminosité', 'SN021', 7, 'En ligne');


-- TABLE 3 : CAPTEURES
CREATE TABLE
    capteures (
        id INT PRIMARY KEY AUTO_INCREMENT,
        type VARCHAR(50) NOT NULL,
        name VARCHAR(100) NOT NULL,
        unit VARCHAR(20) NOT NULL,
        device_id INT NOT NULL,
        FOREIGN KEY (device_id) REFERENCES devices (id) ON DELETE CASCADE 
    );
-- insertion de la fake data 
INSERT INTO capteures (name, type, unit, device_id)
VALUES
('Temperature ambiante', 'Temperature', '°C', 1),
('Humidite ambiante', 'Humidite', '%', 2),
('Temperature industrielle', 'Temperature', '°C', 3),
('Qualite de l air', 'Qualite air', 'ppm', 4),
('Temperature exterieure', 'Temperature', '°C', 1),
('Humidite exterieure', 'Humidite', '%', 1),
('Pression atmospherique', 'Pression', 'hPa', 1),
('Temperature ambiante', 'Temperature', '°C', 2),
('Humidite du sol', 'Humidite', '%', 2),
('Temperature moteur', 'Temperature', '°C', 3),
('Vibration moteur', 'Vibration', 'mm/s', 3),
('Particules fines', 'Qualite air', 'ppm', 4),
('Gaz CO2', 'Gaz', 'ppm', 4);

-- TABLE 4 : MESURES
CREATE TABLE 
mesures (
    id INT PRIMARY KEY AUTO_INCREMENT,
    value FLOAT,
    mesure_a DATETIME NOT NULL,
    capteures_id INT NOT NULL,
    FOREIGN KEY (capteures_id) REFERENCES capteures(id) ON DELETE CASCADE
);
-- insertion de la fake data 
INSERT INTO mesures (value, mesure_a, capteures_id)
VALUES
(25.5, '2026-12-15 08:00:00', 1),
(60.2, '2026-12-15 08:05:00', 2),
(28.7, '2026-12-15 08:10:00', 3),
(45.3, '2026-12-15 08:15:00', 4),
(22.5, '2026-12-15 09:00:00', 1),
(24.5, '2026-12-15 10:00:00', 1),
(55, '2026-12-15 09:00:00', 2),
(65, '2026-12-15 10:00:00', 2),
(30, '2026-12-15 09:00:00', 3),
(32, '2026-12-15 10:00:00', 3),
(40, '2026-12-15 09:00:00', 4),
(50, '2026-12-15 10:00:00', 4),
(23, '2026-12-15 09:00:00', 5),
(25, '2026-12-15 10:00:00', 5),
(50, '2026-12-15 09:00:00', 6),
(60, '2026-12-15 10:00:00', 6),
(1010, '2026-12-15 09:00:00', 7),
(1015, '2026-12-15 10:00:00', 7),
(21, '2026-12-15 09:00:00', 8),
(23, '2026-12-15 10:00:00', 8),
(45, '2026-12-15 09:00:00', 9),
(55, '2026-12-15 10:00:00', 9),
(70, '2026-12-15 09:00:00', 10),
(75, '2026-12-15 10:00:00', 10),
(2.5, '2026-12-15 09:00:00', 11),
(3.5, '2026-12-15 10:00:00', 11),
(35, '2026-12-15 09:00:00', 12),
(40, '2026-12-15 10:00:00', 12),
(400, '2026-12-15 09:00:00', 13),
(420, '2026-12-15 10:00:00', 13);


-- TABLE 5 : GROUPES
CREATE TABLE
    groupes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT
    );
-- insertion de la fake data  
INSERT INTO groupes (name, description)
VALUES
('Groupe Marrakech', 'Equipements installes a Marrakech'),
('Groupe Safi', 'Equipements installes a Safi'),
('Groupe Casablanca', 'Equipements installes a Casablanca'),
('Groupe Industriel', 'Equipements utilises dans les installations industrielles');


-- TABLE 6 : DEVICES_GROUPES
CREATE TABLE
    devices_groupes (
        device_id INT NOT NULL,
        group_id INT NOT NULL,
        FOREIGN KEY (device_id) REFERENCES devices (id) ON DELETE CASCADE,
        FOREIGN KEY (group_id) REFERENCES groupes (id) ON DELETE CASCADE,
        PRIMARY KEY (device_id, group_id)
    );
-- insertion de la fake data 
INSERT INTO devices_groupes (device_id, group_id)
VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 2),
(4, 3),
(1, 4),
(3, 4);
