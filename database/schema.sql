CREATE DATABASE IF NOT EXISTS flight_reservation_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE flight_reservation_db;

-- 1. Users (3 Actors: admin, agent, passenger)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(25) DEFAULT NULL,
    role ENUM('admin', 'agent', 'passenger') NOT NULL DEFAULT 'passenger',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Locations (Departing From & Destination)
CREATE TABLE locations (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    country VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    airport_code VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Airlines
CREATE TABLE airlines (
    airline_id INT AUTO_INCREMENT PRIMARY KEY,
    airline_name VARCHAR(100) NOT NULL UNIQUE,
    iata_code VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4. Fare Classes
CREATE TABLE fare_classes (
    fare_id INT AUTO_INCREMENT PRIMARY KEY,
    fare_name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- 5. Reservations (Maps all T8 Flight Reservation Form fields)
CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_reference VARCHAR(20) NOT NULL UNIQUE,
    user_id INT DEFAULT NULL,
    handled_by INT DEFAULT NULL,

    -- Passenger Name (as in passport)
    passenger_title VARCHAR(15) NOT NULL,
    passenger_first_name VARCHAR(100) NOT NULL,
    passenger_last_name VARCHAR(100) NOT NULL,

    -- Contact Person & Address
    contact_title VARCHAR(15) NOT NULL,
    contact_first_name VARCHAR(100) NOT NULL,
    contact_last_name VARCHAR(100) NOT NULL,
    contact_email VARCHAR(150) NOT NULL,
    contact_area_code VARCHAR(10) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    street_address VARCHAR(255) NOT NULL,
    street_address_line2 VARCHAR(255) DEFAULT NULL,

    -- Flight Details
    flight_type ENUM('International', 'Domestic') NOT NULL,
    departure_datetime DATETIME NOT NULL,
    return_datetime DATETIME DEFAULT NULL,
    departing_from_id INT NOT NULL,
    destination_id INT NOT NULL,
    airline_id INT NOT NULL,
    fare_id INT NOT NULL,

    -- Workflow Status
    status ENUM('Pending', 'Confirmed', 'Ticketed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_res_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_res_handler FOREIGN KEY (handled_by) REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_res_depart FOREIGN KEY (departing_from_id) REFERENCES locations(location_id) ON DELETE RESTRICT,
    CONSTRAINT fk_res_dest FOREIGN KEY (destination_id) REFERENCES locations(location_id) ON DELETE RESTRICT,
    CONSTRAINT fk_res_airline FOREIGN KEY (airline_id) REFERENCES airlines(airline_id) ON DELETE RESTRICT,
    CONSTRAINT fk_res_fare FOREIGN KEY (fare_id) REFERENCES fare_classes(fare_id) ON DELETE RESTRICT
) ENGINE=InnoDB;
