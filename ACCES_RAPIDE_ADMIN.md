# 🚀 Accès Rapide - Système de Pricing dans l'Admin

## 📍 Où trouver chaque fonctionnalité

### ✅ 1. Tour Types (daytrip, activity, excursion, circuit)
**📍 Emplacement**: 
- **Créer un tour**: `/admin/tours/create` → Section "Informations de base" → Champ "Type de tour"
- **Modifier un tour**: `/admin/tours/{id}/edit` → Section "Informations de base" → Champ "Type de tour"
- **Liste des tours**: `/admin/tours` → Colonne "Type" (badges colorés)

**Options disponibles**:
- Activity (par défaut)
- Day Trip
- Excursion
- Circuit (Multi-days)

---

### ✅ 2. Pricing Modes (group/private)
**📍 Emplacement**: 
- **Créer un pricing**: `/admin/tours/{tour}/pricings/create` → Champ "Pricing Mode"
- **Modifier un pricing**: `/admin/tours/{tour}/pricings/{pricing}/edit` → Champ "Pricing Mode"
- **Liste des pricings**: `/admin/tours/{tour}/pricings` → Colonne "Mode" (badges)

**Options**:
- Group (per person) - Badge bleu
- Private (per group) - Badge violet

**Accès**: Menu d'actions du tour → "Gérer les tarifs"

---

### ✅ 3. Seasons (low, normal, high)
**📍 Emplacement**: 
- **Créer un pricing**: `/admin/tours/{tour}/pricings/create` → Champ "Season"
- **Modifier un pricing**: `/admin/tours/{tour}/pricings/{pricing}/edit` → Champ "Season"
- **Liste des pricings**: `/admin/tours/{tour}/pricings` → Colonne "Season" (badges)

**Options**:
- Low Season (badge vert)
- Normal Season (badge jaune)
- High Season (badge rouge)

**Note**: La détection automatique se fait via le `PricingService` basé sur la date.

---

### ✅ 4. Group Pricing (adult, child, infant)
**📍 Emplacement**: 
- **Créer un pricing**: `/admin/tours/{tour}/pricings/create`
  - Sélectionner "Group (per person)" comme Pricing Mode
  - Section "Group Prices (per person)" apparaît
  - Ajouter les catégories: Adult, Child, Infant
  - Définir les prix et tranches d'âge

**Champs disponibles**:
- Category: Adult / Child / Infant
- Age Min / Age Max (optionnel)
- Price (€)

**Visible dans**: 
- Liste des pricings → Colonne "Details" affiche:
  - Adult: €XX
  - Child: €XX (0-11 years)
  - Infant: €XX

---

### ✅ 5. Private Pricing (tiered by group size)
**📍 Emplacement**: 
- **Créer un pricing**: `/admin/tours/{tour}/pricings/create`
  - Sélectionner "Private (per group)" comme Pricing Mode
  - Section "Private Prices (per group)" apparaît
  - Ajouter les tiers (ex: 1-3, 4-7, 8-12 personnes)

**Champs disponibles**:
- Min People (ex: 1)
- Max People (ex: 3)
- Price (€)

**Exemple de configuration**:
- Tier 1: 1-3 personnes → €200
- Tier 2: 4-7 personnes → €400
- Tier 3: 8-12 personnes → €700

**Visible dans**: 
- Liste des pricings → Colonne "Details" affiche:
  - 1-3 people: €XX
  - 4-7 people: €XX
  - 8-12 people: €XX

---

### ✅ 6. Add-ons Management

#### A. Liste globale des Add-ons
**📍 Emplacement**: `/admin/addons`
- **Menu sidebar**: Section "Gestion" → "Add-ons"
- **Actions**: Créer, Modifier, Supprimer, Voir les détails

#### B. Créer un Addon
**📍 Emplacement**: `/admin/addons/create`
- **Champs**:
  - Name (ex: "Lunch", "Private Guide", "Camel Ride")
  - Slug (auto-généré)
  - Pricing Type: Per Person / Per Group / Free
  - Base Price (€)
  - Active (checkbox)

#### C. Attacher des Add-ons à un Tour
**📍 Emplacement**: `/admin/tours/{tour}/addons`
- **Accès depuis**:
  - Menu d'actions du tour → "Gérer les add-ons"
  - Page des pricings → Bouton "Manage Add-ons"

**Actions disponibles**:
- Voir les addons attachés
- Attacher un nouvel addon
- Définir comme required (obligatoire) ou optional
- Override le prix (prix personnalisé pour ce tour)
- Détacher un addon

---

### ✅ 7. Live Price Calculation (AJAX)
**📍 Emplacement**: 
- **API Endpoint**: `POST /api/v1/calculate-price`
- **Frontend Component**: `<x-booking-form :tour="$tour" />`

**Fonctionnalités**:
- Calcul en temps réel
- Mise à jour automatique
- Breakdown complet du prix

---

## 🗺️ Navigation Complète

### Menu Sidebar (Admin)
1. **Tours** → `/admin/tours`
   - Liste de tous les tours avec leur type
   - Menu d'actions par tour

2. **Add-ons** → `/admin/addons` ⭐ NOUVEAU
   - Gestion globale des addons
   - Créer, modifier, supprimer

### Menu d'Actions (par Tour)
Dans `/admin/tours`, chaque tour a un menu avec:
- 📅 **Gérer les dates**
- 💰 **Gérer les tarifs** → Configure pricing modes, seasons, group/private prices
- ➕ **Gérer les add-ons** ⭐ NOUVEAU → Attacher des addons au tour
- 🏷️ **Gérer les promotions**
- ✏️ **Modifier** → Définir le type de tour (daytrip, activity, etc.)
- 🗑️ **Supprimer**

---

## 📋 Workflow de Configuration Recommandé

### Étape 1: Créer/Configurer le Tour
1. Aller à `/admin/tours/create` ou `/admin/tours/{id}/edit`
2. Définir le **Type de tour** (daytrip, activity, excursion, circuit)
3. Cocher **Tour actif** si nécessaire
4. Sauvegarder

### Étape 2: Créer les Pricings
1. Dans `/admin/tours`, cliquer sur "Gérer les tarifs" pour un tour
2. Cliquer sur "New Pricing"
3. Choisir le **Pricing Mode**:
   - **Group**: Définir les prix Adult/Child/Infant
   - **Private**: Définir les tiers (1-3, 4-7, 8-12, etc.)
4. Choisir la **Season** (low, normal, high)
5. Répéter pour chaque saison si nécessaire

### Étape 3: Créer les Add-ons (optionnel)
1. Aller à `/admin/addons` (menu sidebar)
2. Créer les addons (Lunch, Guide, etc.)
3. Pour chaque tour, aller à "Gérer les add-ons"
4. Attacher les addons et définir required/optional

---

## 🎯 Points d'Accès Visuels

### Dans `/admin/tours` (Liste)
- ✅ Colonne "Type" avec badges colorés
- ✅ Menu d'actions avec "Gérer les tarifs" et "Gérer les add-ons"

### Dans `/admin/tours/{tour}/pricings` (Pricings)
- ✅ Badge "Mode": Group (bleu) / Private (violet)
- ✅ Badge "Season": Low (vert) / Normal (jaune) / High (rouge)
- ✅ Colonne "Details" avec tous les prix
- ✅ Bouton "Manage Add-ons" en haut à droite

### Dans `/admin/addons` (Add-ons)
- ✅ Liste de tous les addons
- ✅ Badge "Pricing Type": Per Person / Per Group / Free
- ✅ Nombre de tours utilisant chaque addon

---

## ✅ Checklist de Vérification

Pour vérifier que tout est accessible:

- [ ] Menu sidebar → Section "Gestion" → Lien "Add-ons" visible
- [ ] `/admin/tours` → Colonne "Type" visible
- [ ] `/admin/tours/create` → Champ "Type de tour" présent
- [ ] `/admin/tours/{tour}/pricings` → Bouton "Manage Add-ons" visible
- [ ] `/admin/tours/{tour}/pricings/create` → Champs "Pricing Mode" et "Season" présents
- [ ] Menu d'actions tour → "Gérer les add-ons" présent

---

## 🎉 Toutes les Fonctionnalités sont Accessibles !

**Tout est maintenant visible et accessible dans l'interface admin !**




