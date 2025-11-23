-- Create table settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(255),
    hero_title VARCHAR(255),
    hero_subtitle VARCHAR(255),
    about_text TEXT,
    about_small TEXT,
    about_image VARCHAR(255)
);

-- Create table services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    image VARCHAR(255)
);

-- Create table news
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    text TEXT,
    image VARCHAR(255),
    date DATE
);

-- Clear old data
DELETE FROM news;
DELETE FROM services;
DELETE FROM settings;

-- Insert into settings
INSERT INTO settings (site_name, hero_title, hero_subtitle, about_text, about_small, about_image)
VALUES (
    'Test Site',
    'Hero Title',
    'Hero Subtitle',
    'About text lorem ipsum',
    'Small about text',
    'about.jpg'
);

-- Insert into services
INSERT INTO services (title, description, image)
VALUES
    ('Service 1', 'Description 1', 's1.jpg'),
    ('<script>alert(1)</script>', 'XSS test', 's2.jpg');

-- Insert into news
INSERT INTO news (title, text, image, date)
VALUES
    ('Old news', 'Old text', 'old.jpg', '2023-01-01'),
    ('Latest news', 'Latest text', 'latest.jpg', '2024-01-01');
