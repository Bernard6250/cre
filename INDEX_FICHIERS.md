# 📁 Index des Fichiers - Site CRED

## 🌐 Fichiers Principaux

### Pages Web

| Fichier | Description | Accès |
|---------|-------------|-------|
| **index.html** | Site public principal | Ouvrir directement |
| **admin-login.html** | Page de connexion admin | Via bouton footer ou direct |
| **admin-dashboard.html** | Tableau de bord admin | Après connexion |

### Images

| Fichier | Description | Utilisation |
|---------|-------------|-------------|
| **logo.jpg** | Logo du Cabinet CRED | Header et pages admin |
| **profil.jpg** | Photo du Directeur | Section héro |

## 🎨 Styles (Dossier `css/`)

| Fichier | Description | Pour |
|---------|-------------|------|
| **style.css** | Styles du site public | index.html |
| **admin.css** | Styles de l'espace admin | admin-*.html |

## ⚙️ Scripts (Dossier `js/`)

| Fichier | Description | Fonctionnalités |
|---------|-------------|-----------------|
| **main.js** | JavaScript du site public | Navigation, filtres, inscriptions |
| **admin.js** | JavaScript de l'admin | CRUD formations/événements/galerie |

## 📚 Documentation

| Fichier | Description | Pour qui ? |
|---------|-------------|------------|
| **README.md** | Documentation technique complète | Développeurs & Administrateurs |
| **GUIDE_UTILISATION.md** | Guide pratique détaillé | Administrateurs |
| **DEMARRAGE_RAPIDE.md** | Démarrage en 2 minutes | Tous |
| **INDEX_FICHIERS.md** | Ce fichier | Référence |

## 🗄️ Base de Données

Les données sont gérées via l'API RESTful Table intégrée :

### Tables

| Table | Description | Champs |
|-------|-------------|--------|
| **formations** | Formations du cabinet | 12 champs (titre, catégorie, date, etc.) |
| **evenements** | Événements organisés | 10 champs (titre, date, lieu, etc.) |
| **galerie** | Photos des activités | 5 champs (titre, catégorie, image, etc.) |
| **inscriptions** | Inscriptions des participants | 10 champs (nom, email, formation, etc.) |

## 🔗 Accès API

### Endpoints REST

```
GET    tables/formations       → Liste des formations
POST   tables/formations       → Créer une formation
PUT    tables/formations/{id}  → Modifier une formation
DELETE tables/formations/{id}  → Supprimer une formation

GET    tables/evenements       → Liste des événements
POST   tables/evenements       → Créer un événement
PUT    tables/evenements/{id}  → Modifier un événement
DELETE tables/evenements/{id}  → Supprimer un événement

GET    tables/galerie         → Liste des photos
POST   tables/galerie         → Créer une photo
PUT    tables/galerie/{id}    → Modifier une photo
DELETE tables/galerie/{id}    → Supprimer une photo

GET    tables/inscriptions     → Liste des inscriptions
POST   tables/inscriptions     → Créer une inscription
DELETE tables/inscriptions/{id} → Supprimer une inscription
```

## 📊 Structure Arborescente

```
cred-website/
│
├── 🌐 PAGES WEB
│   ├── index.html                 (Site public)
│   ├── admin-login.html          (Connexion admin)
│   └── admin-dashboard.html      (Dashboard admin)
│
├── 🖼️ IMAGES
│   ├── logo.jpg                  (Logo CRED)
│   └── profil.jpg                (Photo directeur)
│
├── 🎨 CSS
│   ├── css/
│   │   ├── style.css            (Styles site public)
│   │   └── admin.css            (Styles admin)
│
├── ⚙️ JAVASCRIPT
│   ├── js/
│   │   ├── main.js              (JS site public)
│   │   └── admin.js             (JS admin)
│
└── 📚 DOCUMENTATION
    ├── README.md                 (Documentation complète)
    ├── GUIDE_UTILISATION.md      (Guide pratique)
    ├── DEMARRAGE_RAPIDE.md       (Quick start)
    └── INDEX_FICHIERS.md         (Ce fichier)
```

## 🔍 Recherche Rapide

### Je cherche...

**...à démarrer rapidement**
→ Lire `DEMARRAGE_RAPIDE.md`

**...des instructions détaillées**
→ Lire `GUIDE_UTILISATION.md`

**...des informations techniques**
→ Lire `README.md`

**...la liste des fichiers**
→ Ce fichier (`INDEX_FICHIERS.md`)

**...le site public**
→ Ouvrir `index.html`

**...l'administration**
→ Ouvrir `admin-login.html`

**...à modifier les styles**
→ Éditer `css/style.css` ou `css/admin.css`

**...à modifier les fonctionnalités**
→ Éditer `js/main.js` ou `js/admin.js`

## 📦 Taille des Fichiers

| Catégorie | Nombre | Taille totale |
|-----------|--------|---------------|
| HTML | 3 | ~66 KB |
| CSS | 2 | ~36 KB |
| JavaScript | 2 | ~41 KB |
| Images | 2 | ~63 KB |
| Documentation | 4 | ~24 KB |
| **TOTAL** | **13** | **~230 KB** |

## 🚀 Ordre de Chargement

### Site Public (index.html)
```
1. HTML chargé
2. Google Fonts chargées
3. Font Awesome chargé
4. style.css chargé
5. main.js chargé
6. Données chargées depuis l'API
7. Affichage complet
```

### Admin (admin-dashboard.html)
```
1. Vérification authentification
2. HTML chargé
3. Google Fonts chargées
4. Font Awesome chargé
5. admin.css chargé
6. admin.js chargé
7. Chargement données (4 tables)
8. Mise à jour statistiques
9. Affichage dashboard
```

## 🔐 Fichiers Sensibles

### À protéger en production

- ❌ **admin-login.html** (accès restreint)
- ❌ **admin-dashboard.html** (accès restreint)
- ⚠️ Mot de passe dans `admin-login.html` (ligne 95)

### Accessibles publiquement

- ✅ **index.html** (site public)
- ✅ **css/** (styles)
- ✅ **js/main.js** (script public)
- ✅ **images/** (logo, photos)

## 🛠️ Personnalisation

### Changer les Couleurs
Éditer les variables CSS dans :
- `css/style.css` (lignes 1-30)
- `css/admin.css` (lignes 1-25)

### Changer le Mot de Passe Admin
Éditer `admin-login.html` (ligne 95) :
```javascript
const ADMIN_PASSWORD = 'admin2024'; // Modifier ici
```

### Ajouter des Catégories
Éditer `admin-dashboard.html` :
- Formations : lignes 160-165
- Galerie : lignes 302-307

### Modifier le Logo
Remplacer `logo.jpg` par votre logo (même nom ou modifier les références)

## 📞 Support Technique

Pour toute question sur l'architecture du projet :
1. Consulter ce fichier pour localiser les fichiers
2. Consulter le README.md pour les détails techniques
3. Consulter le GUIDE_UTILISATION.md pour l'usage pratique

## ✅ Checklist de Vérification

Avant déploiement, vérifier que :
- [ ] Tous les fichiers sont présents (13 fichiers)
- [ ] Les images sont à jour (logo.jpg, profil.jpg)
- [ ] Le mot de passe admin est sécurisé
- [ ] Les liens fonctionnent
- [ ] Les données d'exemple sont appropriées
- [ ] La documentation est à jour

## 🎯 Fichiers à Modifier Selon le Besoin

### Contenu Textuel
- `index.html` : Textes du site public

### Apparence Visuelle
- `css/style.css` : Design site public
- `css/admin.css` : Design admin

### Fonctionnalités
- `js/main.js` : Comportement site public
- `js/admin.js` : Comportement admin

### Configuration
- `admin-login.html` : Mot de passe admin

### Documentation
- `README.md` : Documentation technique
- `GUIDE_UTILISATION.md` : Guide utilisateur

---

## 📅 Version

**Version du site :** 1.0.0  
**Date de création :** Décembre 2024  
**Dernière mise à jour :** Décembre 2024

---

## 🌟 Résumé

**13 fichiers** soigneusement organisés pour un site web complet et fonctionnel.

- ✅ 3 pages HTML
- ✅ 2 fichiers CSS
- ✅ 2 fichiers JavaScript
- ✅ 2 images
- ✅ 4 fichiers de documentation

**Tout est prêt pour le déploiement ! 🚀**

---

*Index créé pour le Cabinet CRED - Décembre 2024*