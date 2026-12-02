<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantDashboardRecord;
use App\Models\RestaurantDashboardParty;
use App\Models\RestaurantDashboardCash;
use App\Models\RestaurantDashboardCrew;
use App\Models\RestaurantDashboardSupply;
use App\Models\RestaurantDashboardDiary;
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
                'name' => 'Mapledesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000109',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-dashboard.test'],
            [
                'name' => 'Elena Costa Mapledesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000001091',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-dashboard.test'],
            [
                'name' => 'Jonas Moreau Mapledesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000001092',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Mapledesk',
            'legal_name' => 'Mapledesk Restaurant Dashboard',
            'tagline' => 'Restaurant Dashboard in Madrid',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '209 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000109',
            'company_email' => 'hello@restaurant-dashboard.test',
            'whatsapp' => '3400000109',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'MAPL-0109',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Dashboard record 1 · Elena Costa Mapledesk · Mapledesk'],
            [
                'ticket_no' => 'Restaurant Dashboard record 1 · Elena Costa Mapledesk · Mapledesk',
                'table_code' => 'Madrid Table 1',
                'cover_count' => 21,
                'priority_band' => 'low',
                'external_ref' => 'Madrid External reference 1',
                'renewal_on' => '2026-12-02'
            ]
        );
        RestaurantDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Dashboard record 2 · Jonas Moreau Mapledesk · Mapledesk'],
            [
                'ticket_no' => 'Restaurant Dashboard record 2 · Jonas Moreau Mapledesk · Mapledesk',
                'table_code' => 'Madrid Table 2',
                'cover_count' => 26,
                'priority_band' => 'normal',
                'external_ref' => 'Madrid External reference 2',
                'renewal_on' => '2026-12-03'
            ]
        );
        RestaurantDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Dashboard record 3 · Ines Costa Mapledesk · Mapledesk'],
            [
                'ticket_no' => 'Restaurant Dashboard record 3 · Ines Costa Mapledesk · Mapledesk',
                'table_code' => 'Madrid Table 3',
                'cover_count' => 31,
                'priority_band' => 'high',
                'external_ref' => 'Madrid External reference 3',
                'renewal_on' => '2026-12-04'
            ]
        );
        RestaurantDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Dashboard record 4 · Hugo Moreau Mapledesk · Mapledesk'],
            [
                'ticket_no' => 'Restaurant Dashboard record 4 · Hugo Moreau Mapledesk · Mapledesk',
                'table_code' => 'Madrid Table 4',
                'cover_count' => 36,
                'priority_band' => 'urgent',
                'external_ref' => 'Madrid External reference 4',
                'renewal_on' => '2026-12-05'
            ]
        );
        RestaurantDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Dashboard party 1 · Greta Costa Mapledesk · Mapledesk'],
            [
                'guest_name' => 'Restaurant Dashboard party 1 · Greta Costa Mapledesk · Mapledesk',
                'favourite_dish' => 'Madrid Favourite dish 1',
                'cover_count' => 21,
                'guest_note' => 'Restaurant Dashboard party 1 · Greta Costa Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2122.00 EUR. It belongs on the Accounts · Restaurant Dashboard book and is not reused by another application.',
                'credit_ok' => true,
                'renewal_on' => '2026-12-02'
            ]
        );
        RestaurantDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Dashboard party 2 · Luca Moreau Mapledesk · Mapledesk'],
            [
                'guest_name' => 'Restaurant Dashboard party 2 · Luca Moreau Mapledesk · Mapledesk',
                'favourite_dish' => 'Madrid Favourite dish 2',
                'cover_count' => 26,
                'guest_note' => 'Restaurant Dashboard party 2 · Luca Moreau Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2146.00 EUR. It belongs on the Accounts · Restaurant Dashboard book and is not reused by another application.',
                'credit_ok' => false,
                'renewal_on' => '2026-12-03'
            ]
        );
        RestaurantDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Dashboard party 3 · Freya Costa Mapledesk · Mapledesk'],
            [
                'guest_name' => 'Restaurant Dashboard party 3 · Freya Costa Mapledesk · Mapledesk',
                'favourite_dish' => 'Madrid Favourite dish 3',
                'cover_count' => 31,
                'guest_note' => 'Restaurant Dashboard party 3 · Freya Costa Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2170.00 EUR. It belongs on the Accounts · Restaurant Dashboard book and is not reused by another application.',
                'credit_ok' => true,
                'renewal_on' => '2026-12-04'
            ]
        );
        RestaurantDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Dashboard party 4 · Mateo Moreau Mapledesk · Mapledesk'],
            [
                'guest_name' => 'Restaurant Dashboard party 4 · Mateo Moreau Mapledesk · Mapledesk',
                'favourite_dish' => 'Madrid Favourite dish 4',
                'cover_count' => 36,
                'guest_note' => 'Restaurant Dashboard party 4 · Mateo Moreau Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2194.00 EUR. It belongs on the Accounts · Restaurant Dashboard book and is not reused by another application.',
                'credit_ok' => false,
                'renewal_on' => '2026-12-05'
            ]
        );
        RestaurantDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Dashboard cash 1 · Clara Costa Mapledesk · Mapledesk'],
            [
                'money_title' => 'Restaurant Dashboard cash 1 · Clara Costa Mapledesk · Mapledesk',
                'due_on' => '2026-12-02',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        RestaurantDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Dashboard cash 2 · Soren Moreau Mapledesk · Mapledesk'],
            [
                'money_title' => 'Restaurant Dashboard cash 2 · Soren Moreau Mapledesk · Mapledesk',
                'due_on' => '2026-12-03',
                'method_name' => 'card',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        RestaurantDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Dashboard cash 3 · Petra Costa Mapledesk · Mapledesk'],
            [
                'money_title' => 'Restaurant Dashboard cash 3 · Petra Costa Mapledesk · Mapledesk',
                'due_on' => '2026-12-04',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        RestaurantDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Dashboard cash 4 · Nolan Moreau Mapledesk · Mapledesk'],
            [
                'money_title' => 'Restaurant Dashboard cash 4 · Nolan Moreau Mapledesk · Mapledesk',
                'due_on' => '2026-12-05',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        RestaurantDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Dashboard crew 1 · Elena Costa Mapledesk · Mapledesk'],
            [
                'crew_name' => 'Restaurant Dashboard crew 1 · Elena Costa Mapledesk · Mapledesk',
                'phone_no' => 'Madrid Phone 1',
                'hired_on' => '2026-12-02',
                'hours_week' => 21,
                'skill_name' => 'Elena Costa Mapledesk',
                'crew_note' => 'Restaurant Dashboard crew 1 · Elena Costa Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2144.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        RestaurantDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Dashboard crew 2 · Jonas Moreau Mapledesk · Mapledesk'],
            [
                'crew_name' => 'Restaurant Dashboard crew 2 · Jonas Moreau Mapledesk · Mapledesk',
                'phone_no' => 'Madrid Phone 2',
                'hired_on' => '2026-12-03',
                'hours_week' => 26,
                'skill_name' => 'Jonas Moreau Mapledesk',
                'crew_note' => 'Restaurant Dashboard crew 2 · Jonas Moreau Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2168.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        RestaurantDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Dashboard crew 3 · Ines Costa Mapledesk · Mapledesk'],
            [
                'crew_name' => 'Restaurant Dashboard crew 3 · Ines Costa Mapledesk · Mapledesk',
                'phone_no' => 'Madrid Phone 3',
                'hired_on' => '2026-12-04',
                'hours_week' => 31,
                'skill_name' => 'Ines Costa Mapledesk',
                'crew_note' => 'Restaurant Dashboard crew 3 · Ines Costa Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2192.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        RestaurantDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Dashboard crew 4 · Hugo Moreau Mapledesk · Mapledesk'],
            [
                'crew_name' => 'Restaurant Dashboard crew 4 · Hugo Moreau Mapledesk · Mapledesk',
                'phone_no' => 'Madrid Phone 4',
                'hired_on' => '2026-12-05',
                'hours_week' => 36,
                'skill_name' => 'Hugo Moreau Mapledesk',
                'crew_note' => 'Restaurant Dashboard crew 4 · Hugo Moreau Mapledesk · Mapledesk is a restaurant row for Mapledesk in Madrid, Spain. The amount on this row is 2216.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        RestaurantDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Dashboard supply 1 · Greta Costa Mapledesk · Mapledesk'],
            [
                'supplier_name' => 'Restaurant Dashboard supply 1 · Greta Costa Mapledesk · Mapledesk',
                'last_cost' => 2155.00,
                'next_delivery' => '2026-12-02',
                'contact_name' => 'Greta Costa Mapledesk',
                'min_order' => 21,
                'quality_ok' => true
            ]
        );
        RestaurantDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Dashboard supply 2 · Luca Moreau Mapledesk · Mapledesk'],
            [
                'supplier_name' => 'Restaurant Dashboard supply 2 · Luca Moreau Mapledesk · Mapledesk',
                'last_cost' => 2179.00,
                'next_delivery' => '2026-12-03',
                'contact_name' => 'Luca Moreau Mapledesk',
                'min_order' => 26,
                'quality_ok' => false
            ]
        );
        RestaurantDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Dashboard supply 3 · Freya Costa Mapledesk · Mapledesk'],
            [
                'supplier_name' => 'Restaurant Dashboard supply 3 · Freya Costa Mapledesk · Mapledesk',
                'last_cost' => 2203.00,
                'next_delivery' => '2026-12-04',
                'contact_name' => 'Freya Costa Mapledesk',
                'min_order' => 31,
                'quality_ok' => true
            ]
        );
        RestaurantDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Dashboard supply 4 · Mateo Moreau Mapledesk · Mapledesk'],
            [
                'supplier_name' => 'Restaurant Dashboard supply 4 · Mateo Moreau Mapledesk · Mapledesk',
                'last_cost' => 2227.00,
                'next_delivery' => '2026-12-05',
                'contact_name' => 'Mateo Moreau Mapledesk',
                'min_order' => 36,
                'quality_ok' => false
            ]
        );
        RestaurantDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Dashboard diary 1 · Clara Costa Mapledesk · Mapledesk'],
            [
                'entry_title' => 'Restaurant Dashboard diary 1 · Clara Costa Mapledesk · Mapledesk',
                'location_name' => 'Clara Costa Mapledesk',
                'severity' => 'info',
                'attachment_ref' => 'Madrid File reference 1',
                'cost_impact' => 2166.00,
                'next_step' => 'Madrid Next step 1'
            ]
        );
        RestaurantDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Dashboard diary 2 · Soren Moreau Mapledesk · Mapledesk'],
            [
                'entry_title' => 'Restaurant Dashboard diary 2 · Soren Moreau Mapledesk · Mapledesk',
                'location_name' => 'Soren Moreau Mapledesk',
                'severity' => 'watch',
                'attachment_ref' => 'Madrid File reference 2',
                'cost_impact' => 2190.00,
                'next_step' => 'Madrid Next step 2'
            ]
        );
        RestaurantDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Dashboard diary 3 · Petra Costa Mapledesk · Mapledesk'],
            [
                'entry_title' => 'Restaurant Dashboard diary 3 · Petra Costa Mapledesk · Mapledesk',
                'location_name' => 'Petra Costa Mapledesk',
                'severity' => 'act',
                'attachment_ref' => 'Madrid File reference 3',
                'cost_impact' => 2214.00,
                'next_step' => 'Madrid Next step 3'
            ]
        );
        RestaurantDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Dashboard diary 4 · Nolan Moreau Mapledesk · Mapledesk'],
            [
                'entry_title' => 'Restaurant Dashboard diary 4 · Nolan Moreau Mapledesk · Mapledesk',
                'location_name' => 'Nolan Moreau Mapledesk',
                'severity' => 'stop',
                'attachment_ref' => 'Madrid File reference 4',
                'cost_impact' => 2238.00,
                'next_step' => 'Madrid Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-dashboard-open'],
            [
                'title' => 'How Mapledesk opens Restaurant Dashboard',
                'excerpt' => 'Open Mapledesk when the kitchen in Madrid needs Restaurant Dashboard handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Mapledesk in Madrid runs Restaurant Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-dashboard-monday'],
            [
                'title' => 'Restaurant Dashboard Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Dashboard, then Money · Mapledesk, then Diary · Mapledesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
