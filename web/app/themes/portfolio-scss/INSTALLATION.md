# Guide d'installation rapide - Portfolio SCSS

## Étapes d'installation

### 1. Installation des dépendances

```bash
# Aller dans le dossier du thème
cd /Applications/MAMP/htdocs/portfolio/web/app/themes/portfolio-scss

# Installer les dépendances Composer
composer install

# Installer les dépendances npm
npm install
```

### 2. Compiler les assets

#### En développement (avec hot reload)

```bash
npm run dev
```

Laissez cette commande tourner pendant le développement. Les changements seront automatiquement rechargés.

#### Pour la production

```bash
npm run build
```

### 3. Activer le thème

1. Connectez-vous à l'administration WordPress
2. Allez dans **Apparence > Thèmes**
3. Activez **Portfolio SCSS Theme**

## Vérification

### Vérifier que tout fonctionne

1. Le site doit s'afficher avec les mêmes styles que le thème original
2. Les polices (Nunito et Comfortaa) doivent être chargées
3. Le menu responsive doit fonctionner
4. Les animations au hover doivent être présentes

### En cas de problème

#### Les styles ne se chargent pas

```bash
# Arrêter npm run dev (Ctrl+C)
# Supprimer le dossier build
rm -rf public/build

# Relancer la compilation
npm run dev
```

#### Erreur avec Composer

```bash
# Mettre à jour Composer
composer update
```

#### Erreur avec npm

```bash
# Supprimer node_modules et package-lock.json
rm -rf node_modules package-lock.json

# Réinstaller
npm install
```

## Personnalisation

### Modifier les couleurs

Éditez le fichier `resources/css/abstracts/_variables.scss` :

```scss
$color-primary: #cc6532;        // Votre couleur principale
$color-primary-dark: #9a4b24;   // Version plus foncée
```

Puis recompilez :

```bash
npm run build
```

### Ajouter de nouveaux styles

1. Créez un nouveau fichier SCSS dans le dossier approprié
2. Importez-le dans `resources/css/app.scss`
3. Recompilez avec `npm run build`

## Commandes utiles

```bash
# Développement avec hot reload
npm run dev

# Compilation pour production
npm run build

# Générer les fichiers de traduction
npm run translate

# Formater le code PHP (Laravel Pint)
./vendor/bin/pint
```

## Structure des fichiers

```
portfolio-scss/
├── app/                    # Code PHP (Controllers, Services)
├── resources/
│   ├── css/               # Fichiers SCSS
│   ├── js/                # Fichiers JavaScript
│   ├── views/             # Templates Blade
│   ├── fonts/             # Polices personnalisées
│   └── images/            # Images
├── public/build/          # Assets compilés (généré)
├── composer.json          # Dépendances PHP
├── package.json           # Dépendances Node
├── vite.config.js         # Configuration Vite
└── functions.php          # Point d'entrée WordPress
```

## Aide

Pour plus d'informations, consultez :
- [Documentation Sage](https://roots.io/sage/)
- [Documentation Vite](https://vitejs.dev/)
- [Documentation SCSS](https://sass-lang.com/)

