SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS reviweo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE reviweo;

DROP TABLE IF EXISTS Critique_Categorie;
DROP TABLE IF EXISTS `Like`;
DROP TABLE IF EXISTS Critique;
DROP TABLE IF EXISTS Categorie;
DROP TABLE IF EXISTS User;

CREATE TABLE User (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    pseudo   VARCHAR(50)  NOT NULL UNIQUE,
    email    VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,                
    role     TINYINT      NOT NULL DEFAULT 0       
) ENGINE=InnoDB;

CREATE TABLE Categorie (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE Critique (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titre         VARCHAR(150) NOT NULL,
    contenu       TEXT         NOT NULL,
    note          TINYINT      NOT NULL,
    date_creation DATE         NOT NULL,
    id_user       INT          NOT NULL,
    epingle       TINYINT(1)   NOT NULL DEFAULT 0,  
    CONSTRAINT chk_note CHECK (note BETWEEN 1 AND 5),
    CONSTRAINT fk_critique_user FOREIGN KEY (id_user) REFERENCES User(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `Like` (
    id_user     INT NOT NULL,
    id_critique INT NOT NULL,
    PRIMARY KEY (id_user, id_critique),            
    CONSTRAINT fk_like_user     FOREIGN KEY (id_user)     REFERENCES User(id)     ON DELETE CASCADE,
    CONSTRAINT fk_like_critique FOREIGN KEY (id_critique) REFERENCES Critique(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Critique_Categorie (
    id_critique  INT NOT NULL,
    id_categorie INT NOT NULL,
    PRIMARY KEY (id_critique, id_categorie),
    CONSTRAINT fk_cc_critique  FOREIGN KEY (id_critique)  REFERENCES Critique(id)  ON DELETE CASCADE,
    CONSTRAINT fk_cc_categorie FOREIGN KEY (id_categorie) REFERENCES Categorie(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO User (pseudo, email, password, role) VALUES
('admin',  'admin@reviweo.test',  '$2y$10$CuZ8a2lT4odAD7.18iUa4OCXl4wHz7f5G1iP6zWq.ffwBQxy82dQi', 2),
('marie',  'marie@reviweo.test',  '$2y$10$PeGLjvb5MD.J94dtV6.Xxu.EQgNJXtf6LQNyrhrCU2u30jcG5MMVq',  1),
('lucas',  'lucas@reviweo.test',  '$2y$10$TJmtfHcrpJjGN5yy7QZsBuiyQrYbDoj2eKY2rgKn01BhDRR.8EkV.',  0);

INSERT INTO Categorie (nom) VALUES
('Action'), ('Comédie'), ('Drame'), ('Science-fiction'), ('Horreur'), ('Animation');

INSERT INTO Critique (titre, contenu, note, date_creation, id_user, epingle) VALUES
('Interstellar : un voyage bouleversant', 'Un film qui mélange science et émotion avec une rare justesse. La bande-son d\'Hans Zimmer porte chaque scène, et la relation père-fille donne un vrai cœur à cette épopée spatiale.', 5, CURDATE(), 2, 1),
('Le Voyage de Chihiro, un chef-d\'œuvre', 'Miyazaki signe un conte envoûtant, rempli de créatures magnifiques et de symboles. Chaque image mériterait d\'être encadrée.', 5, CURDATE(), 2, 0),
('Un film d\'action sympa mais oubliable', 'Les cascades sont efficaces et le rythme est soutenu, mais le scénario manque cruellement d\'originalité. À voir un soir de pluie.', 3, CURDATE(), 2, 0);

INSERT INTO Critique_Categorie (id_critique, id_categorie) VALUES (1, 4), (1, 3), (2, 6), (3, 1);
INSERT INTO `Like` (id_user, id_critique) VALUES (3, 1), (3, 2);
