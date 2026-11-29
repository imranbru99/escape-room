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
                'phone' => '(503) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lockwickescape.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'gm@lockwickescape.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lockwick Escape',
            'company_phone' => '(503) 555-0615',
            'company_email' => 'hello@lockwickescape.example',
            'whatsapp' => '15035550615',
            'service_area' => 'Portland, Hawthorne, Sellwood & eastside metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Standard Room Slot (up to 6)', 'sku' => 'ER-STD', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Premium Room Slot (up to 8)', 'sku' => 'ER-PREM', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 169, 'stock_qty' => 999],
            ['name' => 'Private Buyout', 'sku' => 'ER-PRIV', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 349, 'stock_qty' => 999],
            ['name' => 'Team Building Package', 'sku' => 'ER-TEAM', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 499, 'stock_qty' => 999],
            ['name' => 'Gift Voucher Pair', 'sku' => 'ER-GIFT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Game Master Extra Hour', 'sku' => 'ER-GM', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Prop Consumables Pack', 'sku' => 'SUP-PROP', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Battery Restock Pack', 'sku' => 'SUP-BATT', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(503) 555-7501', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1100 SE Hawthorne'],
            ['name' => 'Noah Kim', 'email' => 'noah@pdxteams.example', 'phone' => '(503) 555-7510', 'company' => 'PDX Teams Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '3000 SE Division'],
            ['name' => 'Elena Ruiz', 'email' => 'ops@sellwoodhr.org', 'phone' => '(503) 555-7599', 'company' => 'Sellwood HR Circle', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97206', 'address' => '1500 SE Tacoma'],
            ['name' => 'Sam Ortega', 'email' => 'sam.ortega@example.com', 'phone' => '(503) 555-7588', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '500 NW Couch'],
            ['name' => 'Mia Chen', 'email' => 'mia@lockparty.example', 'phone' => '(503) 555-7577', 'company' => 'Lock Party PDX', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97215', 'address' => '2000 SE Belmont'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Room booking — Brooks group', 'service_type' => 'room', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 129],
            ['customer' => 1, 'title' => 'Team building — PDX Teams', 'service_type' => 'team', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 499],
            ['customer' => 2, 'title' => 'Private buyout — Ortega proposal', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 349],
            ['customer' => 3, 'title' => 'Gift vouchers — Sellwood HR', 'service_type' => 'gift', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 387, 'final_amount' => 380],
            ['customer' => 4, 'title' => 'GM + reset kits — Lock Party PDX', 'service_type' => 'gm', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 450, 'final_amount' => 450],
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
                    'notes' => 'Seeded demo job for Lockwick ERP.',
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
            ['title' => 'Briefing — Ava Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate debrief — PDX Teams'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'debrief',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Reset Buffers Keep Fair Clocks Fair',
                'excerpt' => 'Late starts spoil stories.',
                'cover' => 'https://images.unsplash.com/photo-1605806616949-1e87b487fc2f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lockwick builds reset time into every Portland slot so the next team is not waiting in the lobby.",
            ],
            [
                'title' => 'Hints Belong on the Booking, Not a Whisper',
                'excerpt' => 'Consistency matters.',
                'cover' => 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Game-master notes travel with the slot so hint policy does not change mid-game.",
            ],
            [
                'title' => 'Corporate Buys Need One Invoice Path',
                'excerpt' => 'Deposits and headcounts scatter easily.',
                'cover' => 'https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1200&q=80',
                'body' => "Team packages keep NDAs, deposits, and debriefs on the same job.",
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
            ['category' => 'issues', 'title' => 'Prop missing after reset', 'body' => "1. Pause next briefing.
2. Check reset checklist.
3. Pull spare from kit.
4. Log shortage on the booking."],
            ['category' => 'issues', 'title' => 'Team arrives with more players than booked', 'body' => "Offer private buyout upgrade if available, or split into next open slot."],
            ['category' => 'guides', 'title' => 'Prep for your first Lockwick room', 'body' => "1. Arrive 15 minutes early.
2. Store phones.
3. Assign a communicator.
4. Read difficulty notes."],
            ['category' => 'guides', 'title' => 'From inquiry to team-building invoice', 'body' => "Pick rooms.
Hold slots.
Deposit.
Brief.
Play.
Debrief.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create bookings.
3. Schedule briefings.
4. Track props and batteries.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: GM notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Two groups booked same room same hour', 'body' => "Check reset buffer, move one group to adjacent theme, and issue voucher if delayed."],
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
