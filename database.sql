DROP DATABASE IF EXISTS fitness;
CREATE DATABASE fitness CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fitness;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE plans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  duration VARCHAR(50) NOT NULL,
  features VARCHAR(255) NOT NULL
);

CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  plan VARCHAR(100) NOT NULL,
  status ENUM('Active','Pending','Expired') DEFAULT 'Active',
  joined_on DATE NOT NULL
);

CREATE TABLE trainers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  speciality VARCHAR(120) NOT NULL,
  image VARCHAR(180) NOT NULL
);

CREATE TABLE programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  icon VARCHAR(80) NOT NULL,
  image VARCHAR(180) NOT NULL
);

CREATE TABLE testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  message VARCHAR(255) NOT NULL,
  rating VARCHAR(20) NOT NULL
);

CREATE TABLE enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('New','Done') DEFAULT 'New',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins(username, password_hash) VALUES
('admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9');

INSERT INTO plans(title, price, duration, features) VALUES
('Basic', 999.00, '1 Month', 'Gym access, cardio zone, locker'),
('Premium', 2499.00, '3 Months', 'Gym access, trainer support, diet tips'),
('Elite', 4499.00, '6 Months', 'Personal training, body assessment, all zones');

INSERT INTO members(name, email, phone, plan, status, joined_on) VALUES
('Rahul Sharma', 'rahul@example.com', '9876500011', 'Premium', 'Active', '2026-06-01'),
('Priya Singh', 'priya@example.com', '9876500022', 'Elite', 'Active', '2026-06-05'),
('Aman Verma', 'aman@example.com', '9876500033', 'Basic', 'Pending', '2026-06-12');

INSERT INTO trainers(name, speciality, image) VALUES
('Arjun Mehta', 'Strength Training', 'assets/images/training-collage.png'),
('Neha Kapoor', 'Weight Loss Coaching', 'assets/images/training-collage.png'),
('Vikram Rao', 'Crossfit and Conditioning', 'assets/images/training-collage.png');

INSERT INTO programs(title, description, icon, image) VALUES
('Muscle Gain', 'Build strength and gain lean muscle mass.', 'bi-universal-access-circle', 'assets/images/training-collage.png'),
('Weight Loss', 'Burn fat and achieve a leaner, healthier body.', 'bi-fire', 'assets/images/training-collage.png'),
('Strength & Conditioning', 'Improve strength, endurance and performance.', 'bi-lightning-charge-fill', 'assets/images/training-collage.png'),
('Yoga & Wellness', 'Improve flexibility, reduce stress and recover better.', 'bi-flower1', 'assets/images/training-collage.png');

INSERT INTO testimonials(name, message, rating) VALUES
('Rahul Verma', 'ZYM Fitness has completely transformed my body and mind. The trainers are supportive and professional.', '*****'),
('Priya Singh', 'Great environment, top class equipment and perfect guidance. Highly recommended.', '*****'),
('Aman Kumar', 'I achieved results I never thought possible. ZYM Fitness is my second home now.', '*****');

INSERT INTO enquiries(name, email, phone, message, status) VALUES
('Sample Visitor', 'visitor@example.com', '9876500044', 'I want to know about personal training.', 'New');
