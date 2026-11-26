-- College Event Management System - USER SIDE DATABASE
-- Import this file in phpMyAdmin before running the user-facing website

CREATE DATABASE IF NOT EXISTS college_event_user;
USE college_event_user;

-- Users table (student/user login)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    image VARCHAR(255) DEFAULT 'default-event.jpg',
    seats INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Registrations table
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample events (demo data)
INSERT INTO events (title, category, description, event_date, event_time, venue, image, seats) VALUES
('Tech Fest 2026', 'Technical', 'A college-wide technical festival featuring coding contests, robotics demos and project exhibitions from every department.', '2026-11-15', '10:00:00', 'Main Auditorium', 'default-event.jpg', 200),
('Cultural Night', 'Cultural', 'An evening of music, dance and drama performances by students, celebrating the diversity of our campus.', '2026-10-20', '18:00:00', 'Open Air Theatre', 'default-event.jpg', 300),
('Sports Meet', 'Sports', 'Annual inter-department sports competition including athletics, cricket, kabaddi and more.', '2026-12-05', '08:00:00', 'College Sports Ground', 'default-event.jpg', 150),
('Career Guidance Seminar', 'Workshop', 'A seminar by industry experts on resume building, interview skills and placement preparation.', '2026-10-10', '11:00:00', 'Seminar Hall B', 'default-event.jpg', 120);

-- NOTE: This is a SEPARATE database from the admin panel's database
-- (college_event_admin). Because they are two different databases,
-- data added on this side (new signups, new registrations, new
-- contact messages) will NOT automatically appear in the admin panel,
-- and events added/edited from the admin panel will NOT automatically
-- appear here. See the README.txt in each package for details.
