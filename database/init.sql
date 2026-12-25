-- docker compose down -v 
-- docker compose up -d.

-- Back office entity seeding 

CREATE DATABASE astronight;



USE astronight;

-- 1. Types of activity
CREATE TABLE types_of_activity (
    activity_id INT AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(100) NOT NULL UNIQUE
);

-- 2. Users
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role ENUM('visitor', 'admin') NOT NULL DEFAULT 'visitor',
    password VARCHAR(255) NOT NULL
);

-- 3. Tags
CREATE TABLE tags (
    tag_id INT AUTO_INCREMENT PRIMARY KEY,
    tag_name VARCHAR(100) NOT NULL UNIQUE
);

-- 4. Sessions

CREATE TABLE IF NOT EXISTS seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT,

    date_seance DATETIME NOT NULL,
    capacite INT NOT NULL,
    prix DECIMAL(8,2) NOT NULL DEFAULT 0,

    niveau VARCHAR(30) NOT NULL DEFAULT 'debutant',
    age_minimum INT NOT NULL DEFAULT 0,

    duree INT NOT NULL COMMENT 'Duration in minutes',
    visual VARCHAR(255),
    equipment TEXT,

    activity_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_seances_activity
        FOREIGN KEY (activity_id)
        REFERENCES types_of_activity(activity_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- front office

-- 5. Reservations
CREATE TABLE reservations (
    res_id INT AUTO_INCREMENT PRIMARY KEY,
    status ENUM(
        'confirmed',
        'cancelled_weather',
        'completed'
    ) NOT NULL DEFAULT 'confirmed',
    date DATE NOT NULL,
    user_id INT NOT NULL,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 6. Session - Tag (Many to Many)
CREATE TABLE seance_tag (
    seance_id INT NOT NULL,
    tag_id INT NOT NULL,

    PRIMARY KEY (seance_id, tag_id),

    FOREIGN KEY (seance_id)
        REFERENCES seances(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (tag_id)
        REFERENCES tags(tag_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- 7. Session - Reservation (Many to Many)
CREATE TABLE reservation_seance (
    res_id INT NOT NULL,
    seance_id INT NOT NULL,

    PRIMARY KEY (res_id, seance_id),

    FOREIGN KEY (res_id)
        REFERENCES reservations(res_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (seance_id)
        REFERENCES seances(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);


-- SEEDING 

INSERT INTO types_of_activity (activity_id, activity_name) VALUES
(1, 'Observation'),
(2, 'Astrophotographie'),
(3, 'Atelier'),
(4, 'Conférence'),
(5, 'Observation solaire');

INSERT INTO tags (tag_id, tag_name) VALUES
(1, 'Lune'),
(2, 'Planètes'),
(3, 'Débutant'),
(4, 'Enfants'),
(5, 'Famille'),
(6, 'Ciel profond'),
(7, 'Été'),
(8, 'Astrophotographie'),
(9, 'Jupiter'),
(10, 'Saturne'),
(11, 'Soleil'),
(12, 'Galaxies');

INSERT INTO users
(first_name, last_name, email, password, role)
VALUES
('Admin', 'AstroNight', 'admin@astronight.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin'),

('Mohammed', 'kbiri', 'mohammed@gmail.com',
 '1234',
 'visitor'),

('Wiam', 'Koubihi', 'wiam@gmail.com',
 '0000',
 'visitor'),

('Youssef', 'Bennani', 'youssef@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'visitor');


 INSERT INTO seances
(titre, description, date_seance, capacite, prix, niveau,
 age_minimum, duree, visual, equipment, activity_id)
VALUES
('À la découverte de la Lune',
 'Une soirée pour découvrir les cratères et les paysages lunaires.',
 '2027-01-10 20:00:00', 20, 50, 'debutant', 10, 90,
 'lune.jpg', 'Télescope, carnet', 1),

('Exploration de Jupiter',
 'Observation de Jupiter et de ses principales lunes.',
 '2027-01-15 20:30:00', 15, 70, 'intermediaire', 14, 120,
 'jupiter.jpg', 'Télescope', 1),

('Initiation à l’astrophotographie',
 'Apprendre les bases de la photographie du ciel nocturne.',
 '2027-01-20 19:00:00', 12, 100, 'debutant', 16, 150,
 'astrophotographie.jpg', 'Appareil photo, trépied', 2),

('Les anneaux de Saturne',
 'Une observation guidée de Saturne.',
 '2027-01-25 20:00:00', 18, 60, 'debutant', 12, 90,
 'saturne.jpg', 'Télescope', 1),

('Atelier astronomie pour enfants',
 'Un atelier ludique pour découvrir le système solaire.',
 '2027-02-01 15:00:00', 20, 30, 'debutant', 6, 60,
 'atelier-enfants.jpg', 'Maquettes, fiches pédagogiques', 3),

('À la découverte des galaxies',
 'Découverte des galaxies et du ciel profond.',
 '2027-02-05 20:00:00', 10, 80, 'intermediaire', 16, 120,
 'galaxies.jpg', 'Télescope', 1),

('Les secrets du Soleil',
 'Découvrir notre étoile et ses caractéristiques.',
 '2027-02-10 10:00:00', 15, 50, 'debutant', 12, 90,
 'soleil.jpg', 'Filtre solaire, télescope adapté', 5),

('Comprendre le système solaire',
 'Une conférence sur les planètes et leurs caractéristiques.',
 '2027-02-15 18:00:00', 30, 40, 'debutant', 10, 90,
 'systeme-solaire.jpg', 'Projecteur', 4),

('Photographier la Voie lactée',
 'Une séance pratique de photographie du ciel profond.',
 '2027-02-20 21:00:00', 10, 120, 'avance', 18, 180,
 'voie-lactee.jpg', 'Appareil photo, trépied', 2),

('Soirée spéciale famille',
 'Une soirée d’observation astronomique pour toute la famille.',
 '2027-02-25 19:30:00', 25, 50, 'debutant', 6, 120,
 'famille.jpg', 'Télescopes', 1);


 INSERT INTO seance_tag (seance_id, tag_id) VALUES
(1, 1), (1, 3), (1, 5),
(2, 2), (2, 3), (2, 9),
(3, 3), (3, 8), (3, 6),
(4, 2), (4, 3), (4, 10),
(5, 3), (5, 4), (5, 5),
(6, 6), (6, 12),
(7, 3), (7, 11),
(8, 3), (8, 5),
(9, 6), (9, 8), (9, 12),
(10, 3), (10, 4), (10, 5);