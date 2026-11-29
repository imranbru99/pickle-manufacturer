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
                'phone' => '(517) 555-0184',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brinecroftfoods.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(517) 555-0184',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'production@brinecroftfoods.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(517) 555-0184',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brinecroft Foods',
            'company_phone' => '(517) 555-0184',
            'company_email' => 'hello@brinecroftfoods.example',
            'whatsapp' => '15175550184',
            'service_area' => 'Lansing, Ann Arbor, Grand Rapids, Detroit metro wholesale & Mid-Michigan markets',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Dill Spear Case (12)', 'sku' => 'PKL-DILL-12', 'category' => 'product', 'unit_cost' => 18.0, 'unit_price' => 42.0, 'stock_qty' => 220],
            ['name' => 'Bread & Butter Case (12)', 'sku' => 'PKL-BB-12', 'category' => 'product', 'unit_cost' => 16.0, 'unit_price' => 38.0, 'stock_qty' => 180],
            ['name' => 'Kraut Jar Case (12)', 'sku' => 'PKL-KR-12', 'category' => 'product', 'unit_cost' => 14.0, 'unit_price' => 36.0, 'stock_qty' => 150],
            ['name' => 'Private Label Setup', 'sku' => 'PKL-PL-SET', 'category' => 'service', 'unit_cost' => 120.0, 'unit_price' => 450.0, 'stock_qty' => 999],
            ['name' => 'Wholesale Mixed Pallet', 'sku' => 'PKL-PLT', 'category' => 'service', 'unit_cost' => 280.0, 'unit_price' => 890.0, 'stock_qty' => 999],
            ['name' => 'Buyer Tasting Kit', 'sku' => 'PKL-TASTE', 'category' => 'product', 'unit_cost' => 8.0, 'unit_price' => 24.0, 'stock_qty' => 90],
            ['name' => 'Jar & Lid Pack', 'sku' => 'SUP-JAR', 'category' => 'supplies', 'unit_cost' => 22.0, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Brine Spice Kit', 'sku' => 'SUP-BRINE', 'category' => 'supplies', 'unit_cost' => 9.0, 'unit_price' => 0, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(517) 555-3301', 'company' => null, 'city' => 'Lansing', 'state' => 'MI', 'zip' => '48933', 'address' => '200 N Capitol Ave'],
            ['name' => 'Dev Patel', 'email' => 'dev@annarbordeli.com', 'phone' => '(517) 555-3310', 'company' => 'Ann Arbor Deli Co', 'city' => 'Ann Arbor', 'state' => 'MI', 'zip' => '48104', 'address' => '310 Main St'],
            ['name' => 'Casey Bloom', 'email' => 'ops@grmarkets.example', 'phone' => '(517) 555-3399', 'company' => 'Grand Rapids Markets', 'city' => 'Grand Rapids', 'state' => 'MI', 'zip' => '49503', 'address' => '50 Pearl St'],
            ['name' => 'Ivy Chen', 'email' => 'ivy.chen@example.com', 'phone' => '(517) 555-3188', 'company' => null, 'city' => 'East Lansing', 'state' => 'MI', 'zip' => '48823', 'address' => '1400 Abbot Rd'],
            ['name' => 'Marcus Reed', 'email' => 'marcus@detroitpantry.co', 'phone' => '(517) 555-3177', 'company' => 'Detroit Pantry Co', 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48226', 'address' => '1001 Woodward Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Dill case restock — Hale market', 'service_type' => 'dill', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 1008],
            ['customer' => 1, 'title' => 'Private label — Ann Arbor Deli', 'service_type' => 'private_label', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 5400],
            ['customer' => 2, 'title' => 'Kraut wholesale — GR Markets', 'service_type' => 'kraut', 'status' => 'quoted', 'sq_ft' => 48, 'quoted_amount' => 1728],
            ['customer' => 3, 'title' => 'Tasting kit — Detroit Pantry', 'service_type' => 'tasting', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 240, 'final_amount' => 240],
            ['customer' => 4, 'title' => 'Mixed pallet — East Lansing', 'service_type' => 'wholesale', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 890, 'final_amount' => 890],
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
                    'notes' => 'Seeded demo job for Brinecroft ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Private label tasting — Ann Arbor'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'private_label',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Dock load — GR Markets'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Lot Codes Matter on Pickle Jars',
                'excerpt' => 'Retailers need more than a pretty label.',
                'cover' => 'https://images.unsplash.com/photo-1600628421055-4d30de868b8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brinecroft stamps brine lot, seal date, and cucumber grade so cooler stock stays traceable.",
            ],
            [
                'title' => 'Keeping Spears Crisp Through Delivery',
                'excerpt' => 'Texture dies when brine chemistry drifts.',
                'cover' => 'https://images.unsplash.com/photo-1589927986089-35812388d1f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log salinity and pack temperatures so Mid-Michigan routes arrive crunchy, not soft.",
            ],
            [
                'title' => 'Private Label Without Kitchen Chaos',
                'excerpt' => 'Reserved kettle time beats last-minute co-packs.',
                'cover' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Private-label jobs lock recipes and label proofs before production day.",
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
            ['category' => 'issues', 'title' => 'Jar seals failing spot checks', 'body' => "1. Quarantine the lot.
2. Re-check lid torque logs.
3. Inspect glass lots.
4. Document hold in ERP."],
            ['category' => 'issues', 'title' => 'Retailer reports soft spears', 'body' => "Review brine salinity and transit temps for that lot code; offer swap if QC confirms."],
            ['category' => 'guides', 'title' => 'Ordering wholesale pickle cases', 'body' => "1. Pick SKU mix.
2. Confirm dock hours.
3. Share cooler capacity.
4. Lock route date."],
            ['category' => 'guides', 'title' => 'From brine kettle to dock', 'body' => "Batch ticket.
Brine.
Pack.
Seal.
Label.
Stage cases.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a lot/order.
3. Schedule production and dock loads.
4. Track jars and spice kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: lots, inventory, invoices, scheduling.
Staff: kitchen and dock updates."],
            ['category' => 'troubleshoot', 'title' => 'Jar pack stock zero mid-week', 'body' => "Return unused packs from completed lots. Adjust after delivery. Check open jobs holding supplies."],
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
