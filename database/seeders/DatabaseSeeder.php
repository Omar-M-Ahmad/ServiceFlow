<?php

namespace Database\Seeders;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\OrganizationSetting;
use App\Models\RequestActivityLog;
use App\Models\RequestMessage;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Notifications\RequestAssignedNotification;
use App\Notifications\RequestCreatedNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic local demo data.
     */
    public function run(): void
    {
        if (app()->isProduction() && ! (bool) env('DEMO_SEED', false)) {
            $this->command?->warn('Skipping demo data seeding in production environment.');

            return;
        }

        OrganizationSetting::query()->firstOrCreate([], [
            'business_name' => 'ServiceFlow Studio',
            'business_email' => 'support@serviceflow.test',
            'business_phone' => '+1 (555) 210-4800',
            'business_address' => '240 Market Street, Suite 400, San Francisco, CA',
            'website' => 'https://serviceflow.example',
            'request_prefix' => 'SF',
            'default_due_days' => 5,
            'allow_customer_registration' => true,
        ]);

        $demoPassword = Hash::make('password');

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@serviceflow.test'],
            [
                'name' => 'Elena Carter',
                'password' => $demoPassword,
                'role' => UserRole::Admin,
                'phone' => '+1 (555) 210-4801',
                'job_title' => 'Operations Director',
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $staffMembers = collect([
            [
                'name' => 'Maya Lin',
                'email' => 'maya@serviceflow.test',
                'job_title' => 'Lead Full-Stack Engineer',
                'phone' => '+1 (555) 210-4810',
            ],
            [
                'name' => 'Liam O\'Connor',
                'email' => 'liam@serviceflow.test',
                'job_title' => 'IT Support Specialist',
                'phone' => '+1 (555) 210-4811',
            ],
            [
                'name' => 'Sofia Morales',
                'email' => 'sofia@serviceflow.test',
                'job_title' => 'Product Designer & Strategist',
                'phone' => '+1 (555) 210-4812',
            ],
        ])->map(fn (array $data): User => User::query()->firstOrCreate(
            ['email' => $data['email']],
            [
                ...$data,
                'password' => $demoPassword,
                'role' => UserRole::Staff,
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        ));

        $customers = collect([
            [
                'name' => 'Alex Rivera',
                'email' => 'alex@northstar.test',
                'company' => 'Northstar Retail',
                'phone' => '+1 (555) 401-2201',
            ],
            [
                'name' => 'Nadia Hassan',
                'email' => 'nadia@brightlabs.test',
                'company' => 'BrightLabs Health',
                'phone' => '+1 (555) 401-2202',
            ],
            [
                'name' => 'David Kim',
                'email' => 'david@peakops.test',
                'company' => 'PeakOps Logistics',
                'phone' => '+1 (555) 401-2203',
            ],
            [
                'name' => 'Hannah Brooks',
                'email' => 'hannah@atelier.test',
                'company' => 'Atelier Home Goods',
                'phone' => '+1 (555) 401-2204',
            ],
            [
                'name' => 'Omar Farouk',
                'email' => 'omar@meridian.test',
                'company' => 'Meridian Advisory',
                'phone' => '+1 (555) 401-2205',
            ],
        ])->map(fn (array $data): User => User::query()->firstOrCreate(
            ['email' => $data['email']],
            [
                ...$data,
                'password' => $demoPassword,
                'role' => UserRole::Customer,
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        ));

        $categoriesData = [
            ['name' => 'Web Development', 'description' => 'Custom features, bug fixes, integrations, and API work.', 'color' => 'indigo', 'sort_order' => 1],
            ['name' => 'IT Support', 'description' => 'Account access, email setup, troubleshooting, and infrastructure.', 'color' => 'blue', 'sort_order' => 2],
            ['name' => 'UI/UX Design', 'description' => 'Landing pages, wireframes, design systems, and usability audits.', 'color' => 'purple', 'sort_order' => 3],
            ['name' => 'Marketing & SEO', 'description' => 'Technical SEO, analytics setup, campaigns, and conversion reviews.', 'color' => 'amber', 'sort_order' => 4],
            ['name' => 'Maintenance & Security', 'description' => 'SSL renewals, dependency updates, backups, and security hardening.', 'color' => 'emerald', 'sort_order' => 5],
            ['name' => 'Consulting', 'description' => 'Technical planning, architecture reviews, and advisory sessions.', 'color' => 'slate', 'sort_order' => 6],
        ];

        $categories = collect($categoriesData)->mapWithKeys(function (array $data): array {
            $category = ServiceCategory::query()->firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [...$data, 'is_active' => true],
            );

            return [$category->name => $category];
        });

        $requestsData = [
            [
                'title' => 'Fix checkout webhook retry failures on duplicate orders',
                'description' => 'We noticed a handful of payment webhook retries creating duplicate fulfillment records when the gateway times out. Please make the webhook handler idempotent and confirm via staging logs.',
                'category' => 'Web Development',
                'customer' => 0,
                'assignee' => 0,
                'status' => RequestStatus::InProgress,
                'priority' => RequestPriority::Urgent,
                'created_days_ago' => 3,
                'due_offset' => -1,
            ],
            [
                'title' => 'Configure SSO access for 12 new clinic staff accounts',
                'description' => 'Our regional clinic is onboarding 12 team members next Monday. Please provision SSO roles and verify email forwarding rules for the shared intake inbox.',
                'category' => 'IT Support',
                'customer' => 1,
                'assignee' => 1,
                'status' => RequestStatus::WaitingForCustomer,
                'priority' => RequestPriority::High,
                'created_days_ago' => 6,
                'due_offset' => 2,
            ],
            [
                'title' => 'Redesign pricing comparison section for mobile conversion',
                'description' => 'Analytics show 68% of visitors read pricing on mobile, and the current 3-column table requires horizontal scrolling. We need a cleaner stacked layout aligned with our updated brand.',
                'category' => 'UI/UX Design',
                'customer' => 3,
                'assignee' => 2,
                'status' => RequestStatus::InProgress,
                'priority' => RequestPriority::High,
                'created_days_ago' => 5,
                'due_offset' => 3,
            ],
            [
                'title' => 'Quarterly SSL certificate renewal and HSTS check',
                'description' => 'Please verify the upcoming SSL certificate renewal for all customer-facing subdomains and confirm HSTS headers are properly enforced.',
                'category' => 'Maintenance & Security',
                'customer' => 2,
                'assignee' => 1,
                'status' => RequestStatus::Completed,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 18,
                'due_offset' => -12,
                'completed_hours' => 19,
            ],
            [
                'title' => 'Set up automated GA4 conversion events for quote forms',
                'description' => 'We launched two new quote request forms last week and need GA4 events plus UTM attribution passed into our weekly marketing dashboard.',
                'category' => 'Marketing & SEO',
                'customer' => 4,
                'assignee' => 2,
                'status' => RequestStatus::New,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 1,
                'due_offset' => 6,
            ],
            [
                'title' => 'Export customer order CSV with custom date filters',
                'description' => 'Our finance team needs a one-click CSV export on the orders report filtered by date range and payment status.',
                'category' => 'Web Development',
                'customer' => 0,
                'assignee' => 0,
                'status' => RequestStatus::UnderReview,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 2,
                'due_offset' => 7,
            ],
            [
                'title' => 'Investigate slow database queries on shipment dashboard',
                'description' => 'Loading the shipment overview takes over 6 seconds for accounts with more than 10,000 rows. Please profile the query plan and recommend or apply indexes.',
                'category' => 'Web Development',
                'customer' => 2,
                'assignee' => 0,
                'status' => RequestStatus::InProgress,
                'priority' => RequestPriority::High,
                'created_days_ago' => 4,
                'due_offset' => -2,
            ],
            [
                'title' => 'Migrate legacy DNS records to Cloudflare',
                'description' => 'We want to consolidate DNS management and enable DDoS protection across our 4 marketing domains with zero downtime.',
                'category' => 'IT Support',
                'customer' => 3,
                'assignee' => 1,
                'status' => RequestStatus::Completed,
                'priority' => RequestPriority::High,
                'created_days_ago' => 22,
                'due_offset' => -15,
                'completed_hours' => 32,
            ],
            [
                'title' => 'Architecture review for multi-region backup strategy',
                'description' => 'Looking for a 90-minute consulting review and written recommendation covering RPO/RTO targets and automated restore testing.',
                'category' => 'Consulting',
                'customer' => 1,
                'assignee' => null,
                'status' => RequestStatus::New,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 0,
                'due_offset' => 10,
            ],
            [
                'title' => 'Update footer copyright and legal policy links',
                'description' => 'Please update our privacy policy PDF link and refresh the footer copyright notice across all marketing templates.',
                'category' => 'Maintenance & Security',
                'customer' => 4,
                'assignee' => 0,
                'status' => RequestStatus::Completed,
                'priority' => RequestPriority::Low,
                'created_days_ago' => 12,
                'due_offset' => -8,
                'completed_hours' => 6,
            ],
            [
                'title' => 'Create reusable email header & receipt template',
                'description' => 'Our transactional emails look inconsistent across billing and support. Please design a unified responsive template compatible with Outlook and Gmail.',
                'category' => 'UI/UX Design',
                'customer' => 0,
                'assignee' => 2,
                'status' => RequestStatus::Completed,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 15,
                'due_offset' => -9,
                'completed_hours' => 28,
            ],
            [
                'title' => 'Resolve VPN connection drops on macOS laptops',
                'description' => 'Three remote engineers report VPN disconnects every 45 minutes after the latest OS update. Need updated client profiles and verification.',
                'category' => 'IT Support',
                'customer' => 2,
                'assignee' => 1,
                'status' => RequestStatus::UnderReview,
                'priority' => RequestPriority::High,
                'created_days_ago' => 2,
                'due_offset' => 1,
            ],
            [
                'title' => 'Technical SEO audit before Q1 product launch',
                'description' => 'Please audit crawlability, sitemap generation, canonical tags, and Core Web Vitals ahead of our Q1 launch campaign.',
                'category' => 'Marketing & SEO',
                'customer' => 3,
                'assignee' => 2,
                'status' => RequestStatus::Completed,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 25,
                'due_offset' => -18,
                'completed_hours' => 44,
            ],
            [
                'title' => 'Add two-factor authentication reminder banner',
                'description' => 'For compliance, we want to display a dismissible reminder to admin users who have not yet enabled two-factor authentication.',
                'category' => 'Web Development',
                'customer' => 1,
                'assignee' => null,
                'status' => RequestStatus::New,
                'priority' => RequestPriority::Low,
                'created_days_ago' => 1,
                'due_offset' => 14,
            ],
            [
                'title' => 'Temporary landing page for holiday trade show',
                'description' => 'We initially requested a pop-up landing page for the December trade show, however our team decided to handle this internally.',
                'category' => 'Marketing & SEO',
                'customer' => 4,
                'assignee' => 2,
                'status' => RequestStatus::Cancelled,
                'priority' => RequestPriority::Low,
                'created_days_ago' => 19,
                'due_offset' => -10,
            ],
            [
                'title' => 'Harden S3 bucket permissions and rotate API keys',
                'description' => 'Security review flagged legacy IAM credentials older than 180 days. Please rotate keys and verify private bucket policies.',
                'category' => 'Maintenance & Security',
                'customer' => 1,
                'assignee' => 1,
                'status' => RequestStatus::WaitingForCustomer,
                'priority' => RequestPriority::Urgent,
                'created_days_ago' => 3,
                'due_offset' => 1,
            ],
            [
                'title' => 'Review Q1 product roadmap and integration effort',
                'description' => 'Need engineering estimates and risk notes for our proposed CRM and invoicing integrations before board approval.',
                'category' => 'Consulting',
                'customer' => 0,
                'assignee' => 0,
                'status' => RequestStatus::Completed,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 10,
                'due_offset' => -4,
                'completed_hours' => 22,
            ],
            [
                'title' => 'Update brand color tokens in Figma design library',
                'description' => 'We finalized a higher-contrast neutral palette for accessibility compliance. Please update the shared Figma components and publish v2.4.',
                'category' => 'UI/UX Design',
                'customer' => 4,
                'assignee' => 2,
                'status' => RequestStatus::UnderReview,
                'priority' => RequestPriority::Normal,
                'created_days_ago' => 4,
                'due_offset' => 4,
            ],
        ];

        $year = now()->format('Y');
        $createdRequests = [];

        foreach ($requestsData as $index => $row) {
            $reference = "SF-{$year}-".str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
            $createdAt = now()->subDays($row['created_days_ago'])->subHours($index % 5);
            $completedAt = isset($row['completed_hours'])
                ? $createdAt->copy()->addHours($row['completed_hours'])
                : null;
            $assignee = $row['assignee'] !== null ? $staffMembers[$row['assignee']] : null;
            $customer = $customers[$row['customer']];

            $serviceRequest = ServiceRequest::query()->firstOrCreate(
                ['reference_number' => $reference],
                [
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'service_category_id' => $categories[$row['category']]->id,
                    'customer_id' => $customer->id,
                    'assigned_to' => $assignee?->id,
                    'status' => $row['status'],
                    'priority' => $row['priority'],
                    'due_date' => today()->addDays($row['due_offset'])->toDateString(),
                    'completed_at' => $completedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $completedAt ?? $createdAt->copy()->addHours(6),
                ],
            );

            $createdRequests[] = $serviceRequest;

            if ($serviceRequest->activityLogs()->exists()) {
                continue;
            }

            RequestActivityLog::query()->create([
                'service_request_id' => $serviceRequest->id,
                'user_id' => $customer->id,
                'event' => 'created',
                'description' => "Request {$serviceRequest->reference_number} was created.",
                'properties' => ['priority' => $row['priority']->value],
                'created_at' => $createdAt,
            ]);

            if ($assignee) {
                RequestActivityLog::query()->create([
                    'service_request_id' => $serviceRequest->id,
                    'user_id' => $admin->id,
                    'event' => 'assigned',
                    'description' => "Assigned to {$assignee->name}.",
                    'properties' => ['assigned_to' => $assignee->id],
                    'created_at' => $createdAt->copy()->addMinutes(25),
                ]);
            }

            if ($row['status'] !== RequestStatus::New) {
                RequestActivityLog::query()->create([
                    'service_request_id' => $serviceRequest->id,
                    'user_id' => $assignee?->id ?? $admin->id,
                    'event' => $row['status'] === RequestStatus::Completed ? 'completed' : 'status_changed',
                    'description' => "Status changed from New to {$row['status']->label()}.",
                    'properties' => ['to' => $row['status']->value],
                    'created_at' => $completedAt ?? $createdAt->copy()->addHours(3),
                ]);
            }

            if ($index % 2 === 0 && $assignee) {
                RequestMessage::query()->create([
                    'service_request_id' => $serviceRequest->id,
                    'user_id' => $assignee->id,
                    'body' => "Thanks for submitting this request, {$customer->name}. I have reviewed the details and will keep you updated as progress moves forward.",
                    'is_internal' => false,
                    'created_at' => $createdAt->copy()->addHours(2),
                    'updated_at' => $createdAt->copy()->addHours(2),
                ]);

                RequestMessage::query()->create([
                    'service_request_id' => $serviceRequest->id,
                    'user_id' => $assignee->id,
                    'body' => 'Internal note: Checked logs and reproduced the issue locally. Will double-check edge cases before deploying to staging.',
                    'is_internal' => true,
                    'created_at' => $createdAt->copy()->addHours(4),
                    'updated_at' => $createdAt->copy()->addHours(4),
                ]);

                RequestMessage::query()->create([
                    'service_request_id' => $serviceRequest->id,
                    'user_id' => $customer->id,
                    'body' => 'Appreciate the quick update! Please let me know if you need any extra access or screenshots from our side.',
                    'is_internal' => false,
                    'created_at' => $createdAt->copy()->addHours(5),
                    'updated_at' => $createdAt->copy()->addHours(5),
                ]);
            }
        }

        if ($admin->notifications()->count() === 0 && isset($createdRequests[4])) {
            $admin->notify(new RequestCreatedNotification($createdRequests[4]));
            $admin->notify(new RequestCreatedNotification($createdRequests[8]));
        }

        if ($staffMembers[0]->notifications()->count() === 0 && isset($createdRequests[0])) {
            $staffMembers[0]->notify(new RequestAssignedNotification($createdRequests[0], $admin));
        }
    }
}
