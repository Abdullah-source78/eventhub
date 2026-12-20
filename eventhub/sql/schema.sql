-- EventHub database schema + sample data.
-- Import this file in phpMyAdmin (XAMPP) or with:  mysql -u root < schema.sql

CREATE DATABASE IF NOT EXISTS eventhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventhub;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

-- Registered people. role = 'admin' can manage events.
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Events that users can book seats for.
CREATE TABLE events (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    category    VARCHAR(50) NOT NULL,
    venue       VARCHAR(150) NOT NULL,
    event_date  DATETIME NOT NULL,
    capacity    INT NOT NULL,
    price       DECIMAL(8, 2) NOT NULL DEFAULT 0,
    image       VARCHAR(255) NULL,          -- file name inside /uploads, or NULL
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- One booking per user per event. Deleting a user or event deletes its bookings.
CREATE TABLE bookings (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    event_id   INT NOT NULL,
    seats      INT NOT NULL,
    phone      VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY one_booking_per_event (user_id, event_id),
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample accounts.
--   admin@eventhub.test / Admin@123
--   sara@eventhub.test  / User@1234
INSERT INTO users (full_name, email, password_hash, role) VALUES
('Site Admin', 'admin@eventhub.test', '$2y$10$YwFbOzOdD29F5kHl.0.AnOG00M3B/jVJJqGEF79Tn37dqwGkvxHi2', 'admin'),
('Sara Khan',  'sara@eventhub.test',  '$2y$10$yYA2FJ839XO.WJNw9/eaUugG4Od2XhcvRT2QutujukgZfSuo0lGeK', 'user');

INSERT INTO events (title, description, category, venue, event_date, capacity, price) VALUES
('Web Dev Bootcamp', 'A full-day hands-on workshop on HTML, CSS, JavaScript and PHP. Bring your laptop.', 'Workshop', 'Main Campus, Lab 3', '2027-02-14 09:00:00', 40, 15.00),
('Spring Music Night', 'Live performances by student bands followed by an open-mic session.', 'Music', 'University Auditorium', '2027-03-21 19:00:00', 200, 5.00),
('AI in Everyday Life', 'A guest talk on how machine learning shows up in the apps we use daily.', 'Talk', 'Lecture Hall B', '2027-01-28 14:00:00', 120, 0.00),
('Inter-Department Cricket Cup', 'Cheer for your department in the annual cricket tournament final.', 'Sports', 'Sports Ground', '2027-04-05 10:00:00', 500, 0.00),
('Startup Pitch Day', 'Student teams pitch their startup ideas to a panel of investors.', 'Business', 'Innovation Center', '2027-02-27 11:00:00', 80, 0.00);

INSERT INTO bookings (user_id, event_id, seats, phone) VALUES
(2, 1, 2, '03001234567');
