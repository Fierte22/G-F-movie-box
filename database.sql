CREATE DATABASE IF NOT EXISTS gf_box
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gf_box;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movies (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  poster VARCHAR(120) NOT NULL,
  genre VARCHAR(80) DEFAULT 'Featured',
  release_year SMALLINT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_movies_title (title),
  UNIQUE KEY uq_movies_poster (poster)
) ENGINE=InnoDB;

INSERT INTO movies (title, poster, genre, release_year) VALUES
('Midnight Escape', '3.jpg', 'Action', 2024),
('City Lights', '4.jpg', 'Drama', 2023),
('The Last Signal', '5.jpg', 'Sci-Fi', 2025),
('Royal Game', '6.jpg', 'Thriller', 2022),
('Northern Heat', '7.jpg', 'Adventure', 2024),
('Broken Crown', '8.jpg', 'Drama', 2021),
('Fast Horizon', '9.jpg', 'Action', 2025),
('Silent Valley', '10.jpg', 'Mystery', 2020),
('Blue Frequency', '11.jpg', 'Sci-Fi', 2023),
('After Hours', '12.jpg', 'Comedy', 2024),
('Wild Avenue', '13.jpg', 'Action', 2022),
('Golden Room', '14.jpg', 'Drama', 2021),
('Shadow Line', '15.jpg', 'Thriller', 2025),
('Deep Cover', '16.jpg', 'Crime', 2024),
('Open Water', '17.jpg', 'Adventure', 2022),
('The Recall', '18.jpg', 'Sci-Fi', 2023),
('Night Ledger', '19.jpg', 'Mystery', 2024),
('Second Chance', '20.jpg', 'Romance', 2021),
('Lost Empire', '21.jpg', 'Adventure', 2025),
('Final Code', '22.jpg', 'Thriller', 2024),
('Street Echo', '23.jpg', 'Crime', 2020),
('The Calling', '24.jpg', 'Drama', 2023),
('Storm City', '25.jpg', 'Action', 2025),
('Glass House', '26.jpg', 'Mystery', 2022),
('Red Mile', '27.jpg', 'Action', 2024),
('White Noise', '28.jpg', 'Sci-Fi', 2023),
('Hidden River', '29.jpg', 'Drama', 2021),
('Crossfire', '30.jpg', 'Thriller', 2025),
('Neon Coast', '31.jpg', 'Adventure', 2024),
('The Promise', '32.jpg', 'Romance', 2022),
('Black Market', '33.jpg', 'Crime', 2023),
('Fire Trail', '34.jpg', 'Action', 2025),
('The Island Door', '35.jpg', 'Adventure', 2021),
('Zero Hour', '36.jpg', 'Thriller', 2024),
('Lucky Night', '37.jpg', 'Comedy', 2023),
('Steel Heart', '38.jpg', 'Action', 2022),
('Quiet Storm', '39.jpg', 'Drama', 2024),
('Starfall', '40.jpg', 'Sci-Fi', 2025),
('Dark Station', '41.jpg', 'Mystery', 2022),
('Kingdom Run', '42.jpg', 'Adventure', 2024),
('Last Laugh', '43.jpg', 'Comedy', 2021),
('Blue Harbor', '44.jpg', 'Drama', 2023),
('Prime Target', '45.jpg', 'Action', 2025),
('The Witness', '46.jpg', 'Crime', 2024),
('Moon Circuit', '47.jpg', 'Sci-Fi', 2022),
('No Return', '48.jpg', 'Thriller', 2025),
('Rise Again', '49.jpg', 'Drama', 2023),
('High Voltage', '50.jpg', 'Action', 2024),
('The Vault', '51.jpg', 'Crime', 2022),
('Summer Roads', '52.jpg', 'Romance', 2021),
('Gravity Well', '53.jpg', 'Sci-Fi', 2025),
('The Outsider', '54.jpg', 'Drama', 2024),
('Flash Point', '55.jpg', 'Action', 2023),
('Legacy Road', '61.jpg', 'Featured', 2025),
('Cold Case', '62.jpg', 'Mystery', 2024),
('The Final Frame', '64.jpg', 'Featured', 2025)
ON DUPLICATE KEY UPDATE
  title = VALUES(title),
  genre = VALUES(genre),
  release_year = VALUES(release_year);
