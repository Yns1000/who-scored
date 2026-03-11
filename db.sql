CREATE DATABASE IF NOT EXISTS match_db;
USE match_db;

CREATE TABLE matches (
                         id INT AUTO_INCREMENT PRIMARY KEY,
                         club1 VARCHAR(255) NOT NULL,
                         club2 VARCHAR(255) NOT NULL,
                         score1 INT DEFAULT 0,
                         score2 INT DEFAULT 0,
                         is_finished TINYINT(1) DEFAULT 0
);

CREATE TABLE scorers (
                         id INT AUTO_INCREMENT PRIMARY KEY,
                         match_id INT NOT NULL,
                         team_side TINYINT(1) NOT NULL,
                         player_name VARCHAR(255) NOT NULL,
                         FOREIGN KEY (match_id) REFERENCES matches(id)
);