# ⚡ Solution Rapide - Erreur "No active pricing found"

## 🔴 Problème
```
No active pricing found for tour 1 with mode group
```

## ✅ Solution en 3 étapes

### Étape 1: Accéder à la gestion des tarifs
1. Aller sur: `http://127.0.0.1:8000/admin/tours/1/pricings`
   (Remplacez `1` par l'ID de votre tour)

### Étape 2: Créer un nouveau pricing
1. Cliquer sur le bouton **"New Pricing"**
2. Remplir le formulaire:
   - **Pricing Mode**: Sélectionner `Group (per person)`
   - **Season**: Sélectionner `Normal` (ou la saison correspondant à la date testée)
   - **Active**: Cocher la case
   - Dans la section **Group Prices**:
     - **Category**: Adult
     - **Price**: Entrer un prix (ex: 50.00)
     - Cliquer sur "Add Another Category" pour ajouter Child et Infant si nécessaire

### Étape 3: Sauvegarder
1. Cliquer sur **"Create Pricing"**
2. Recharger la page du tour et tester à nouveau

---

## 📋 Configuration minimale requise

Pour que le calcul de prix fonctionne, il faut au minimum:

- ✅ Un pricing avec `pricing_mode = 'group'`
- ✅ `season = 'normal'` (ou la saison correspondant à la date)
- ✅ `is_active = true`
- ✅ Au moins un **Group Price** avec `category = 'adult'` et un `price > 0`

---

## 🎯 Test rapide

Après configuration, testez avec:
- Date: Aujourd'hui ou une date future
- Pricing Mode: Group
- Adults: 2
- Children: 0
- Infants: 0

---

## 💡 Note

La saison est déterminée automatiquement selon le mois:
- **High**: Juin, Juillet, Août, Décembre
- **Low**: Janvier, Février, Novembre  
- **Normal**: Autres mois

Assurez-vous de créer un pricing pour la saison correspondant à la date que vous testez.




