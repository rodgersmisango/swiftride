CREATE DATABASE IF NOT EXISTS swiftride CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE swiftride;

CREATE TABLE IF NOT EXISTS customers(
 customer_id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL,
 phone VARCHAR(20) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS buses(
 bus_id INT AUTO_INCREMENT PRIMARY KEY, registration_number VARCHAR(30) UNIQUE NOT NULL,
 bus_type VARCHAR(50) NOT NULL, capacity INT NOT NULL DEFAULT 40,
 CHECK (capacity > 0));
CREATE TABLE IF NOT EXISTS routes(
 route_id INT AUTO_INCREMENT PRIMARY KEY, origin VARCHAR(80) NOT NULL,
 destination VARCHAR(80) NOT NULL, distance_km DECIMAL(8,2),
 CHECK (origin <> destination));
CREATE TABLE IF NOT EXISTS trips(
 trip_id INT AUTO_INCREMENT PRIMARY KEY, bus_id INT NOT NULL, route_id INT NOT NULL,
 travel_date DATE NOT NULL, departure_time TIME NOT NULL, fare DECIMAL(10,2) NOT NULL,
 FOREIGN KEY(bus_id) REFERENCES buses(bus_id), FOREIGN KEY(route_id) REFERENCES routes(route_id),
 CHECK (fare > 0));
CREATE TABLE IF NOT EXISTS bookings(
 booking_id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL, trip_id INT NOT NULL,
 booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Confirmed','Cancelled','Pending') DEFAULT 'Confirmed',
 total_amount DECIMAL(10,2) NOT NULL,
 FOREIGN KEY(customer_id) REFERENCES customers(customer_id),
 FOREIGN KEY(trip_id) REFERENCES trips(trip_id));
CREATE TABLE IF NOT EXISTS passengers(
 passenger_id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT NOT NULL,
 name VARCHAR(100) NOT NULL, phone VARCHAR(20) NOT NULL, seat_number INT NOT NULL,
 FOREIGN KEY(booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
 CHECK (seat_number > 0));
CREATE TABLE IF NOT EXISTS payments(
 payment_id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT NOT NULL,
 amount DECIMAL(10,2) NOT NULL, payment_method VARCHAR(30) NOT NULL,
 transaction_reference VARCHAR(80) NOT NULL, payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Paid','Pending','Failed') DEFAULT 'Paid',
 FOREIGN KEY(booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
 UNIQUE KEY unique_payment_reference(transaction_reference),
 CHECK (amount > 0));

INSERT IGNORE INTO buses(bus_id,registration_number,bus_type,capacity) VALUES
(1,'KDA 101A','Executive',40),(2,'KDB 202B','Standard',40),(3,'KDC 303C','Executive',40);
INSERT IGNORE INTO routes(route_id,origin,destination,distance_km) VALUES
(1,'Nairobi','Eldoret',312),(2,'Nairobi','Kisumu',340),(3,'Eldoret','Kisumu',180),(4,'Nakuru','Nairobi',160);
-- Demo departures are generated relative to the date of import, so they are never seeded in the past.
INSERT INTO trips(bus_id,route_id,travel_date,departure_time,fare)
SELECT 1,1,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'08:00:00',1500
WHERE NOT EXISTS (SELECT 1 FROM trips WHERE bus_id=1 AND route_id=1 AND travel_date=DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND departure_time='08:00:00');
INSERT INTO trips(bus_id,route_id,travel_date,departure_time,fare)
SELECT 2,1,DATE_ADD(CURDATE(), INTERVAL 1 DAY),'11:00:00',1400
WHERE NOT EXISTS (SELECT 1 FROM trips WHERE bus_id=2 AND route_id=1 AND travel_date=DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND departure_time='11:00:00');
INSERT INTO trips(bus_id,route_id,travel_date,departure_time,fare)
SELECT 3,2,DATE_ADD(CURDATE(), INTERVAL 2 DAY),'09:00:00',1600
WHERE NOT EXISTS (SELECT 1 FROM trips WHERE bus_id=3 AND route_id=2 AND travel_date=DATE_ADD(CURDATE(), INTERVAL 2 DAY) AND departure_time='09:00:00');
INSERT INTO trips(bus_id,route_id,travel_date,departure_time,fare)
SELECT 1,3,DATE_ADD(CURDATE(), INTERVAL 2 DAY),'14:00:00',1000
WHERE NOT EXISTS (SELECT 1 FROM trips WHERE bus_id=1 AND route_id=3 AND travel_date=DATE_ADD(CURDATE(), INTERVAL 2 DAY) AND departure_time='14:00:00');
