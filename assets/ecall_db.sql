CREATE DATABASE IF NOT EXISTS ecall_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecall_db;

DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id_utilisateur INT(11) NOT NULL AUTO_INCREMENT,
    nom_complet VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) DEFAULT NULL,
    poste VARCHAR(100) DEFAULT NULL,
    role_utilisateur ENUM('admin', 'agent') DEFAULT 'agent',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilisateur),
    UNIQUE KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role_utilisateur, poste) 
VALUES ('Administrateur', 'admin@ecall.mg', 'admin123', 'admin', 'Direction');