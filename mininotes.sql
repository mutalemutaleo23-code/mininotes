-- SQL to create the database and notes table for MiniNotes
CREATE DATABASE IF NOT EXISTS mininotes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mininotes;

CREATE TABLE IF NOT EXISTS notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
