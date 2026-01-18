CREATE DATABASE nyc_website;

USE nyc_website;

CREATE TABLE content (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(255) NOT NULL,
    value TEXT NOT NULL
);

-- Insert initial content
INSERT INTO content (section, value) VALUES ('hero_text', 'Welcome to Northern Youth Connect!');
INSERT INTO content (section, value) VALUES ('hero_image', 'path/to/default-hero.jpg');
INSERT INTO content (section, value) VALUES ('about_text', 'We are dedicated to empowering youth.');
INSERT INTO content (section, value) VALUES ('about_image', 'path/to/default-about.jpg');

