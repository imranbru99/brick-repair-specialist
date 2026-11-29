<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Job;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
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

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Keycourse Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(215) 555-0100',
            ]
        );
        $admin->assignRole('admin');

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@keycoursebrick.com'],
            [
                'name' => 'Elena Vargas',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(215) 555-0101',
            ]
        );
        $manager->assignRole('manager');

        $staff = User::query()->updateOrCreate(
            ['email' => 'crew@keycoursebrick.com'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(215) 555-0102',
            ]
        );
        $staff->assignRole('staff');

        $images = config('brand.images');

        $services = [
            [
                'name' => 'Historic Tuckpointing',
                'slug' => 'historic-tuckpointing',
                'tagline' => 'Joint repair matched to your brick’s original craft.',
                'summary' => 'Full-elevation and selective tuckpointing with lime-aware mortar blends for Philly facades.',
                'body' => "Keycourse grind-outs deteriorated joints to proper depth, packs pigmented mortar matched on-site, and tools profiles that honor Flemish and common bond streetscapes.\n\nIdeal for row homes showing washout after freeze-thaw seasons. We protect soft brick from overly hard Portland-only patches that crack and trap moisture.\n\nIncludes sample boards, sidewalk protection, and a 3-year workmanship warranty on completed elevations.",
                'image_url' => $images['service_tuckpoint'],
                'starting_price' => 2800,
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Chimney Rebuild & Caps',
                'slug' => 'chimney-rebuild-caps',
                'tagline' => 'Stable stacks, sound flashing, weather-ready crowns.',
                'summary' => 'Partial and full chimney rebuilds with crowns, caps, and roof flashing coordinated with your roofer.',
                'body' => "Spalled brick, leaning stacks, and failed crowns send water into party walls. Keycourse rebuilds chimney structures, installs poured or precast crowns, and seals the roof intersection so Mid-Atlantic storms stay outside.\n\nGreat for South Philly and Chestnut Hill homes where soft brick and historic flues need careful matching—not a generic rebuild kit.",
                'image_url' => $images['service_chimney'],
                'starting_price' => 5200,
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Facade & Spalling Repair',
                'slug' => 'facade-spalling-repair',
                'tagline' => 'Replace failed brick, fix lintels, restore street-facing elevations.',
                'summary' => 'Selective brick replacement, lintel repair, and multi-story facade restoration.',
                'body' => "When face brick spalls or lintels rust and crack the course above openings, we replace units with matched salvage or custom brick, correct moisture paths, and re-point surrounding joints.\n\nScaffolding and boom plans are included for tight Philadelphia streets. Annual visual check recommendations keep warranties meaningful.",
                'image_url' => $images['service_facade'],
                'starting_price' => 4500,
                'sort_order' => 3,
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        Post::query()->updateOrCreate(['slug' => 'when-to-tuckpoint-philadelphia-row-home'], [
            'title' => 'When to Tuckpoint a Philadelphia Row Home',
            'excerpt' => 'Washout, hairline cracks, and freeze-thaw cues that mean joints need work.',
            'body' => "If mortar sands away under a fingernail, joints are recessed more than ¼\", or you see damp interior plaster near exterior walls after storms, tuckpointing is overdue.\n\nKeycourse starts with a moisture-path check—gutters, sills, and flashing—so new joints are not fighting the same water load. Soft historic brick needs lime-aware mixes; hard modern patches often fail within a few winters.",
            'cover_image' => $images['blog1'],
            'category' => 'maintenance',
            'author_name' => 'Elena Vargas',
            'published_at' => now()->subDays(12),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'matching-mortar-color-historic-brick'], [
            'title' => 'Matching Mortar Color on Historic Brick',
            'excerpt' => 'Sample boards, pigments, and why hardness matters as much as hue.',
            'body' => "Color match without hardness match is a short-lived repair. We blend pigments against dry and damp sample boards on your elevation, then verify compressive character so joints flex with seasonal movement.\n\nExpect a short curing window before final wash-down—rushing the look often means darker joints than intended once fully dry.",
            'cover_image' => $images['blog2'],
            'category' => 'craft',
            'author_name' => 'Keycourse Team',
            'published_at' => now()->subDays(5),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'chimney-rebuild-what-to-expect'], [
            'title' => 'What to Expect During a Chimney Rebuild',
            'excerpt' => 'Scaffold, brick match, crown, and flashing—day by day.',
            'body' => "Most residential chimney rebuilds clear in 2–5 site days after brick matching and access planning. Day one often covers tear-down and staging. Next comes rebuild and crown form. Final day is flashing coordination, cap install, and cleanup. Keycourse keeps sidewalks protected and neighbors informed on dense Philly blocks.",
            'cover_image' => $images['blog3'],
            'category' => 'process',
            'author_name' => 'Marcus Hale',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        $kb = [
            [
                'title' => 'Mortar joints washing out after rain',
                'slug' => 'mortar-joints-washing-out',
                'category' => 'common_issues',
                'summary' => 'Soft mortar, missing gutters, and hard patches that fail.',
                'body' => "Washout usually means water is saturating soft joints or a previous hard patch cracked and let water behind the face. Keycourse checks gutters, sills, and flashings first, then grind-outs and re-points with a mix suited to the brick hardness.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Chimney brick spalling near the crown',
                'slug' => 'chimney-brick-spalling',
                'category' => 'common_issues',
                'summary' => 'Freeze-thaw and failed crowns drive water into courses.',
                'body' => "Spalling near the top of a stack often traces to a cracked crown or missing cap. We rebuild affected courses, pour or set a new crown with drip edge, and add a cap so water sheds away from the flue.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Step-by-step: Keycourse masonry process',
                'slug' => 'step-by-step-keycourse-process',
                'category' => 'guides',
                'summary' => 'From assessment to warranty walkthrough.',
                'body' => "1. On-site masonry assessment & photos\n2. Mortar/brick matching samples\n3. Permit & scaffolding plan if needed\n4. Grind-out, rebuild, and tuckpoint\n5. Cleanup & waterproof detailing\n6. Warranty walkthrough",
                'sort_order' => 1,
            ],
            [
                'title' => 'Homeowner prep checklist for scaffold week',
                'slug' => 'homeowner-prep-scaffold-week',
                'category' => 'guides',
                'summary' => 'Clear access and protect interiors.',
                'body' => "Move cars from scaffold drop zones, unlock alley gates, secure pets, cover nearby plantings, and confirm someone 18+ can approve sample boards before grind day starts.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Admin manual: logging a new masonry job',
                'slug' => 'admin-manual-new-job',
                'category' => 'admin_manual',
                'summary' => 'ERP steps for managers.',
                'body' => "1. Create or select Customer\n2. Add Job with status Estimate\n3. Schedule Appointment (masonry assessment)\n4. After approval, move Job to Scheduled and assign lead mason\n5. Create Invoice draft when materials are ordered\n6. Record Payments as deposits clear",
                'sort_order' => 1,
            ],
            [
                'title' => 'Admin manual: mortar & brick inventory cues',
                'slug' => 'admin-manual-inventory',
                'category' => 'admin_manual',
                'summary' => 'Keep Type N, lime blend, and caps stocked.',
                'body' => "Check Products weekly. Reorder when stock_qty falls below 8 for Type N bags or 6 for chimney caps. Tag matched salvage brick lots to the job number in notes.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Troubleshooting: AI chat returns FAQ only',
                'slug' => 'troubleshoot-ai-faq-only',
                'category' => 'troubleshooting',
                'summary' => 'Missing API keys fall back to demo knowledge.',
                'body' => "Set OPENAI_API_KEY or GEMINI_API_KEY in .env. Until then, the chatbot answers from Keycourse FAQ content—which is intentional for local demos.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Troubleshooting: invoice balance still open',
                'slug' => 'troubleshoot-invoice-balance',
                'category' => 'troubleshooting',
                'summary' => 'Payments must be logged against the invoice.',
                'body' => "Create a Payment linked to the Invoice. Update amount_paid and status to partial/paid. Jobs can complete while a balance remains—don't confuse status fields.",
                'sort_order' => 2,
            ],
        ];

        foreach ($kb as $article) {
            KnowledgeArticle::query()->updateOrCreate(['slug' => $article['slug']], $article + ['is_published' => true]);
        }

        $products = [
            ['name' => 'Type N Mortar – 80lb', 'sku' => 'MRT-TN-80', 'category' => 'mortar', 'unit_cost' => 9.5, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => 'Lime-Blend Historic Mortar', 'sku' => 'MRT-LB-01', 'category' => 'mortar', 'unit_cost' => 14, 'unit_price' => 28, 'stock_qty' => 64],
            ['name' => 'Salvaged Common Brick Lot', 'sku' => 'BRK-SAL-01', 'category' => 'brick', 'unit_cost' => 0.85, 'unit_price' => 1.75, 'stock_qty' => 2400],
            ['name' => 'Chimney Cap – Standard', 'sku' => 'CHM-CAP-01', 'category' => 'chimney', 'unit_cost' => 42, 'unit_price' => 95, 'stock_qty' => 22],
            ['name' => 'Pointing Trowel Kit', 'sku' => 'TLS-PT-01', 'category' => 'tools', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 18],
            ['name' => 'Step Flashing Bundle', 'sku' => 'FLS-STP-01', 'category' => 'flashing', 'unit_cost' => 36, 'unit_price' => 78, 'stock_qty' => 30],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + [
                'description' => 'Keycourse warehouse stock for tuckpointing, chimney, and facade jobs.',
                'unit' => 'each',
                'is_active' => true,
            ]);
        }

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'jordan.lee@example.com'],
            [
                'name' => 'Jordan Lee',
                'phone' => '(215) 555-0199',
                'address' => '912 South 12th St',
                'city' => 'Philadelphia',
                'state' => 'PA',
                'zip' => '19147',
                'notes' => 'Front elevation tuckpointing + chimney crown.',
            ]
        );

        $customer2 = Customer::query()->updateOrCreate(
            ['email' => 'ava.nguyen@example.com'],
            [
                'name' => 'Ava Nguyen',
                'phone' => '(610) 555-0177',
                'address' => '44 Lancaster Ave',
                'city' => 'Ardmore',
                'state' => 'PA',
                'zip' => '19003',
            ]
        );

        $job = Job::query()->updateOrCreate(
            ['job_number' => 'KBR-3184'],
            [
                'customer_id' => $customer->id,
                'assigned_to' => $staff->id,
                'title' => 'South Philly – front elevation tuckpoint',
                'description' => 'Full front elevation tuckpoint, chimney crown, Type N + lime blend, sidewalk scaffold.',
                'service_type' => 'tuckpointing',
                'status' => 'in_progress',
                'priority' => 'high',
                'address' => $customer->address.', '.$customer->city,
                'start_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(6)->toDateString(),
                'estimated_value' => 9800,
                'actual_value' => 0,
            ]
        );

        Job::query()->updateOrCreate(
            ['job_number' => 'KBR-3190'],
            [
                'customer_id' => $customer2->id,
                'assigned_to' => $manager->id,
                'title' => 'Ardmore – chimney rebuild estimate',
                'service_type' => 'chimney_rebuild',
                'status' => 'estimate',
                'priority' => 'normal',
                'address' => $customer2->address.', '.$customer2->city,
                'start_date' => now()->addDays(10)->toDateString(),
                'due_date' => now()->addDays(25)->toDateString(),
                'estimated_value' => 12400,
            ]
        );

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-5102'],
            [
                'customer_id' => $customer->id,
                'job_id' => $job->id,
                'issue_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(12)->toDateString(),
                'status' => 'partial',
                'subtotal' => 9800,
                'tax' => 0,
                'total' => 9800,
                'amount_paid' => 3200,
                'notes' => 'Deposit received; balance due at completion.',
            ]
        );

        Payment::query()->updateOrCreate(
            ['reference' => 'DEP-5102'],
            [
                'invoice_id' => $invoice->id,
                'amount' => 3200,
                'method' => 'card',
                'paid_at' => now()->subDays(3)->toDateString(),
                'notes' => 'Project deposit',
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer->id,
                'title' => 'South Philly grind & tuckpoint day',
            ],
            [
                'job_id' => $job->id,
                'assigned_to' => $staff->id,
                'type' => 'install',
                'status' => 'scheduled',
                'starts_at' => now()->addDay()->setTime(7, 30),
                'ends_at' => now()->addDay()->setTime(16, 0),
                'location' => $customer->address,
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer2->id,
                'title' => 'Masonry assessment – Ardmore chimney',
            ],
            [
                'assigned_to' => $manager->id,
                'type' => 'site_measure',
                'status' => 'scheduled',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 30),
                'location' => $customer2->address,
            ]
        );

        Setting::setValue('company_name', config('brand.name'));
        Setting::setValue('phone', config('brand.phone'));
        Setting::setValue('email', config('brand.email'));
        Setting::setValue('address', config('brand.address'));
        Setting::setValue('whatsapp', config('brand.whatsapp'));

        $this->call(BusinessOpsSeeder::class);
    }
}
