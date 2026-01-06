# 🛠️ Guide de Test CRUD Produits - AuraBloom

## 🚀 **Démarrage rapide**

1. **Démarrer l'application :**
```bash
php -S localhost:8000 -t public
```

2. **Se connecter en admin :**
- URL : http://localhost:8000/login
- Email : `admin@aurabloom.com`
- Mot de passe : `admin123`

3. **Accéder à l'administration :**
- URL : http://localhost:8000/admin/

## 📋 **Tests CRUD à effectuer**

### ✅ **1. CREATE - Ajouter un produit**

**URL :** http://localhost:8000/admin/product/new

**Test à faire :**
1. Cliquer sur "Nouveau produit"
2. Remplir le formulaire :
   - **Nom :** "Test Parfum Chanel"
   - **Description :** "Parfum de test pour démonstration CRUD"
   - **Prix :** 150.000 (TND)
   - **Stock :** 10
   - **Catégorie :** Parfums
   - **Marque :** Chanel
   - **Image :** (optionnel) Uploader une image
3. Cliquer "Créer le produit"
4. **Résultat attendu :** Message de succès + redirection vers la liste

### ✅ **2. READ - Lister les produits**

**URL :** http://localhost:8000/admin/product/

**Test à faire :**
1. Vérifier que tous les produits s'affichent
2. Vérifier les colonnes : Image, Nom, Catégorie, Marque, Prix, Stock, Actions
3. Vérifier que le nouveau produit créé apparaît dans la liste

### ✅ **3. READ - Voir un produit**

**URL :** http://localhost:8000/admin/product/{id}

**Test à faire :**
1. Cliquer sur l'icône "œil" d'un produit
2. Vérifier que toutes les informations s'affichent :
   - Image (si présente)
   - Nom, prix, stock, catégorie, marque
   - Description complète
3. Vérifier les boutons d'action (Modifier, Voir sur le site, Supprimer)

### ✅ **4. UPDATE - Modifier un produit**

**URL :** http://localhost:8000/admin/product/{id}/edit

**Test à faire :**
1. Cliquer sur l'icône "crayon" d'un produit
2. Modifier plusieurs champs :
   - Changer le prix : 175.000 TND
   - Modifier le stock : 15
   - Changer la description
   - Uploader une nouvelle image (optionnel)
3. Cliquer "Modifier le produit"
4. **Résultat attendu :** Message de succès + retour à la liste avec modifications visibles

### ✅ **5. DELETE - Supprimer un produit**

**URL :** Action depuis la liste des produits

**Test à faire :**
1. Dans la liste des produits, cliquer sur l'icône "poubelle" rouge
2. Confirmer la suppression dans la popup JavaScript
3. **Résultat attendu :** 
   - Message de succès
   - Le produit disparaît de la liste
   - Redirection vers la liste

## 🔍 **Vérifications de sécurité**

### 🛡️ **Protection CSRF (DELETE)**
- La suppression utilise un token CSRF
- Impossible de supprimer sans le bon token
- Protection contre les attaques CSRF

### 🔐 **Contrôle d'accès**
- Seuls les utilisateurs avec ROLE_ADMIN peuvent accéder
- Redirection vers login si non connecté
- Erreur 403 si pas les droits

### 📝 **Validation des données**
- Champs requis : nom, description, prix, stock
- Prix doit être positif
- Stock doit être un entier positif
- Upload d'image sécurisé (types autorisés)

## 🎯 **URLs complètes pour les tests**

| Opération | Méthode | URL | Description |
|-----------|---------|-----|-------------|
| **Liste** | GET | `/admin/product/` | Afficher tous les produits |
| **Créer** | GET/POST | `/admin/product/new` | Formulaire de création |
| **Voir** | GET | `/admin/product/{id}` | Détails d'un produit |
| **Modifier** | GET/POST | `/admin/product/{id}/edit` | Formulaire de modification |
| **Supprimer** | POST | `/admin/product/{id}/delete` | Suppression avec CSRF |
| **Démo CRUD** | GET | `/admin/product/crud-demo` | Page de démonstration |

## 📊 **Données de test disponibles**

L'application contient déjà 12 produits de test :
- 3 Parfums (Chanel N°5, Dior Sauvage, YSL Black Opium)
- 3 Maquillage (Rouge Dior, Mascara Lancôme, Fond de teint L'Oréal)
- 2 Soins visage (Crème Lancôme, Sérum Dior)
- 2 Soins corps (Lait Chanel, Gel douche L'Oréal)
- 2 Cheveux (Shampoing L'Oréal, Masque Lancôme)

## 🚨 **Tests d'erreur à effectuer**

### ❌ **Validation des formulaires**
1. Essayer de créer un produit sans nom → Erreur de validation
2. Essayer un prix négatif → Erreur de validation
3. Essayer un stock négatif → Erreur de validation
4. Uploader un fichier non-image → Erreur d'upload

### ❌ **Accès non autorisé**
1. Se déconnecter et essayer d'accéder à `/admin/product/` → Redirection login
2. Se connecter avec un compte utilisateur normal → Erreur 403

## ✅ **Checklist de validation**

- [ ] **CREATE :** Peut créer un nouveau produit avec tous les champs
- [ ] **READ Liste :** Affiche tous les produits avec pagination si nécessaire
- [ ] **READ Détail :** Affiche toutes les informations d'un produit
- [ ] **UPDATE :** Peut modifier tous les champs d'un produit existant
- [ ] **DELETE :** Peut supprimer un produit avec confirmation
- [ ] **Upload :** Peut uploader et modifier les images
- [ ] **Sécurité :** Protection CSRF sur la suppression
- [ ] **Validation :** Messages d'erreur appropriés
- [ ] **Messages :** Confirmations de succès après chaque action
- [ ] **Navigation :** Liens et redirections fonctionnent correctement

## 🎉 **Résultat attendu**

Après tous ces tests, tu devrais avoir :
- ✅ Un CRUD complet et fonctionnel
- ✅ Toutes les opérations sécurisées
- ✅ Interface utilisateur intuitive
- ✅ Gestion des erreurs appropriée
- ✅ Messages de confirmation clairs