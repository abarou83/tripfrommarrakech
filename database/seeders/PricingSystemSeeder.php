<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;
use App\Models\TourPricing;
use App\Models\TourGroupPrice;
use App\Models\TourPrivatePrice;
use App\Models\Addon;
use App\Models\TourAddon;
use Illuminate\Support\Str;

class PricingSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Addons
        $addons = [
            [
                'name' => 'Lunch',
                'slug' => 'lunch',
                'pricing_type' => 'per_person',
                'base_price' => 25.00,
                'is_active' => true,
            ],
            [
                'name' => 'Private Guide',
                'slug' => 'private-guide',
                'pricing_type' => 'per_group',
                'base_price' => 150.00,
                'is_active' => true,
            ],
            [
                'name' => 'Camel Ride',
                'slug' => 'camel-ride',
                'pricing_type' => 'per_person',
                'base_price' => 30.00,
                'is_active' => true,
            ],
            [
                'name' => 'Quad Bike',
                'slug' => 'quad-bike',
                'pricing_type' => 'per_person',
                'base_price' => 45.00,
                'is_active' => true,
            ],
            [
                'name' => 'Photography Service',
                'slug' => 'photography-service',
                'pricing_type' => 'per_group',
                'base_price' => 80.00,
                'is_active' => true,
            ],
            [
                'name' => 'Hotel Pickup',
                'slug' => 'hotel-pickup',
                'pricing_type' => 'free',
                'base_price' => 0,
                'is_active' => true,
            ],
        ];

        $createdAddons = [];
        foreach ($addons as $addonData) {
            $addon = Addon::create($addonData);
            $createdAddons[$addon->slug] = $addon;
        }

        // Get existing tours or create sample tours
        $tours = Tour::where('is_active', true)->orWhereNull('is_active')->take(5)->get();

        if ($tours->isEmpty()) {
            $this->command->warn('No active tours found. Please create tours first.');
            return;
        }

        foreach ($tours as $tour) {
            // Update tour type if not set
            if (!$tour->type) {
                $types = ['daytrip', 'activity', 'excursion', 'circuit'];
                $tour->update(['type' => $types[array_rand($types)], 'is_active' => true]);
            }

            // Create Group Pricing for Normal Season
            $groupPricing = TourPricing::create([
                'tour_id' => $tour->id,
                'pricing_mode' => 'group',
                'season' => 'normal',
                'is_active' => true,
            ]);

            TourGroupPrice::create([
                'tour_pricing_id' => $groupPricing->id,
                'category' => 'adult',
                'age_min' => 12,
                'age_max' => null,
                'price' => rand(50, 200),
            ]);

            TourGroupPrice::create([
                'tour_pricing_id' => $groupPricing->id,
                'category' => 'child',
                'age_min' => 3,
                'age_max' => 11,
                'price' => rand(25, 100),
            ]);

            TourGroupPrice::create([
                'tour_pricing_id' => $groupPricing->id,
                'category' => 'infant',
                'age_min' => 0,
                'age_max' => 2,
                'price' => 0,
            ]);

            // Create Group Pricing for High Season
            $groupPricingHigh = TourPricing::create([
                'tour_id' => $tour->id,
                'pricing_mode' => 'group',
                'season' => 'high',
                'is_active' => true,
            ]);

            TourGroupPrice::create([
                'tour_pricing_id' => $groupPricingHigh->id,
                'category' => 'adult',
                'age_min' => 12,
                'age_max' => null,
                'price' => rand(70, 250),
            ]);

            TourGroupPrice::create([
                'tour_pricing_id' => $groupPricingHigh->id,
                'category' => 'child',
                'age_min' => 3,
                'age_max' => 11,
                'price' => rand(35, 120),
            ]);

            TourGroupPrice::create([
                'tour_pricing_id' => $groupPricingHigh->id,
                'category' => 'infant',
                'age_min' => 0,
                'age_max' => 2,
                'price' => 0,
            ]);

            // Create Private Pricing for Normal Season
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
                'price' => rand(200, 400),
            ]);

            TourPrivatePrice::create([
                'tour_pricing_id' => $privatePricing->id,
                'min_people' => 4,
                'max_people' => 7,
                'price' => rand(400, 700),
            ]);

            TourPrivatePrice::create([
                'tour_pricing_id' => $privatePricing->id,
                'min_people' => 8,
                'max_people' => 12,
                'price' => rand(700, 1200),
            ]);

            // Attach random addons to tour
            $randomAddons = array_rand($createdAddons, min(3, count($createdAddons)));
            if (!is_array($randomAddons)) {
                $randomAddons = [$randomAddons];
            }

            foreach ($randomAddons as $addonKey) {
                $addon = $createdAddons[array_keys($createdAddons)[$addonKey]];
                
                TourAddon::create([
                    'tour_id' => $tour->id,
                    'addon_id' => $addon->id,
                    'is_required' => rand(0, 1) === 1 && $addon->slug === 'lunch', // Lunch might be required
                    'override_price' => rand(0, 1) === 1 ? rand(20, 50) : null, // Sometimes override price
                ]);
            }
        }

        $this->command->info('Pricing system seeded successfully!');
        $this->command->info('- Created ' . count($createdAddons) . ' addons');
        $this->command->info('- Created pricing for ' . $tours->count() . ' tours');
    }
}




