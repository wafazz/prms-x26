# Spaceship X26: Passenger Resource Management System (PRMS)

A web-based resource management system for the Spaceship X26 Earth-to-Mars settlement mission. The system allows Crew Leads to manage passengers and ship resources while passengers can access permitted resources based on their membership tier.

---

## Tech Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| **Backend** | PHP | 8.4 |
| **Framework** | Laravel | 12 |
| **Frontend** | Blade Templates | - |
| **CSS** | Tailwind CSS | 3.x |
| **Auth Scaffolding** | Laravel Breeze | 2.x |
| **JavaScript** | Alpine.js (via Breeze) | 3.x |
| **Charts** | Chart.js (CDN) | 4.4.7 |
| **Database** | SQLite | 3.x |
| **Asset Bundler** | Vite | 6.x |

---

## Features

### Level 1: Basic Passenger & Resource Management

- **Crew Lead Enforcement** — System enforces exactly 3 Crew Leads. No UI to create additional admins.
- **Passenger CRUD** — Crew Leads can create, view, edit, and delete passenger profiles.
- **Resource Management** — Crew Leads can provision and decommission ship resources with minimum membership level requirements.
- **Resource Discovery** — Passengers view a filtered list of resources. Accessible resources show a "Use" button, locked resources are grayed out with the required tier displayed.

### Level 2: Dynamic Access & Validation

- **Permission Validation** — Real-time access check before any resource is used, enforcing membership tier rules.
- **Tier Management** — Crew Leads can upgrade or downgrade passenger membership levels. Quick tier change buttons available on the edit page.
- **Audit Logging** — Every resource usage is recorded with timestamp in the `resource_usages` table, creating a full audit trail.

### Level 3: Advanced Reporting & Insights

- **Personal Usage History** — Passengers can view their own resource usage history with pagination.
- **Aggregated Reports** — Crew Lead reports page with usage grouped by membership level, resource usage ranking with visual bars, and activity logs.
- **Usage Analytics** — Interactive dashboard with 10 charts identifying high-demand resources, usage trends, tier distribution, hourly patterns, and daily active passengers.

### Additional Features

- **Profile Photo Upload** — Users can upload, preview, and remove profile photos.
- **Dark Space Theme** — Full dark navy UI with amber/gold accents matching the space mission aesthetic.
- **Interactive Dashboard** — 10 Chart.js charts (doughnut, line, bar, area) with tooltips, animations, and hover effects.
- **Fixed Navigation** — Top nav bar stays fixed on scroll with gold active state indicator.
- **Full-Width Layout** — Dashboard and list pages utilize full screen width on desktop.
- **Role-Based Navigation** — Nav links adapt based on user role (Crew Lead vs Passenger).
- **Flash Messages** — Success/error notifications on all actions.
- **Responsive Design** — Works on mobile, tablet, and desktop.

---

## Membership Tiers & Access Control

Higher tiers inherit all lower-tier access.

| Resource | Silver | Gold | Platinum |
|----------|--------|------|----------|
| Food Stations | Y | Y | Y |
| Sleeping Pods | Y | Y | Y |
| Basic Hygiene | Y | Y | Y |
| Private Cabins | - | Y | Y |
| Adv. Medical Bay | - | Y | Y |
| Luxury O2 Pods | - | - | Y |
| VIP Rec Deck | - | - | Y |

Access hierarchy is enforced via `User::canAccess(Resource)` method using a simple level map:

```php
['silver' => 1, 'gold' => 2, 'platinum' => 3]
```

---

## Database Schema

### users
| Column | Type | Description |
|--------|------|-------------|
| id | bigint (PK) | Auto-increment |
| name | string | Full name |
| email | string (unique) | Email address |
| password | string | Hashed password |
| role | string | `crew_lead` or `passenger` |
| membership_level | string (nullable) | `silver`, `gold`, or `platinum` |
| profile_photo | string (nullable) | Photo file path |
| timestamps | datetime | created_at, updated_at |

### resources
| Column | Type | Description |
|--------|------|-------------|
| id | bigint (PK) | Auto-increment |
| name | string | Resource name |
| description | text (nullable) | Resource description |
| minimum_membership_level | string | Required tier to access |
| timestamps | datetime | created_at, updated_at |

### resource_usages
| Column | Type | Description |
|--------|------|-------------|
| id | bigint (PK) | Auto-increment |
| user_id | FK -> users | Passenger who used the resource |
| resource_id | FK -> resources | Resource that was used |
| used_at | timestamp | When the resource was used |
| timestamps | datetime | created_at, updated_at |

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── AdminResourceController.php   # CRUD ship resources
│   │   │   ├── PassengerController.php       # CRUD passengers + tier management
│   │   │   └── ReportController.php          # Aggregated reports & analytics
│   │   ├── DashboardController.php           # Role-aware dashboard with chart data
│   │   ├── ProfileController.php             # Profile info + photo upload
│   │   └── ResourceController.php            # Passenger: view, use, history
│   └── Middleware/
│       └── EnsureCrewLead.php                # 403 if not crew_lead role
├── Models/
│   ├── User.php                              # isCrewLead(), canAccess(), HIERARCHY
│   ├── Resource.php                          # Ship resources
│   └── ResourceUsage.php                     # Audit log entries
│
resources/views/
├── layouts/
│   ├── app.blade.php                         # Main layout (dark theme)
│   ├── guest.blade.php                       # Auth layout (login)
│   └── navigation.blade.php                  # Fixed top nav (role-aware)
├── dashboard.blade.php                       # Crew Lead: 10 charts / Passenger: 2 charts
├── auth/
│   └── login.blade.php                       # Dark themed login
├── profile/
│   └── edit.blade.php                        # Profile info + photo upload + password
├── resources/
│   ├── index.blade.php                       # Resource cards (use/locked)
│   └── my-usage.blade.php                    # Personal usage history
└── admin/
    ├── passengers/
    │   ├── index.blade.php                   # Passenger list table
    │   ├── create.blade.php                  # Add passenger form
    │   ├── edit.blade.php                    # Edit + quick tier change
    │   └── show.blade.php                    # Passenger detail + activity
    ├── resources/
    │   ├── index.blade.php                   # Resource list + usage count
    │   ├── create.blade.php                  # Provision resource form
    │   └── edit.blade.php                    # Edit resource form
    └── reports/
        └── index.blade.php                   # Full reports page
```

---

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+

### Steps

```bash
# 1. Clone/navigate to the project
cd prms

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Create SQLite database
touch database/database.sqlite

# 7. Run migrations and seed demo data
php artisan migrate --seed

# 8. Create storage symlink (for profile photos)
php artisan storage:link

# 9. Build frontend assets
npm run build

# 10. Start the server
php artisan serve
```

Visit `http://localhost:8000` and login with any demo account below.

---

## Demo Credentials

All accounts use password: **`password`**

### Crew Leads (Administrators)
| Name | Email | Role |
|------|-------|------|
| Commander Reyes | reyes@x26.ship | Crew Lead |
| Lt. Chen | chen@x26.ship | Crew Lead |
| Officer Park | park@x26.ship | Crew Lead |

### Passengers
| Name | Email | Tier |
|------|-------|------|
| Alice Novak | alice@x26.ship | Silver |
| Bob Torres | bob@x26.ship | Silver |
| Clara Osei | clara@x26.ship | Gold |
| David Kim | david@x26.ship | Gold |
| Eva Marsh | eva@x26.ship | Platinum |
| Faris Rahman | faris@x26.ship | Platinum |

---

## Routes Overview

### Public
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Redirects to login |
| GET | `/login` | Login page |

### Authenticated (All Users)
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/dashboard` | Role-aware dashboard |
| GET | `/profile` | Profile edit page |
| PATCH | `/profile` | Update profile info |
| POST | `/profile/photo` | Upload profile photo |
| DELETE | `/profile/photo` | Remove profile photo |

### Passenger Routes
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/resources` | View all resources (filtered by tier) |
| POST | `/resources/{id}/use` | Use a resource (with access check) |
| GET | `/my-usage` | Personal usage history |

### Crew Lead Routes (prefix: `/admin`)
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/admin/passengers` | List all passengers |
| GET | `/admin/passengers/create` | Add passenger form |
| POST | `/admin/passengers` | Store new passenger |
| GET | `/admin/passengers/{id}` | View passenger detail |
| GET | `/admin/passengers/{id}/edit` | Edit passenger form |
| PUT | `/admin/passengers/{id}` | Update passenger |
| DELETE | `/admin/passengers/{id}` | Remove passenger |
| PATCH | `/admin/passengers/{id}/membership` | Upgrade/downgrade tier |
| GET | `/admin/resources` | List all resources |
| GET | `/admin/resources/create` | Provision resource form |
| POST | `/admin/resources` | Store new resource |
| GET | `/admin/resources/{id}/edit` | Edit resource form |
| PUT | `/admin/resources/{id}` | Update resource |
| DELETE | `/admin/resources/{id}` | Decommission resource |
| GET | `/admin/reports` | Reports & analytics |

---

## Dashboard Charts (Crew Lead)

| # | Chart | Type | Description |
|---|-------|------|-------------|
| 1 | Passenger Breakdown | Mini Doughnut | Silver/Gold/Platinum distribution |
| 2 | Usage by Tier | Mini Doughnut | Usage count per tier |
| 3 | Resource Categories | Mini Doughnut | Silver/Gold/Platinum resource demand |
| 4 | Utilization Rate | Mini Doughnut (Gauge) | Today's capacity usage |
| 5 | Usage Trend | Line (Area) | 7-day usage with gradient fill |
| 6 | Resource Breakdown | Doughnut | Per-resource usage with center total |
| 7 | Usage by Tier | Doughnut | Tier distribution with percentages |
| 8 | Category Demand | Doughnut | Resource level demand comparison |
| 9 | Daily Active | Bar | Active passengers per day (7 days) |
| 10 | Hourly Pattern | Line (Area) | 24-hour usage distribution |

---

## Design Decisions

| Decision | Choice | Rationale |
|----------|--------|-----------|
| Database | SQLite | Zero configuration for reviewer — no DB setup needed |
| Roles | Column on users table | Only 2 roles, no need for roles/permissions table or Spatie |
| Tier hierarchy | Hardcoded constant | 3 fixed tiers that never change — YAGNI principle |
| Registration | Disabled | Crew Leads create passengers (fits spaceship theme and the requirement) |
| Charts | Chart.js via CDN | Lightweight, no npm dependency needed |
| Theme | Dark navy (#0f1229) | Matches space mission aesthetic |
| Photo storage | Local disk (public) | Simple, no external service needed |
| Service layer | Separate service classes | Keeps controllers thin — business logic is testable and reusable |
| Form Requests | Dedicated request classes | Separates validation from controller logic (SRP) |

---

## Architecture & SOLID Principles

The application follows a layered architecture:

```
Controller → Service → Model → Database
     ↓
Form Request (validation)
```

- **Single Responsibility**: Controllers handle HTTP concerns only. Services contain business logic. Form Requests handle validation.
- **Open/Closed**: The tier hierarchy (`User::HIERARCHY`) is a constant map — adding a new tier requires adding one entry, not changing access logic.
- **Dependency Inversion**: Controllers depend on service abstractions via constructor injection, not concrete implementations.

---

## Tradeoffs & Assumptions

- **SQLite vs MySQL/Postgres**: Chose SQLite for reviewer convenience (zero setup). In production, would use PostgreSQL for concurrency and full-text search.
- **No API layer**: The challenge focuses on a web UI. Would add API endpoints with Laravel Sanctum if needed.
- **No caching**: With the current dataset size, caching adds complexity without meaningful benefit. Would add Redis caching for dashboard queries at scale.
- **Crew Lead limit (3)**: Hardcoded per the challenge requirements. In production, this would be configurable.
- **No soft deletes**: Passengers and resources are hard-deleted. In production, would use `SoftDeletes` to preserve audit trail integrity.
- **Hourly usage chart uses SQLite's `strftime()`**: This would need adjustment for MySQL/Postgres (`HOUR()` / `EXTRACT(HOUR FROM ...)`).

---

## Running Tests

```bash
php artisan test
```

The test suite covers:
- **Unit tests**: User model (role checks, tier access logic, hierarchy validation)
- **Feature tests**: Resource access control (all tier combinations), passenger CRUD, admin resource management, dashboard data, auth flows, validation edge cases

---

## AI Tool Usage Disclosure

AI tools (Claude) were used during development for:
- Code generation and scaffolding
- Test writing
- README documentation

All generated code was reviewed, tested, and refined to meet production-quality standards. The architecture decisions, feature scope, and implementation approach were directed by me.

---

## License

This project was built as a take-home assessment for Everest Engineering.
