<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoiceTransportRecord;
use App\Models\InvoiceTransportParty;
use App\Models\InvoiceTransportCash;
use App\Models\InvoiceTransportCrew;
use App\Models\InvoiceTransportSupply;
use App\Models\InvoiceTransportDiary;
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
                'name' => 'Riverline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000461',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-transport.test'],
            [
                'name' => 'Amina Rahman Riverline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000004611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-transport.test'],
            [
                'name' => 'Yusuf Khan Riverline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000004612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverline',
            'legal_name' => 'Riverline Invoice Transport',
            'tagline' => 'Invoice Transport in Dhaka',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '561 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000461',
            'company_email' => 'hello@invoice-transport.test',
            'whatsapp' => '88000000461',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'RIVE-0461',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoiceTransportRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Transport record 1 · Amina Rahman Riverline · Riverline'],
            [
                'invoice_no' => 'Invoice Transport record 1 · Amina Rahman Riverline · Riverline',
                'bill_to' => 'Dhaka Bill to 1',
                'due_on' => '2026-12-03',
                'reference_code' => 'Dhaka Reference 1',
                'money_amount' => 3999.00,
                'handler_name' => 'Amina Rahman Riverline'
            ]
        );
        InvoiceTransportRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Transport record 2 · Yusuf Khan Riverline · Riverline'],
            [
                'invoice_no' => 'Invoice Transport record 2 · Yusuf Khan Riverline · Riverline',
                'bill_to' => 'Dhaka Bill to 2',
                'due_on' => '2026-12-04',
                'reference_code' => 'Dhaka Reference 2',
                'money_amount' => 4023.00,
                'handler_name' => 'Yusuf Khan Riverline'
            ]
        );
        InvoiceTransportRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Transport record 3 · Noor Rahman Riverline · Riverline'],
            [
                'invoice_no' => 'Invoice Transport record 3 · Noor Rahman Riverline · Riverline',
                'bill_to' => 'Dhaka Bill to 3',
                'due_on' => '2026-12-05',
                'reference_code' => 'Dhaka Reference 3',
                'money_amount' => 4047.00,
                'handler_name' => 'Noor Rahman Riverline'
            ]
        );
        InvoiceTransportRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Transport record 4 · Farid Khan Riverline · Riverline'],
            [
                'invoice_no' => 'Invoice Transport record 4 · Farid Khan Riverline · Riverline',
                'bill_to' => 'Dhaka Bill to 4',
                'due_on' => '2026-12-06',
                'reference_code' => 'Dhaka Reference 4',
                'money_amount' => 4071.00,
                'handler_name' => 'Farid Khan Riverline'
            ]
        );
        InvoiceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Transport party 1 · Hana Rahman Riverline · Riverline'],
            [
                'account_name' => 'Invoice Transport party 1 · Hana Rahman Riverline · Riverline',
                'contact_name' => 'Hana Rahman Riverline',
                'credit_ok' => true,
                'reference_code' => 'Dhaka Reference 1',
                'window_start' => '2026-12-03 08:15:00',
                'window_end' => '2026-12-03 08:15:00'
            ]
        );
        InvoiceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Transport party 2 · Imran Khan Riverline · Riverline'],
            [
                'account_name' => 'Invoice Transport party 2 · Imran Khan Riverline · Riverline',
                'contact_name' => 'Imran Khan Riverline',
                'credit_ok' => false,
                'reference_code' => 'Dhaka Reference 2',
                'window_start' => '2026-12-04 09:15:00',
                'window_end' => '2026-12-04 09:15:00'
            ]
        );
        InvoiceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Transport party 3 · Sadia Rahman Riverline · Riverline'],
            [
                'account_name' => 'Invoice Transport party 3 · Sadia Rahman Riverline · Riverline',
                'contact_name' => 'Sadia Rahman Riverline',
                'credit_ok' => true,
                'reference_code' => 'Dhaka Reference 3',
                'window_start' => '2026-12-05 10:15:00',
                'window_end' => '2026-12-05 10:15:00'
            ]
        );
        InvoiceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Transport party 4 · Rahim Khan Riverline · Riverline'],
            [
                'account_name' => 'Invoice Transport party 4 · Rahim Khan Riverline · Riverline',
                'contact_name' => 'Rahim Khan Riverline',
                'credit_ok' => false,
                'reference_code' => 'Dhaka Reference 4',
                'window_start' => '2026-12-06 11:15:00',
                'window_end' => '2026-12-06 11:15:00'
            ]
        );
        InvoiceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Transport cash 1 · Lamia Rahman Riverline · Riverline'],
            [
                'money_title' => 'Invoice Transport cash 1 · Lamia Rahman Riverline · Riverline',
                'payer_name' => 'Lamia Rahman Riverline',
                'issued_on' => '2026-12-03',
                'net_amount' => 4021.00,
                'tax_amount' => 4021.00,
                'approved_flag' => true
            ]
        );
        InvoiceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Transport cash 2 · Kabir Khan Riverline · Riverline'],
            [
                'money_title' => 'Invoice Transport cash 2 · Kabir Khan Riverline · Riverline',
                'payer_name' => 'Kabir Khan Riverline',
                'issued_on' => '2026-12-04',
                'net_amount' => 4045.00,
                'tax_amount' => 4045.00,
                'approved_flag' => false
            ]
        );
        InvoiceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Transport cash 3 · Nusrat Rahman Riverline · Riverline'],
            [
                'money_title' => 'Invoice Transport cash 3 · Nusrat Rahman Riverline · Riverline',
                'payer_name' => 'Nusrat Rahman Riverline',
                'issued_on' => '2026-12-05',
                'net_amount' => 4069.00,
                'tax_amount' => 4069.00,
                'approved_flag' => true
            ]
        );
        InvoiceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Transport cash 4 · Tariq Khan Riverline · Riverline'],
            [
                'money_title' => 'Invoice Transport cash 4 · Tariq Khan Riverline · Riverline',
                'payer_name' => 'Tariq Khan Riverline',
                'issued_on' => '2026-12-06',
                'net_amount' => 4093.00,
                'tax_amount' => 4093.00,
                'approved_flag' => false
            ]
        );
        InvoiceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Transport crew 1 · Amina Rahman Riverline · Riverline'],
            [
                'crew_name' => 'Invoice Transport crew 1 · Amina Rahman Riverline · Riverline',
                'role_title' => 'Dhaka Role title 1',
                'shift_name' => 'open',
                'active_crew' => true,
                'station_name' => 'Amina Rahman Riverline',
                'badge_code' => 'Dhaka Badge 1'
            ]
        );
        InvoiceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Transport crew 2 · Yusuf Khan Riverline · Riverline'],
            [
                'crew_name' => 'Invoice Transport crew 2 · Yusuf Khan Riverline · Riverline',
                'role_title' => 'Dhaka Role title 2',
                'shift_name' => 'mid',
                'active_crew' => false,
                'station_name' => 'Yusuf Khan Riverline',
                'badge_code' => 'Dhaka Badge 2'
            ]
        );
        InvoiceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Transport crew 3 · Noor Rahman Riverline · Riverline'],
            [
                'crew_name' => 'Invoice Transport crew 3 · Noor Rahman Riverline · Riverline',
                'role_title' => 'Dhaka Role title 3',
                'shift_name' => 'close',
                'active_crew' => true,
                'station_name' => 'Noor Rahman Riverline',
                'badge_code' => 'Dhaka Badge 3'
            ]
        );
        InvoiceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Transport crew 4 · Farid Khan Riverline · Riverline'],
            [
                'crew_name' => 'Invoice Transport crew 4 · Farid Khan Riverline · Riverline',
                'role_title' => 'Dhaka Role title 4',
                'shift_name' => 'night',
                'active_crew' => false,
                'station_name' => 'Farid Khan Riverline',
                'badge_code' => 'Dhaka Badge 4'
            ]
        );
        InvoiceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Transport supply 1 · Hana Rahman Riverline · Riverline'],
            [
                'supplier_name' => 'Invoice Transport supply 1 · Hana Rahman Riverline · Riverline',
                'item_name' => 'Hana Rahman Riverline',
                'pack_qty' => 13,
                'last_cost' => 4043.00,
                'warehouse_name' => 'Hana Rahman Riverline',
                'tax_number' => 'Dhaka Tax number 1'
            ]
        );
        InvoiceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Transport supply 2 · Imran Khan Riverline · Riverline'],
            [
                'supplier_name' => 'Invoice Transport supply 2 · Imran Khan Riverline · Riverline',
                'item_name' => 'Imran Khan Riverline',
                'pack_qty' => 18,
                'last_cost' => 4067.00,
                'warehouse_name' => 'Imran Khan Riverline',
                'tax_number' => 'Dhaka Tax number 2'
            ]
        );
        InvoiceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Transport supply 3 · Sadia Rahman Riverline · Riverline'],
            [
                'supplier_name' => 'Invoice Transport supply 3 · Sadia Rahman Riverline · Riverline',
                'item_name' => 'Sadia Rahman Riverline',
                'pack_qty' => 23,
                'last_cost' => 4091.00,
                'warehouse_name' => 'Sadia Rahman Riverline',
                'tax_number' => 'Dhaka Tax number 3'
            ]
        );
        InvoiceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Transport supply 4 · Rahim Khan Riverline · Riverline'],
            [
                'supplier_name' => 'Invoice Transport supply 4 · Rahim Khan Riverline · Riverline',
                'item_name' => 'Rahim Khan Riverline',
                'pack_qty' => 28,
                'last_cost' => 4115.00,
                'warehouse_name' => 'Rahim Khan Riverline',
                'tax_number' => 'Dhaka Tax number 4'
            ]
        );
        InvoiceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Transport diary 1 · Lamia Rahman Riverline · Riverline'],
            [
                'entry_title' => 'Invoice Transport diary 1 · Lamia Rahman Riverline · Riverline',
                'happened_on' => '2026-12-03',
                'owner_name' => 'Lamia Rahman Riverline',
                'severity' => 'info',
                'cost_impact' => 4054.00,
                'diary_note' => 'Invoice Transport diary 1 · Lamia Rahman Riverline · Riverline is a transport row for Riverline in Dhaka, Bangladesh. The amount on this row is 4054.00 BDT. It belongs on the Diary · Riverline book and is not reused by another application.'
            ]
        );
        InvoiceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Transport diary 2 · Kabir Khan Riverline · Riverline'],
            [
                'entry_title' => 'Invoice Transport diary 2 · Kabir Khan Riverline · Riverline',
                'happened_on' => '2026-12-04',
                'owner_name' => 'Kabir Khan Riverline',
                'severity' => 'watch',
                'cost_impact' => 4078.00,
                'diary_note' => 'Invoice Transport diary 2 · Kabir Khan Riverline · Riverline is a transport row for Riverline in Dhaka, Bangladesh. The amount on this row is 4078.00 BDT. It belongs on the Diary · Riverline book and is not reused by another application.'
            ]
        );
        InvoiceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Transport diary 3 · Nusrat Rahman Riverline · Riverline'],
            [
                'entry_title' => 'Invoice Transport diary 3 · Nusrat Rahman Riverline · Riverline',
                'happened_on' => '2026-12-05',
                'owner_name' => 'Nusrat Rahman Riverline',
                'severity' => 'act',
                'cost_impact' => 4102.00,
                'diary_note' => 'Invoice Transport diary 3 · Nusrat Rahman Riverline · Riverline is a transport row for Riverline in Dhaka, Bangladesh. The amount on this row is 4102.00 BDT. It belongs on the Diary · Riverline book and is not reused by another application.'
            ]
        );
        InvoiceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Transport diary 4 · Tariq Khan Riverline · Riverline'],
            [
                'entry_title' => 'Invoice Transport diary 4 · Tariq Khan Riverline · Riverline',
                'happened_on' => '2026-12-06',
                'owner_name' => 'Tariq Khan Riverline',
                'severity' => 'stop',
                'cost_impact' => 4126.00,
                'diary_note' => 'Invoice Transport diary 4 · Tariq Khan Riverline · Riverline is a transport row for Riverline in Dhaka, Bangladesh. The amount on this row is 4126.00 BDT. It belongs on the Diary · Riverline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-transport-open'],
            [
                'title' => 'How Riverline opens Invoice Transport',
                'excerpt' => 'Open Riverline when the fleet in Dhaka needs Invoice Transport handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Riverline in Dhaka runs Invoice Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-transport-monday'],
            [
                'title' => 'Invoice Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Invoice Transport, then Money · Riverline, then Diary · Riverline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
