<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmExtraRecord;
use App\Models\FarmExtraParty;
use App\Models\FarmExtraCash;
use App\Models\FarmExtraCrew;
use App\Models\FarmExtraSupply;
use App\Models\FarmExtraDiary;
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
                'name' => 'Atlaspoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000905',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-extra.test'],
            [
                'name' => 'Amara Osei Atlaspoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000009051',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-extra.test'],
            [
                'name' => 'Chika Boateng Atlaspoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000009052',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlaspoint',
            'legal_name' => 'Atlaspoint Farm Extra',
            'tagline' => 'Farm Extra in Lagos',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '1005 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000905',
            'company_email' => 'hello@farm-extra.test',
            'whatsapp' => '23400000905',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'ATLA-0905',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Farm Extra record 1 · Amara Osei Atlaspoint · Atlaspoint'],
            [
                'job_title' => 'Farm Extra record 1 · Amara Osei Atlaspoint · Atlaspoint',
                'booked_for' => '2026-12-15 08:15:00',
                'charge_amt' => 2835.00,
                'opened_on' => '2026-12-15',
                'window_end' => '2026-12-15 08:15:00',
                'external_ref' => 'Lagos External reference 1'
            ]
        );
        FarmExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Farm Extra record 2 · Chika Boateng Atlaspoint · Atlaspoint'],
            [
                'job_title' => 'Farm Extra record 2 · Chika Boateng Atlaspoint · Atlaspoint',
                'booked_for' => '2026-12-16 09:15:00',
                'charge_amt' => 2859.00,
                'opened_on' => '2026-12-16',
                'window_end' => '2026-12-16 09:15:00',
                'external_ref' => 'Lagos External reference 2'
            ]
        );
        FarmExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Farm Extra record 3 · Kwame Osei Atlaspoint · Atlaspoint'],
            [
                'job_title' => 'Farm Extra record 3 · Kwame Osei Atlaspoint · Atlaspoint',
                'booked_for' => '2026-12-17 10:15:00',
                'charge_amt' => 2883.00,
                'opened_on' => '2026-12-17',
                'window_end' => '2026-12-17 10:15:00',
                'external_ref' => 'Lagos External reference 3'
            ]
        );
        FarmExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Farm Extra record 4 · Amina Boateng Atlaspoint · Atlaspoint'],
            [
                'job_title' => 'Farm Extra record 4 · Amina Boateng Atlaspoint · Atlaspoint',
                'booked_for' => '2026-12-18 11:15:00',
                'charge_amt' => 2907.00,
                'opened_on' => '2026-12-18',
                'window_end' => '2026-12-18 11:15:00',
                'external_ref' => 'Lagos External reference 4'
            ]
        );
        FarmExtraParty::query()->updateOrCreate(
            ['account_name' => 'Farm Extra party 1 · Jelani Osei Atlaspoint · Atlaspoint'],
            [
                'account_name' => 'Farm Extra party 1 · Jelani Osei Atlaspoint · Atlaspoint',
                'phone_no' => 'Lagos Phone 1',
                'city_name' => 'Jelani Osei Atlaspoint',
                'credit_ok' => true,
                'opened_on' => '2026-12-15',
                'window_end' => '2026-12-15 08:15:00'
            ]
        );
        FarmExtraParty::query()->updateOrCreate(
            ['account_name' => 'Farm Extra party 2 · Zuri Boateng Atlaspoint · Atlaspoint'],
            [
                'account_name' => 'Farm Extra party 2 · Zuri Boateng Atlaspoint · Atlaspoint',
                'phone_no' => 'Lagos Phone 2',
                'city_name' => 'Zuri Boateng Atlaspoint',
                'credit_ok' => false,
                'opened_on' => '2026-12-16',
                'window_end' => '2026-12-16 09:15:00'
            ]
        );
        FarmExtraParty::query()->updateOrCreate(
            ['account_name' => 'Farm Extra party 3 · Kofi Osei Atlaspoint · Atlaspoint'],
            [
                'account_name' => 'Farm Extra party 3 · Kofi Osei Atlaspoint · Atlaspoint',
                'phone_no' => 'Lagos Phone 3',
                'city_name' => 'Kofi Osei Atlaspoint',
                'credit_ok' => true,
                'opened_on' => '2026-12-17',
                'window_end' => '2026-12-17 10:15:00'
            ]
        );
        FarmExtraParty::query()->updateOrCreate(
            ['account_name' => 'Farm Extra party 4 · Ayo Boateng Atlaspoint · Atlaspoint'],
            [
                'account_name' => 'Farm Extra party 4 · Ayo Boateng Atlaspoint · Atlaspoint',
                'phone_no' => 'Lagos Phone 4',
                'city_name' => 'Ayo Boateng Atlaspoint',
                'credit_ok' => false,
                'opened_on' => '2026-12-18',
                'window_end' => '2026-12-18 11:15:00'
            ]
        );
        FarmExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Farm Extra cash 1 · Imani Osei Atlaspoint · Atlaspoint'],
            [
                'currency_code' => 'Farm Extra cash 1 · Imani Osei Atlaspoint · Atlaspoint',
                'approved_flag' => true,
                'tax_amount' => 2857.00,
                'paid_amount' => 2857.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-15'
            ]
        );
        FarmExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Farm Extra cash 2 · Thabo Boateng Atlaspoint · Atlaspoint'],
            [
                'currency_code' => 'Farm Extra cash 2 · Thabo Boateng Atlaspoint · Atlaspoint',
                'approved_flag' => false,
                'tax_amount' => 2881.00,
                'paid_amount' => 2881.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-16'
            ]
        );
        FarmExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Farm Extra cash 3 · Nia Osei Atlaspoint · Atlaspoint'],
            [
                'currency_code' => 'Farm Extra cash 3 · Nia Osei Atlaspoint · Atlaspoint',
                'approved_flag' => true,
                'tax_amount' => 2905.00,
                'paid_amount' => 2905.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-17'
            ]
        );
        FarmExtraCash::query()->updateOrCreate(
            ['currency_code' => 'Farm Extra cash 4 · Sefu Boateng Atlaspoint · Atlaspoint'],
            [
                'currency_code' => 'Farm Extra cash 4 · Sefu Boateng Atlaspoint · Atlaspoint',
                'approved_flag' => false,
                'tax_amount' => 2929.00,
                'paid_amount' => 2929.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-18'
            ]
        );
        FarmExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Farm Extra crew 1 · Amara Osei Atlaspoint · Atlaspoint'],
            [
                'station_name' => 'Farm Extra crew 1 · Amara Osei Atlaspoint · Atlaspoint',
                'skill_name' => 'Amara Osei Atlaspoint',
                'overtime_ok' => true,
                'badge_code' => 'Lagos Badge 1',
                'emergency_name' => 'Amara Osei Atlaspoint',
                'hired_on' => '2026-12-15'
            ]
        );
        FarmExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Farm Extra crew 2 · Chika Boateng Atlaspoint · Atlaspoint'],
            [
                'station_name' => 'Farm Extra crew 2 · Chika Boateng Atlaspoint · Atlaspoint',
                'skill_name' => 'Chika Boateng Atlaspoint',
                'overtime_ok' => false,
                'badge_code' => 'Lagos Badge 2',
                'emergency_name' => 'Chika Boateng Atlaspoint',
                'hired_on' => '2026-12-16'
            ]
        );
        FarmExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Farm Extra crew 3 · Kwame Osei Atlaspoint · Atlaspoint'],
            [
                'station_name' => 'Farm Extra crew 3 · Kwame Osei Atlaspoint · Atlaspoint',
                'skill_name' => 'Kwame Osei Atlaspoint',
                'overtime_ok' => true,
                'badge_code' => 'Lagos Badge 3',
                'emergency_name' => 'Kwame Osei Atlaspoint',
                'hired_on' => '2026-12-17'
            ]
        );
        FarmExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Farm Extra crew 4 · Amina Boateng Atlaspoint · Atlaspoint'],
            [
                'station_name' => 'Farm Extra crew 4 · Amina Boateng Atlaspoint · Atlaspoint',
                'skill_name' => 'Amina Boateng Atlaspoint',
                'overtime_ok' => false,
                'badge_code' => 'Lagos Badge 4',
                'emergency_name' => 'Amina Boateng Atlaspoint',
                'hired_on' => '2026-12-18'
            ]
        );
        FarmExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Farm Extra supply 1 · Jelani Osei Atlaspoint · Atlaspoint'],
            [
                'contact_name' => 'Farm Extra supply 1 · Jelani Osei Atlaspoint · Atlaspoint',
                'min_order' => 7,
                'warehouse_name' => 'Jelani Osei Atlaspoint',
                'supply_note' => 'Farm Extra supply 1 · Jelani Osei Atlaspoint · Atlaspoint is a local business row for Atlaspoint in Lagos, Nigeria. The amount on this row is 2879.00 NGN. It belongs on the Suppliers · Farm Extra book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 1',
                'next_delivery' => '2026-12-15'
            ]
        );
        FarmExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Farm Extra supply 2 · Zuri Boateng Atlaspoint · Atlaspoint'],
            [
                'contact_name' => 'Farm Extra supply 2 · Zuri Boateng Atlaspoint · Atlaspoint',
                'min_order' => 12,
                'warehouse_name' => 'Zuri Boateng Atlaspoint',
                'supply_note' => 'Farm Extra supply 2 · Zuri Boateng Atlaspoint · Atlaspoint is a local business row for Atlaspoint in Lagos, Nigeria. The amount on this row is 2903.00 NGN. It belongs on the Suppliers · Farm Extra book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 2',
                'next_delivery' => '2026-12-16'
            ]
        );
        FarmExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Farm Extra supply 3 · Kofi Osei Atlaspoint · Atlaspoint'],
            [
                'contact_name' => 'Farm Extra supply 3 · Kofi Osei Atlaspoint · Atlaspoint',
                'min_order' => 17,
                'warehouse_name' => 'Kofi Osei Atlaspoint',
                'supply_note' => 'Farm Extra supply 3 · Kofi Osei Atlaspoint · Atlaspoint is a local business row for Atlaspoint in Lagos, Nigeria. The amount on this row is 2927.00 NGN. It belongs on the Suppliers · Farm Extra book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 3',
                'next_delivery' => '2026-12-17'
            ]
        );
        FarmExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Farm Extra supply 4 · Ayo Boateng Atlaspoint · Atlaspoint'],
            [
                'contact_name' => 'Farm Extra supply 4 · Ayo Boateng Atlaspoint · Atlaspoint',
                'min_order' => 22,
                'warehouse_name' => 'Ayo Boateng Atlaspoint',
                'supply_note' => 'Farm Extra supply 4 · Ayo Boateng Atlaspoint · Atlaspoint is a local business row for Atlaspoint in Lagos, Nigeria. The amount on this row is 2951.00 NGN. It belongs on the Suppliers · Farm Extra book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 4',
                'next_delivery' => '2026-12-18'
            ]
        );
        FarmExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Extra diary 1 · Imani Osei Atlaspoint · Atlaspoint'],
            [
                'entry_title' => 'Farm Extra diary 1 · Imani Osei Atlaspoint · Atlaspoint',
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 08:15:00',
                'owner_name' => 'Imani Osei Atlaspoint',
                'location_name' => 'Imani Osei Atlaspoint',
                'cost_impact' => 2890.00
            ]
        );
        FarmExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Extra diary 2 · Thabo Boateng Atlaspoint · Atlaspoint'],
            [
                'entry_title' => 'Farm Extra diary 2 · Thabo Boateng Atlaspoint · Atlaspoint',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 09:15:00',
                'owner_name' => 'Thabo Boateng Atlaspoint',
                'location_name' => 'Thabo Boateng Atlaspoint',
                'cost_impact' => 2914.00
            ]
        );
        FarmExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Extra diary 3 · Nia Osei Atlaspoint · Atlaspoint'],
            [
                'entry_title' => 'Farm Extra diary 3 · Nia Osei Atlaspoint · Atlaspoint',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 10:15:00',
                'owner_name' => 'Nia Osei Atlaspoint',
                'location_name' => 'Nia Osei Atlaspoint',
                'cost_impact' => 2938.00
            ]
        );
        FarmExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Extra diary 4 · Sefu Boateng Atlaspoint · Atlaspoint'],
            [
                'entry_title' => 'Farm Extra diary 4 · Sefu Boateng Atlaspoint · Atlaspoint',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 11:15:00',
                'owner_name' => 'Sefu Boateng Atlaspoint',
                'location_name' => 'Sefu Boateng Atlaspoint',
                'cost_impact' => 2962.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-extra-open'],
            [
                'title' => 'How Atlaspoint opens Farm Extra',
                'excerpt' => 'Farm Extra is the operating desk Atlaspoint uses in Lagos for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Atlaspoint in Lagos runs Farm Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-extra-monday'],
            [
                'title' => 'Farm Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Farm Extra, then Money · Atlaspoint, then Diary · Atlaspoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
