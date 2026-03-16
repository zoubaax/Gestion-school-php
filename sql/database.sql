-- Création de la base de données
CREATE DATABASE gestion_upf;

-- Connexion à la base
\c gestion_upf;

-- Table filieres
CREATE TABLE filieres (
    CodeF VARCHAR(10) PRIMARY KEY,
    IntituleF VARCHAR(100) NOT NULL,
    responsable VARCHAR(100),
    nbPlaces INT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Table etudiants
CREATE TABLE etudiants (
    Code VARCHAR(10) PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Prenom VARCHAR(50) NOT NULL,
    Filiere VARCHAR(10),
    Note DECIMAL(4,2),
    Photo VARCHAR(255),
    date_naissance DATE,
    email VARCHAR(100) UNIQUE,
    telephone VARCHAR(20),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Filiere) REFERENCES filieres(CodeF) ON DELETE SET NULL
);

-- Table utilisateurs
CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) CHECK (role IN ('admin', 'user')) NOT NULL,
    etudiant_id VARCHAR(10),
    derniere_connexion TIMESTAMP,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(Code) ON DELETE SET NULL
);

-- Table documents
CREATE TABLE documents (
    id SERIAL PRIMARY KEY,
    etudiant_id VARCHAR(10) NOT NULL,
    type_doc VARCHAR(20) CHECK (type_doc IN ('releve_notes', 'attestation', 'autre')) NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    chemin VARCHAR(255) NOT NULL,
    taille INT NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    uploaded_by INT NOT NULL,
    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(Code) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES utilisateurs(id) ON DELETE RESTRICT
);

-- Insertion des données
INSERT INTO filieres (CodeF, IntituleF, responsable, nbPlaces, created_at) VALUES 
('GINFO', 'Génie Informatique', 'Pr. KZADRI', 50, CURRENT_TIMESTAMP),
('GTR', 'Génie Télécommunications', 'Pr. ALAOUI', 45, CURRENT_TIMESTAMP),
('GIL', 'Génie Industriel', 'Pr. CHRAIBI', 40, CURRENT_TIMESTAMP);


-- Table modules
CREATE TABLE modules (
    id SERIAL PRIMARY KEY,
    code_m VARCHAR(20) UNIQUE NOT NULL,
    nom_m VARCHAR(100) NOT NULL,
    volume_horaire INT,
    code_f VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (code_f) REFERENCES filieres(CodeF) ON DELETE CASCADE
);

-- Table emploi_temps
CREATE TABLE emploi_temps (
    id SERIAL PRIMARY KEY,
    filiere_code VARCHAR(10) NOT NULL,
    module_id INT NOT NULL,
    jour VARCHAR(15) CHECK (jour IN ('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')) NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    salle_id INT,
    professeur VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (filiere_code) REFERENCES filieres(CodeF) ON DELETE CASCADE,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

-- Table salles
CREATE TABLE salles (
    id SERIAL PRIMARY KEY,
    nom_salle VARCHAR(50) UNIQUE NOT NULL,
    capacite INT,
    type_salle VARCHAR(20) CHECK (type_salle IN ('Cours', 'TP', 'Amphi', 'Labo')) DEFAULT 'Cours',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Update emploi_temps to link to salles
ALTER TABLE emploi_temps ADD CONSTRAINT fk_emploi_salle FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE SET NULL;

-- Insertion sample modules
INSERT INTO modules (code_m, nom_m, volume_horaire, code_f) VALUES 
('PHP_01', 'Développement PHP', 40, 'GINFO'),
('DB_02', 'Bases de données Avancées', 30, 'GINFO'),
('NET_01', 'Réseaux Mobiles', 35, 'GTR'),
('JAVA_01', 'Programmation JAVA', 45, 'GINFO');


INSERT INTO etudiants (Code, Nom, Prenom, Filiere, Note, date_naissance, email, telephone, created_at) VALUES 
('E001', 'Alaoui', 'Mohammed', 'GINFO', 15.5, '2000-01-15', 'm.alaoui@upf.ac.ma', '0612345678', CURRENT_TIMESTAMP),
('E002', 'Benjelloun', 'Sara', 'GINFO', 17.0, '2000-03-20', 's.benjelloun@upf.ac.ma', '0623456789', CURRENT_TIMESTAMP),
('E003', 'Chraibi', 'Yasmine', 'GTR', 12.5, '2000-05-10', 'y.chraibi@upf.ac.ma', '0634567890', CURRENT_TIMESTAMP),
('E004', 'Daoudi', 'Karim', 'GIL', 8.5, '2000-07-25', 'k.daoudi@upf.ac.ma', '0645678901', CURRENT_TIMESTAMP),
('E005', 'El Fassi', 'Nadia', 'GINFO', 16.5, '2000-09-30', 'n.elfassi@upf.ac.ma', '0656789012', CURRENT_TIMESTAMP);

-- Mots de passe: admin123, user123, user123
INSERT INTO utilisateurs (login, password, role, etudiant_id, created_at) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, CURRENT_TIMESTAMP),
('m.alaoui', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'E001', CURRENT_TIMESTAMP),
('s.benjelloun', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'E002', CURRENT_TIMESTAMP);