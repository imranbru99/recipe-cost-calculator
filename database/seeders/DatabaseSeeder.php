<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RecipeCostCalculatorRecord;
use App\Models\RecipeCostCalculatorParty;
use App\Models\RecipeCostCalculatorCash;
use App\Models\RecipeCostCalculatorCrew;
use App\Models\RecipeCostCalculatorSupply;
use App\Models\RecipeCostCalculatorDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Juniperworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000086',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@recipe-cost-calculator.test'],
            [
                'name' => 'Hana Suzuki Juniperworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000000861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@recipe-cost-calculator.test'],
            [
                'name' => 'Kenji Sato Juniperworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000000862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperworks',
            'legal_name' => 'Juniperworks Recipe Cost Calculator',
            'tagline' => 'Recipe Cost Calculator in Penang',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '186 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000086',
            'company_email' => 'hello@recipe-cost-calculator.test',
            'whatsapp' => '6000000086',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'JUNI-0086',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RecipeCostCalculatorRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Cost Calculator record 1 · Hana Suzuki Juniperworks · Juniperworks'],
            [
                'recipe_name' => 'Recipe Cost Calculator record 1 · Hana Suzuki Juniperworks · Juniperworks',
                'portion_count' => 88,
                'food_cost' => 1674.00,
                'tested_on' => '2026-12-06',
                'ticket_no' => 'Penang Ticket 1',
                'approved_flag' => true
            ]
        );
        RecipeCostCalculatorRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Cost Calculator record 2 · Kenji Sato Juniperworks · Juniperworks'],
            [
                'recipe_name' => 'Recipe Cost Calculator record 2 · Kenji Sato Juniperworks · Juniperworks',
                'portion_count' => 3,
                'food_cost' => 1698.00,
                'tested_on' => '2026-12-07',
                'ticket_no' => 'Penang Ticket 2',
                'approved_flag' => false
            ]
        );
        RecipeCostCalculatorRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Cost Calculator record 3 · Mei Suzuki Juniperworks · Juniperworks'],
            [
                'recipe_name' => 'Recipe Cost Calculator record 3 · Mei Suzuki Juniperworks · Juniperworks',
                'portion_count' => 8,
                'food_cost' => 1722.00,
                'tested_on' => '2026-12-08',
                'ticket_no' => 'Penang Ticket 3',
                'approved_flag' => true
            ]
        );
        RecipeCostCalculatorRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Cost Calculator record 4 · Sora Sato Juniperworks · Juniperworks'],
            [
                'recipe_name' => 'Recipe Cost Calculator record 4 · Sora Sato Juniperworks · Juniperworks',
                'portion_count' => 13,
                'food_cost' => 1746.00,
                'tested_on' => '2026-12-09',
                'ticket_no' => 'Penang Ticket 4',
                'approved_flag' => false
            ]
        );
        RecipeCostCalculatorParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Cost Calculator party 1 · Minh Suzuki Juniperworks · Juniperworks'],
            [
                'guest_name' => 'Recipe Cost Calculator party 1 · Minh Suzuki Juniperworks · Juniperworks',
                'favourite_dish' => 'Penang Favourite dish 1',
                'cover_count' => 88,
                'house_account' => true,
                'credit_ok' => true,
                'priority_band' => 'low'
            ]
        );
        RecipeCostCalculatorParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Cost Calculator party 2 · Aya Sato Juniperworks · Juniperworks'],
            [
                'guest_name' => 'Recipe Cost Calculator party 2 · Aya Sato Juniperworks · Juniperworks',
                'favourite_dish' => 'Penang Favourite dish 2',
                'cover_count' => 3,
                'house_account' => false,
                'credit_ok' => false,
                'priority_band' => 'normal'
            ]
        );
        RecipeCostCalculatorParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Cost Calculator party 3 · Wei Suzuki Juniperworks · Juniperworks'],
            [
                'guest_name' => 'Recipe Cost Calculator party 3 · Wei Suzuki Juniperworks · Juniperworks',
                'favourite_dish' => 'Penang Favourite dish 3',
                'cover_count' => 8,
                'house_account' => true,
                'credit_ok' => true,
                'priority_band' => 'high'
            ]
        );
        RecipeCostCalculatorParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Cost Calculator party 4 · Haruto Sato Juniperworks · Juniperworks'],
            [
                'guest_name' => 'Recipe Cost Calculator party 4 · Haruto Sato Juniperworks · Juniperworks',
                'favourite_dish' => 'Penang Favourite dish 4',
                'cover_count' => 13,
                'house_account' => false,
                'credit_ok' => false,
                'priority_band' => 'urgent'
            ]
        );
        RecipeCostCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Cost Calculator cash 1 · Linh Suzuki Juniperworks · Juniperworks'],
            [
                'money_title' => 'Recipe Cost Calculator cash 1 · Linh Suzuki Juniperworks · Juniperworks',
                'issued_on' => '2026-12-06',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Penang Currency 1',
                'late_fee' => 1696.00,
                'approved_flag' => true
            ]
        );
        RecipeCostCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Cost Calculator cash 2 · Jiwoo Sato Juniperworks · Juniperworks'],
            [
                'money_title' => 'Recipe Cost Calculator cash 2 · Jiwoo Sato Juniperworks · Juniperworks',
                'issued_on' => '2026-12-07',
                'chase_on' => '2026-12-07',
                'currency_code' => 'Penang Currency 2',
                'late_fee' => 1720.00,
                'approved_flag' => false
            ]
        );
        RecipeCostCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Cost Calculator cash 3 · An Suzuki Juniperworks · Juniperworks'],
            [
                'money_title' => 'Recipe Cost Calculator cash 3 · An Suzuki Juniperworks · Juniperworks',
                'issued_on' => '2026-12-08',
                'chase_on' => '2026-12-08',
                'currency_code' => 'Penang Currency 3',
                'late_fee' => 1744.00,
                'approved_flag' => true
            ]
        );
        RecipeCostCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Cost Calculator cash 4 · Riku Sato Juniperworks · Juniperworks'],
            [
                'money_title' => 'Recipe Cost Calculator cash 4 · Riku Sato Juniperworks · Juniperworks',
                'issued_on' => '2026-12-09',
                'chase_on' => '2026-12-09',
                'currency_code' => 'Penang Currency 4',
                'late_fee' => 1768.00,
                'approved_flag' => false
            ]
        );
        RecipeCostCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Cost Calculator crew 1 · Hana Suzuki Juniperworks · Juniperworks'],
            [
                'crew_name' => 'Recipe Cost Calculator crew 1 · Hana Suzuki Juniperworks · Juniperworks',
                'hourly_rate' => 1707.00,
                'phone_no' => 'Penang Phone 1',
                'station_name' => 'Hana Suzuki Juniperworks',
                'overtime_ok' => true,
                'emergency_name' => 'Hana Suzuki Juniperworks'
            ]
        );
        RecipeCostCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Cost Calculator crew 2 · Kenji Sato Juniperworks · Juniperworks'],
            [
                'crew_name' => 'Recipe Cost Calculator crew 2 · Kenji Sato Juniperworks · Juniperworks',
                'hourly_rate' => 1731.00,
                'phone_no' => 'Penang Phone 2',
                'station_name' => 'Kenji Sato Juniperworks',
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Sato Juniperworks'
            ]
        );
        RecipeCostCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Cost Calculator crew 3 · Mei Suzuki Juniperworks · Juniperworks'],
            [
                'crew_name' => 'Recipe Cost Calculator crew 3 · Mei Suzuki Juniperworks · Juniperworks',
                'hourly_rate' => 1755.00,
                'phone_no' => 'Penang Phone 3',
                'station_name' => 'Mei Suzuki Juniperworks',
                'overtime_ok' => true,
                'emergency_name' => 'Mei Suzuki Juniperworks'
            ]
        );
        RecipeCostCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Cost Calculator crew 4 · Sora Sato Juniperworks · Juniperworks'],
            [
                'crew_name' => 'Recipe Cost Calculator crew 4 · Sora Sato Juniperworks · Juniperworks',
                'hourly_rate' => 1779.00,
                'phone_no' => 'Penang Phone 4',
                'station_name' => 'Sora Sato Juniperworks',
                'overtime_ok' => false,
                'emergency_name' => 'Sora Sato Juniperworks'
            ]
        );
        RecipeCostCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Cost Calculator supply 1 · Minh Suzuki Juniperworks · Juniperworks'],
            [
                'supplier_name' => 'Recipe Cost Calculator supply 1 · Minh Suzuki Juniperworks · Juniperworks',
                'pack_qty' => 88,
                'lead_days' => 88,
                'min_order' => 88,
                'contract_until' => '2026-12-06',
                'tax_number' => 'Penang Tax number 1'
            ]
        );
        RecipeCostCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Cost Calculator supply 2 · Aya Sato Juniperworks · Juniperworks'],
            [
                'supplier_name' => 'Recipe Cost Calculator supply 2 · Aya Sato Juniperworks · Juniperworks',
                'pack_qty' => 3,
                'lead_days' => 3,
                'min_order' => 3,
                'contract_until' => '2026-12-07',
                'tax_number' => 'Penang Tax number 2'
            ]
        );
        RecipeCostCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Cost Calculator supply 3 · Wei Suzuki Juniperworks · Juniperworks'],
            [
                'supplier_name' => 'Recipe Cost Calculator supply 3 · Wei Suzuki Juniperworks · Juniperworks',
                'pack_qty' => 8,
                'lead_days' => 8,
                'min_order' => 8,
                'contract_until' => '2026-12-08',
                'tax_number' => 'Penang Tax number 3'
            ]
        );
        RecipeCostCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Cost Calculator supply 4 · Haruto Sato Juniperworks · Juniperworks'],
            [
                'supplier_name' => 'Recipe Cost Calculator supply 4 · Haruto Sato Juniperworks · Juniperworks',
                'pack_qty' => 13,
                'lead_days' => 13,
                'min_order' => 13,
                'contract_until' => '2026-12-09',
                'tax_number' => 'Penang Tax number 4'
            ]
        );
        RecipeCostCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Cost Calculator diary 1 · Linh Suzuki Juniperworks · Juniperworks'],
            [
                'entry_title' => 'Recipe Cost Calculator diary 1 · Linh Suzuki Juniperworks · Juniperworks',
                'owner_name' => 'Linh Suzuki Juniperworks',
                'entry_body' => 'Recipe Cost Calculator diary 1 · Linh Suzuki Juniperworks · Juniperworks is a restaurant row for Juniperworks in Penang, Malaysia. The amount on this row is 1729.00 MYR. It belongs on the Diary · Juniperworks book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 1729.00,
                'public_flag' => true
            ]
        );
        RecipeCostCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Cost Calculator diary 2 · Jiwoo Sato Juniperworks · Juniperworks'],
            [
                'entry_title' => 'Recipe Cost Calculator diary 2 · Jiwoo Sato Juniperworks · Juniperworks',
                'owner_name' => 'Jiwoo Sato Juniperworks',
                'entry_body' => 'Recipe Cost Calculator diary 2 · Jiwoo Sato Juniperworks · Juniperworks is a restaurant row for Juniperworks in Penang, Malaysia. The amount on this row is 1753.00 MYR. It belongs on the Diary · Juniperworks book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 1753.00,
                'public_flag' => false
            ]
        );
        RecipeCostCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Cost Calculator diary 3 · An Suzuki Juniperworks · Juniperworks'],
            [
                'entry_title' => 'Recipe Cost Calculator diary 3 · An Suzuki Juniperworks · Juniperworks',
                'owner_name' => 'An Suzuki Juniperworks',
                'entry_body' => 'Recipe Cost Calculator diary 3 · An Suzuki Juniperworks · Juniperworks is a restaurant row for Juniperworks in Penang, Malaysia. The amount on this row is 1777.00 MYR. It belongs on the Diary · Juniperworks book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 1777.00,
                'public_flag' => true
            ]
        );
        RecipeCostCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Cost Calculator diary 4 · Riku Sato Juniperworks · Juniperworks'],
            [
                'entry_title' => 'Recipe Cost Calculator diary 4 · Riku Sato Juniperworks · Juniperworks',
                'owner_name' => 'Riku Sato Juniperworks',
                'entry_body' => 'Recipe Cost Calculator diary 4 · Riku Sato Juniperworks · Juniperworks is a restaurant row for Juniperworks in Penang, Malaysia. The amount on this row is 1801.00 MYR. It belongs on the Diary · Juniperworks book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 1801.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'recipe-cost-calculator-open'],
            [
                'title' => 'How Juniperworks opens Recipe Cost Calculator',
                'excerpt' => 'Penang is where Juniperworks put Recipe Cost Calculator. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Juniperworks in Penang runs Recipe Cost Calculator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'recipe-cost-calculator-monday'],
            [
                'title' => 'Recipe Cost Calculator Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Recipe Cost Calculator, then Money · Juniperworks, then Diary · Juniperworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
