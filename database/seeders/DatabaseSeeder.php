<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VideoProductionManagerRecord;
use App\Models\VideoProductionManagerParty;
use App\Models\VideoProductionManagerCash;
use App\Models\VideoProductionManagerCrew;
use App\Models\VideoProductionManagerSupply;
use App\Models\VideoProductionManagerDiary;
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
                'name' => 'Fieldhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000858',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@video-production-manager.test'],
            [
                'name' => 'Amara Bello Fieldhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000008581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@video-production-manager.test'],
            [
                'name' => 'Chika Diallo Fieldhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000008582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldhall',
            'legal_name' => 'Fieldhall Video Production Manager',
            'tagline' => 'Video Production Manager in Nairobi',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '958 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000858',
            'company_email' => 'hello@video-production-manager.test',
            'whatsapp' => '25400000858',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'FIEL-0858',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                VideoProductionManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Video Production Manager record 1 · Amara Bello Fieldhall · Fieldhall'],
            [
                'job_title' => 'Video Production Manager record 1 · Amara Bello Fieldhall · Fieldhall',
                'booked_for' => '2026-12-22 08:15:00',
                'charge_amt' => 1942.00,
                'due_on' => '2026-12-22',
                'money_amount' => 1942.00,
                'balance_due' => 1942.00
            ]
        );
        VideoProductionManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Video Production Manager record 2 · Chika Diallo Fieldhall · Fieldhall'],
            [
                'job_title' => 'Video Production Manager record 2 · Chika Diallo Fieldhall · Fieldhall',
                'booked_for' => '2026-12-23 09:15:00',
                'charge_amt' => 1966.00,
                'due_on' => '2026-12-23',
                'money_amount' => 1966.00,
                'balance_due' => 1966.00
            ]
        );
        VideoProductionManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Video Production Manager record 3 · Kwame Bello Fieldhall · Fieldhall'],
            [
                'job_title' => 'Video Production Manager record 3 · Kwame Bello Fieldhall · Fieldhall',
                'booked_for' => '2026-12-24 10:15:00',
                'charge_amt' => 1990.00,
                'due_on' => '2026-12-24',
                'money_amount' => 1990.00,
                'balance_due' => 1990.00
            ]
        );
        VideoProductionManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Video Production Manager record 4 · Amina Diallo Fieldhall · Fieldhall'],
            [
                'job_title' => 'Video Production Manager record 4 · Amina Diallo Fieldhall · Fieldhall',
                'booked_for' => '2026-12-25 11:15:00',
                'charge_amt' => 2014.00,
                'due_on' => '2026-12-25',
                'money_amount' => 2014.00,
                'balance_due' => 2014.00
            ]
        );
        VideoProductionManagerParty::query()->updateOrCreate(
            ['account_name' => 'Video Production Manager party 1 · Jelani Bello Fieldhall · Fieldhall'],
            [
                'account_name' => 'Video Production Manager party 1 · Jelani Bello Fieldhall · Fieldhall',
                'contact_name' => 'Jelani Bello Fieldhall',
                'handler_name' => 'Jelani Bello Fieldhall',
                'tax_amount' => 1953.00,
                'condition_note' => 'Video Production Manager party 1 · Jelani Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 1953.00 KES. It belongs on the Accounts · Video Production Manager book and is not reused by another application.',
                'source_name' => 'Jelani Bello Fieldhall'
            ]
        );
        VideoProductionManagerParty::query()->updateOrCreate(
            ['account_name' => 'Video Production Manager party 2 · Zuri Diallo Fieldhall · Fieldhall'],
            [
                'account_name' => 'Video Production Manager party 2 · Zuri Diallo Fieldhall · Fieldhall',
                'contact_name' => 'Zuri Diallo Fieldhall',
                'handler_name' => 'Zuri Diallo Fieldhall',
                'tax_amount' => 1977.00,
                'condition_note' => 'Video Production Manager party 2 · Zuri Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 1977.00 KES. It belongs on the Accounts · Video Production Manager book and is not reused by another application.',
                'source_name' => 'Zuri Diallo Fieldhall'
            ]
        );
        VideoProductionManagerParty::query()->updateOrCreate(
            ['account_name' => 'Video Production Manager party 3 · Kofi Bello Fieldhall · Fieldhall'],
            [
                'account_name' => 'Video Production Manager party 3 · Kofi Bello Fieldhall · Fieldhall',
                'contact_name' => 'Kofi Bello Fieldhall',
                'handler_name' => 'Kofi Bello Fieldhall',
                'tax_amount' => 2001.00,
                'condition_note' => 'Video Production Manager party 3 · Kofi Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2001.00 KES. It belongs on the Accounts · Video Production Manager book and is not reused by another application.',
                'source_name' => 'Kofi Bello Fieldhall'
            ]
        );
        VideoProductionManagerParty::query()->updateOrCreate(
            ['account_name' => 'Video Production Manager party 4 · Ayo Diallo Fieldhall · Fieldhall'],
            [
                'account_name' => 'Video Production Manager party 4 · Ayo Diallo Fieldhall · Fieldhall',
                'contact_name' => 'Ayo Diallo Fieldhall',
                'handler_name' => 'Ayo Diallo Fieldhall',
                'tax_amount' => 2025.00,
                'condition_note' => 'Video Production Manager party 4 · Ayo Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2025.00 KES. It belongs on the Accounts · Video Production Manager book and is not reused by another application.',
                'source_name' => 'Ayo Diallo Fieldhall'
            ]
        );
        VideoProductionManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Video Production Manager cash 1 · Imani Bello Fieldhall · Fieldhall'],
            [
                'currency_code' => 'Video Production Manager cash 1 · Imani Bello Fieldhall · Fieldhall',
                'late_fee' => 1964.00,
                'approved_flag' => true,
                'due_on' => '2026-12-22',
                'tax_amount' => 1964.00,
                'chase_on' => '2026-12-22'
            ]
        );
        VideoProductionManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Video Production Manager cash 2 · Thabo Diallo Fieldhall · Fieldhall'],
            [
                'currency_code' => 'Video Production Manager cash 2 · Thabo Diallo Fieldhall · Fieldhall',
                'late_fee' => 1988.00,
                'approved_flag' => false,
                'due_on' => '2026-12-23',
                'tax_amount' => 1988.00,
                'chase_on' => '2026-12-23'
            ]
        );
        VideoProductionManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Video Production Manager cash 3 · Nia Bello Fieldhall · Fieldhall'],
            [
                'currency_code' => 'Video Production Manager cash 3 · Nia Bello Fieldhall · Fieldhall',
                'late_fee' => 2012.00,
                'approved_flag' => true,
                'due_on' => '2026-12-24',
                'tax_amount' => 2012.00,
                'chase_on' => '2026-12-24'
            ]
        );
        VideoProductionManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Video Production Manager cash 4 · Sefu Diallo Fieldhall · Fieldhall'],
            [
                'currency_code' => 'Video Production Manager cash 4 · Sefu Diallo Fieldhall · Fieldhall',
                'late_fee' => 2036.00,
                'approved_flag' => false,
                'due_on' => '2026-12-25',
                'tax_amount' => 2036.00,
                'chase_on' => '2026-12-25'
            ]
        );
        VideoProductionManagerCrew::query()->updateOrCreate(
            ['badge_code' => 'Video Production Manager crew 1 · Amara Bello Fieldhall · Fieldhall'],
            [
                'badge_code' => 'Video Production Manager crew 1 · Amara Bello Fieldhall · Fieldhall',
                'crew_note' => 'Video Production Manager crew 1 · Amara Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 1975.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'language_name' => 'Amara Bello Fieldhall',
                'hourly_rate' => 1975.00,
                'hours_week' => 50,
                'overtime_ok' => true
            ]
        );
        VideoProductionManagerCrew::query()->updateOrCreate(
            ['badge_code' => 'Video Production Manager crew 2 · Chika Diallo Fieldhall · Fieldhall'],
            [
                'badge_code' => 'Video Production Manager crew 2 · Chika Diallo Fieldhall · Fieldhall',
                'crew_note' => 'Video Production Manager crew 2 · Chika Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 1999.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'language_name' => 'Chika Diallo Fieldhall',
                'hourly_rate' => 1999.00,
                'hours_week' => 55,
                'overtime_ok' => false
            ]
        );
        VideoProductionManagerCrew::query()->updateOrCreate(
            ['badge_code' => 'Video Production Manager crew 3 · Kwame Bello Fieldhall · Fieldhall'],
            [
                'badge_code' => 'Video Production Manager crew 3 · Kwame Bello Fieldhall · Fieldhall',
                'crew_note' => 'Video Production Manager crew 3 · Kwame Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2023.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'language_name' => 'Kwame Bello Fieldhall',
                'hourly_rate' => 2023.00,
                'hours_week' => 60,
                'overtime_ok' => true
            ]
        );
        VideoProductionManagerCrew::query()->updateOrCreate(
            ['badge_code' => 'Video Production Manager crew 4 · Amina Diallo Fieldhall · Fieldhall'],
            [
                'badge_code' => 'Video Production Manager crew 4 · Amina Diallo Fieldhall · Fieldhall',
                'crew_note' => 'Video Production Manager crew 4 · Amina Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2047.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'language_name' => 'Amina Diallo Fieldhall',
                'hourly_rate' => 2047.00,
                'hours_week' => 65,
                'overtime_ok' => false
            ]
        );
        VideoProductionManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Video Production Manager supply 1 · Jelani Bello Fieldhall · Fieldhall'],
            [
                'contact_name' => 'Video Production Manager supply 1 · Jelani Bello Fieldhall · Fieldhall',
                'contract_until' => '2026-12-22',
                'last_cost' => 1986.00,
                'lead_days' => 50,
                'next_delivery' => '2026-12-22',
                'preferred' => true
            ]
        );
        VideoProductionManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Video Production Manager supply 2 · Zuri Diallo Fieldhall · Fieldhall'],
            [
                'contact_name' => 'Video Production Manager supply 2 · Zuri Diallo Fieldhall · Fieldhall',
                'contract_until' => '2026-12-23',
                'last_cost' => 2010.00,
                'lead_days' => 55,
                'next_delivery' => '2026-12-23',
                'preferred' => false
            ]
        );
        VideoProductionManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Video Production Manager supply 3 · Kofi Bello Fieldhall · Fieldhall'],
            [
                'contact_name' => 'Video Production Manager supply 3 · Kofi Bello Fieldhall · Fieldhall',
                'contract_until' => '2026-12-24',
                'last_cost' => 2034.00,
                'lead_days' => 60,
                'next_delivery' => '2026-12-24',
                'preferred' => true
            ]
        );
        VideoProductionManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Video Production Manager supply 4 · Ayo Diallo Fieldhall · Fieldhall'],
            [
                'contact_name' => 'Video Production Manager supply 4 · Ayo Diallo Fieldhall · Fieldhall',
                'contract_until' => '2026-12-25',
                'last_cost' => 2058.00,
                'lead_days' => 65,
                'next_delivery' => '2026-12-25',
                'preferred' => false
            ]
        );
        VideoProductionManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Video Production Manager diary 1 · Imani Bello Fieldhall · Fieldhall'],
            [
                'location_name' => 'Video Production Manager diary 1 · Imani Bello Fieldhall · Fieldhall',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Video Production Manager diary 1 · Imani Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 1997.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.',
                'minutes_spent' => 50,
                'cost_impact' => 1997.00,
                'diary_note' => 'Video Production Manager diary 1 · Imani Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 1997.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.'
            ]
        );
        VideoProductionManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Video Production Manager diary 2 · Thabo Diallo Fieldhall · Fieldhall'],
            [
                'location_name' => 'Video Production Manager diary 2 · Thabo Diallo Fieldhall · Fieldhall',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Video Production Manager diary 2 · Thabo Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2021.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.',
                'minutes_spent' => 55,
                'cost_impact' => 2021.00,
                'diary_note' => 'Video Production Manager diary 2 · Thabo Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2021.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.'
            ]
        );
        VideoProductionManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Video Production Manager diary 3 · Nia Bello Fieldhall · Fieldhall'],
            [
                'location_name' => 'Video Production Manager diary 3 · Nia Bello Fieldhall · Fieldhall',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Video Production Manager diary 3 · Nia Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2045.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.',
                'minutes_spent' => 60,
                'cost_impact' => 2045.00,
                'diary_note' => 'Video Production Manager diary 3 · Nia Bello Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2045.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.'
            ]
        );
        VideoProductionManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Video Production Manager diary 4 · Sefu Diallo Fieldhall · Fieldhall'],
            [
                'location_name' => 'Video Production Manager diary 4 · Sefu Diallo Fieldhall · Fieldhall',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Video Production Manager diary 4 · Sefu Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2069.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.',
                'minutes_spent' => 65,
                'cost_impact' => 2069.00,
                'diary_note' => 'Video Production Manager diary 4 · Sefu Diallo Fieldhall · Fieldhall is a local business row for Fieldhall in Nairobi, Kenya. The amount on this row is 2069.00 KES. It belongs on the Diary · Fieldhall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'video-production-manager-open'],
            [
                'title' => 'How Fieldhall opens Video Production Manager',
                'excerpt' => 'In Nairobi, Fieldhall runs Video Production Manager as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Fieldhall in Nairobi runs Video Production Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'video-production-manager-monday'],
            [
                'title' => 'Video Production Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Video Production Manager, then Money · Fieldhall, then Diary · Fieldhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
