CREATE TABLE prayer (
	id INT AUTO_INCREMENT PRIMARY KEY,
	fajr VARCHAR(20),
	dhuhr VARCHAR(20),
	asr VARCHAR(20),
	maghrib VARCHAR(20),
	isha VARCHAR(20)
);

CREATE TABLE lectures (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	content TEXT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
	id INT AUTO_INCREMENT PRIMARY KEY,
	message TEXT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE resources (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	file VARCHAR(255) NOT NULL,
	uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE announcements (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	content TEXT NOT NULL,
	image VARCHAR(255) NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE activities (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	description TEXT NOT NULL,
	status ENUM('upcoming','ongoing','completed') NOT NULL DEFAULT 'upcoming',
	event_date DATE NULL,
	event_time TIME NULL,
	location VARCHAR(255) NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	email VARCHAR(100) NOT NULL UNIQUE,
	password VARCHAR(255) NOT NULL,
	role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);

-- Insert initial admin account
INSERT INTO users (name, email, password, role) VALUES (
	'Admin User',
	'admin@example.com',
	'$2y$10$T.sLKPN6rTgKLZ2vBL8RVO7V3Q9VfbgFaNyrM3h1zfAmlr7SkT9Pa',
	'admin'
);
