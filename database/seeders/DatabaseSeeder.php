<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SubcontractorTrackerRecord;
use App\Models\SubcontractorTrackerParty;
use App\Models\SubcontractorTrackerCash;
use App\Models\SubcontractorTrackerCrew;
use App\Models\SubcontractorTrackerSupply;
use App\Models\SubcontractorTrackerDiary;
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
                'name' => 'Swiftforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000225',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@subcontractor-tracker.test'],
            [
                'name' => 'Hana Tan Swiftforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000002251',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@subcontractor-tracker.test'],
            [
                'name' => 'Kenji Pham Swiftforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000002252',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftforge',
            'legal_name' => 'Swiftforge Subcontractor Tracker',
            'tagline' => 'Subcontractor Tracker in Jakarta',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '325 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000225',
            'company_email' => 'hello@subcontractor-tracker.test',
            'whatsapp' => '6200000225',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'SWIF-0225',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SubcontractorTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Subcontractor Tracker record 1 · Hana Tan Swiftforge · Swiftforge'],
            [
                'job_code' => 'Subcontractor Tracker record 1 · Hana Tan Swiftforge · Swiftforge',
                'site_name' => 'Hana Tan Swiftforge',
                'percent_done' => 47,
                'priority_band' => 'low',
                'money_amount' => 4315.00,
                'approved_flag' => true
            ]
        );
        SubcontractorTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Subcontractor Tracker record 2 · Kenji Pham Swiftforge · Swiftforge'],
            [
                'job_code' => 'Subcontractor Tracker record 2 · Kenji Pham Swiftforge · Swiftforge',
                'site_name' => 'Kenji Pham Swiftforge',
                'percent_done' => 52,
                'priority_band' => 'normal',
                'money_amount' => 4339.00,
                'approved_flag' => false
            ]
        );
        SubcontractorTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Subcontractor Tracker record 3 · Mei Tan Swiftforge · Swiftforge'],
            [
                'job_code' => 'Subcontractor Tracker record 3 · Mei Tan Swiftforge · Swiftforge',
                'site_name' => 'Mei Tan Swiftforge',
                'percent_done' => 57,
                'priority_band' => 'high',
                'money_amount' => 4363.00,
                'approved_flag' => true
            ]
        );
        SubcontractorTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Subcontractor Tracker record 4 · Sora Pham Swiftforge · Swiftforge'],
            [
                'job_code' => 'Subcontractor Tracker record 4 · Sora Pham Swiftforge · Swiftforge',
                'site_name' => 'Sora Pham Swiftforge',
                'percent_done' => 62,
                'priority_band' => 'urgent',
                'money_amount' => 4387.00,
                'approved_flag' => false
            ]
        );
        SubcontractorTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Subcontractor Tracker party 1 · Minh Tan Swiftforge · Swiftforge'],
            [
                'account_name' => 'Subcontractor Tracker party 1 · Minh Tan Swiftforge · Swiftforge',
                'contact_name' => 'Minh Tan Swiftforge',
                'city_name' => 'Minh Tan Swiftforge',
                'channel_name' => 'Minh Tan Swiftforge',
                'balance_due' => 4326.00,
                'approved_flag' => true
            ]
        );
        SubcontractorTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Subcontractor Tracker party 2 · Aya Pham Swiftforge · Swiftforge'],
            [
                'account_name' => 'Subcontractor Tracker party 2 · Aya Pham Swiftforge · Swiftforge',
                'contact_name' => 'Aya Pham Swiftforge',
                'city_name' => 'Aya Pham Swiftforge',
                'channel_name' => 'Aya Pham Swiftforge',
                'balance_due' => 4350.00,
                'approved_flag' => false
            ]
        );
        SubcontractorTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Subcontractor Tracker party 3 · Wei Tan Swiftforge · Swiftforge'],
            [
                'account_name' => 'Subcontractor Tracker party 3 · Wei Tan Swiftforge · Swiftforge',
                'contact_name' => 'Wei Tan Swiftforge',
                'city_name' => 'Wei Tan Swiftforge',
                'channel_name' => 'Wei Tan Swiftforge',
                'balance_due' => 4374.00,
                'approved_flag' => true
            ]
        );
        SubcontractorTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Subcontractor Tracker party 4 · Haruto Pham Swiftforge · Swiftforge'],
            [
                'account_name' => 'Subcontractor Tracker party 4 · Haruto Pham Swiftforge · Swiftforge',
                'contact_name' => 'Haruto Pham Swiftforge',
                'city_name' => 'Haruto Pham Swiftforge',
                'channel_name' => 'Haruto Pham Swiftforge',
                'balance_due' => 4398.00,
                'approved_flag' => false
            ]
        );
        SubcontractorTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Subcontractor Tracker cash 1 · Linh Tan Swiftforge · Swiftforge'],
            [
                'payer_name' => 'Subcontractor Tracker cash 1 · Linh Tan Swiftforge · Swiftforge',
                'due_on' => '2026-12-10',
                'paid_amount' => 4337.00,
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'money_note' => 'Subcontractor Tracker cash 1 · Linh Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4337.00 IDR. It belongs on the Money · Swiftforge book and is not reused by another application.'
            ]
        );
        SubcontractorTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Subcontractor Tracker cash 2 · Jiwoo Pham Swiftforge · Swiftforge'],
            [
                'payer_name' => 'Subcontractor Tracker cash 2 · Jiwoo Pham Swiftforge · Swiftforge',
                'due_on' => '2026-12-11',
                'paid_amount' => 4361.00,
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'money_note' => 'Subcontractor Tracker cash 2 · Jiwoo Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4361.00 IDR. It belongs on the Money · Swiftforge book and is not reused by another application.'
            ]
        );
        SubcontractorTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Subcontractor Tracker cash 3 · An Tan Swiftforge · Swiftforge'],
            [
                'payer_name' => 'Subcontractor Tracker cash 3 · An Tan Swiftforge · Swiftforge',
                'due_on' => '2026-12-12',
                'paid_amount' => 4385.00,
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'money_note' => 'Subcontractor Tracker cash 3 · An Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4385.00 IDR. It belongs on the Money · Swiftforge book and is not reused by another application.'
            ]
        );
        SubcontractorTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Subcontractor Tracker cash 4 · Riku Pham Swiftforge · Swiftforge'],
            [
                'payer_name' => 'Subcontractor Tracker cash 4 · Riku Pham Swiftforge · Swiftforge',
                'due_on' => '2026-12-13',
                'paid_amount' => 4409.00,
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'money_note' => 'Subcontractor Tracker cash 4 · Riku Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4409.00 IDR. It belongs on the Money · Swiftforge book and is not reused by another application.'
            ]
        );
        SubcontractorTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Subcontractor Tracker crew 1 · Hana Tan Swiftforge · Swiftforge'],
            [
                'role_title' => 'Subcontractor Tracker crew 1 · Hana Tan Swiftforge · Swiftforge',
                'hourly_rate' => 4348.00,
                'review_on' => '2026-12-10',
                'overtime_ok' => true,
                'crew_note' => 'Subcontractor Tracker crew 1 · Hana Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4348.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Hana Tan Swiftforge'
            ]
        );
        SubcontractorTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Subcontractor Tracker crew 2 · Kenji Pham Swiftforge · Swiftforge'],
            [
                'role_title' => 'Subcontractor Tracker crew 2 · Kenji Pham Swiftforge · Swiftforge',
                'hourly_rate' => 4372.00,
                'review_on' => '2026-12-11',
                'overtime_ok' => false,
                'crew_note' => 'Subcontractor Tracker crew 2 · Kenji Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4372.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Kenji Pham Swiftforge'
            ]
        );
        SubcontractorTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Subcontractor Tracker crew 3 · Mei Tan Swiftforge · Swiftforge'],
            [
                'role_title' => 'Subcontractor Tracker crew 3 · Mei Tan Swiftforge · Swiftforge',
                'hourly_rate' => 4396.00,
                'review_on' => '2026-12-12',
                'overtime_ok' => true,
                'crew_note' => 'Subcontractor Tracker crew 3 · Mei Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4396.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Mei Tan Swiftforge'
            ]
        );
        SubcontractorTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Subcontractor Tracker crew 4 · Sora Pham Swiftforge · Swiftforge'],
            [
                'role_title' => 'Subcontractor Tracker crew 4 · Sora Pham Swiftforge · Swiftforge',
                'hourly_rate' => 4420.00,
                'review_on' => '2026-12-13',
                'overtime_ok' => false,
                'crew_note' => 'Subcontractor Tracker crew 4 · Sora Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4420.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'emergency_name' => 'Sora Pham Swiftforge'
            ]
        );
        SubcontractorTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Subcontractor Tracker supply 1 · Minh Tan Swiftforge · Swiftforge'],
            [
                'item_name' => 'Subcontractor Tracker supply 1 · Minh Tan Swiftforge · Swiftforge',
                'last_cost' => 4359.00,
                'lead_days' => 47,
                'supply_note' => 'Subcontractor Tracker supply 1 · Minh Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4359.00 IDR. It belongs on the Suppliers · Subcontractor Tracker book and is not reused by another application.',
                'tax_number' => 'Jakarta Tax number 1',
                'currency_code' => 'Jakarta Currency 1'
            ]
        );
        SubcontractorTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Subcontractor Tracker supply 2 · Aya Pham Swiftforge · Swiftforge'],
            [
                'item_name' => 'Subcontractor Tracker supply 2 · Aya Pham Swiftforge · Swiftforge',
                'last_cost' => 4383.00,
                'lead_days' => 52,
                'supply_note' => 'Subcontractor Tracker supply 2 · Aya Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4383.00 IDR. It belongs on the Suppliers · Subcontractor Tracker book and is not reused by another application.',
                'tax_number' => 'Jakarta Tax number 2',
                'currency_code' => 'Jakarta Currency 2'
            ]
        );
        SubcontractorTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Subcontractor Tracker supply 3 · Wei Tan Swiftforge · Swiftforge'],
            [
                'item_name' => 'Subcontractor Tracker supply 3 · Wei Tan Swiftforge · Swiftforge',
                'last_cost' => 4407.00,
                'lead_days' => 57,
                'supply_note' => 'Subcontractor Tracker supply 3 · Wei Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4407.00 IDR. It belongs on the Suppliers · Subcontractor Tracker book and is not reused by another application.',
                'tax_number' => 'Jakarta Tax number 3',
                'currency_code' => 'Jakarta Currency 3'
            ]
        );
        SubcontractorTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Subcontractor Tracker supply 4 · Haruto Pham Swiftforge · Swiftforge'],
            [
                'item_name' => 'Subcontractor Tracker supply 4 · Haruto Pham Swiftforge · Swiftforge',
                'last_cost' => 4431.00,
                'lead_days' => 62,
                'supply_note' => 'Subcontractor Tracker supply 4 · Haruto Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4431.00 IDR. It belongs on the Suppliers · Subcontractor Tracker book and is not reused by another application.',
                'tax_number' => 'Jakarta Tax number 4',
                'currency_code' => 'Jakarta Currency 4'
            ]
        );
        SubcontractorTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Subcontractor Tracker diary 1 · Linh Tan Swiftforge · Swiftforge'],
            [
                'location_name' => 'Subcontractor Tracker diary 1 · Linh Tan Swiftforge · Swiftforge',
                'entry_body' => 'Subcontractor Tracker diary 1 · Linh Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4370.00 IDR. It belongs on the Diary · Swiftforge book and is not reused by another application.',
                'minutes_spent' => 47,
                'cost_impact' => 4370.00,
                'public_flag' => true,
                'happened_on' => '2026-12-10'
            ]
        );
        SubcontractorTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Subcontractor Tracker diary 2 · Jiwoo Pham Swiftforge · Swiftforge'],
            [
                'location_name' => 'Subcontractor Tracker diary 2 · Jiwoo Pham Swiftforge · Swiftforge',
                'entry_body' => 'Subcontractor Tracker diary 2 · Jiwoo Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4394.00 IDR. It belongs on the Diary · Swiftforge book and is not reused by another application.',
                'minutes_spent' => 52,
                'cost_impact' => 4394.00,
                'public_flag' => false,
                'happened_on' => '2026-12-11'
            ]
        );
        SubcontractorTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Subcontractor Tracker diary 3 · An Tan Swiftforge · Swiftforge'],
            [
                'location_name' => 'Subcontractor Tracker diary 3 · An Tan Swiftforge · Swiftforge',
                'entry_body' => 'Subcontractor Tracker diary 3 · An Tan Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4418.00 IDR. It belongs on the Diary · Swiftforge book and is not reused by another application.',
                'minutes_spent' => 57,
                'cost_impact' => 4418.00,
                'public_flag' => true,
                'happened_on' => '2026-12-12'
            ]
        );
        SubcontractorTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Subcontractor Tracker diary 4 · Riku Pham Swiftforge · Swiftforge'],
            [
                'location_name' => 'Subcontractor Tracker diary 4 · Riku Pham Swiftforge · Swiftforge',
                'entry_body' => 'Subcontractor Tracker diary 4 · Riku Pham Swiftforge · Swiftforge is a construction row for Swiftforge in Jakarta, Indonesia. The amount on this row is 4442.00 IDR. It belongs on the Diary · Swiftforge book and is not reused by another application.',
                'minutes_spent' => 62,
                'cost_impact' => 4442.00,
                'public_flag' => false,
                'happened_on' => '2026-12-13'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'subcontractor-tracker-open'],
            [
                'title' => 'How Swiftforge opens Subcontractor Tracker',
                'excerpt' => 'Subcontractor Tracker is the operating desk Swiftforge uses in Jakarta for construction work: customers, stock, money, and the people on the site.',
                'body' => 'Swiftforge in Jakarta runs Subcontractor Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'subcontractor-tracker-monday'],
            [
                'title' => 'Subcontractor Tracker Monday checklist',
                'category' => 'construction',
                'body' => 'Open Subcontractor Tracker, then Money · Swiftforge, then Diary · Swiftforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
