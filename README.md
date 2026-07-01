# Réservation de Salles — Université

Application web de gestion et de vérification de disponibilité des salles pour les membres de la faculté.

---

## 📋 Description

Application web PHP permettant aux membres de la faculté de **vérifier la disponibilité des salles** via une authentification sans mot de passe basée sur un **token envoyé par email**.

---

## 🏗️ Architecture MVC

```
application-web-reservation-salles/
├── index.php           # Point d'entrée
├── Controller.php      # Actions (authentifier, index, deconnexion)
├── Model.php           # Accès base de données (PDO)
├── Library.php         # Fonctions utilitaires (routing, affichage, session)
├── Views/
│   ├── templates/
│   │   └── template.php        # Layout principal
│   ├── vFormLogin.php          # Figure 1 — Formulaire d'authentification
│   ├── vIndex.php              # Figure 2 — Formulaire de réservation
│   ├── vSalleDisponible.php    # Figure 3 — Salle disponible
│   ├── vSalleNonDisponible.php # Figure 4 — Salle non disponible
│   ├── vEmailTest.php          # Affichage du token (mode test)
│   └── vError.php              # Page d'erreur
└── Public/
    ├── CSS/style2.css
    ├── JS/AJAX.js
    └── images/
```

---

## 🖥️ Interfaces de l'application

### Figure 1 — Authentification (sans mot de passe)

L'utilisateur peut soit :
- **Entrer un token** reçu par email pour se connecter directement
- **Entrer son email académique** (`@usmba.ac.ma`) pour recevoir un lien de connexion

> 📄 Voir `Views/vFormLogin.php`

---

### Figure 2 — Vérification de disponibilité d'une salle

Formulaire permettant de :
- Sélectionner une **salle** (liste déroulante depuis la BD)
- Entrer une **date** (format `yyyy-mm-dd`)
- Choisir un **créneau** : Matin ou Soir

> 📄 Voir `Views/vIndex.php`

---

### Figure 3 & 4 — Résultat de la vérification

- **Salle disponible** → confirmation avec les détails
- **Salle non disponible** → message d'indisponibilité

> 📄 Voir `Views/vSalleDisponible.php` et `Views/vSalleNonDisponible.php`

---

## 🗄️ Base de données

**Nom de la BD :** `ReservationSalles`

```sql
-- Table des salles
CREATE TABLE Salles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    intitule VARCHAR(100)
);

-- Table des réservations
CREATE TABLE reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    idSalle INT,
    date DATE,
    creneau ENUM('Matin', 'Soir'),
    etat ENUM('Active', 'Annulée') DEFAULT 'Active'
);

-- Table des tokens d'authentification
CREATE TABLE userTokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user VARCHAR(100),
    token VARCHAR(40),
    expire DATETIME
);
```

---

## ⚙️ Installation

### Prérequis
- PHP >= 7.4
- MySQL / MariaDB
- Serveur local : XAMPP, WAMP ou Laragon

### Étapes

1. Cloner le dépôt dans le dossier `htdocs` (ou `www`) :
   ```bash
   git clone https://github.com/<votre-username>/application-web-reservation-salles.git
   ```

2. Importer la base de données :
   ```bash
   mysql -u root -p < database.sql
   ```

3. Vérifier la connexion dans `Model.php` :
   ```php
   new PDO("mysql:host=localhost;dbname=ReservationSalles", "root", "");
   ```

4. Accéder à l'application :
   ```
   http://localhost/application-web-reservation-salles/index.php
   ```

---

## 🔐 Mécanisme d'authentification

1. L'utilisateur entre son email `@usmba.ac.ma`
2. Un **token SHA1** est généré et stocké en BD avec une expiration de **4 heures**
3. Un email contenant le lien de connexion est envoyé *(désactivé en mode test)*
4. En mode test, le token s'affiche directement à l'écran via `vEmailTest.php`
5. L'utilisateur colle le token → session créée → accès à l'application

---

## 🛠️ Technologies

| Technologie | Usage |
|-------------|-------|
| PHP 7+      | Backend, logique MVC |
| MySQL / PDO | Base de données |
| HTML / CSS  | Interfaces utilisateur |
| JavaScript / AJAX | Interactions dynamiques |
| SHA1        | Génération de tokens |

---

## 👨‍💻 Contexte

- **Établissement :** Faculté des Sciences Dhar El Mahraz, Fès (USMBA)
- **Département :** Mathématiques et Informatique
