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
                'phone' => '(704) 555-0154',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@alignoraortho.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0154',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@alignoraortho.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0154',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Alignora Orthodontics',
            'company_phone' => '(704) 555-0154',
            'company_email' => 'hello@alignoraortho.example',
            'whatsapp' => '17045550154',
            'service_area' => 'Charlotte, Concord, Matthews, Fort Mill & Metro Carolina',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Orthodontic Consult', 'sku' => 'OR-CON', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Clear Aligner Start Package', 'sku' => 'OR-ALN', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Traditional Braces Start', 'sku' => 'OR-BRC', 'category' => 'service', 'unit_cost' => 850, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Retention Kit', 'sku' => 'OR-RET', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Emergency Wire Visit', 'sku' => 'OR-EMG', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Retainer Replacement', 'sku' => 'SUP-RET', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 180, 'stock_qty' => 40],
            ['name' => 'Aligner Chewies Pack', 'sku' => 'SUP-CHW', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 200],
            ['name' => 'Habit Appliance Visit', 'sku' => 'OR-HAB', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 650, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Quinn', 'email' => 'harper@example.com', 'phone' => '(704) 555-3301', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '200 N College St'],
            ['name' => 'Miles Orth', 'email' => 'miles@queencitysmiles.com', 'phone' => '(704) 555-3310', 'company' => 'Queen City Smiles', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '50 Union St'],
            ['name' => 'Ivy Dane', 'email' => 'ops@matthewskids.org', 'phone' => '(704) 555-3399', 'company' => 'Matthews Kids Club', 'city' => 'Matthews', 'state' => 'NC', 'zip' => '28105', 'address' => '100 Trade St'],
            ['name' => 'Cole Byrne', 'email' => 'cole.byrne@example.com', 'phone' => '(803) 555-3188', 'company' => null, 'city' => 'Fort Mill', 'state' => 'SC', 'zip' => '29715', 'address' => '200 Main St'],
            ['name' => 'Jade Moss', 'email' => 'jade@southendhr.com', 'phone' => '(704) 555-3177', 'company' => 'South End HR', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1400 S Tryon'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Aligner case — Harper Quinn', 'service_type' => 'aligner', 'status' => 'scheduled', 'sq_ft' => 14, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Braces — teen Queen City', 'service_type' => 'braces', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 4800],
            ['customer' => 2, 'title' => 'Consult — Matthews sibling', 'service_type' => 'consult', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Retention — Fort Mill adult', 'service_type' => 'retention', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 350, 'final_amount' => 350],
            ['customer' => 4, 'title' => 'Emergency wire — South End', 'service_type' => 'emergency', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 85, 'final_amount' => 85],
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
                    'notes' => 'Seeded demo job for Alignora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Consult — Harper Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wire change — Queen City teen'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'adjustment',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Aligners vs Braces: Choosing With Eyes Open',
                'excerpt' => 'Compliance and bite goals matter more than Instagram ads.',
                'cover' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1200&q=80',
                'body' => "Alignora maps lifestyle and occlusion before promising tray counts.",
            ],
            [
                'title' => 'Retention Is Treatment — Not an Afterthought',
                'excerpt' => 'Teeth move after appliances come off.',
                'cover' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule retention the day braces finish so wear habits stick.",
            ],
            [
                'title' => 'What Progress Photos Tell Us Mid-Course',
                'excerpt' => 'Evidence beats memory between visits.',
                'cover' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1200&q=80',
                'body' => "Photo cadence on the chart guides refinements honestly.",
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
            ['category' => 'issues', 'title' => 'Lost retainer during travel', 'body' => "1. Schedule a replacement visit.
2. Advise temporary wear guidance.
3. Update inventory.
4. Invoice the replacement kit."],
            ['category' => 'issues', 'title' => 'Aligner tracking behind schedule', 'body' => "Review wear hours, take progress photos, and discuss refinement options."],
            ['category' => 'guides', 'title' => 'Prep for your Alignora consult', 'body' => "1. List smile goals.
2. Note sports or instruments.
3. Bring prior dental records if available.
4. Ask about retention."],
            ['category' => 'guides', 'title' => 'From consult to retention', 'body' => "Consult.
Records.
Plan.
Start.
Adjust.
Retain."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a treatment case.
3. Schedule consults and adjustments.
4. Track retainer kits.
5. Invoice payment plans.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Retainer kit stock zero but shelf has cases', 'body' => "Return unused kits from closed cases. Adjust stock after count. Re-link SKUs."],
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
