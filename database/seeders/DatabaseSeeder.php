<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogEducationRecord;
use App\Models\AuditLogEducationParty;
use App\Models\AuditLogEducationCash;
use App\Models\AuditLogEducationCrew;
use App\Models\AuditLogEducationSupply;
use App\Models\AuditLogEducationDiary;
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
                'name' => 'Juniperroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000386',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-education.test'],
            [
                'name' => 'Elena Rossi Juniperroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000003861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-education.test'],
            [
                'name' => 'Jonas Berg Juniperroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000003862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperroom',
            'legal_name' => 'Juniperroom Audit Log Education',
            'tagline' => 'Audit Log Education in Lisbon',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '486 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000386',
            'company_email' => 'hello@audit-log-education.test',
            'whatsapp' => '35100000386',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'JUNI-0386',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Audit Log Education record 1 · Elena Rossi Juniperroom · Juniperroom'],
            [
                'student_code' => 'Audit Log Education record 1 · Elena Rossi Juniperroom · Juniperroom',
                'course_name' => 'Elena Rossi Juniperroom',
                'session_on' => '2026-12-09',
                'reference_code' => 'Lisbon Reference 1',
                'due_on' => '2026-12-09',
                'sequence_no' => 28
            ]
        );
        AuditLogEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Audit Log Education record 2 · Jonas Berg Juniperroom · Juniperroom'],
            [
                'student_code' => 'Audit Log Education record 2 · Jonas Berg Juniperroom · Juniperroom',
                'course_name' => 'Jonas Berg Juniperroom',
                'session_on' => '2026-12-10',
                'reference_code' => 'Lisbon Reference 2',
                'due_on' => '2026-12-10',
                'sequence_no' => 33
            ]
        );
        AuditLogEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Audit Log Education record 3 · Ines Rossi Juniperroom · Juniperroom'],
            [
                'student_code' => 'Audit Log Education record 3 · Ines Rossi Juniperroom · Juniperroom',
                'course_name' => 'Ines Rossi Juniperroom',
                'session_on' => '2026-12-11',
                'reference_code' => 'Lisbon Reference 3',
                'due_on' => '2026-12-11',
                'sequence_no' => 38
            ]
        );
        AuditLogEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Audit Log Education record 4 · Hugo Berg Juniperroom · Juniperroom'],
            [
                'student_code' => 'Audit Log Education record 4 · Hugo Berg Juniperroom · Juniperroom',
                'course_name' => 'Hugo Berg Juniperroom',
                'session_on' => '2026-12-12',
                'reference_code' => 'Lisbon Reference 4',
                'due_on' => '2026-12-12',
                'sequence_no' => 43
            ]
        );
        AuditLogEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Audit Log Education party 1 · Greta Rossi Juniperroom · Juniperroom'],
            [
                'learner_name' => 'Audit Log Education party 1 · Greta Rossi Juniperroom · Juniperroom',
                'guardian_name' => 'Greta Rossi Juniperroom',
                'attendance_pct' => 28,
                'active_student' => true,
                'location_name' => 'Greta Rossi Juniperroom',
                'tax_amount' => 2585.00
            ]
        );
        AuditLogEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Audit Log Education party 2 · Luca Berg Juniperroom · Juniperroom'],
            [
                'learner_name' => 'Audit Log Education party 2 · Luca Berg Juniperroom · Juniperroom',
                'guardian_name' => 'Luca Berg Juniperroom',
                'attendance_pct' => 33,
                'active_student' => false,
                'location_name' => 'Luca Berg Juniperroom',
                'tax_amount' => 2609.00
            ]
        );
        AuditLogEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Audit Log Education party 3 · Freya Rossi Juniperroom · Juniperroom'],
            [
                'learner_name' => 'Audit Log Education party 3 · Freya Rossi Juniperroom · Juniperroom',
                'guardian_name' => 'Freya Rossi Juniperroom',
                'attendance_pct' => 38,
                'active_student' => true,
                'location_name' => 'Freya Rossi Juniperroom',
                'tax_amount' => 2633.00
            ]
        );
        AuditLogEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Audit Log Education party 4 · Mateo Berg Juniperroom · Juniperroom'],
            [
                'learner_name' => 'Audit Log Education party 4 · Mateo Berg Juniperroom · Juniperroom',
                'guardian_name' => 'Mateo Berg Juniperroom',
                'attendance_pct' => 43,
                'active_student' => false,
                'location_name' => 'Mateo Berg Juniperroom',
                'tax_amount' => 2657.00
            ]
        );
        AuditLogEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Audit Log Education cash 1 · Clara Rossi Juniperroom · Juniperroom'],
            [
                'reference_code' => 'Audit Log Education cash 1 · Clara Rossi Juniperroom · Juniperroom',
                'receipt_sent' => true,
                'currency_code' => 'Lisbon Currency 1',
                'late_fee' => 2596.00,
                'due_on' => '2026-12-09',
                'tax_amount' => 2596.00
            ]
        );
        AuditLogEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Audit Log Education cash 2 · Soren Berg Juniperroom · Juniperroom'],
            [
                'reference_code' => 'Audit Log Education cash 2 · Soren Berg Juniperroom · Juniperroom',
                'receipt_sent' => false,
                'currency_code' => 'Lisbon Currency 2',
                'late_fee' => 2620.00,
                'due_on' => '2026-12-10',
                'tax_amount' => 2620.00
            ]
        );
        AuditLogEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Audit Log Education cash 3 · Petra Rossi Juniperroom · Juniperroom'],
            [
                'reference_code' => 'Audit Log Education cash 3 · Petra Rossi Juniperroom · Juniperroom',
                'receipt_sent' => true,
                'currency_code' => 'Lisbon Currency 3',
                'late_fee' => 2644.00,
                'due_on' => '2026-12-11',
                'tax_amount' => 2644.00
            ]
        );
        AuditLogEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Audit Log Education cash 4 · Nolan Berg Juniperroom · Juniperroom'],
            [
                'reference_code' => 'Audit Log Education cash 4 · Nolan Berg Juniperroom · Juniperroom',
                'receipt_sent' => false,
                'currency_code' => 'Lisbon Currency 4',
                'late_fee' => 2668.00,
                'due_on' => '2026-12-12',
                'tax_amount' => 2668.00
            ]
        );
        AuditLogEducationCrew::query()->updateOrCreate(
            ['skill_name' => 'Audit Log Education crew 1 · Elena Rossi Juniperroom · Juniperroom'],
            [
                'skill_name' => 'Audit Log Education crew 1 · Elena Rossi Juniperroom · Juniperroom',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Rossi Juniperroom',
                'language_name' => 'Elena Rossi Juniperroom',
                'hourly_rate' => 2607.00,
                'hours_week' => 28
            ]
        );
        AuditLogEducationCrew::query()->updateOrCreate(
            ['skill_name' => 'Audit Log Education crew 2 · Jonas Berg Juniperroom · Juniperroom'],
            [
                'skill_name' => 'Audit Log Education crew 2 · Jonas Berg Juniperroom · Juniperroom',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Berg Juniperroom',
                'language_name' => 'Jonas Berg Juniperroom',
                'hourly_rate' => 2631.00,
                'hours_week' => 33
            ]
        );
        AuditLogEducationCrew::query()->updateOrCreate(
            ['skill_name' => 'Audit Log Education crew 3 · Ines Rossi Juniperroom · Juniperroom'],
            [
                'skill_name' => 'Audit Log Education crew 3 · Ines Rossi Juniperroom · Juniperroom',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Rossi Juniperroom',
                'language_name' => 'Ines Rossi Juniperroom',
                'hourly_rate' => 2655.00,
                'hours_week' => 38
            ]
        );
        AuditLogEducationCrew::query()->updateOrCreate(
            ['skill_name' => 'Audit Log Education crew 4 · Hugo Berg Juniperroom · Juniperroom'],
            [
                'skill_name' => 'Audit Log Education crew 4 · Hugo Berg Juniperroom · Juniperroom',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Berg Juniperroom',
                'language_name' => 'Hugo Berg Juniperroom',
                'hourly_rate' => 2679.00,
                'hours_week' => 43
            ]
        );
        AuditLogEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Audit Log Education supply 1 · Greta Rossi Juniperroom · Juniperroom'],
            [
                'warehouse_name' => 'Audit Log Education supply 1 · Greta Rossi Juniperroom · Juniperroom',
                'supply_note' => 'Audit Log Education supply 1 · Greta Rossi Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2618.00 EUR. It belongs on the Suppliers · Audit Log Education book and is not reused by another application.',
                'tax_number' => 'Lisbon Tax number 1',
                'pack_qty' => 28,
                'min_order' => 28,
                'contract_until' => '2026-12-09'
            ]
        );
        AuditLogEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Audit Log Education supply 2 · Luca Berg Juniperroom · Juniperroom'],
            [
                'warehouse_name' => 'Audit Log Education supply 2 · Luca Berg Juniperroom · Juniperroom',
                'supply_note' => 'Audit Log Education supply 2 · Luca Berg Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2642.00 EUR. It belongs on the Suppliers · Audit Log Education book and is not reused by another application.',
                'tax_number' => 'Lisbon Tax number 2',
                'pack_qty' => 33,
                'min_order' => 33,
                'contract_until' => '2026-12-10'
            ]
        );
        AuditLogEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Audit Log Education supply 3 · Freya Rossi Juniperroom · Juniperroom'],
            [
                'warehouse_name' => 'Audit Log Education supply 3 · Freya Rossi Juniperroom · Juniperroom',
                'supply_note' => 'Audit Log Education supply 3 · Freya Rossi Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2666.00 EUR. It belongs on the Suppliers · Audit Log Education book and is not reused by another application.',
                'tax_number' => 'Lisbon Tax number 3',
                'pack_qty' => 38,
                'min_order' => 38,
                'contract_until' => '2026-12-11'
            ]
        );
        AuditLogEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Audit Log Education supply 4 · Mateo Berg Juniperroom · Juniperroom'],
            [
                'warehouse_name' => 'Audit Log Education supply 4 · Mateo Berg Juniperroom · Juniperroom',
                'supply_note' => 'Audit Log Education supply 4 · Mateo Berg Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2690.00 EUR. It belongs on the Suppliers · Audit Log Education book and is not reused by another application.',
                'tax_number' => 'Lisbon Tax number 4',
                'pack_qty' => 43,
                'min_order' => 43,
                'contract_until' => '2026-12-12'
            ]
        );
        AuditLogEducationDiary::query()->updateOrCreate(
            ['location_name' => 'Audit Log Education diary 1 · Clara Rossi Juniperroom · Juniperroom'],
            [
                'location_name' => 'Audit Log Education diary 1 · Clara Rossi Juniperroom · Juniperroom',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Audit Log Education diary 1 · Clara Rossi Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2629.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.',
                'witness_name' => 'Clara Rossi Juniperroom',
                'cost_impact' => 2629.00,
                'diary_note' => 'Audit Log Education diary 1 · Clara Rossi Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2629.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.'
            ]
        );
        AuditLogEducationDiary::query()->updateOrCreate(
            ['location_name' => 'Audit Log Education diary 2 · Soren Berg Juniperroom · Juniperroom'],
            [
                'location_name' => 'Audit Log Education diary 2 · Soren Berg Juniperroom · Juniperroom',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Audit Log Education diary 2 · Soren Berg Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2653.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.',
                'witness_name' => 'Soren Berg Juniperroom',
                'cost_impact' => 2653.00,
                'diary_note' => 'Audit Log Education diary 2 · Soren Berg Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2653.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.'
            ]
        );
        AuditLogEducationDiary::query()->updateOrCreate(
            ['location_name' => 'Audit Log Education diary 3 · Petra Rossi Juniperroom · Juniperroom'],
            [
                'location_name' => 'Audit Log Education diary 3 · Petra Rossi Juniperroom · Juniperroom',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Audit Log Education diary 3 · Petra Rossi Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2677.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.',
                'witness_name' => 'Petra Rossi Juniperroom',
                'cost_impact' => 2677.00,
                'diary_note' => 'Audit Log Education diary 3 · Petra Rossi Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2677.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.'
            ]
        );
        AuditLogEducationDiary::query()->updateOrCreate(
            ['location_name' => 'Audit Log Education diary 4 · Nolan Berg Juniperroom · Juniperroom'],
            [
                'location_name' => 'Audit Log Education diary 4 · Nolan Berg Juniperroom · Juniperroom',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Audit Log Education diary 4 · Nolan Berg Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2701.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.',
                'witness_name' => 'Nolan Berg Juniperroom',
                'cost_impact' => 2701.00,
                'diary_note' => 'Audit Log Education diary 4 · Nolan Berg Juniperroom · Juniperroom is a education row for Juniperroom in Lisbon, Portugal. The amount on this row is 2701.00 EUR. It belongs on the Diary · Juniperroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-education-open'],
            [
                'title' => 'How Juniperroom opens Audit Log Education',
                'excerpt' => 'In Lisbon, Juniperroom runs Audit Log Education as the daily book of the campus, from the first quote to the paid invoice.',
                'body' => 'Juniperroom in Lisbon runs Audit Log Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-education-monday'],
            [
                'title' => 'Audit Log Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Audit Log Education, then Money · Juniperroom, then Diary · Juniperroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
