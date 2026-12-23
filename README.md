# ServiceFlow

**Manage every customer request. Deliver every service.**

ServiceFlow is a **portfolio demonstration project** showcasing a Service Request Management & Customer Portal built with Laravel 13, Blade, Tailwind CSS v4, SQLite, and Pest. It demonstrates how service businesses can receive, assign, track, and resolve customer requests through a centralized workspace with a dedicated customer portal. The hosted instance uses disposable demo data and is intended for evaluation only — not real customer operations.

---

## Overview

ServiceFlow is designed for small and medium-sized service businesses, including:

- Software and web development agencies
- IT support companies
- Marketing and SEO agencies
- Maintenance and security providers
- UI/UX design studios
- Consulting and professional service firms

## Problem Statement

Many service teams coordinate customer work across scattered WhatsApp threads, email chains, phone calls, and spreadsheets. That creates:

- Lost or forgotten customer requests
- Poor visibility into progress and approaching deadlines
- Unclear ownership between team members
- Fragmented communication with customers
- No reliable overview of delivery performance

## How ServiceFlow Solves the Problem

ServiceFlow centralizes the entire lifecycle of every customer request in one structured platform:

- Every request receives a unique reference number (e.g. `SF-2026-0001`), category, priority, status, assignee, and due date.
- Customers submit requests, upload supporting files, reply in the conversation thread, and track progress in real time.
- Staff work from a focused queue of assigned requests with clear deadline indicators and private internal notes.
- Administrators oversee the full pipeline, manage customers, staff, service categories, organization settings, and real-time analytics.

---

## Main Features

- **Public Marketing Landing Page**: Value proposition, workflow preview, feature highlights, role overview, and active service category catalog.
- **Authentication & Account Management**: Registration (toggleable by admin), login with rate limiting, logout, password reset flow, and profile/password management.
- **Role-Specific Dashboards**:
  - *Admin*: Total, new, in-progress, completed, and overdue KPIs, 14-day request volume chart, status distribution, team workload, and recent activity.
  - *Staff*: Assigned requests, open tasks, due-soon count, overdue count, approaching deadlines, and recently updated items.
  - *Customer*: My requests, active requests, requests awaiting reply, completed count, and customer-visible update feed.
- **Service Requests Workflow**:
  - Create, view, edit, assign, update status, and delete (admin only)
  - 6 statuses: `New`, `Under Review`, `In Progress`, `Waiting for Customer`, `Completed`, `Cancelled`
  - 4 priorities: `Low`, `Normal`, `High`, `Urgent`
  - Search, multi-filter (status, priority, category, assignee, overdue/open), sorting, and pagination
  - Private file attachments stored on the `local` disk and served via authorized download routes
- **Communication Thread**:
  - Customer-visible replies with optional attachments
  - Private internal staff notes visually separated and strictly restricted from customers
- **Database Notifications Center**: In-app bell dropdown with unread badge and full notifications page for request creation, assignment, status changes, completion, and messages.
- **Activity Log**: Automatic audit trail recording creation, edits, assignments, status changes, priority changes, messages, internal notes, attachments, completion, and cancellation.
- **Customer & Team Management (Admin)**: Customer directory with search/status filtering and request history; staff management with workload counts; service category CRUD with delete protection.
- **Real-Time Analytics (Admin)**: Time-range selector (`7d`, `14d`, `30d`, `90d`), requests over time chart, status breakdown, category breakdown, average completion time, and staff workload table calculated directly from database queries.
- **Organization Settings (Admin)**: Business profile, reference number prefix, default turnaround days, and customer registration toggle.
- **Light & Dark Theme**: Polished light theme primary experience with persistent dark mode toggle.

---

## User Roles

| Role | Capabilities |
| --- | --- |
| **Admin** | Full access to all requests, assignment, customer and staff management, service categories, analytics, and organization settings. |
| **Staff** | View and work only on assigned requests, update status, reply to customers, and add internal notes. |
| **Customer** | Submit new requests, view and track only their own requests, upload attachments, reply to conversations, and view public activity history. |

All permissions are enforced server-side with Laravel Policies, Form Requests, and route middleware (`role:admin`, `active`).

---

## Screenshots

Capture screenshots from a running local instance and save the original browser captures in `docs/screenshots/`. Do not use generated mockups or fabricated UI imagery as product screenshots.

Recommended captures:

- `landing.png` — public landing page
- `admin-dashboard.png` — admin operations dashboard
- `request-detail.png` — request detail and conversation thread
- `customer-portal.png` — customer dashboard
- `analytics.png` — analytics and reports

Embed each image here after capturing it from the actual application. Screenshots are intentionally not represented as completed until real captures are committed.

---

## Technology Stack

- **Backend**: PHP 8.5 (`^8.3`), Laravel 13 (`^13.17`)
- **Frontend**: Blade templates, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 8, Instrument Sans, vanilla ES module JavaScript
- **Database**: SQLite (configured out of the box for local development)
- **Testing & Formatting**: Pest 5 (`^5.5`), Laravel Pint (`^1.27`)

---

## Architecture Overview

ServiceFlow follows standard Laravel 13 conventions with focused, maintainable layers:

- **Enums (`app/Enums/`)**: `UserRole`, `RequestStatus`, `RequestPriority` encapsulate labels, colors, badges, and query helpers.
- **Services (`app/Services/`)**:
  - `ServiceRequestService` handles transactional creation, unique reference generation, assignment, status transitions, `completed_at` lifecycle, private attachments, activity logging, and notifications.
  - `AnalyticsService` computes real-time operational KPIs, time-series trends, status/category breakdowns, average completion time, and staff workload.
- **Policies (`app/Policies/`)**: `ServiceRequestPolicy`, `ServiceCategoryPolicy`, and `UserPolicy` enforce backend authorization and strict data isolation.
- **Form Requests (`app/Http/Requests/`)**: Server-side validation and authorization for authentication, requests, messaging, and admin management.
- **Notifications (`app/Notifications/`)**: Database notifications (`RequestCreatedNotification`, `RequestAssignedNotification`, `RequestStatusChangedNotification`, `RequestMessageNotification`).

---

## Database Overview

| Table | Purpose |
| --- | --- |
| `users` | Users extended with `role`, `phone`, `company`, `job_title`, and `is_active`. |
| `organization_settings` | Workspace profile, request prefix, default turnaround days, and registration toggle. |
| `service_categories` | Configurable service lines with slug, color, description, ordering, and availability. |
| `service_requests` | Core requests with unique `reference_number`, relationships, status, priority, `due_date`, and `completed_at`. |
| `request_messages` | Public customer replies and private internal staff notes (`is_internal`). |
| `request_attachments` | File metadata pointing to private storage on the `local` disk. |
| `request_activity_logs` | Chronological request audit log with JSON metadata. |
| `notifications` | Standard Laravel database notifications table. |

---

## Installation & Setup

```bash
git clone <repository-url> serviceflow
cd serviceflow

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

npm install
npm run build
```

### Environment Configuration

Default local development uses SQLite (`.env`):

```env
APP_NAME=ServiceFlow
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

### Running the Development Server

```bash
composer run dev
```

Or run Laravel and Vite separately:

```bash
php artisan serve
npm run dev
```

Visit `http://localhost:8000`.

### Migrations & Seeding

Reset and re-seed local demo data anytime:

```bash
php artisan migrate:fresh --seed
```

Demo seeding is automatically skipped when `APP_ENV=production` unless `DEMO_SEED=true` is explicitly enabled. When demo seeding is enabled in production, protected administrative writes, profile/password changes, and request deletion are blocked by server-side middleware. Keep demo records fictional and use a disposable database and filesystem.

---

## Demo Accounts (Local Development Only)

All seeded accounts share the local-only password: `password`

| Role | Name | Email |
| --- | --- | --- |
| Admin | Elena Carter | `admin@serviceflow.test` |
| Staff | Maya Lin | `maya@serviceflow.test` |
| Staff | Liam O'Connor | `liam@serviceflow.test` |
| Staff | Sofia Morales | `sofia@serviceflow.test` |
| Customer | Alex Rivera | `alex@northstar.test` |
| Customer | Nadia Hassan | `nadia@brightlabs.test` |
| Customer | David Kim | `david@peakops.test` |
| Customer | Hannah Brooks | `hannah@atelier.test` |
| Customer | Omar Farouk | `omar@meridian.test` |

Never use seeded credentials in production environments.

---

## Hosted Demo on Render

ServiceFlow is running as a public portfolio demo on Render Free: **[Open the live demo](https://serviceflow-demo.onrender.com/)**. The included Dockerfile reproduces the deployment.

- Runtime: Docker (PHP 8.5 / Apache), with Vite assets built during the image build.
- Demo database: SQLite, migrated and seeded on container startup. Render Free uses ephemeral storage, so its database and uploaded files reset when the instance restarts or is redeployed; persistent storage deployments retain existing records.
- Demo accounts: the seeded local sample accounts are enabled only when `DEMO_SEED=true` is explicitly configured.
- Email: log-only; no outbound mail provider is configured.
- Uploaded files and database changes are temporary on Render Free because its filesystem is ephemeral. The app is for evaluation only, not real customer records.

### Render settings

- Service type: Web Service
- Runtime: Docker
- Dockerfile: `./Dockerfile`
- Region: Frankfurt
- Plan: Free
- Health check: `/up`

Required environment variables:

```env
APP_NAME=ServiceFlow Demo
APP_ENV=production
APP_DEBUG=false
APP_URL=https://serviceflow-demo.onrender.com
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
MAIL_MAILER=log
FILESYSTEM_DISK=local
DEMO_SEED=true
DEMO_READ_ONLY=true
```

Render supplies `PORT`. The container generates a temporary APP_KEY at startup when one is not supplied. The SQLite database and all uploaded files are disposable and are reset when the free instance restarts or is redeployed.

### Public demo credentials

All sample accounts use the password `password`:

| Role | Email |
| --- | --- |
| Admin | `admin@serviceflow.test` |
| Staff | `maya@serviceflow.test` |
| Customer | `alex@northstar.test` |

These credentials are public by design and must never be reused outside this disposable demo. Administrative management changes, account profile/password changes, and request deletion are blocked in production demo mode. The demo is still shared sample data: normal request workflow actions may change what the next visitor sees. Never enter real customer information or upload sensitive files.

---

## Testing & Code Quality

Run the Pest test suite:

```bash
php artisan test --compact
```

Run Laravel Pint code formatter:

```bash
vendor/bin/pint --dirty --format agent
```

Build production frontend assets:

```bash
npm run build
```

---

## Security Considerations

- All sensitive routes require authentication (`auth`) and active account status (`active`).
- Admin endpoints are strictly protected by `role:admin` middleware and policies.
- Customer data isolation and staff assignment scoping are enforced in both Eloquent scopes (`visibleTo`) and policies.
- Internal notes and attachments linked to internal notes are never exposed to customers via views, downloads, or notifications.
- Uploaded files are stored on the private `local` disk and streamed only after authorization checks.
- Login attempts are rate-limited; passwords are automatically hashed.

---

## Future Roadmap

- Outbound email notification delivery and per-user notification preferences
- Multi-tenant organization support with team invitations
- SLA response-time targets and escalation alerts
- CSV/PDF export for analytics and request reports
- Real-time updates via Laravel Reverb / broadcasting

---

## Commit Message Convention

Use [Conventional Commits](https://www.conventionalcommits.org/) for new commits:

```text
<type>(<scope>): <short imperative summary>
```

Common types: `feat`, `fix`, `security`, `refactor`, `test`, `docs`, `chore`, and `perf`.

Examples:

- `feat(requests): add request assignment filters`
- `fix(authz): prevent customer role escalation`
- `security(demo): protect shared demo administration`
- `test(requests): cover unauthorized attachment access`
- `docs(readme): document Render deployment`

Keep each commit focused on one logical change. Use a body when context or a breaking change needs explanation. Do not rewrite published history solely to cosmetically rename old commits.

---
## Contributing

1. Fork the repository and create a feature branch.
2. Follow existing Laravel, Blade, and Tailwind v4 conventions.
3. Add or update Pest tests for your changes.
4. Run `vendor/bin/pint --dirty --format agent` and `php artisan test --compact` before opening a pull request.

---

This project is designed and built by [Omar Ahmad](https://oma-portfolio-chi.vercel.app/) — Full Stack Developer.

[![OMA](https://raw.githubusercontent.com/Omar-M-Ahmad/ServiceFlow/main/public/oma-mark.svg)](https://oma-portfolio-chi.vercel.app/)

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT) (matching `composer.json`).
