<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformanceWholesaleRecord;
use App\Models\StaffPerformanceWholesaleParty;
use App\Models\StaffPerformanceWholesaleCash;
use App\Models\StaffPerformanceWholesaleCrew;
use App\Models\StaffPerformanceWholesaleSupply;
use App\Models\StaffPerformanceWholesaleDiary;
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
                'name' => 'Northdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000801',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-wholesale.test'],
            [
                'name' => 'Elena Berg Northdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000008011',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-wholesale.test'],
            [
                'name' => 'Jonas Rossi Northdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000008012',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northdock',
            'legal_name' => 'Northdock Staff Performance Wholesale',
            'tagline' => 'Staff Performance Wholesale in Rome',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '901 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000801',
            'company_email' => 'hello@staff-performance-wholesale.test',
            'whatsapp' => '3900000801',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'NORT-0801',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformanceWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Staff Performance Wholesale record 1 · Elena Berg Northdock · Northdock'],
            [
                'order_no' => 'Staff Performance Wholesale record 1 · Elena Berg Northdock · Northdock',
                'account_name' => 'Elena Berg Northdock',
                'channel_name' => 'Elena Berg Northdock',
                'location_name' => 'Elena Berg Northdock',
                'money_amount' => 859.00,
                'tax_amount' => 859.00
            ]
        );
        StaffPerformanceWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Staff Performance Wholesale record 2 · Jonas Rossi Northdock · Northdock'],
            [
                'order_no' => 'Staff Performance Wholesale record 2 · Jonas Rossi Northdock · Northdock',
                'account_name' => 'Jonas Rossi Northdock',
                'channel_name' => 'Jonas Rossi Northdock',
                'location_name' => 'Jonas Rossi Northdock',
                'money_amount' => 883.00,
                'tax_amount' => 883.00
            ]
        );
        StaffPerformanceWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Staff Performance Wholesale record 3 · Ines Berg Northdock · Northdock'],
            [
                'order_no' => 'Staff Performance Wholesale record 3 · Ines Berg Northdock · Northdock',
                'account_name' => 'Ines Berg Northdock',
                'channel_name' => 'Ines Berg Northdock',
                'location_name' => 'Ines Berg Northdock',
                'money_amount' => 907.00,
                'tax_amount' => 907.00
            ]
        );
        StaffPerformanceWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Staff Performance Wholesale record 4 · Hugo Rossi Northdock · Northdock'],
            [
                'order_no' => 'Staff Performance Wholesale record 4 · Hugo Rossi Northdock · Northdock',
                'account_name' => 'Hugo Rossi Northdock',
                'channel_name' => 'Hugo Rossi Northdock',
                'location_name' => 'Hugo Rossi Northdock',
                'money_amount' => 931.00,
                'tax_amount' => 931.00
            ]
        );
        StaffPerformanceWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Wholesale party 1 · Greta Berg Northdock · Northdock'],
            [
                'account_name' => 'Staff Performance Wholesale party 1 · Greta Berg Northdock · Northdock',
                'contact_name' => 'Greta Berg Northdock',
                'channel_name' => 'Greta Berg Northdock',
                'money_amount' => 870.00,
                'handler_name' => 'Greta Berg Northdock',
                'tax_amount' => 870.00
            ]
        );
        StaffPerformanceWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Wholesale party 2 · Luca Rossi Northdock · Northdock'],
            [
                'account_name' => 'Staff Performance Wholesale party 2 · Luca Rossi Northdock · Northdock',
                'contact_name' => 'Luca Rossi Northdock',
                'channel_name' => 'Luca Rossi Northdock',
                'money_amount' => 894.00,
                'handler_name' => 'Luca Rossi Northdock',
                'tax_amount' => 894.00
            ]
        );
        StaffPerformanceWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Wholesale party 3 · Freya Berg Northdock · Northdock'],
            [
                'account_name' => 'Staff Performance Wholesale party 3 · Freya Berg Northdock · Northdock',
                'contact_name' => 'Freya Berg Northdock',
                'channel_name' => 'Freya Berg Northdock',
                'money_amount' => 918.00,
                'handler_name' => 'Freya Berg Northdock',
                'tax_amount' => 918.00
            ]
        );
        StaffPerformanceWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Wholesale party 4 · Mateo Rossi Northdock · Northdock'],
            [
                'account_name' => 'Staff Performance Wholesale party 4 · Mateo Rossi Northdock · Northdock',
                'contact_name' => 'Mateo Rossi Northdock',
                'channel_name' => 'Mateo Rossi Northdock',
                'money_amount' => 942.00,
                'handler_name' => 'Mateo Rossi Northdock',
                'tax_amount' => 942.00
            ]
        );
        StaffPerformanceWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Wholesale cash 1 · Clara Berg Northdock · Northdock'],
            [
                'currency_code' => 'Staff Performance Wholesale cash 1 · Clara Berg Northdock · Northdock',
                'money_note' => 'Staff Performance Wholesale cash 1 · Clara Berg Northdock · Northdock is a wholesale row for Northdock in Rome, Italy. The amount on this row is 881.00 EUR. It belongs on the Money · Northdock book and is not reused by another application.',
                'issued_on' => '2026-12-19',
                'tax_amount' => 881.00,
                'paid_amount' => 881.00,
                'method_name' => 'cash'
            ]
        );
        StaffPerformanceWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Wholesale cash 2 · Soren Rossi Northdock · Northdock'],
            [
                'currency_code' => 'Staff Performance Wholesale cash 2 · Soren Rossi Northdock · Northdock',
                'money_note' => 'Staff Performance Wholesale cash 2 · Soren Rossi Northdock · Northdock is a wholesale row for Northdock in Rome, Italy. The amount on this row is 905.00 EUR. It belongs on the Money · Northdock book and is not reused by another application.',
                'issued_on' => '2026-12-20',
                'tax_amount' => 905.00,
                'paid_amount' => 905.00,
                'method_name' => 'card'
            ]
        );
        StaffPerformanceWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Wholesale cash 3 · Petra Berg Northdock · Northdock'],
            [
                'currency_code' => 'Staff Performance Wholesale cash 3 · Petra Berg Northdock · Northdock',
                'money_note' => 'Staff Performance Wholesale cash 3 · Petra Berg Northdock · Northdock is a wholesale row for Northdock in Rome, Italy. The amount on this row is 929.00 EUR. It belongs on the Money · Northdock book and is not reused by another application.',
                'issued_on' => '2026-12-21',
                'tax_amount' => 929.00,
                'paid_amount' => 929.00,
                'method_name' => 'transfer'
            ]
        );
        StaffPerformanceWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Wholesale cash 4 · Nolan Rossi Northdock · Northdock'],
            [
                'currency_code' => 'Staff Performance Wholesale cash 4 · Nolan Rossi Northdock · Northdock',
                'money_note' => 'Staff Performance Wholesale cash 4 · Nolan Rossi Northdock · Northdock is a wholesale row for Northdock in Rome, Italy. The amount on this row is 953.00 EUR. It belongs on the Money · Northdock book and is not reused by another application.',
                'issued_on' => '2026-12-22',
                'tax_amount' => 953.00,
                'paid_amount' => 953.00,
                'method_name' => 'credit'
            ]
        );
        StaffPerformanceWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Staff Performance Wholesale crew 1 · Elena Berg Northdock · Northdock'],
            [
                'station_name' => 'Staff Performance Wholesale crew 1 · Elena Berg Northdock · Northdock',
                'review_on' => '2026-12-19',
                'overtime_ok' => true,
                'badge_code' => 'Rome Badge 1',
                'shift_name' => 'open',
                'hired_on' => '2026-12-19'
            ]
        );
        StaffPerformanceWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Staff Performance Wholesale crew 2 · Jonas Rossi Northdock · Northdock'],
            [
                'station_name' => 'Staff Performance Wholesale crew 2 · Jonas Rossi Northdock · Northdock',
                'review_on' => '2026-12-20',
                'overtime_ok' => false,
                'badge_code' => 'Rome Badge 2',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-20'
            ]
        );
        StaffPerformanceWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Staff Performance Wholesale crew 3 · Ines Berg Northdock · Northdock'],
            [
                'station_name' => 'Staff Performance Wholesale crew 3 · Ines Berg Northdock · Northdock',
                'review_on' => '2026-12-21',
                'overtime_ok' => true,
                'badge_code' => 'Rome Badge 3',
                'shift_name' => 'close',
                'hired_on' => '2026-12-21'
            ]
        );
        StaffPerformanceWholesaleCrew::query()->updateOrCreate(
            ['station_name' => 'Staff Performance Wholesale crew 4 · Hugo Rossi Northdock · Northdock'],
            [
                'station_name' => 'Staff Performance Wholesale crew 4 · Hugo Rossi Northdock · Northdock',
                'review_on' => '2026-12-22',
                'overtime_ok' => false,
                'badge_code' => 'Rome Badge 4',
                'shift_name' => 'night',
                'hired_on' => '2026-12-22'
            ]
        );
        StaffPerformanceWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Wholesale supply 1 · Greta Berg Northdock · Northdock'],
            [
                'sku_code' => 'Staff Performance Wholesale supply 1 · Greta Berg Northdock · Northdock',
                'next_delivery' => '2026-12-19',
                'contact_name' => 'Greta Berg Northdock',
                'contract_until' => '2026-12-19',
                'warehouse_name' => 'Greta Berg Northdock',
                'tax_number' => 'Rome Tax number 1'
            ]
        );
        StaffPerformanceWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Wholesale supply 2 · Luca Rossi Northdock · Northdock'],
            [
                'sku_code' => 'Staff Performance Wholesale supply 2 · Luca Rossi Northdock · Northdock',
                'next_delivery' => '2026-12-20',
                'contact_name' => 'Luca Rossi Northdock',
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Luca Rossi Northdock',
                'tax_number' => 'Rome Tax number 2'
            ]
        );
        StaffPerformanceWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Wholesale supply 3 · Freya Berg Northdock · Northdock'],
            [
                'sku_code' => 'Staff Performance Wholesale supply 3 · Freya Berg Northdock · Northdock',
                'next_delivery' => '2026-12-21',
                'contact_name' => 'Freya Berg Northdock',
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Freya Berg Northdock',
                'tax_number' => 'Rome Tax number 3'
            ]
        );
        StaffPerformanceWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Staff Performance Wholesale supply 4 · Mateo Rossi Northdock · Northdock'],
            [
                'sku_code' => 'Staff Performance Wholesale supply 4 · Mateo Rossi Northdock · Northdock',
                'next_delivery' => '2026-12-22',
                'contact_name' => 'Mateo Rossi Northdock',
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Mateo Rossi Northdock',
                'tax_number' => 'Rome Tax number 4'
            ]
        );
        StaffPerformanceWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Wholesale diary 1 · Clara Berg Northdock · Northdock'],
            [
                'witness_name' => 'Staff Performance Wholesale diary 1 · Clara Berg Northdock · Northdock',
                'minutes_spent' => 83,
                'cost_impact' => 914.00,
                'next_step' => 'Rome Next step 1',
                'happened_at' => '2026-12-19 08:15:00',
                'severity' => 'info'
            ]
        );
        StaffPerformanceWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Wholesale diary 2 · Soren Rossi Northdock · Northdock'],
            [
                'witness_name' => 'Staff Performance Wholesale diary 2 · Soren Rossi Northdock · Northdock',
                'minutes_spent' => 88,
                'cost_impact' => 938.00,
                'next_step' => 'Rome Next step 2',
                'happened_at' => '2026-12-20 09:15:00',
                'severity' => 'watch'
            ]
        );
        StaffPerformanceWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Wholesale diary 3 · Petra Berg Northdock · Northdock'],
            [
                'witness_name' => 'Staff Performance Wholesale diary 3 · Petra Berg Northdock · Northdock',
                'minutes_spent' => 3,
                'cost_impact' => 962.00,
                'next_step' => 'Rome Next step 3',
                'happened_at' => '2026-12-21 10:15:00',
                'severity' => 'act'
            ]
        );
        StaffPerformanceWholesaleDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Wholesale diary 4 · Nolan Rossi Northdock · Northdock'],
            [
                'witness_name' => 'Staff Performance Wholesale diary 4 · Nolan Rossi Northdock · Northdock',
                'minutes_spent' => 8,
                'cost_impact' => 986.00,
                'next_step' => 'Rome Next step 4',
                'happened_at' => '2026-12-22 11:15:00',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-wholesale-open'],
            [
                'title' => 'How Northdock opens Staff Performance Wholesale',
                'excerpt' => 'Staff Performance Wholesale is the operating desk Northdock uses in Rome for wholesale work: customers, stock, money, and the people on the warehouse.',
                'body' => 'Northdock in Rome runs Staff Performance Wholesale from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-wholesale-monday'],
            [
                'title' => 'Staff Performance Wholesale Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Staff Performance Wholesale, then Money · Northdock, then Diary · Northdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
