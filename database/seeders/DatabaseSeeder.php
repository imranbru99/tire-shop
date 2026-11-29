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
                'phone' => '(313) 555-0195',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@treadforge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(313) 555-0195',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bays@treadforge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(313) 555-0195',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Treadforge Tire Co',
            'company_phone' => '(313) 555-0195',
            'company_email' => 'hello@treadforge.example',
            'whatsapp' => '13135550195',
            'service_area' => 'Detroit, Dearborn, Warren, Royal Oak & Metro Detroit',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'All-Season 225/65R17', 'sku' => 'TR-AS-22565', 'category' => 'tires', 'unit_cost' => 95, 'unit_price' => 165, 'stock_qty' => 40],
            ['name' => 'Winter 215/55R17', 'sku' => 'TR-WIN-21555', 'category' => 'tires', 'unit_cost' => 110, 'unit_price' => 185, 'stock_qty' => 28],
            ['name' => 'TPMS Sensor Universal', 'sku' => 'TR-TPMS-U', 'category' => 'sensors', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 50],
            ['name' => 'Valve Stem Kit Box', 'sku' => 'TR-VALVE-BX', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 60],
            ['name' => 'Wheel Weight Stick-On Box', 'sku' => 'TR-WGT-BX', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 40, 'stock_qty' => 45],
            ['name' => 'Alignment Labor Hour', 'sku' => 'SVC-TR-ALN', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Mount & Balance Per Tire', 'sku' => 'SVC-TR-MB', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Seasonal Swap Per Set', 'sku' => 'SVC-TR-SWAP', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 80, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Marcus Webb', 'email' => 'marcus.webb@example.com', 'phone' => '(313) 555-5501', 'company' => null, 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48210', 'address' => '7800 Michigan Ave'],
            ['name' => 'Tina Kowalski', 'email' => 'tina@dearbornfleet.example', 'phone' => '(313) 555-5510', 'company' => 'Dearborn Fleet Ops', 'city' => 'Dearborn', 'state' => 'MI', 'zip' => '48126', 'address' => '22000 Michigan Ave'],
            ['name' => 'Andre Lewis', 'email' => 'andre@warrenlogistics.example', 'phone' => '(586) 555-5599', 'company' => 'Warren Logistics', 'city' => 'Warren', 'state' => 'MI', 'zip' => '48089', 'address' => '28000 Van Dyke Ave'],
            ['name' => 'Helen Park', 'email' => 'helen.park@example.com', 'phone' => '(248) 555-5588', 'company' => null, 'city' => 'Royal Oak', 'state' => 'MI', 'zip' => '48067', 'address' => '300 W 4th St'],
            ['name' => 'Jamal Reed', 'email' => 'jamal@motownrentals.example', 'phone' => '(313) 555-5577', 'company' => 'Motown Rentals', 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48226', 'address' => '1001 Woodward Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '4x all-season mount — Webb SUV', 'service_type' => 'sale', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Fleet mounts — Dearborn 6 vans', 'service_type' => 'fleet', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 3600],
            ['customer' => 2, 'title' => 'Alignment — Park Civic', 'service_type' => 'align', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 110],
            ['customer' => 3, 'title' => 'Winter swap — Lewis F-150', 'service_type' => 'swap', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 80, 'final_amount' => 80],
            ['customer' => 4, 'title' => 'TPMS sensors — Rental sedan', 'service_type' => 'tpms', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 320, 'final_amount' => 320],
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
                    'notes' => 'Seeded demo job for Treadforge ERP.',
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
            ['title' => 'Mount bay — Webb SUV'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'mount',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Alignment — Park Civic'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'align',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Size First, Upsell Second',
                'excerpt' => 'Fitment beats shelf leftovers.',
                'cover' => 'https://images.unsplash.com/photo-1558618047-f4b511bdf0e6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Treadforge confirms OEM size and load rating before quoting.",
            ],
            [
                'title' => 'Torque Specs Belong on the RO',
                'excerpt' => 'Lugs are not guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1578844251758-2f71daec7b73?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log ft-lbs and re-torque reminders when required.",
            ],
            [
                'title' => 'Winter Swaps Need Labels',
                'excerpt' => 'Sets get lost without tags.',
                'cover' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Storage notes and reinstall torque live on the seasonal job.",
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
            ['category' => 'issues', 'title' => 'Vibration after new tires', 'body' => "1. Re-balance.
2. Check road-force if available.
3. Inspect bent wheel.
4. Update RO notes."],
            ['category' => 'issues', 'title' => 'TPMS light after mount', 'body' => "Verify sensor IDs, reprogram, confirm pressures, road test."],
            ['category' => 'guides', 'title' => 'Driver prep for tire day', 'body' => "1. Share size preference.
2. Note TPMS warnings.
3. Arrive with clear trunk for swaps.
4. Approve alignment if printout is out."],
            ['category' => 'guides', 'title' => 'From quote to roll-out', 'body' => "Fitment.
Quote.
Pull stock.
Mount.
Balance.
Align.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a tire job.
3. Schedule bays.
4. Track sizes and TPMS.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: bay notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero 225/65R17 but rack has stock', 'body' => "Return unused mounts on completed jobs. Adjust after count. Check open sales holding SKUs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
