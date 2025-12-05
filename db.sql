-- MySQL schema for Event Registration System
CREATE DATABASE IF NOT EXISTS event_db;
USE event_db;

-- Events table
CREATE TABLE IF NOT EXISTS events (
  event_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  location VARCHAR(255),
  start_datetime DATETIME,
  end_datetime DATETIME,
  capacity INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Attendees table
CREATE TABLE IF NOT EXISTS attendees (
  attendee_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY (email)
);

-- Registrations table (joins attendees & events)
CREATE TABLE IF NOT EXISTS registrations (
  reg_id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  attendee_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('registered','cancelled') DEFAULT 'registered',
  FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
  FOREIGN KEY (attendee_id) REFERENCES attendees(attendee_id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO events (title, description, location, start_datetime, end_datetime, capacity) VALUES
('Tech Talk: AI in 2026', 'An overview of AI trends and ethics.', 'Auditorium A', '2026-01-15 09:00:00', '2026-01-15 12:00:00', 100),
('Web Dev Workshop', 'Hands-on workshop for beginners.', 'Lab 3', '2026-02-05 13:00:00', '2026-02-05 17:00:00', 30),
('Music Night', 'Open mic and local bands.', 'Cafeteria', '2026-03-20 18:00:00', '2026-03-20 22:00:00', 150);
