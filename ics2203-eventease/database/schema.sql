-- EventEase Database Schema
-- ICS 2203 Final Project

CREATE DATABASE IF NOT EXISTS eventease
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE eventease;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('Workshop', 'Seminar', 'Sports', 'Social', 'Career', 'Other') NOT NULL DEFAULT 'Other',
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(200) NOT NULL,
    capacity INT NOT NULL DEFAULT 50,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    dietary_notes VARCHAR(255) DEFAULT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_event_email (event_id, email),
    UNIQUE KEY unique_event_student (event_id, student_id)
);

INSERT INTO events (title, description, category, event_date, event_time, location, capacity) VALUES
('Intro to Web Development', 'Hands-on workshop covering HTML, CSS, JavaScript, and PHP basics. Bring your laptop.', 'Workshop', '2026-05-15', '10:00:00', 'Computer Lab A, Building 3', 30),
('Career Fair Prep Seminar', 'Learn resume writing, interview tips, and networking strategies from industry professionals.', 'Career', '2026-05-20', '14:00:00', 'Auditorium Hall', 100),
('Campus Football Tournament', 'Annual inter-faculty football tournament. Register your team or join as a spectator.', 'Sports', '2026-05-25', '09:00:00', 'Main Sports Field', 200),
('Tech Innovation Talk', 'Guest speakers from local startups share insights on building tech products.', 'Seminar', '2026-06-01', '16:00:00', 'Innovation Hub, Room 201', 75),
('End-of-Semester Social Night', 'Music, food, and games to celebrate the end of the semester. All students welcome.', 'Social', '2026-06-10', '18:00:00', 'Student Center Lawn', 150);
