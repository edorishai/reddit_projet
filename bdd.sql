-- 1. Table des Rôles (À créer en premier)
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(30) NOT NULL UNIQUE -- ex: 'Admin', 'Modérateur', 'Membre'
);

-- 2. Table des Utilisateurs (Mise à jour pour pointer vers roles)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT DEFAULT 3, -- Par défaut 'Membre' (en supposant que l'ID 3 est Membre)
    avatar_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
);

-- 3. Table des Salons
CREATE TABLE salons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    slug VARCHAR(50) UNIQUE
);

-- 4. Table des Publications
CREATE TABLE publications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    salon_id INT,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT,
    image_url VARCHAR(255),
    score INT DEFAULT 0,
    type ENUM('article', 'screenshot', 'bon_plan', 'lien') DEFAULT 'article',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (salon_id) REFERENCES salons(id) ON DELETE CASCADE
);

-- 5. Table des Commentaires
CREATE TABLE commentaires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    publication_id INT,
    contenu TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE
);

-- 6. Table des Votes
CREATE TABLE votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    publication_id INT,
    valeur TINYINT, -- 1 pour HOT, -1 pour COLD
    UNIQUE KEY unique_vote (user_id, publication_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE
);

-- 7. Table des Favoris
CREATE TABLE favoris (
    user_id INT,
    publication_id INT,
    PRIMARY KEY (user_id, publication_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (publication_id) REFERENCES publications(id) ON DELETE CASCADE
);