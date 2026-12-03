<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MedicalHistoryRecord;
use App\Models\MedicalHistoryParty;
use App\Models\MedicalHistoryCash;
use App\Models\MedicalHistoryCrew;
use App\Models\MedicalHistorySupply;
use App\Models\MedicalHistoryDiary;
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
                'name' => 'Nimbusyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000290',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@medical-history.test'],
            [
                'name' => 'Elena Horvat Nimbusyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000002901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@medical-history.test'],
            [
                'name' => 'Jonas Silva Nimbusyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000002902',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusyard',
            'legal_name' => 'Nimbusyard Medical History',
            'tagline' => 'Medical History in Dublin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '390 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000290',
            'company_email' => 'hello@medical-history.test',
            'whatsapp' => '35300000290',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'NIMB-0290',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MedicalHistoryRecord::query()->updateOrCreate(
            ['chart_no' => 'Medical History record 1 · Elena Horvat Nimbusyard · Nimbusyard'],
            [
                'chart_no' => 'Medical History record 1 · Elena Horvat Nimbusyard · Nimbusyard',
                'clinician_name' => 'Elena Horvat Nimbusyard',
                'fee_amount' => 750.00,
                'clinical_note' => 'Medical History record 1 · Elena Horvat Nimbusyard · Nimbusyard is a healthcare row for Nimbusyard in Dublin, Ireland. The amount on this row is 750.00 EUR. It belongs on the Medical History book and is not reused by another application.',
                'window_start' => '2026-12-21 08:15:00',
                'approved_flag' => true
            ]
        );
        MedicalHistoryRecord::query()->updateOrCreate(
            ['chart_no' => 'Medical History record 2 · Jonas Silva Nimbusyard · Nimbusyard'],
            [
                'chart_no' => 'Medical History record 2 · Jonas Silva Nimbusyard · Nimbusyard',
                'clinician_name' => 'Jonas Silva Nimbusyard',
                'fee_amount' => 774.00,
                'clinical_note' => 'Medical History record 2 · Jonas Silva Nimbusyard · Nimbusyard is a healthcare row for Nimbusyard in Dublin, Ireland. The amount on this row is 774.00 EUR. It belongs on the Medical History book and is not reused by another application.',
                'window_start' => '2026-12-22 09:15:00',
                'approved_flag' => false
            ]
        );
        MedicalHistoryRecord::query()->updateOrCreate(
            ['chart_no' => 'Medical History record 3 · Ines Horvat Nimbusyard · Nimbusyard'],
            [
                'chart_no' => 'Medical History record 3 · Ines Horvat Nimbusyard · Nimbusyard',
                'clinician_name' => 'Ines Horvat Nimbusyard',
                'fee_amount' => 798.00,
                'clinical_note' => 'Medical History record 3 · Ines Horvat Nimbusyard · Nimbusyard is a healthcare row for Nimbusyard in Dublin, Ireland. The amount on this row is 798.00 EUR. It belongs on the Medical History book and is not reused by another application.',
                'window_start' => '2026-12-23 10:15:00',
                'approved_flag' => true
            ]
        );
        MedicalHistoryRecord::query()->updateOrCreate(
            ['chart_no' => 'Medical History record 4 · Hugo Silva Nimbusyard · Nimbusyard'],
            [
                'chart_no' => 'Medical History record 4 · Hugo Silva Nimbusyard · Nimbusyard',
                'clinician_name' => 'Hugo Silva Nimbusyard',
                'fee_amount' => 822.00,
                'clinical_note' => 'Medical History record 4 · Hugo Silva Nimbusyard · Nimbusyard is a healthcare row for Nimbusyard in Dublin, Ireland. The amount on this row is 822.00 EUR. It belongs on the Medical History book and is not reused by another application.',
                'window_start' => '2026-12-24 11:15:00',
                'approved_flag' => false
            ]
        );
        MedicalHistoryParty::query()->updateOrCreate(
            ['patient_name' => 'Medical History party 1 · Greta Horvat Nimbusyard · Nimbusyard'],
            [
                'patient_name' => 'Medical History party 1 · Greta Horvat Nimbusyard · Nimbusyard',
                'chart_no' => 'Dublin Chart 1',
                'visit_count' => 22,
                'balance_due' => 761.00,
                'account_name' => 'Greta Horvat Nimbusyard',
                'contact_name' => 'Greta Horvat Nimbusyard'
            ]
        );
        MedicalHistoryParty::query()->updateOrCreate(
            ['patient_name' => 'Medical History party 2 · Luca Silva Nimbusyard · Nimbusyard'],
            [
                'patient_name' => 'Medical History party 2 · Luca Silva Nimbusyard · Nimbusyard',
                'chart_no' => 'Dublin Chart 2',
                'visit_count' => 27,
                'balance_due' => 785.00,
                'account_name' => 'Luca Silva Nimbusyard',
                'contact_name' => 'Luca Silva Nimbusyard'
            ]
        );
        MedicalHistoryParty::query()->updateOrCreate(
            ['patient_name' => 'Medical History party 3 · Freya Horvat Nimbusyard · Nimbusyard'],
            [
                'patient_name' => 'Medical History party 3 · Freya Horvat Nimbusyard · Nimbusyard',
                'chart_no' => 'Dublin Chart 3',
                'visit_count' => 32,
                'balance_due' => 809.00,
                'account_name' => 'Freya Horvat Nimbusyard',
                'contact_name' => 'Freya Horvat Nimbusyard'
            ]
        );
        MedicalHistoryParty::query()->updateOrCreate(
            ['patient_name' => 'Medical History party 4 · Mateo Silva Nimbusyard · Nimbusyard'],
            [
                'patient_name' => 'Medical History party 4 · Mateo Silva Nimbusyard · Nimbusyard',
                'chart_no' => 'Dublin Chart 4',
                'visit_count' => 37,
                'balance_due' => 833.00,
                'account_name' => 'Mateo Silva Nimbusyard',
                'contact_name' => 'Mateo Silva Nimbusyard'
            ]
        );
        MedicalHistoryCash::query()->updateOrCreate(
            ['reference_code' => 'Medical History cash 1 · Clara Horvat Nimbusyard · Nimbusyard'],
            [
                'reference_code' => 'Medical History cash 1 · Clara Horvat Nimbusyard · Nimbusyard',
                'approved_flag' => true,
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'tax_amount' => 772.00,
                'paid_amount' => 772.00
            ]
        );
        MedicalHistoryCash::query()->updateOrCreate(
            ['reference_code' => 'Medical History cash 2 · Soren Silva Nimbusyard · Nimbusyard'],
            [
                'reference_code' => 'Medical History cash 2 · Soren Silva Nimbusyard · Nimbusyard',
                'approved_flag' => false,
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'tax_amount' => 796.00,
                'paid_amount' => 796.00
            ]
        );
        MedicalHistoryCash::query()->updateOrCreate(
            ['reference_code' => 'Medical History cash 3 · Petra Horvat Nimbusyard · Nimbusyard'],
            [
                'reference_code' => 'Medical History cash 3 · Petra Horvat Nimbusyard · Nimbusyard',
                'approved_flag' => true,
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'tax_amount' => 820.00,
                'paid_amount' => 820.00
            ]
        );
        MedicalHistoryCash::query()->updateOrCreate(
            ['reference_code' => 'Medical History cash 4 · Nolan Silva Nimbusyard · Nimbusyard'],
            [
                'reference_code' => 'Medical History cash 4 · Nolan Silva Nimbusyard · Nimbusyard',
                'approved_flag' => false,
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 844.00,
                'paid_amount' => 844.00
            ]
        );
        MedicalHistoryCrew::query()->updateOrCreate(
            ['emergency_name' => 'Medical History crew 1 · Elena Horvat Nimbusyard · Nimbusyard'],
            [
                'emergency_name' => 'Medical History crew 1 · Elena Horvat Nimbusyard · Nimbusyard',
                'shift_name' => 'open',
                'hourly_rate' => 783.00,
                'hours_week' => 22,
                'active_crew' => true,
                'review_on' => '2026-12-21'
            ]
        );
        MedicalHistoryCrew::query()->updateOrCreate(
            ['emergency_name' => 'Medical History crew 2 · Jonas Silva Nimbusyard · Nimbusyard'],
            [
                'emergency_name' => 'Medical History crew 2 · Jonas Silva Nimbusyard · Nimbusyard',
                'shift_name' => 'mid',
                'hourly_rate' => 807.00,
                'hours_week' => 27,
                'active_crew' => false,
                'review_on' => '2026-12-22'
            ]
        );
        MedicalHistoryCrew::query()->updateOrCreate(
            ['emergency_name' => 'Medical History crew 3 · Ines Horvat Nimbusyard · Nimbusyard'],
            [
                'emergency_name' => 'Medical History crew 3 · Ines Horvat Nimbusyard · Nimbusyard',
                'shift_name' => 'close',
                'hourly_rate' => 831.00,
                'hours_week' => 32,
                'active_crew' => true,
                'review_on' => '2026-12-23'
            ]
        );
        MedicalHistoryCrew::query()->updateOrCreate(
            ['emergency_name' => 'Medical History crew 4 · Hugo Silva Nimbusyard · Nimbusyard'],
            [
                'emergency_name' => 'Medical History crew 4 · Hugo Silva Nimbusyard · Nimbusyard',
                'shift_name' => 'night',
                'hourly_rate' => 855.00,
                'hours_week' => 37,
                'active_crew' => false,
                'review_on' => '2026-12-24'
            ]
        );
        MedicalHistorySupply::query()->updateOrCreate(
            ['sku_code' => 'Medical History supply 1 · Greta Horvat Nimbusyard · Nimbusyard'],
            [
                'sku_code' => 'Medical History supply 1 · Greta Horvat Nimbusyard · Nimbusyard',
                'pack_qty' => 22,
                'contact_name' => 'Greta Horvat Nimbusyard',
                'min_order' => 22,
                'quality_ok' => true,
                'tax_number' => 'Dublin Tax number 1'
            ]
        );
        MedicalHistorySupply::query()->updateOrCreate(
            ['sku_code' => 'Medical History supply 2 · Luca Silva Nimbusyard · Nimbusyard'],
            [
                'sku_code' => 'Medical History supply 2 · Luca Silva Nimbusyard · Nimbusyard',
                'pack_qty' => 27,
                'contact_name' => 'Luca Silva Nimbusyard',
                'min_order' => 27,
                'quality_ok' => false,
                'tax_number' => 'Dublin Tax number 2'
            ]
        );
        MedicalHistorySupply::query()->updateOrCreate(
            ['sku_code' => 'Medical History supply 3 · Freya Horvat Nimbusyard · Nimbusyard'],
            [
                'sku_code' => 'Medical History supply 3 · Freya Horvat Nimbusyard · Nimbusyard',
                'pack_qty' => 32,
                'contact_name' => 'Freya Horvat Nimbusyard',
                'min_order' => 32,
                'quality_ok' => true,
                'tax_number' => 'Dublin Tax number 3'
            ]
        );
        MedicalHistorySupply::query()->updateOrCreate(
            ['sku_code' => 'Medical History supply 4 · Mateo Silva Nimbusyard · Nimbusyard'],
            [
                'sku_code' => 'Medical History supply 4 · Mateo Silva Nimbusyard · Nimbusyard',
                'pack_qty' => 37,
                'contact_name' => 'Mateo Silva Nimbusyard',
                'min_order' => 37,
                'quality_ok' => false,
                'tax_number' => 'Dublin Tax number 4'
            ]
        );
        MedicalHistoryDiary::query()->updateOrCreate(
            ['location_name' => 'Medical History diary 1 · Clara Horvat Nimbusyard · Nimbusyard'],
            [
                'location_name' => 'Medical History diary 1 · Clara Horvat Nimbusyard · Nimbusyard',
                'follow_up_on' => '2026-12-21',
                'severity' => 'info',
                'witness_name' => 'Clara Horvat Nimbusyard',
                'next_step' => 'Dublin Next step 1',
                'happened_at' => '2026-12-21 08:15:00'
            ]
        );
        MedicalHistoryDiary::query()->updateOrCreate(
            ['location_name' => 'Medical History diary 2 · Soren Silva Nimbusyard · Nimbusyard'],
            [
                'location_name' => 'Medical History diary 2 · Soren Silva Nimbusyard · Nimbusyard',
                'follow_up_on' => '2026-12-22',
                'severity' => 'watch',
                'witness_name' => 'Soren Silva Nimbusyard',
                'next_step' => 'Dublin Next step 2',
                'happened_at' => '2026-12-22 09:15:00'
            ]
        );
        MedicalHistoryDiary::query()->updateOrCreate(
            ['location_name' => 'Medical History diary 3 · Petra Horvat Nimbusyard · Nimbusyard'],
            [
                'location_name' => 'Medical History diary 3 · Petra Horvat Nimbusyard · Nimbusyard',
                'follow_up_on' => '2026-12-23',
                'severity' => 'act',
                'witness_name' => 'Petra Horvat Nimbusyard',
                'next_step' => 'Dublin Next step 3',
                'happened_at' => '2026-12-23 10:15:00'
            ]
        );
        MedicalHistoryDiary::query()->updateOrCreate(
            ['location_name' => 'Medical History diary 4 · Nolan Silva Nimbusyard · Nimbusyard'],
            [
                'location_name' => 'Medical History diary 4 · Nolan Silva Nimbusyard · Nimbusyard',
                'follow_up_on' => '2026-12-24',
                'severity' => 'stop',
                'witness_name' => 'Nolan Silva Nimbusyard',
                'next_step' => 'Dublin Next step 4',
                'happened_at' => '2026-12-24 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'medical-history-open'],
            [
                'title' => 'How Nimbusyard opens Medical History',
                'excerpt' => 'In Dublin, Nimbusyard runs Medical History as the daily book of the clinic, from the first quote to the paid invoice.',
                'body' => 'Nimbusyard in Dublin runs Medical History from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'medical-history-monday'],
            [
                'title' => 'Medical History Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Medical History, then Money · Nimbusyard, then Diary · Nimbusyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
