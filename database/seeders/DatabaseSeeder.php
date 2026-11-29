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
                'phone' => '(214) 555-0185',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@roadcrestcdl.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0185',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'yard@roadcrestcdl.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0185',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Roadcrest CDL Academy',
            'company_phone' => '(214) 555-0185',
            'company_email' => 'hello@roadcrestcdl.example',
            'whatsapp' => '12145550185',
            'service_area' => 'Dallas, Fort Worth, Arlington, Mesquite & North Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'CDL Permit Prep Course', 'sku' => 'CDL-PERM', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 399, 'stock_qty' => 999],
            ['name' => 'Class A Full Program', 'sku' => 'CDL-FULL', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 5490, 'stock_qty' => 999],
            ['name' => 'Range Skills Block', 'sku' => 'CDL-RNG', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 1290, 'stock_qty' => 999],
            ['name' => 'Road Hours Pack (10)', 'sku' => 'CDL-RD10', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1450, 'stock_qty' => 999],
            ['name' => 'DOT Physical Coord', 'sku' => 'CDL-DOT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Pre-Trip Card Deck', 'sku' => 'SUP-PRE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'High-Vis Vest Pack', 'sku' => 'SUP-VEST', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Refresher Road Day', 'sku' => 'CDL-REF', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 450, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Andre Willis', 'email' => 'andre.willis@example.com', 'phone' => '(214) 555-3301', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75211', 'address' => '2500 W Davis'],
            ['name' => 'Keisha Moore', 'email' => 'keisha@fwfleethire.example', 'phone' => '(817) 555-3310', 'company' => 'FW Fleet Hire', 'city' => 'Fort Worth', 'state' => 'TX', 'zip' => '76102', 'address' => '100 Throckmorton'],
            ['name' => 'Miguel Santos', 'email' => 'ops@arlingtonlogistics.example', 'phone' => '(817) 555-3399', 'company' => 'Arlington Logistics', 'city' => 'Arlington', 'state' => 'TX', 'zip' => '76010', 'address' => '700 E Abram'],
            ['name' => 'Dana Nguyen', 'email' => 'dana.nguyen@example.com', 'phone' => '(972) 555-3188', 'company' => null, 'city' => 'Mesquite', 'state' => 'TX', 'zip' => '75150', 'address' => '1500 N Galloway'],
            ['name' => 'Chris Porter', 'email' => 'chris@northtexascarriers.example', 'phone' => '(214) 555-3177', 'company' => 'North Texas Carriers', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75220', 'address' => '9900 Harry Hines'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Permit prep — Willis', 'service_type' => 'permit', 'status' => 'scheduled', 'sq_ft' => 20, 'quoted_amount' => 399],
            ['customer' => 1, 'title' => 'Full Class A — FW Fleet Hire cohort', 'service_type' => 'road', 'status' => 'in_progress', 'sq_ft' => 160, 'quoted_amount' => 21960],
            ['customer' => 2, 'title' => 'Range block — Arlington Logistics', 'service_type' => 'range', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 5160],
            ['customer' => 3, 'title' => 'Road hours — Nguyen', 'service_type' => 'road', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 1450, 'final_amount' => 1450],
            ['customer' => 4, 'title' => 'Refresher — North Texas Carriers', 'service_type' => 'refresher', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 1800, 'final_amount' => 1780],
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
                    'notes' => 'Seeded demo job for Roadcrest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Intake — Andre Willis permit'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Range block — FW Fleet Hire'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'range',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Permit First Still Wins in DFW',
                'excerpt' => 'Range seats are expensive when knowledge is shaky.',
                'cover' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Roadcrest opens yard time after permit readiness so North Texas trainees waste fewer tractor hours.",
            ],
            [
                'title' => 'Backing Checklists Employers Actually Ask For',
                'excerpt' => 'Straight-line and alley-dock notes matter.',
                'cover' => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Range jobs store sign-offs that placement coaches can show carriers.",
            ],
            [
                'title' => 'ELD Habits Start in Training',
                'excerpt' => 'Logging discipline is a hire skill.',
                'cover' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1200&q=80',
                'body' => "Road hours include ELD-aware coaching so day-one fleets are not surprises.",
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
            ['category' => 'issues', 'title' => 'Trainee fails alley dock repeatedly', 'body' => "1. Reset cones.
2. Slow setup walk.
3. Shorten practice goals.
4. Log mirror habits on the range note."],
            ['category' => 'issues', 'title' => 'DOT physical date missing before road test', 'body' => "Pause road-test booking; coordinate physical; update enrollment dates."],
            ['category' => 'guides', 'title' => 'First week CDL checklist', 'body' => "1. Permit study plan.
2. DOT paperwork.
3. PPE/vest fit.
4. Yard orientation."],
            ['category' => 'guides', 'title' => 'From permit to road test', 'body' => "Permit.
Range skills.
Road hours.
Physical clear.
Test day.
Placement coach."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add trainees.
2. Create training jobs.
3. Schedule range/road.
4. Track trucks/PPE.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trainees, fleet inventory, invoices, scheduling.
Staff: yard/road appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Tractor unavailable but scheduled', 'body' => "Check assignment board. Move trainee to open unit. Update job notes and notify instructor."],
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
