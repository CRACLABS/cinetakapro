# Déploiement CINETAKA

## 🚀 Déployer sur Vercel (Recommandé)

### Prérequis
- Compte GitHub
- Compte Vercel (gratuit)

### Étapes

1. **Initialiser Git et pousser sur GitHub**
```bash
git init
git add .
git commit -m "Initial commit - CINETAKA website"
git branch -M main
git remote add origin https://github.com/VOTRE_USERNAME/cinetaka.git
git push -u origin main
```

2. **Déployer sur Vercel**
- Aller sur [vercel.com](https://vercel.com)
- Se connecter avec GitHub
- Cliquer sur "New Project"
- Importer le repository `cinetaka`
- Vercel détectera automatiquement Laravel
- Cliquer sur "Deploy"

3. **Configuration**
Le fichier `vercel.json` est déjà configuré !

---

## 🌐 Option 2 : Netlify

1. **Build le site**
```bash
npm run build
```

2. **Déployer**
- Aller sur [netlify.com](https://netlify.com)
- Drag & drop le dossier `public`

---

## 🔧 Option 3 : Hébergement Laravel traditionnel

### Hébergeurs recommandés :
- **Laravel Forge** + DigitalOcean (15$/mois)
- **Cloudways** (10$/mois)
- **Heroku** (Gratuit avec limitations)

### Étapes générales :
1. Créer une base de données MySQL
2. Configurer `.env` avec les credentials
3. Uploader les fichiers via FTP/Git
4. Exécuter les migrations :
```bash
php artisan migrate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## ⚡ Option 4 : GitHub Pages (Statique uniquement)

Si tu veux juste publier les pages HTML sans backend :

```bash
# Générer les pages statiques
php artisan export

# Déployer sur GitHub Pages
git subtree push --prefix public origin gh-pages
```

---

## 📝 Checklist avant déploiement

- [ ] Optimiser les images ✅ (déjà fait)
- [ ] Configurer `.env` pour production
- [ ] Activer le cache Laravel
- [ ] Configurer le domaine personnalisé
- [ ] Ajouter SSL/HTTPS
- [ ] Tester toutes les pages

---

## 🎯 Recommandation

Pour CINETAKA, je recommande **Vercel** car :
- ✅ Gratuit
- ✅ Déploiement automatique depuis GitHub
- ✅ SSL gratuit
- ✅ CDN mondial
- ✅ Très rapide
- ✅ Facile à configurer

Le site sera accessible sur : `cinetaka.vercel.app` (ou ton domaine personnalisé)
