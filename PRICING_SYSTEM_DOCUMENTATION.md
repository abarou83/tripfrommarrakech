# Tour Pricing System Documentation

## Overview

This is a complete, production-ready tour pricing system for Laravel applications, designed for professional travel booking platforms (GetYourGuide, Viator, DMC systems). The system supports multiple tour types, pricing modes, seasons, and add-ons.

## Features

- ✅ **Multiple Tour Types**: Day Trips, Activities, Excursions, Circuits
- ✅ **Dual Pricing Modes**: Group (per person) and Private (per group/vehicle)
- ✅ **Seasonal Pricing**: Low, Normal, High seasons with automatic detection
- ✅ **Group Pricing**: Adult, Child, Infant categories with age ranges
- ✅ **Private Pricing**: Tiered pricing based on group size (1-3, 4-7, 8-12, etc.)
- ✅ **Add-ons System**: Lunch, guides, activities with per-person/per-group/free pricing
- ✅ **Live Price Calculation**: Real-time AJAX price calculation
- ✅ **Admin Panel**: Complete CRUD interface for managing all pricing components
- ✅ **API Endpoint**: RESTful API for price calculations
- ✅ **Production Ready**: Clean code, validation, transactions, error handling

---

## Database Structure

### Core Tables

1. **tours** (updated)
   - `type`: enum('daytrip', 'activity', 'excursion', 'circuit')
   - `is_active`: boolean

2. **tour_pricings**
   - `tour_id`: foreign key
   - `pricing_mode`: enum('group', 'private')
   - `season`: enum('low', 'normal', 'high')
   - `is_active`: boolean

3. **tour_group_prices**
   - `tour_pricing_id`: foreign key
   - `category`: enum('adult', 'child', 'infant')
   - `age_min`, `age_max`: integer (nullable)
   - `price`: decimal(10,2)

4. **tour_private_prices**
   - `tour_pricing_id`: foreign key
   - `min_people`, `max_people`: integer
   - `price`: decimal(10,2)

5. **addons**
   - `name`, `slug`: string
   - `pricing_type`: enum('per_person', 'per_group', 'free')
   - `base_price`: decimal(10,2)
   - `is_active`: boolean

6. **tour_addons** (pivot)
   - `tour_id`, `addon_id`: foreign keys
   - `is_required`: boolean
   - `override_price`: decimal(10,2) nullable

7. **bookings** (updated)
   - `date`: date
   - `pricing_mode`: enum('group', 'private')
   - `adults`, `children`: integer
   - `base_price`, `addons_total`, `total_price`: decimal(10,2)

8. **booking_addons**
   - `booking_id`, `addon_id`: foreign keys
   - `quantity`: integer
   - `unit_price`, `total_price`: decimal(10,2)

---

## Models & Relationships

### Tour Model
```php
// Relationships
$tour->pricings() // hasMany TourPricing
$tour->addons() // belongsToMany Addon
$tour->tourAddons() // hasMany TourAddon
$tour->activeAddons() // Active addons only
```

### TourPricing Model
```php
// Relationships
$pricing->tour() // belongsTo Tour
$pricing->groupPrices() // hasMany TourGroupPrice
$pricing->privatePrices() // hasMany TourPrivatePrice

// Methods
$pricing->getAdultPrice()
$pricing->getChildPrice()
$pricing->getInfantPrice()
$pricing->getPrivatePriceForPeople($people)
```

### Addon Model
```php
// Relationships
$addon->tours() // belongsToMany Tour
$addon->tourAddons() // hasMany TourAddon

// Methods
$addon->calculatePrice($quantity, $overridePrice)
```

---

## PricingService

The `PricingService` is the core business logic for all price calculations.

### Key Methods

#### `determineSeason($date)`
Automatically determines season based on date:
- High: June, July, August, December
- Low: January, February, November
- Normal: All other months

#### `getPricing($tour, $pricingMode, $season, $date)`
Retrieves the correct pricing configuration for a tour.

#### `calculateGroupPrice($pricing, $adults, $children, $infants)`
Calculates group pricing:
```
total = (adults × adult_price) + (children × child_price) + (infants × infant_price)
```

#### `calculatePrivatePrice($pricing, $totalPeople)`
Finds the correct tier for private pricing based on group size.

#### `calculateAddonsPrice($tour, $selectedAddons, $totalPeople)`
Calculates add-ons:
- `per_person`: price × quantity × total_people
- `per_group`: price × quantity
- `free`: 0

#### `calculatePrice($tour, $pricingMode, $date, $adults, $children, $infants, $selectedAddons)`
Complete price calculation returning:
```php
[
    'base_price' => 150.00,
    'base_breakdown' => [...],
    'addons' => [...],
    'addons_total' => 50.00,
    'total_price' => 200.00,
    'currency' => 'EUR',
]
```

---

## Admin Panel

### Routes

```
GET  /admin/tours/{tour}/pricings          - List pricings
GET  /admin/tours/{tour}/pricings/create   - Create pricing
POST /admin/tours/{tour}/pricings          - Store pricing
GET  /admin/tours/{tour}/pricings/{pricing}/edit - Edit pricing
PUT  /admin/tours/{tour}/pricings/{pricing} - Update pricing
DELETE /admin/tours/{tour}/pricings/{pricing} - Delete pricing

GET  /admin/addons                         - List addons
GET  /admin/addons/create                  - Create addon
POST /admin/addons                         - Store addon
GET  /admin/addons/{addon}/edit            - Edit addon
PUT  /admin/addons/{addon}                 - Update addon
DELETE /admin/addons/{addon}                - Delete addon

GET  /admin/tours/{tour}/addons            - Manage tour addons
POST /admin/tours/{tour}/addons/attach     - Attach addon
DELETE /admin/tours/{tour}/addons/{addon}   - Detach addon
```

### Admin Features

1. **Tour Pricing Management**
   - Create group/private pricing
   - Set seasonal prices
   - Configure adult/child/infant prices
   - Define private pricing tiers

2. **Addon Management**
   - Create addons (lunch, guide, activities)
   - Set pricing type (per person/group/free)
   - Attach to tours
   - Set required/optional status
   - Override prices per tour

---

## API Endpoints

### Calculate Price
```
POST /api/v1/calculate-price
Content-Type: application/json

{
    "tour_id": 1,
    "date": "2025-07-15",
    "pricing_mode": "group",
    "adults": 2,
    "children": 1,
    "infants": 0,
    "selected_addons": {
        "1": 1,  // addon_id => quantity
        "2": 1
    }
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "tour_id": 1,
        "tour_title": "Desert Safari",
        "pricing_mode": "group",
        "season": "high",
        "date": "2025-07-15",
        "base_price": 150.00,
        "base_breakdown": {
            "adults": {"quantity": 2, "unit_price": 75.00, "total": 150.00},
            "children": {"quantity": 1, "unit_price": 37.50, "total": 37.50},
            "infants": {"quantity": 0, "unit_price": 0, "total": 0}
        },
        "addons": [
            {
                "addon_id": 1,
                "addon_name": "Lunch",
                "pricing_type": "per_person",
                "quantity": 1,
                "unit_price": 25.00,
                "total_price": 75.00,
                "is_required": false
            }
        ],
        "addons_total": 75.00,
        "total_price": 262.50,
        "currency": "EUR"
    }
}
```

### Get Tour Addons
```
GET /api/v1/tours/{tour}/addons
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Lunch",
            "pricing_type": "per_person",
            "base_price": 25.00,
            "is_required": false,
            "override_price": null
        }
    ]
}
```

---

## Frontend Integration

### Booking Form Component

Use the `booking-form` component:

```blade
<x-booking-form :tour="$tour" />
```

The component includes:
- Pricing mode selector (group/private)
- Date picker
- People counters (adults/children/infants)
- Add-ons selector
- Live price calculation
- Price breakdown display

### JavaScript Integration

The component uses Alpine.js for reactivity. Price calculation happens automatically when:
- Date changes
- Pricing mode changes
- People count changes
- Add-ons are selected/deselected

---

## Usage Examples

### Creating a Tour with Pricing

```php
// 1. Create tour
$tour = Tour::create([
    'title' => 'Desert Safari',
    'type' => 'daytrip',
    'is_active' => true,
    // ... other fields
]);

// 2. Create group pricing for normal season
$pricing = TourPricing::create([
    'tour_id' => $tour->id,
    'pricing_mode' => 'group',
    'season' => 'normal',
    'is_active' => true,
]);

TourGroupPrice::create([
    'tour_pricing_id' => $pricing->id,
    'category' => 'adult',
    'age_min' => 12,
    'price' => 75.00,
]);

TourGroupPrice::create([
    'tour_pricing_id' => $pricing->id,
    'category' => 'child',
    'age_min' => 3,
    'age_max' => 11,
    'price' => 37.50,
]);

// 3. Create private pricing
$privatePricing = TourPricing::create([
    'tour_id' => $tour->id,
    'pricing_mode' => 'private',
    'season' => 'normal',
    'is_active' => true,
]);

TourPrivatePrice::create([
    'tour_pricing_id' => $privatePricing->id,
    'min_people' => 1,
    'max_people' => 3,
    'price' => 200.00,
]);

// 4. Attach addons
$lunch = Addon::where('slug', 'lunch')->first();
TourAddon::create([
    'tour_id' => $tour->id,
    'addon_id' => $lunch->id,
    'is_required' => false,
    'override_price' => null,
]);
```

### Calculating Price

```php
use App\Services\PricingService;

$pricingService = app(PricingService::class);

$result = $pricingService->calculatePrice(
    tour: $tour,
    pricingMode: 'group',
    date: '2025-07-15',
    adults: 2,
    children: 1,
    infants: 0,
    selectedAddons: [1 => 1, 2 => 1] // addon_id => quantity
);

// $result['total_price'] = 262.50
```

---

## Seeding

Run the seeder to populate example data:

```bash
php artisan db:seed --class=PricingSystemSeeder
```

Or include in `DatabaseSeeder`:
```php
$this->call([
    PricingSystemSeeder::class,
]);
```

---

## Migration Order

Run migrations in this order:

1. `2025_01_15_100000_add_type_to_tours_table.php`
2. `2025_01_15_101000_rebuild_tour_pricings_table.php`
3. `2025_01_15_102000_create_tour_group_prices_table.php`
4. `2025_01_15_103000_create_tour_private_prices_table.php`
5. `2025_01_15_104000_create_addons_table.php`
6. `2025_01_15_105000_create_tour_addons_table.php`
7. `2025_01_15_106000_update_bookings_table_for_pricing_system.php`
8. `2025_01_15_107000_create_booking_addons_table.php`

```bash
php artisan migrate
```

---

## Best Practices

1. **Always use PricingService** - Never calculate prices in controllers or views
2. **Use transactions** - Wrap pricing updates in database transactions
3. **Validate input** - Use Form Requests for all pricing inputs
4. **Cache pricing** - PricingService caches pricing lookups (1 hour)
5. **Handle errors** - PricingService throws meaningful exceptions
6. **Test edge cases** - Missing pricing, zero people, invalid dates

---

## Future Extensions

The system is designed to easily extend:

- **Seasonal Add-ons**: Add season-specific addon pricing
- **Discounts**: Add discount codes/promotions
- **Deposits**: Add deposit calculation
- **Multi-currency**: Extend currency support
- **Dynamic Seasons**: Custom season definitions per tour
- **Bulk Pricing**: Group discounts for large bookings

---

## Support

For issues or questions, refer to:
- `app/Services/PricingService.php` - Core pricing logic
- `app/Http/Controllers/Admin/TourPricingController.php` - Admin controller
- `app/Http/Controllers/Api/PricingController.php` - API controller

---

**System Status**: ✅ Production Ready
**Last Updated**: 2025-01-15
**Laravel Version**: 12.0
**PHP Version**: 8.2+
