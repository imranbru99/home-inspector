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
                'phone' => '(704) 555-0315',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sightline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0315',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@sightline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0315',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sightline Home Inspect',
            'company_phone' => '(704) 555-0315',
            'company_email' => 'hello@sightline.example',
            'whatsapp' => '17045550315',
            'service_area' => 'Charlotte, Concord, Gastonia, Rock Hill & Metro Carolina',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pre-Purchase Inspection', 'sku' => 'INSP-PRE-1', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 425, 'stock_qty' => 999],
            ['name' => 'New-Build Phase Check', 'sku' => 'INSP-NB-1', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Warranty Inspection', 'sku' => 'INSP-WAR-1', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 375, 'stock_qty' => 999],
            ['name' => 'Rental Turnover Report', 'sku' => 'INSP-REN-1', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Re-Inspection Visit', 'sku' => 'INSP-RE-1', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Moisture Meter Kit', 'sku' => 'EQ-MOI-1', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Infrared Camera Day', 'sku' => 'EQ-IR-1', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 4],
            ['name' => 'Report Print Pack', 'sku' => 'SUP-RPT-1', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 15, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Brooks', 'email' => 'hannah@queenrealty.example', 'phone' => '(704) 555-8801', 'company' => 'Queen City Realty', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '200 S Tryon'],
            ['name' => 'Omar Haddad', 'email' => 'omar.haddad@example.com', 'phone' => '(704) 555-8810', 'company' => null, 'city' => 'Concord', 'state' => 'NC', 'zip' => '28027', 'address' => '65 Cabarrus Ave'],
            ['name' => 'Julia Meyers', 'email' => 'julia@gastonbuilders.example', 'phone' => '(704) 555-8899', 'company' => 'Gaston Builders', 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '150 S York St'],
            ['name' => 'Chris Patton', 'email' => 'chris.patton@example.com', 'phone' => '(803) 555-8188', 'company' => null, 'city' => 'Rock Hill', 'state' => 'SC', 'zip' => '29730', 'address' => '130 E Main St'],
            ['name' => 'Zoe Tran', 'email' => 'zoe@metropm.example', 'phone' => '(704) 555-8177', 'company' => 'Metro Property Mgmt', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28205', 'address' => '1401 Central Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pre-purchase — Queen City listing', 'service_type' => 'prepurchase', 'status' => 'scheduled', 'sq_ft' => 2400, 'quoted_amount' => 425],
            ['customer' => 1, 'title' => 'New-build phase — Haddad', 'service_type' => 'newbuild', 'status' => 'in_progress', 'sq_ft' => 2800, 'quoted_amount' => 350],
            ['customer' => 2, 'title' => 'Warranty walk — Gaston Builders', 'service_type' => 'warranty', 'status' => 'quoted', 'sq_ft' => 2600, 'quoted_amount' => 375],
            ['customer' => 3, 'title' => 'Rental turnover — Patton', 'service_type' => 'rental', 'status' => 'completed', 'sq_ft' => 1400, 'quoted_amount' => 225, 'final_amount' => 225],
            ['customer' => 4, 'title' => 'Re-inspect HVAC fix — Metro PM', 'service_type' => 'reinspect', 'status' => 'invoiced', 'sq_ft' => 2200, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Sightline ERP.',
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
            ['title' => 'Inspection — Queen City listing'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Phase walk — Haddad new build'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'phase',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Read a Photo-Tagged Report',
                'excerpt' => 'Start with severity, then rooms.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sightline groups Charlotte findings so buyers know what to negotiate first.",
            ],
            [
                'title' => 'New-Construction Phase Checks Matter',
                'excerpt' => 'Drywall hides a lot.',
                'cover' => 'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pre-drywall walks catch framing and rough-in issues early.",
            ],
            [
                'title' => 'When a Re-Inspection Is Worth It',
                'excerpt' => 'Verify, do not assume.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "We reference original finding numbers so repairs are not vague.",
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
            ['category' => 'issues', 'title' => 'Buyer cannot open attic hatch', 'body' => "1. Note access limit.
2. Photo hatch.
3. Recommend specialist if needed.
4. Log limitation in report."],
            ['category' => 'issues', 'title' => 'Agent needs faster report', 'body' => "Confirm delivery SLA, prioritize summary, send full PDF when complete."],
            ['category' => 'guides', 'title' => 'Client prep before inspection', 'body' => "1. Utilities on.
2. Pets secured.
3. Attic access clear.
4. Seller disclosures ready."],
            ['category' => 'guides', 'title' => 'From booking to re-inspect', 'body' => "Book.
Confirm access.
Inspect.
Report.
Negotiate.
Re-inspect if needed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an inspection job.
3. Schedule the visit.
4. Track equipment kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Calendar double-booked', 'body' => "Check appointment overlap, move one visit, notify agent and client."],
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
