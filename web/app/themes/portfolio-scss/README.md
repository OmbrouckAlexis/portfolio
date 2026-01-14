# Portfolio SCSS Theme

Thème WordPress basé sur Sage de Roots, avec Vite.js et SCSS (sans Tailwind CSS).

## Description

Ce thème est une version alternative du thème `portfolio` qui utilise du SCSS pur au lieu de Tailwind CSS. Il conserve la même structure Sage et utilise Vite.js pour la compilation des assets.

## Prérequis

- PHP >= 8.2
- Node.js >= 20.0.0
- Composer
- WordPress >= 6.6

## Installation

### 1. Installer les dépendances PHP

```bash
cd web/app/themes/portfolio-scss
composer install
```

### 2. Installer les dépendances Node

```bash
npm install
```

### 3. Développement

Pour lancer le serveur de développement avec hot reload :

```bash
npm run dev
```

Le serveur Vite sera accessible et rechargera automatiquement les styles et scripts lors des modifications.

### 4. Production

Pour compiler les assets pour la production :

```bash
npm run build
```

Les fichiers compilés seront dans le dossier `public/build/`.

## Structure SCSS

Le thème utilise une architecture SCSS modulaire inspirée de la méthodologie 7-1 :

```
resources/css/
├── abstracts/
│   ├── _variables.scss    # Variables (couleurs, espacements, etc.)
│   └── _mixins.scss        # Mixins réutilisables
├── base/
│   ├── _reset.scss         # Reset CSS
│   └── _typography.scss    # Typographie
├── components/
│   ├── _buttons.scss       # Styles des boutons
│   ├── _cards.scss         # Styles des cartes
│   ├── _forms.scss         # Styles des formulaires
│   └── _menu.scss          # Styles du menu
├── layouts/
│   ├── _container.scss     # Containers et grilles
│   ├── _header.scss        # En-tête
│   └── _footer.scss        # Pied de page
├── pages/
│   └── _home.scss          # Styles de la page d'accueil
├── utilities/
│   ├── _spacing.scss       # Utilitaires d'espacement
│   └── _helpers.scss       # Classes utilitaires
└── app.scss                # Fichier principal
```

## Personnalisation

### Variables SCSS

Toutes les variables sont définies dans `resources/css/abstracts/_variables.scss` :

```scss
// Couleurs
$color-primary: #cc6532;
$color-primary-dark: #9a4b24;
$color-secondary: #4A4A4A;

// Espacements
$spacing-md: 1rem;
$spacing-lg: 2rem;

// Etc.
```

### Mixins

Des mixins utiles sont disponibles dans `resources/css/abstracts/_mixins.scss` :

```scss
// Responsive
@include respond-to('lg') { ... }

// Flexbox center
@include flex-center;

// Bouton de base
@include button-base;

// Etc.
```

## Différences avec le thème original

### Ce qui a changé :

1. **Suppression de Tailwind CSS** : Toutes les classes Tailwind ont été remplacées par des classes SCSS personnalisées
2. **Suppression de DaisyUI** : Les composants DaisyUI ont été recréés en SCSS pur
3. **Architecture SCSS modulaire** : Organisation en modules réutilisables
4. **Variables SCSS** : Utilisation de variables SCSS au lieu des classes utilitaires Tailwind
5. **Vite.js configuré pour SCSS** : Configuration adaptée pour compiler SCSS avec autoprefixer

### Ce qui est identique :

1. **Structure Sage** : Même architecture PHP et Blade
2. **Fonctionnalités WordPress** : ACF, custom post types, etc.
3. **JavaScript** : Code JS inchangé
4. **Vite.js** : Même système de build (avec SCSS au lieu de Tailwind)

## Activation du thème

1. Allez dans **Apparence > Thèmes** dans l'admin WordPress
2. Activez **Portfolio SCSS Theme**
3. Assurez-vous que `npm run dev` ou `npm run build` a été exécuté

## Support

Pour toute question ou problème, consultez la documentation de Sage : https://roots.io/sage/

## Licence

MIT

