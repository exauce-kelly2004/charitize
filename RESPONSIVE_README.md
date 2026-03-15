# Charitize - Responsive Design Documentation

## Vue d'ensemble
La plateforme Charitize a été optimisée pour une expérience mobile exceptionnelle avec une approche responsive-first.

## Fonctionnalités Responsive

### 1. Breakpoints utilisés
- **Desktop**: > 768px
- **Tablet**: 576px - 768px
- **Mobile**: < 576px

### 2. Composants optimisés

#### Navigation
- **Sidebar responsive**: Se transforme en menu coulissant sur mobile
- **Navbar**: Ajustement automatique des éléments sur petits écrans
- **Breadcrumbs**: Masquage intelligent des éléments moins importants

#### Cartes et Grilles
- **Cards ONG**: Grille adaptative (1 colonne mobile, 2 tablettes, 3 desktop)
- **Cards projets**: Layout flexible avec images responsives
- **Hauteur égale**: Utilisation de Flexbox pour alignement parfait

#### Tableaux
- **Table-responsive**: Scroll horizontal automatique
- **Indicateur de scroll**: Message visuel pour indiquer le scroll possible
- **Police adaptative**: Réduction de taille sur mobile

#### Formulaires
- **Champs empilés**: Disposition verticale sur mobile
- **Boutons pleine largeur**: Meilleure accessibilité tactile
- **Labels adaptés**: Taille et espacement optimisés

### 3. Améliorations JavaScript

#### Menu Mobile
```javascript
// Toggle automatique de la sidebar
sidebar.classList.toggle('show');
```

#### Interactions Tactiles
- **Feedback visuel**: Scale effect sur les boutons
- **Touch targets**: Minimum 44px pour accessibilité
- **Swipe gestures**: Support pour gestes tactiles

#### Performance
- **Lazy loading**: Images chargées à la demande
- **Viewport fixes**: Correction hauteur sur iOS Safari
- **Intersection Observer**: Détection visibilité optimisée

### 4. Accessibilité Mobile

#### Conformité WCAG
- **Contraste élevé**: Support mode contraste élevé
- **Réduction mouvement**: Respect `prefers-reduced-motion`
- **Navigation clavier**: Support complet navigation clavier

#### Bonnes Pratiques
- **Touch targets**: Minimum 44x44px
- **Readable fonts**: Taille minimum 14px sur mobile
- **Color contrast**: Ratio minimum 4.5:1

### 5. Optimisations Performance

#### CSS
- **Media queries**: Chargement conditionnel
- **Critical CSS**: Inline pour above-the-fold
- **CSS Grid/Flexbox**: Layouts modernes et performants

#### Images
- **Responsive images**: `srcset` et `sizes`
- **Format optimisé**: WebP avec fallbacks
- **Lazy loading**: Intersection Observer API

### 6. Tests et Validation

#### Devices testés
- iPhone SE, iPhone 12, iPad
- Samsung Galaxy S21, Galaxy Tab
- Pixel 5, Chrome DevTools responsive

#### Outils utilisés
- Chrome DevTools
- BrowserStack
- Lighthouse (score mobile > 90)

## Structure des fichiers

```
assets/
├── css/
│   └── responsive.css          # Styles responsive globaux
└── js/
    └── mobile-enhancements.js  # Améliorations JavaScript mobile
```

## Utilisation

### Inclure les assets
```html
<!-- CSS -->
<link rel="stylesheet" href="assets/css/responsive.css">

<!-- JavaScript -->
<script src="assets/js/mobile-enhancements.js"></script>
```

### Classes utilitaires
```html
<!-- Boutons pleine largeur sur mobile -->
<button class="btn btn-primary">Action</button>

<!-- Grille responsive -->
<div class="row">
    <div class="col-12 col-sm-6 col-lg-4">Card</div>
</div>

<!-- Tableaux responsive -->
<div class="table-responsive">
    <table class="table">...</table>
</div>
```

## Maintenance

### Ajout de nouvelles pages
1. Inclure `responsive.css` et `mobile-enhancements.js`
2. Tester sur mobile avec Chrome DevTools
3. Valider avec Lighthouse

### Debugging mobile
```javascript
// Debug sidebar mobile
console.log('Sidebar visible:', sidebar.classList.contains('show'));

// Test touch events
element.addEventListener('touchstart', () => console.log('Touch detected'));
```

## Métriques de performance

- **First Contentful Paint**: < 1.5s
- **Largest Contentful Paint**: < 2.5s
- **Cumulative Layout Shift**: < 0.1
- **Lighthouse Score**: > 90/100

## Support navigateurs

- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+
- iOS Safari 12+
- Chrome Android 70+