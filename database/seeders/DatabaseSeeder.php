<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(503) 555-0173',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nourishlinelactation.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0173',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'visits@nourishlinelactation.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0173',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nourishline Lactation',
            'company_phone' => '(503) 555-0173',
            'company_email' => 'hello@nourishlinelactation.example',
            'whatsapp' => '15035550173',
            'service_area' => 'Portland, Beaverton, Gresham & Metro Oregon',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Prenatal Consult', 'sku' => 'LAC-PRE', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Home IBCLC Visit', 'sku' => 'LAC-HOME', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Weighted Feed Visit', 'sku' => 'LAC-WTF', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Pump Plan Consult', 'sku' => 'LAC-PUMP', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Telehealth Follow-Up', 'sku' => 'LAC-TELE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Visit Scale Kit', 'sku' => 'EQ-SCALE', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Flange Fit Sample Pack', 'sku' => 'SUP-FLG', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 60],
            ['name' => 'Tongue-Tie Coord Session', 'sku' => 'LAC-TIE', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 130, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Olivia Hart', 'email' => 'olivia@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1200 NW Glisan St'],
            ['name' => 'Priya Desai', 'email' => 'priya@beavertonfamily.com', 'phone' => '(503) 555-3310', 'company' => 'Beaverton Family Collective', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Emma Walsh', 'email' => 'ops@greshamparents.org', 'phone' => '(503) 555-3399', 'company' => 'Gresham Parents Network', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '200 NE Hood Ave'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia.alvarez@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '800 SE Hawthorne Blvd'],
            ['name' => 'Nora Kim', 'email' => 'nora@oregonmidwifery.com', 'phone' => '(503) 555-3177', 'company' => 'Oregon Midwifery Partners', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97201', 'address' => '100 SW Market St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Home visit — Olivia Hart', 'service_type' => 'home', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 260],
            ['customer' => 1, 'title' => 'Weighted feed — Desai', 'service_type' => 'weighted', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 190],
            ['customer' => 2, 'title' => 'Pump plan — Gresham', 'service_type' => 'pump', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'Telehealth — Sofia Alvarez', 'service_type' => 'tele', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 110, 'final_amount' => 110],
            ['customer' => 4, 'title' => 'Prenatal — Oregon Midwifery', 'service_type' => 'prenatal', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 140, 'final_amount' => 140],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Nourishline ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Home visit — Olivia Hart'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'home',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Weighted feed — Priya Desai'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'weighted',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Weighted Feed Actually Tells You',
                'excerpt' => 'Numbers calm guesswork overnight.',
                'cover' => 'https://images.unsplash.com/photo-1476703993599-003809670a39?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nourishline documents transfer so pediatric follow-ups have data, not vibes.",
            ],
            [
                'title' => 'Return-to-Work Pump Plans That Survive Real Hours',
                'excerpt' => 'Schedules should fit commuting and meetings.',
                'cover' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We build pump plans around your day instead of a generic three-hour myth.",
            ],
            [
                'title' => 'When to Book a Prenatal Lactation Consult',
                'excerpt' => 'Early plans reduce first-week panic.',
                'cover' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prenatal visits cover latch basics and red flags before the baby arrives.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Painful latch after first home visit', 'body' => "1. Review positioning notes on the visit.
2. Try the adjustments provided.
3. Message Nourishline if pain persists.
4. Book a follow-up if needed."],
            ['category' => 'issues', 'title' => 'Pump output dropping at work', 'body' => "Check flange fit notes, confirm session timing on the pump plan, and schedule a telehealth tweak."],
            ['category' => 'guides', 'title' => 'Prep for a home IBCLC visit', 'body' => "1. Have a recent feed window ready.
2. Note diaper counts.
3. Bring pump parts if relevant.
4. Clear a comfortable seating area."],
            ['category' => 'guides', 'title' => 'From prenatal to first follow-up', 'body' => "Prenatal.
Home visit.
Weighted feed.
Plan update.
Telehealth check.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families/clients.
2. Create a visit case.
3. Schedule home routes.
4. Track scale kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Home route running late', 'body' => "Notify the next family, update appointment times, and log travel notes on the case."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
