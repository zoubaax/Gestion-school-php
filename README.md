# 🎓 Gestion UPF - Système de Gestion Académique

Une application web moderne et performante pour la gestion des étudiants et des filières, conçue avec une interface utilisateur premium et une architecture PHP robuste.

![Dashboard Preview](https://github.com/zoubaax/Gestion-school-php/raw/main/preview.png) *(Note: Remplacez par votre capture d'écran réelle si disponible)*

## ✨ Fonctionnalités

### 👨‍💼 Espace Administration
- **Dashboard Dynamique** : Statistiques en temps réel sur les effectifs, les filières et les performances académiques.
- **Gestion des Étudiants** : Système complet CRUD (Créer, Lire, Mettre à jour, Supprimer) avec filtres avancés et recherche.
- **Gestion des Filières** : Suivi des capacités d'accueil, des responsables et du taux d'occupation des sections.
- **Espace Documents** : Partage de supports de cours et documents administratifs avec les étudiants.

### 🎓 Espace Étudiant
- **Profil Personnel** : Consultation des informations académiques et personnelles.
- **Notes & Performances** : Visualisation des résultats avec graphiques de progression et classement au sein de la filière.
- **Espace Téléchargement** : Accès aux documents partagés par l'administration.

## 🚀 Technologies Utilisées

- **Core** : PHP 8.x
- **Base de données** : PostgreSQL (avec PDO pour une sécurité maximale)
- **Design & UI** : Tailwind CSS (Glassmorphism design system)
- **Typographie** : Plus Jakarta Sans (Google Fonts)
- **Icônes** : Lucide-like SVG icons

## 🛠️ Installation

1. **Cloner le projet** :
   ```bash
   git clone https://github.com/zoubaax/Gestion-school-php.git
   cd Gestion-school-php/gestion_upf
   ```

2. **Configuration de la base de données** :
   - Importez le fichier `sql/database.sql` dans votre serveur PostgreSQL.
   - Modifiez `config/database.php` avec vos identifiants :
   ```php
   $host = 'localhost';
   $dbname = 'votre_base';
   $user = 'votre_utilisateur';
   $password = 'votre_mot_de_pass';
   ```

3. **Lancer le serveur local** :
   ```bash
   php -S localhost:8000
   ```

## 🎨 Design System

L'application utilise un système de design personnalisé basé sur le **Glassmorphism** :
- **Couleurs** : Palette Slate (900/50), Blue (600) et Emerald pour les succès.
- **Composants** : Cartes avec backdrop-blur, ombres portées douces, et micro-animations.
- **Responsive** : Entièrement compatible avec les mobiles et tablettes.

## 🔒 Sécurité
- Protection contre les injections SQL (utilisation systématique de PDO Prepared Statements).
- Authentification basée sur les rôles (Admin vs User).
- Vérification systématique de l'origine des sessions.

---
*Développé pour l'UPF - 2024*
