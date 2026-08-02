-- MessMate initial database schema
-- Run this file once on a fresh MySQL database before using the app.

CREATE DATABASE IF NOT EXISTS messmate_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE messmate_db;

CREATE TABLE IF NOT EXISTS mess_profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_name VARCHAR(120) NOT NULL,
    mess_username VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mess_address VARCHAR(255) NOT NULL,
    mess_password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_mess_profiles_username (mess_username),
    UNIQUE KEY uq_mess_profiles_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('member', 'manager', 'co-manager') NOT NULL DEFAULT 'member',
    phone_no VARCHAR(20) NULL,
    address TEXT NULL,
    email VARCHAR(150) NULL,
    joining_date DATE NULL,
    edit_token VARCHAR(64) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_members_mess_id (mess_id),
    INDEX idx_members_role (role),
    UNIQUE KEY uq_members_edit_token (edit_token),
    CONSTRAINT fk_members_mess
        FOREIGN KEY (mess_id) REFERENCES mess_profiles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS managers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NOT NULL,
    primary_phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    alt_phone VARCHAR(20) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_managers_mess_id (mess_id),
    UNIQUE KEY uq_managers_member (member_id),
    UNIQUE KEY uq_managers_primary_phone (primary_phone),
    UNIQUE KEY uq_managers_email (email),
    CONSTRAINT fk_managers_mess
        FOREIGN KEY (mess_id) REFERENCES mess_profiles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_managers_member
        FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cash_deposits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NOT NULL,
    manager_id INT UNSIGNED NULL,
    amount DECIMAL(10,2) NOT NULL,
    deposit_date DATE NOT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_cash_deposits_mess_date (mess_id, deposit_date),
    INDEX idx_cash_deposits_member (member_id),
    CONSTRAINT fk_cash_deposits_mess
        FOREIGN KEY (mess_id) REFERENCES mess_profiles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_cash_deposits_member
        FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_cash_deposits_manager
        FOREIGN KEY (manager_id) REFERENCES managers(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT chk_cash_deposits_amount CHECK (amount >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bazar_costs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_id INT UNSIGNED NOT NULL,
    manager_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    cost_date DATE NOT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_bazar_costs_mess_date (mess_id, cost_date),
    CONSTRAINT fk_bazar_costs_mess
        FOREIGN KEY (mess_id) REFERENCES mess_profiles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bazar_costs_manager
        FOREIGN KEY (manager_id) REFERENCES managers(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT chk_bazar_costs_amount CHECK (amount >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS daily_meals (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NOT NULL,
    meal_date DATE NOT NULL,
    breakfast DECIMAL(4,2) NOT NULL DEFAULT 0,
    lunch DECIMAL(4,2) NOT NULL DEFAULT 0,
    dinner DECIMAL(4,2) NOT NULL DEFAULT 0,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_daily_meals_member_date (member_id, meal_date),
    INDEX idx_daily_meals_mess_date (mess_id, meal_date),
    CONSTRAINT fk_daily_meals_mess
        FOREIGN KEY (mess_id) REFERENCES mess_profiles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_daily_meals_member
        FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT chk_daily_meals_breakfast CHECK (breakfast >= 0),
    CONSTRAINT chk_daily_meals_lunch CHECK (lunch >= 0),
    CONSTRAINT chk_daily_meals_dinner CHECK (dinner >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mess_rules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mess_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    rule_text TEXT NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_mess_rules_mess_id (mess_id),
    CONSTRAINT fk_mess_rules_mess
        FOREIGN KEY (mess_id) REFERENCES mess_profiles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
