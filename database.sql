-- Création de la base de données
CREATE DATABASE IF NOT EXISTS artisans_avenir CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE artisans_avenir;

-- Table des catégories d'artisanat
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Insertion des catégories par défaut
INSERT INTO categories (nom) VALUES 
('Menuiserie'),
('Couture'),
('Poterie'),
('Maroquinerie'),
('Bijouterie'),
('Coiffure'),
('Peinture'),
('Sculpture');

-- Table des utilisateurs (Artisans et Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('artisan', 'admin') DEFAULT 'artisan',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table de détails des artisans
CREATE TABLE IF NOT EXISTS artisans (
    user_id INT PRIMARY KEY,
    specialite VARCHAR(100),
    ville VARCHAR(100),
    telephone VARCHAR(20),
    bio TEXT,
    photo_profil VARCHAR(255) DEFAULT 'default_avatar.png',
    statut ENUM('en_attente', 'valide', 'suspendu') DEFAULT 'en_attente',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des créations (Portfolio)
CREATE TABLE IF NOT EXISTS creations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artisan_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2),
    image_path VARCHAR(255) NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artisan_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des messages de contact
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artisan_id INT NOT NULL,
    nom_visiteur VARCHAR(100) NOT NULL,
    email_visiteur VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artisan_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Création d'un compte admin par défaut (password: admin123)
-- Hash généré via password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (nom_complet, email, password, role) VALUES 
('Administrateur Principal', 'admin@artisansavenir.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
