CREATE DATABASE IF NOT EXISTS cineverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cineverse;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(70) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    active TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movies (
    id BIGINT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    data LONGTEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cinemas (
    id INT PRIMARY KEY,
    name VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS combos (
    id INT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    description VARCHAR(150) NOT NULL,
    price INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS schedules (
    slot_key VARCHAR(80) PRIMARY KEY,
    movie_id BIGINT NOT NULL,
    cinema_id INT NOT NULL,
    show_date DATE NOT NULL,
    times LONGTEXT NOT NULL,
    FOREIGN KEY(movie_id) REFERENCES movies(id),
    FOREIGN KEY(cinema_id) REFERENCES cinemas(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    id VARCHAR(40) PRIMARY KEY,
    user_id BIGINT NOT NULL,
    movie_id BIGINT NOT NULL,
    slot_key VARCHAR(100) NOT NULL,
    status VARCHAR(30) NOT NULL,
    total INT NOT NULL,
    data LONGTEXT NOT NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id),
    FOREIGN KEY(movie_id) REFERENCES movies(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booked_seats (
    slot_key VARCHAR(100) NOT NULL,
    seat VARCHAR(3) NOT NULL,
    booking_id VARCHAR(40) NOT NULL,
    PRIMARY KEY(slot_key,seat),
    FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favorites (
    user_id BIGINT NOT NULL,
    movie_id BIGINT NOT NULL,
    PRIMARY KEY(user_id,movie_id),
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(movie_id) REFERENCES movies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reset_tokens (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS auth_attempts (
    attempt_key VARCHAR(64) PRIMARY KEY,
    attempts INT NOT NULL,
    expires_at DATETIME NOT NULL
) ENGINE=InnoDB;
