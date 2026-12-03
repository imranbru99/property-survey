<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertySurveyRecord;
use App\Models\PropertySurveyParty;
use App\Models\PropertySurveyCash;
use App\Models\PropertySurveyCrew;
use App\Models\PropertySurveySupply;
use App\Models\PropertySurveyDiary;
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
                'name' => 'Hearthtable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000434',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-survey.test'],
            [
                'name' => 'Elena Moreau Hearthtable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000004341',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-survey.test'],
            [
                'name' => 'Jonas Costa Hearthtable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000004342',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthtable',
            'legal_name' => 'Hearthtable Property Survey',
            'tagline' => 'Property Survey in Amsterdam',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '534 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000434',
            'company_email' => 'hello@property-survey.test',
            'whatsapp' => '3100000434',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'HEAR-0434',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertySurveyRecord::query()->updateOrCreate(
            ['property_code' => 'Property Survey record 1 · Elena Moreau Hearthtable · Hearthtable'],
            [
                'property_code' => 'Property Survey record 1 · Elena Moreau Hearthtable · Hearthtable',
                'address_line' => 'Amsterdam Address 1',
                'available_on' => '2026-12-03',
                'keys_ready' => true,
                'listing_note' => 'Property Survey record 1 · Elena Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3486.00 EUR. It belongs on the Property Survey book and is not reused by another application.',
                'condition_note' => 'Property Survey record 1 · Elena Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3486.00 EUR. It belongs on the Property Survey book and is not reused by another application.'
            ]
        );
        PropertySurveyRecord::query()->updateOrCreate(
            ['property_code' => 'Property Survey record 2 · Jonas Costa Hearthtable · Hearthtable'],
            [
                'property_code' => 'Property Survey record 2 · Jonas Costa Hearthtable · Hearthtable',
                'address_line' => 'Amsterdam Address 2',
                'available_on' => '2026-12-04',
                'keys_ready' => false,
                'listing_note' => 'Property Survey record 2 · Jonas Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3510.00 EUR. It belongs on the Property Survey book and is not reused by another application.',
                'condition_note' => 'Property Survey record 2 · Jonas Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3510.00 EUR. It belongs on the Property Survey book and is not reused by another application.'
            ]
        );
        PropertySurveyRecord::query()->updateOrCreate(
            ['property_code' => 'Property Survey record 3 · Ines Moreau Hearthtable · Hearthtable'],
            [
                'property_code' => 'Property Survey record 3 · Ines Moreau Hearthtable · Hearthtable',
                'address_line' => 'Amsterdam Address 3',
                'available_on' => '2026-12-05',
                'keys_ready' => true,
                'listing_note' => 'Property Survey record 3 · Ines Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3534.00 EUR. It belongs on the Property Survey book and is not reused by another application.',
                'condition_note' => 'Property Survey record 3 · Ines Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3534.00 EUR. It belongs on the Property Survey book and is not reused by another application.'
            ]
        );
        PropertySurveyRecord::query()->updateOrCreate(
            ['property_code' => 'Property Survey record 4 · Hugo Costa Hearthtable · Hearthtable'],
            [
                'property_code' => 'Property Survey record 4 · Hugo Costa Hearthtable · Hearthtable',
                'address_line' => 'Amsterdam Address 4',
                'available_on' => '2026-12-06',
                'keys_ready' => false,
                'listing_note' => 'Property Survey record 4 · Hugo Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3558.00 EUR. It belongs on the Property Survey book and is not reused by another application.',
                'condition_note' => 'Property Survey record 4 · Hugo Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3558.00 EUR. It belongs on the Property Survey book and is not reused by another application.'
            ]
        );
        PropertySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Property Survey party 1 · Greta Moreau Hearthtable · Hearthtable'],
            [
                'account_name' => 'Property Survey party 1 · Greta Moreau Hearthtable · Hearthtable',
                'contact_name' => 'Greta Moreau Hearthtable',
                'since_on' => '2026-12-03',
                'handler_name' => 'Greta Moreau Hearthtable',
                'tax_amount' => 3497.00,
                'source_name' => 'Greta Moreau Hearthtable'
            ]
        );
        PropertySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Property Survey party 2 · Luca Costa Hearthtable · Hearthtable'],
            [
                'account_name' => 'Property Survey party 2 · Luca Costa Hearthtable · Hearthtable',
                'contact_name' => 'Luca Costa Hearthtable',
                'since_on' => '2026-12-04',
                'handler_name' => 'Luca Costa Hearthtable',
                'tax_amount' => 3521.00,
                'source_name' => 'Luca Costa Hearthtable'
            ]
        );
        PropertySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Property Survey party 3 · Freya Moreau Hearthtable · Hearthtable'],
            [
                'account_name' => 'Property Survey party 3 · Freya Moreau Hearthtable · Hearthtable',
                'contact_name' => 'Freya Moreau Hearthtable',
                'since_on' => '2026-12-05',
                'handler_name' => 'Freya Moreau Hearthtable',
                'tax_amount' => 3545.00,
                'source_name' => 'Freya Moreau Hearthtable'
            ]
        );
        PropertySurveyParty::query()->updateOrCreate(
            ['account_name' => 'Property Survey party 4 · Mateo Costa Hearthtable · Hearthtable'],
            [
                'account_name' => 'Property Survey party 4 · Mateo Costa Hearthtable · Hearthtable',
                'contact_name' => 'Mateo Costa Hearthtable',
                'since_on' => '2026-12-06',
                'handler_name' => 'Mateo Costa Hearthtable',
                'tax_amount' => 3569.00,
                'source_name' => 'Mateo Costa Hearthtable'
            ]
        );
        PropertySurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Property Survey cash 1 · Clara Moreau Hearthtable · Hearthtable'],
            [
                'currency_code' => 'Property Survey cash 1 · Clara Moreau Hearthtable · Hearthtable',
                'money_note' => 'Property Survey cash 1 · Clara Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3508.00 EUR. It belongs on the Money · Hearthtable book and is not reused by another application.',
                'tax_amount' => 3508.00,
                'paid_amount' => 3508.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-03'
            ]
        );
        PropertySurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Property Survey cash 2 · Soren Costa Hearthtable · Hearthtable'],
            [
                'currency_code' => 'Property Survey cash 2 · Soren Costa Hearthtable · Hearthtable',
                'money_note' => 'Property Survey cash 2 · Soren Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3532.00 EUR. It belongs on the Money · Hearthtable book and is not reused by another application.',
                'tax_amount' => 3532.00,
                'paid_amount' => 3532.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-04'
            ]
        );
        PropertySurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Property Survey cash 3 · Petra Moreau Hearthtable · Hearthtable'],
            [
                'currency_code' => 'Property Survey cash 3 · Petra Moreau Hearthtable · Hearthtable',
                'money_note' => 'Property Survey cash 3 · Petra Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3556.00 EUR. It belongs on the Money · Hearthtable book and is not reused by another application.',
                'tax_amount' => 3556.00,
                'paid_amount' => 3556.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-05'
            ]
        );
        PropertySurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Property Survey cash 4 · Nolan Costa Hearthtable · Hearthtable'],
            [
                'currency_code' => 'Property Survey cash 4 · Nolan Costa Hearthtable · Hearthtable',
                'money_note' => 'Property Survey cash 4 · Nolan Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3580.00 EUR. It belongs on the Money · Hearthtable book and is not reused by another application.',
                'tax_amount' => 3580.00,
                'paid_amount' => 3580.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-06'
            ]
        );
        PropertySurveyCrew::query()->updateOrCreate(
            ['station_name' => 'Property Survey crew 1 · Elena Moreau Hearthtable · Hearthtable'],
            [
                'station_name' => 'Property Survey crew 1 · Elena Moreau Hearthtable · Hearthtable',
                'skill_name' => 'Elena Moreau Hearthtable',
                'overtime_ok' => true,
                'badge_code' => 'Amsterdam Badge 1',
                'language_name' => 'Elena Moreau Hearthtable',
                'hired_on' => '2026-12-03'
            ]
        );
        PropertySurveyCrew::query()->updateOrCreate(
            ['station_name' => 'Property Survey crew 2 · Jonas Costa Hearthtable · Hearthtable'],
            [
                'station_name' => 'Property Survey crew 2 · Jonas Costa Hearthtable · Hearthtable',
                'skill_name' => 'Jonas Costa Hearthtable',
                'overtime_ok' => false,
                'badge_code' => 'Amsterdam Badge 2',
                'language_name' => 'Jonas Costa Hearthtable',
                'hired_on' => '2026-12-04'
            ]
        );
        PropertySurveyCrew::query()->updateOrCreate(
            ['station_name' => 'Property Survey crew 3 · Ines Moreau Hearthtable · Hearthtable'],
            [
                'station_name' => 'Property Survey crew 3 · Ines Moreau Hearthtable · Hearthtable',
                'skill_name' => 'Ines Moreau Hearthtable',
                'overtime_ok' => true,
                'badge_code' => 'Amsterdam Badge 3',
                'language_name' => 'Ines Moreau Hearthtable',
                'hired_on' => '2026-12-05'
            ]
        );
        PropertySurveyCrew::query()->updateOrCreate(
            ['station_name' => 'Property Survey crew 4 · Hugo Costa Hearthtable · Hearthtable'],
            [
                'station_name' => 'Property Survey crew 4 · Hugo Costa Hearthtable · Hearthtable',
                'skill_name' => 'Hugo Costa Hearthtable',
                'overtime_ok' => false,
                'badge_code' => 'Amsterdam Badge 4',
                'language_name' => 'Hugo Costa Hearthtable',
                'hired_on' => '2026-12-06'
            ]
        );
        PropertySurveySupply::query()->updateOrCreate(
            ['contact_name' => 'Property Survey supply 1 · Greta Moreau Hearthtable · Hearthtable'],
            [
                'contact_name' => 'Property Survey supply 1 · Greta Moreau Hearthtable · Hearthtable',
                'min_order' => 76,
                'warehouse_name' => 'Greta Moreau Hearthtable',
                'supply_note' => 'Property Survey supply 1 · Greta Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3530.00 EUR. It belongs on the Suppliers · Property Survey book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 1',
                'next_delivery' => '2026-12-03'
            ]
        );
        PropertySurveySupply::query()->updateOrCreate(
            ['contact_name' => 'Property Survey supply 2 · Luca Costa Hearthtable · Hearthtable'],
            [
                'contact_name' => 'Property Survey supply 2 · Luca Costa Hearthtable · Hearthtable',
                'min_order' => 81,
                'warehouse_name' => 'Luca Costa Hearthtable',
                'supply_note' => 'Property Survey supply 2 · Luca Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3554.00 EUR. It belongs on the Suppliers · Property Survey book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 2',
                'next_delivery' => '2026-12-04'
            ]
        );
        PropertySurveySupply::query()->updateOrCreate(
            ['contact_name' => 'Property Survey supply 3 · Freya Moreau Hearthtable · Hearthtable'],
            [
                'contact_name' => 'Property Survey supply 3 · Freya Moreau Hearthtable · Hearthtable',
                'min_order' => 86,
                'warehouse_name' => 'Freya Moreau Hearthtable',
                'supply_note' => 'Property Survey supply 3 · Freya Moreau Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3578.00 EUR. It belongs on the Suppliers · Property Survey book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 3',
                'next_delivery' => '2026-12-05'
            ]
        );
        PropertySurveySupply::query()->updateOrCreate(
            ['contact_name' => 'Property Survey supply 4 · Mateo Costa Hearthtable · Hearthtable'],
            [
                'contact_name' => 'Property Survey supply 4 · Mateo Costa Hearthtable · Hearthtable',
                'min_order' => 91,
                'warehouse_name' => 'Mateo Costa Hearthtable',
                'supply_note' => 'Property Survey supply 4 · Mateo Costa Hearthtable · Hearthtable is a real estate row for Hearthtable in Amsterdam, Netherlands. The amount on this row is 3602.00 EUR. It belongs on the Suppliers · Property Survey book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 4',
                'next_delivery' => '2026-12-06'
            ]
        );
        PropertySurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Survey diary 1 · Clara Moreau Hearthtable · Hearthtable'],
            [
                'entry_title' => 'Property Survey diary 1 · Clara Moreau Hearthtable · Hearthtable',
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 08:15:00',
                'owner_name' => 'Clara Moreau Hearthtable',
                'location_name' => 'Clara Moreau Hearthtable',
                'public_flag' => true
            ]
        );
        PropertySurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Survey diary 2 · Soren Costa Hearthtable · Hearthtable'],
            [
                'entry_title' => 'Property Survey diary 2 · Soren Costa Hearthtable · Hearthtable',
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 09:15:00',
                'owner_name' => 'Soren Costa Hearthtable',
                'location_name' => 'Soren Costa Hearthtable',
                'public_flag' => false
            ]
        );
        PropertySurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Survey diary 3 · Petra Moreau Hearthtable · Hearthtable'],
            [
                'entry_title' => 'Property Survey diary 3 · Petra Moreau Hearthtable · Hearthtable',
                'happened_on' => '2026-12-05',
                'happened_at' => '2026-12-05 10:15:00',
                'owner_name' => 'Petra Moreau Hearthtable',
                'location_name' => 'Petra Moreau Hearthtable',
                'public_flag' => true
            ]
        );
        PropertySurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Survey diary 4 · Nolan Costa Hearthtable · Hearthtable'],
            [
                'entry_title' => 'Property Survey diary 4 · Nolan Costa Hearthtable · Hearthtable',
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 11:15:00',
                'owner_name' => 'Nolan Costa Hearthtable',
                'location_name' => 'Nolan Costa Hearthtable',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-survey-open'],
            [
                'title' => 'How Hearthtable opens Property Survey',
                'excerpt' => 'In Amsterdam, Hearthtable runs Property Survey as the daily book of the portfolio, from the first quote to the paid invoice.',
                'body' => 'Hearthtable in Amsterdam runs Property Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-survey-monday'],
            [
                'title' => 'Property Survey Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Survey, then Money · Hearthtable, then Diary · Hearthtable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
