<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelChainExtraRecord;
use App\Models\HotelChainExtraParty;
use App\Models\HotelChainExtraCash;
use App\Models\HotelChainExtraCrew;
use App\Models\HotelChainExtraSupply;
use App\Models\HotelChainExtraDiary;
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
                'name' => 'Yarrowhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000900',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-chain-extra.test'],
            [
                'name' => 'Omar Saleh Yarrowhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000009001',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-chain-extra.test'],
            [
                'name' => 'Layla Mansour Yarrowhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000009002',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowhall',
            'legal_name' => 'Yarrowhall Hotel Chain Extra',
            'tagline' => 'Hotel Chain Extra in Riyadh',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '1000 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000900',
            'company_email' => 'hello@hotel-chain-extra.test',
            'whatsapp' => '96600000900',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'YARR-0900',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelChainExtraRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Chain Extra record 1 · Omar Saleh Yarrowhall · Yarrowhall'],
            [
                'folio_no' => 'Hotel Chain Extra record 1 · Omar Saleh Yarrowhall · Yarrowhall',
                'room_code' => 'Riyadh Room 1',
                'room_rate' => 2740.00,
                'qty_done' => 2,
                'priority_band' => 'low',
                'window_start' => '2026-12-10 08:15:00'
            ]
        );
        HotelChainExtraRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Chain Extra record 2 · Layla Mansour Yarrowhall · Yarrowhall'],
            [
                'folio_no' => 'Hotel Chain Extra record 2 · Layla Mansour Yarrowhall · Yarrowhall',
                'room_code' => 'Riyadh Room 2',
                'room_rate' => 2764.00,
                'qty_done' => 7,
                'priority_band' => 'normal',
                'window_start' => '2026-12-11 09:15:00'
            ]
        );
        HotelChainExtraRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Chain Extra record 3 · Hassan Saleh Yarrowhall · Yarrowhall'],
            [
                'folio_no' => 'Hotel Chain Extra record 3 · Hassan Saleh Yarrowhall · Yarrowhall',
                'room_code' => 'Riyadh Room 3',
                'room_rate' => 2788.00,
                'qty_done' => 12,
                'priority_band' => 'high',
                'window_start' => '2026-12-12 10:15:00'
            ]
        );
        HotelChainExtraRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Chain Extra record 4 · Yara Mansour Yarrowhall · Yarrowhall'],
            [
                'folio_no' => 'Hotel Chain Extra record 4 · Yara Mansour Yarrowhall · Yarrowhall',
                'room_code' => 'Riyadh Room 4',
                'room_rate' => 2812.00,
                'qty_done' => 17,
                'priority_band' => 'urgent',
                'window_start' => '2026-12-13 11:15:00'
            ]
        );
        HotelChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Hotel Chain Extra party 1 · Karim Saleh Yarrowhall · Yarrowhall'],
            [
                'account_name' => 'Hotel Chain Extra party 1 · Karim Saleh Yarrowhall · Yarrowhall',
                'phone_no' => 'Riyadh Phone 1',
                'city_name' => 'Karim Saleh Yarrowhall',
                'since_on' => '2026-12-10',
                'balance_due' => 2751.00,
                'external_ref' => 'Riyadh External reference 1'
            ]
        );
        HotelChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Hotel Chain Extra party 2 · Hiba Mansour Yarrowhall · Yarrowhall'],
            [
                'account_name' => 'Hotel Chain Extra party 2 · Hiba Mansour Yarrowhall · Yarrowhall',
                'phone_no' => 'Riyadh Phone 2',
                'city_name' => 'Hiba Mansour Yarrowhall',
                'since_on' => '2026-12-11',
                'balance_due' => 2775.00,
                'external_ref' => 'Riyadh External reference 2'
            ]
        );
        HotelChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Hotel Chain Extra party 3 · Samir Saleh Yarrowhall · Yarrowhall'],
            [
                'account_name' => 'Hotel Chain Extra party 3 · Samir Saleh Yarrowhall · Yarrowhall',
                'phone_no' => 'Riyadh Phone 3',
                'city_name' => 'Samir Saleh Yarrowhall',
                'since_on' => '2026-12-12',
                'balance_due' => 2799.00,
                'external_ref' => 'Riyadh External reference 3'
            ]
        );
        HotelChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Hotel Chain Extra party 4 · Dina Mansour Yarrowhall · Yarrowhall'],
            [
                'account_name' => 'Hotel Chain Extra party 4 · Dina Mansour Yarrowhall · Yarrowhall',
                'phone_no' => 'Riyadh Phone 4',
                'city_name' => 'Dina Mansour Yarrowhall',
                'since_on' => '2026-12-13',
                'balance_due' => 2823.00,
                'external_ref' => 'Riyadh External reference 4'
            ]
        );
        HotelChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Hotel Chain Extra cash 1 · Rashid Saleh Yarrowhall · Yarrowhall'],
            [
                'reference_code' => 'Hotel Chain Extra cash 1 · Rashid Saleh Yarrowhall · Yarrowhall',
                'receipt_sent' => true,
                'currency_code' => 'Riyadh Currency 1',
                'approved_flag' => true,
                'money_note' => 'Hotel Chain Extra cash 1 · Rashid Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2762.00 SAR. It belongs on the Money · Yarrowhall book and is not reused by another application.',
                'net_amount' => 2762.00
            ]
        );
        HotelChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Hotel Chain Extra cash 2 · Salma Mansour Yarrowhall · Yarrowhall'],
            [
                'reference_code' => 'Hotel Chain Extra cash 2 · Salma Mansour Yarrowhall · Yarrowhall',
                'receipt_sent' => false,
                'currency_code' => 'Riyadh Currency 2',
                'approved_flag' => false,
                'money_note' => 'Hotel Chain Extra cash 2 · Salma Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2786.00 SAR. It belongs on the Money · Yarrowhall book and is not reused by another application.',
                'net_amount' => 2786.00
            ]
        );
        HotelChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Hotel Chain Extra cash 3 · Farid Saleh Yarrowhall · Yarrowhall'],
            [
                'reference_code' => 'Hotel Chain Extra cash 3 · Farid Saleh Yarrowhall · Yarrowhall',
                'receipt_sent' => true,
                'currency_code' => 'Riyadh Currency 3',
                'approved_flag' => true,
                'money_note' => 'Hotel Chain Extra cash 3 · Farid Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2810.00 SAR. It belongs on the Money · Yarrowhall book and is not reused by another application.',
                'net_amount' => 2810.00
            ]
        );
        HotelChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Hotel Chain Extra cash 4 · Amira Mansour Yarrowhall · Yarrowhall'],
            [
                'reference_code' => 'Hotel Chain Extra cash 4 · Amira Mansour Yarrowhall · Yarrowhall',
                'receipt_sent' => false,
                'currency_code' => 'Riyadh Currency 4',
                'approved_flag' => false,
                'money_note' => 'Hotel Chain Extra cash 4 · Amira Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2834.00 SAR. It belongs on the Money · Yarrowhall book and is not reused by another application.',
                'net_amount' => 2834.00
            ]
        );
        HotelChainExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Hotel Chain Extra crew 1 · Omar Saleh Yarrowhall · Yarrowhall'],
            [
                'badge_code' => 'Hotel Chain Extra crew 1 · Omar Saleh Yarrowhall · Yarrowhall',
                'crew_note' => 'Hotel Chain Extra crew 1 · Omar Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2773.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'language_name' => 'Omar Saleh Yarrowhall',
                'hired_on' => '2026-12-10',
                'hours_week' => 2,
                'overtime_ok' => true
            ]
        );
        HotelChainExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Hotel Chain Extra crew 2 · Layla Mansour Yarrowhall · Yarrowhall'],
            [
                'badge_code' => 'Hotel Chain Extra crew 2 · Layla Mansour Yarrowhall · Yarrowhall',
                'crew_note' => 'Hotel Chain Extra crew 2 · Layla Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2797.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'language_name' => 'Layla Mansour Yarrowhall',
                'hired_on' => '2026-12-11',
                'hours_week' => 7,
                'overtime_ok' => false
            ]
        );
        HotelChainExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Hotel Chain Extra crew 3 · Hassan Saleh Yarrowhall · Yarrowhall'],
            [
                'badge_code' => 'Hotel Chain Extra crew 3 · Hassan Saleh Yarrowhall · Yarrowhall',
                'crew_note' => 'Hotel Chain Extra crew 3 · Hassan Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2821.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'language_name' => 'Hassan Saleh Yarrowhall',
                'hired_on' => '2026-12-12',
                'hours_week' => 12,
                'overtime_ok' => true
            ]
        );
        HotelChainExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Hotel Chain Extra crew 4 · Yara Mansour Yarrowhall · Yarrowhall'],
            [
                'badge_code' => 'Hotel Chain Extra crew 4 · Yara Mansour Yarrowhall · Yarrowhall',
                'crew_note' => 'Hotel Chain Extra crew 4 · Yara Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2845.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'language_name' => 'Yara Mansour Yarrowhall',
                'hired_on' => '2026-12-13',
                'hours_week' => 17,
                'overtime_ok' => false
            ]
        );
        HotelChainExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Hotel Chain Extra supply 1 · Karim Saleh Yarrowhall · Yarrowhall'],
            [
                'contact_name' => 'Hotel Chain Extra supply 1 · Karim Saleh Yarrowhall · Yarrowhall',
                'min_order' => 2,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Karim Saleh Yarrowhall',
                'next_delivery' => '2026-12-10',
                'preferred' => true
            ]
        );
        HotelChainExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Hotel Chain Extra supply 2 · Hiba Mansour Yarrowhall · Yarrowhall'],
            [
                'contact_name' => 'Hotel Chain Extra supply 2 · Hiba Mansour Yarrowhall · Yarrowhall',
                'min_order' => 7,
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Hiba Mansour Yarrowhall',
                'next_delivery' => '2026-12-11',
                'preferred' => false
            ]
        );
        HotelChainExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Hotel Chain Extra supply 3 · Samir Saleh Yarrowhall · Yarrowhall'],
            [
                'contact_name' => 'Hotel Chain Extra supply 3 · Samir Saleh Yarrowhall · Yarrowhall',
                'min_order' => 12,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Samir Saleh Yarrowhall',
                'next_delivery' => '2026-12-12',
                'preferred' => true
            ]
        );
        HotelChainExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Hotel Chain Extra supply 4 · Dina Mansour Yarrowhall · Yarrowhall'],
            [
                'contact_name' => 'Hotel Chain Extra supply 4 · Dina Mansour Yarrowhall · Yarrowhall',
                'min_order' => 17,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Dina Mansour Yarrowhall',
                'next_delivery' => '2026-12-13',
                'preferred' => false
            ]
        );
        HotelChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Hotel Chain Extra diary 1 · Rashid Saleh Yarrowhall · Yarrowhall'],
            [
                'witness_name' => 'Hotel Chain Extra diary 1 · Rashid Saleh Yarrowhall · Yarrowhall',
                'attachment_ref' => 'Riyadh File reference 1',
                'cost_impact' => 2795.00,
                'diary_note' => 'Hotel Chain Extra diary 1 · Rashid Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2795.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'entry_body' => 'Hotel Chain Extra diary 1 · Rashid Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2795.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        HotelChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Hotel Chain Extra diary 2 · Salma Mansour Yarrowhall · Yarrowhall'],
            [
                'witness_name' => 'Hotel Chain Extra diary 2 · Salma Mansour Yarrowhall · Yarrowhall',
                'attachment_ref' => 'Riyadh File reference 2',
                'cost_impact' => 2819.00,
                'diary_note' => 'Hotel Chain Extra diary 2 · Salma Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2819.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'entry_body' => 'Hotel Chain Extra diary 2 · Salma Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2819.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        HotelChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Hotel Chain Extra diary 3 · Farid Saleh Yarrowhall · Yarrowhall'],
            [
                'witness_name' => 'Hotel Chain Extra diary 3 · Farid Saleh Yarrowhall · Yarrowhall',
                'attachment_ref' => 'Riyadh File reference 3',
                'cost_impact' => 2843.00,
                'diary_note' => 'Hotel Chain Extra diary 3 · Farid Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2843.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'entry_body' => 'Hotel Chain Extra diary 3 · Farid Saleh Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2843.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        HotelChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Hotel Chain Extra diary 4 · Amira Mansour Yarrowhall · Yarrowhall'],
            [
                'witness_name' => 'Hotel Chain Extra diary 4 · Amira Mansour Yarrowhall · Yarrowhall',
                'attachment_ref' => 'Riyadh File reference 4',
                'cost_impact' => 2867.00,
                'diary_note' => 'Hotel Chain Extra diary 4 · Amira Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2867.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'entry_body' => 'Hotel Chain Extra diary 4 · Amira Mansour Yarrowhall · Yarrowhall is a local business row for Yarrowhall in Riyadh, Saudi Arabia. The amount on this row is 2867.00 SAR. It belongs on the Diary · Yarrowhall book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-chain-extra-open'],
            [
                'title' => 'How Yarrowhall opens Hotel Chain Extra',
                'excerpt' => 'Hotel Chain Extra at Yarrowhall is how a Riyadh desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Yarrowhall in Riyadh runs Hotel Chain Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-chain-extra-monday'],
            [
                'title' => 'Hotel Chain Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Hotel Chain Extra, then Money · Yarrowhall, then Diary · Yarrowhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
