CREATE DATABASE IF NOT EXISTS blood_donation_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE blood_donation_system;

CREATE TABLE IF NOT EXISTS donors (
  id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL,
  blood_type VARCHAR(3) NOT NULL,
  contactnumber VARCHAR(32) NOT NULL,
  availability ENUM('yes', 'no') NOT NULL DEFAULT 'yes',
  last_donation_date DATE NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_donors_blood_type_availability (blood_type, availability)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
