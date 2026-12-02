-- Kola car rental — MySQL schema + minimal seed data
-- Charset matches connINI.php (utf8mb4)

CREATE DATABASE IF NOT EXISTS kola
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE kola;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS user_login_log;
DROP TABLE IF EXISTS user_delete_log;
DROP TABLE IF EXISTS rent;
DROP TABLE IF EXISTS car;
DROP TABLE IF EXISTS carmodel;
DROP TABLE IF EXISTS carbrand;
DROP TABLE IF EXISTS user;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE carbrand (
  brandID TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  brand VARCHAR(50) NOT NULL,
  PRIMARY KEY (brandID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE carmodel (
  modelID INT NOT NULL AUTO_INCREMENT,
  model VARCHAR(50) NOT NULL,
  brandID TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (modelID),
  KEY fk_carmodel_carbrand1_idx (brandID),
  CONSTRAINT fk_carmodel_carbrand1 FOREIGN KEY (brandID) REFERENCES carbrand (brandID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE car (
  carID INT NOT NULL AUTO_INCREMENT,
  modelID INT NOT NULL,
  fuel VARCHAR(10) NOT NULL,
  numOfDoors TINYINT NOT NULL,
  bodyType VARCHAR(25) NOT NULL,
  hp SMALLINT NOT NULL,
  `range` SMALLINT NULL DEFAULT NULL,
  taken TINYINT NOT NULL DEFAULT 0,
  initialPriceCar DECIMAL(18,0) NOT NULL,
  image VARCHAR(60) NOT NULL,
  color VARCHAR(15) NOT NULL,
  year CHAR(4) NOT NULL,
  PRIMARY KEY (carID),
  KEY fk_car_carmodel1_idx (modelID),
  CONSTRAINT fk_car_carmodel1 FOREIGN KEY (modelID) REFERENCES carmodel (modelID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE user (
  userID INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(15) NOT NULL,
  email VARCHAR(25) NOT NULL,
  password VARCHAR(255) NOT NULL,
  DOB DATE NOT NULL,
  adminToken VARCHAR(64) NULL DEFAULT NULL,
  PRIMARY KEY (userID),
  UNIQUE KEY uq_user_username (username),
  UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rent (
  rentID INT NOT NULL AUTO_INCREMENT,
  carID INT NOT NULL,
  userID INT NOT NULL,
  dateOfRent DATE NOT NULL,
  rentStart DATE NOT NULL,
  rentEnd DATE NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (rentID),
  KEY fk_rent_car1_idx (carID),
  KEY fk_rent_user1_idx (userID),
  CONSTRAINT fk_rent_car1 FOREIGN KEY (carID) REFERENCES car (carID),
  CONSTRAINT fk_rent_user1 FOREIGN KEY (userID) REFERENCES user (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE user_delete_log (
  userDeleteLogID INT NOT NULL AUTO_INCREMENT,
  userID INT NOT NULL,
  date DATETIME NOT NULL,
  PRIMARY KEY (userDeleteLogID),
  KEY fk_user_delete_log_user1_idx (userID),
  CONSTRAINT fk_user_delete_log_user1 FOREIGN KEY (userID) REFERENCES user (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE user_login_log (
  user_login_logID INT NOT NULL AUTO_INCREMENT,
  userID INT NOT NULL,
  logInTime TIMESTAMP NOT NULL,
  logOutTime TIMESTAMP NULL DEFAULT NULL,
  user_ip VARCHAR(45) NULL DEFAULT NULL,
  PRIMARY KEY (user_login_logID),
  KEY fk_user_login_log_user1_idx (userID),
  CONSTRAINT fk_user_login_log_user1 FOREIGN KEY (userID) REFERENCES user (userID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed brands and models
INSERT INTO carbrand (brandID, brand) VALUES
  (1, 'Audi'),
  (2, 'BMW'),
  (3, 'Toyota'),
  (4, 'Chevrolet');

INSERT INTO carmodel (modelID, model, brandID) VALUES
  (1, 'Q5', 1),
  (2, '5 Series', 2),
  (3, 'Camry', 3),
  (4, 'Malibu', 4);

INSERT INTO car (
  modelID, fuel, numOfDoors, bodyType, hp, taken, initialPriceCar, image, color, year
) VALUES
  (1, 'Diesel', 5, 'SUV', 250, 0, 89, 'img/cars/Audi-Q5.jpg', 'Black', '2019'),
  (2, 'Petrol', 4, 'Sedan', 252, 0, 95, 'img/cars/BMW-5_Series.jpg', 'Blue', '2020'),
  (3, 'Hybrid', 4, 'Sedan', 203, 0, 72, 'img/cars/2015-toyota-camryBlue.jpg', 'Blue', '2015'),
  (4, 'Petrol', 4, 'Sedan', 160, 0, 65, 'img/cars/Chevrolet-Malibu.jpg', 'Silver', '2018');

-- Demo users (passwords: admin123 / demo123 — change after first login)
-- adminToken is any non-null marker; login still requires Admin checkbox + admin row
INSERT INTO user (username, email, password, DOB, adminToken) VALUES
  (
    'admin01',
    'admin01@example.com',
    '$2b$10$tC.kBeDtFfAKM7VDTdHAnu.0F.h9xyCPupF57Vtw72SOm4aYHNTJ2',
    '1990-01-15',
    'admin'
  ),
  (
    'demo99',
    'demo99@example.com',
    '$2b$10$omp1VoZ8BvRN6.MV1BXSPuvNKmk8uWlHArQCgMWMMTz.TkbVAUNGW',
    '1995-06-20',
    NULL
  );