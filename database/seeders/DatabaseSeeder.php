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
                'phone' => '(412) 555-4403',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tradehavenvoc.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(412) 555-4403',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shops@tradehavenvoc.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(412) 555-4403',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tradehaven Vocational High',
            'company_phone' => '(412) 555-4403',
            'company_email' => 'hello@tradehavenvoc.example',
            'whatsapp' => '14125554403',
            'service_area' => 'Pittsburgh, Allegheny County, Monroeville, McKeesport & Steel Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Vocational Enrollment', 'sku' => 'THV-ENR', 'category' => 'service', 'unit_cost' => 46, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Shop Safety Certification', 'sku' => 'THV-SAF', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Trade Pathway Lab Fee (semester)', 'sku' => 'THV-LAB', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Apprenticeship Intake Processing', 'sku' => 'THV-APP', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Job Placement Coaching Block', 'sku' => 'THV-PLC', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Industry Showcase Family Pass', 'sku' => 'THV-IND', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Welding PPE Starter Kit', 'sku' => 'THV-PPE', 'category' => 'supplies', 'unit_cost' => 68, 'unit_price' => 0, 'stock_qty' => 95],
            ['name' => 'Tool Checkout Deposit Card', 'sku' => 'THV-TOL', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 220],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brennan', 'email' => 'ava.brennan@example.com', 'phone' => '(412) 555-5011', 'company' => null, 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15212', 'address' => '2200 Penn Ave'],
            ['name' => 'Mon Valley Trades Guild', 'email' => 'guild@monvalleytrades.example', 'phone' => '(412) 555-5020', 'company' => 'Mon Valley Trades Guild', 'city' => 'McKeesport', 'state' => 'PA', 'zip' => '15132', 'address' => '500 Walnut St'],
            ['name' => 'Diego Santos', 'email' => 'diego.santos@example.com', 'phone' => '(412) 555-5099', 'company' => null, 'city' => 'Monroeville', 'state' => 'PA', 'zip' => '15146', 'address' => '4000 William Penn Hwy'],
            ['name' => 'Allegheny Shop Boosters', 'email' => 'boosters@alleghenyshops.example', 'phone' => '(412) 555-5088', 'company' => 'Allegheny Shop Boosters', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15206', 'address' => '7100 Frankstown Ave'],
            ['name' => 'Steel Valley Employers Co-op', 'email' => 'coop@steelvalleyemp.example', 'phone' => '(412) 555-5077', 'company' => 'Steel Valley Employers Co-op', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15222', 'address' => '333 Grant St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Shop tour — Brennan', 'service_type' => 'tours', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Welding pathway — Trades Guild', 'service_type' => 'trades', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 5760],
            ['customer' => 2, 'title' => 'Apprentice intake — Steel Valley Co-op', 'service_type' => 'apprentice', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 1140],
            ['customer' => 3, 'title' => 'Safety cert — Santos culinary', 'service_type' => 'safety', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Industry showcase — Shop Boosters', 'service_type' => 'industry', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 200, 'final_amount' => 200],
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
                    'notes' => 'Seeded demo job for Tradehaven ERP.',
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
            ['title' => 'Shop tour — Ava Brennan'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Placement coaching — Diego Santos'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'coaching',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Shop Tours Should Include PPE Checkout',
                'excerpt' => 'Families need to see safety workflow before enrollment.',
                'cover' => 'https://images.unsplash.com/photo-1531482617180-e2c3d7e6571c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tradehaven tours demonstrate tool cards and PPE stations on the live ERP demo.",
            ],
            [
                'title' => 'Apprenticeship Hours Belong Next to Grades',
                'excerpt' => 'Employers ask for competency proof, not just GPA.',
                'cover' => 'https://images.unsplash.com/photo-1513828382602-9c02b1d5b1b6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Placement dashboards surface shop rubrics beside attendance automatically.",
            ],
            [
                'title' => 'Industry Showcases Need Real Slot Counts',
                'excerpt' => 'Vague hiring fairs waste student commute time.',
                'cover' => 'https://images.unsplash.com/photo-1503387766188-27898008f825?auto=format&fit=crop&w=1200&q=80',
                'body' => "Showcase pages publish apprenticeship counts employers confirm weekly.",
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
            ['category' => 'issues', 'title' => 'Student failed PPE check before lab', 'body' => "1. Reissue kit size.
2. Log safety briefing.
3. Reschedule lab slot.
4. Notify guardian."],
            ['category' => 'issues', 'title' => 'Tool deposit card not returned', 'body' => "Mark card lost; invoice deposit; issue replacement barcode."],
            ['category' => 'guides', 'title' => 'First shop semester checklist', 'body' => "1. Complete shop tour.
2. Pass safety cert.
3. Select trade pathway.
4. Register for showcase.
5. Meet placement coach."],
            ['category' => 'guides', 'title' => 'Starting an apprenticeship', 'body' => "Intake form.
Employer match.
Contract upload.
Hour bank opened.
Mentor intro scheduled."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students and guardians.
2. Assign shop pathways.
3. Schedule tours and coaching.
4. Track PPE and tool cards.
5. Invoice lab fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: shops, apprenticeships, inventory, invoices.
Staff: safety and showcase updates."],
            ['category' => 'troubleshoot', 'title' => 'Welding PPE kit low stock', 'body' => "Pause new checkouts; reorder vendor; notify shop leads."],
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
    }
}
