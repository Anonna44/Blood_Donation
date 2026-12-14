# Smart Blood Donor & Emergency Management System

A complete Laravel-based web application for managing blood donors and emergency blood requests.

## Features

### Donor Management
- **Donor Registration** — Register as a blood donor with blood group, location, and medical info
- **Blood Group Search** — Find donors by blood group (A+, A-, B+, B-, AB+, AB-, O+, O-)
- **Location-Based Search** — Search donors within a radius using GPS coordinates (Haversine formula)
- **Donor Availability** — Toggle availability status; available donors are prioritized for matching
- **Donation History** — Track all past donations (emergency and voluntary)
- **Donor Map** — Interactive Google Maps view showing available donors

### Blood Request System
- **Emergency Blood Request** — Submit urgent blood requests with patient details
- **Request Approval** — Admins approve/reject requests; approved requests are auto-matched to donors
- **Donor Assignment** — System matches available donors to approved requests
- **Confirmation Flow** — Assigned donors confirm donations; fulfillment is recorded
- **Request Status Tracking** — Full lifecycle: pending → approved → fulfilled/rejected

### Admin Dashboard
- **Statistics Overview** — Total users, donors, available donors, pending/approved/fulfilled requests
- **Donor Management** — Browse, view, and remove donor records
- **Request Management** — Review all requests, approve/reject, view assignment
- **Blood Group Analytics** — Distribution charts by blood group
- **Top Donors** — Recognize most active donors
- **30-Day Activity** — Daily donation trends
- **Broadcast Alerts** — Emergency announcements to all users

### Advanced Features (v2)
- **Smart Donor Matching** — Every candidate is scored (distance + experience + eligibility) and ranked, so the best donor is chosen instead of a random one
- **Blood Bank Inventory** — Track units per blood group, auto-deduct on fulfillment, low-stock warnings
- **In-App Notifications** — Donors are notified when assigned; admins when a request arrives; requesters on approval/fulfillment
- **Donor Eligibility (56-day rule)** — A donor cannot be matched again until 56 days after the last donation
- **Urgency Levels** — Normal / Urgent / Critical with colour badges and a required-by date
- **Request Timeline** — Full audit log of submit → approve → fulfill
- **CSV Export** — Export donors and requests for reporting
- **Analytics Charts** — Chart.js blood-group and 30-day donation charts
- **Role Policies** — Owner-or-admin authorization for donor profile actions

## How Each Feature Works (Logic)

| Feature | Logic |
|---------|-------|
| Donor Registration | `AuthController@register` validates the form, creates a `users` row, and — when role = donor — creates the linked `donors` profile (blood group, availability). |
| Blood Group Search | `DonorController@search` filters `donors` by `blood_group` + `is_available = true`, optionally by city. |
| Location-Based Search | If `lat`/`lng` are supplied, the Haversine formula computes each donor's distance in km, keeps only those inside the radius, and sorts nearest-first. |
| Emergency Blood Request | `RequestController@store` validates and creates a `blood_requests` row with `status = pending` (or `approved` if raised by an admin), then fires `RequestCreated`. |
| Donor Availability | `DonorController@toggleAvailability` flips `is_available`; only the donor or an admin may do it. Unavailable donors are excluded from matching. |
| Request Approval | `RequestController@approve` sets `status = approved`, records `approved_by` + `responded_at`, then runs `MatchingService@autoAssign` to attach the best eligible donor and fires `RequestApproved`. |
| Donation History | `RequestController@fulfill` writes a `donation_history` row, increments `total_donations`, sets `last_donation_date`, and deducts the units from `blood_stocks`. |
| Admin Dashboard | `AdminController@index` aggregates counts in grouped queries; `stats()` powers Chart.js charts and top-donor rankings. |
| Smart Matching | `MatchingService@candidates` scores each eligible donor: distance (0–40), experience (0–20), eligibility (+25), recency (+15). Highest score wins. |
| Notifications | Events (`RequestCreated`, `RequestApproved`, `DonationFulfilled`) are auto-discovered by Laravel and handled by listeners in `app/Listeners`, which write database notifications. |

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+)
- **Database:** SQLite (flat-file, no setup required)
- **Frontend:** Bootstrap 5.3, JQuery, FontAwesome 6
- **Auth:** Laravel session-based authentication
- **Maps:** Google Maps JavaScript API (optional, via env variable)

## Installation

### Requirements
- PHP 8.2 or higher
- Composer
- SQLite3 extension (included in most PHP installations)

### Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Generate application key
php artisan key:generate

# 3. Run migrations
php artisan migrate

# 4. Start the development server
php artisan serve
```

Visit `http://localhost:8000` to access the application.

### Default Admin Account

After seeding or creating an account, set the role to `admin` in the database:

```sql
UPDATE users SET role = 'admin' WHERE id = 1;
```

Or register a new account and manually update the role via a database client.

## Configuration

### Environment Variables

Copy `.env.example` to `.env` and configure:

```
APP_NAME="Smart Blood Donor"
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:...

DB_CONNECTION=sqlite
DB_DATABASE=.database.sqlite

GOOGLE_MAPS_API_KEY=your_api_key_here  # Optional — enables interactive donor map
```

### Google Maps Integration

To enable the interactive donor map, obtain a Google Maps JavaScript API key and add it to `.env`:

```
GOOGLE_MAPS_API_KEY=AIzaSy...
```

Without this key, the map page shows a placeholder message.

## Database Schema

| Table | Description |
|-------|-------------|
| `users` | Authentication users (admin, donor, recipient roles) |
| `donors` | Blood donor profiles linked to users |
| `blood_requests` | Emergency blood requests with status lifecycle |
| `donation_history` | Records of all donations made |
| `alerts` | Broadcast/emergency alerts |
| `blood_stocks` | Blood bank inventory per blood group (units + low-stock threshold) |
| `notifications` | In-app notifications (Laravel database channel) |

## Routes

| Method | URI | Description |
|--------|-----|-------------|
| `GET` | `/login` | Login page |
| `POST` | `/login` | Authenticate |
| `GET` | `/register` | Registration page |
| `POST` | `/register` | Create account |
| `POST` | `/logout` | Logout |
| `GET` | `/dashboard` | Main dashboard |
| `GET` | `/donors` | All donors list |
| `GET` | `/donors/search` | Search by blood group & location |
| `GET` | `/donors/create` | Register donor profile |
| `POST` | `/donors` | Create donor profile |
| `GET` | `/donors/{id}` | Donor profile detail |
| `PUT` | `/donors/{id}` | Update profile |
| `DELETE` | `/donors/{id}` | Delete profile |
| `POST` | `/donors/{id}/toggle-availability` | Toggle availability |
| `GET` | `/donors/map` | Interactive donor map |
| `GET` | `/my-donations` | My donation history |
| `GET` | `/requests` | Blood requests list |
| `GET` | `/requests/create` | New request form |
| `POST` | `/requests` | Submit request |
| `GET` | `/requests/{id}` | Request detail |
| `POST` | `/requests/{id}/approve` | Admin approve |
| `POST` | `/requests/{id}/reject` | Admin reject |
| `POST` | `/requests/{id}/fulfill` | Confirm donation |
| `GET` | `/admin` | Admin dashboard |
| `GET` | `/admin/donors` | Admin donor management |
| `GET` | `/admin/requests` | Admin request management |
| `GET` | `/admin/stats` | Admin statistics |
| `POST` | `/admin/broadcast` | Broadcast alert |
| `GET` | `/admin/stocks` | Blood bank inventory |
| `POST` | `/admin/stocks/{id}` | Update stock |
| `GET` | `/admin/export/donors` | Export donors CSV |
| `GET` | `/admin/export/requests` | Export requests CSV |
| `GET` | `/notifications` | In-app notifications |
| `POST` | `/notifications/{id}/read` | Mark one read |
| `POST` | `/notifications/read-all` | Mark all read |

## Project Structure

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/       # AuthController, DashboardController,
│   │   │                      # DonorController, RequestController, AdminController
│   │   ├── Middleware/        # AuthenticatedMiddleware, AdminMiddleware
│   │   └── Requests/
│   ├── Models/                # User, Donor, BloodRequest, DonationHistory, Alert
│   └── Providers/
├── database/
│   └── migrations/            # Full schema migration
├── resources/
│   └── views/
│       ├── auth/              # login.blade.php, register.blade.php
│       ├── dashboard.blade.php
│       ├── donors/            # index, search, create, show, mydonations, map
│       ├── requests/          # index, create, show, available
│       ├── admin/             # dashboard, donors, requests, stats
│       └── shared/            # header.blade.php, footer.blade.php
├── routes/
│   └── web.php                # All application routes
├── public/
│   └── css/
│       └── style.css          # Custom stylesheet
├── .env                        # Environment configuration
└── README.md
```

## License

MIT License — Built for the Smart Blood Donor & Emergency Management System project.

## Demo accounts

All demo accounts use the password `password123` (the login page has one-click "Use" buttons).

| Role | Email |
|---|---|
| Admin | admin@blood.test |
| Donor | donor@blood.test |
| Donor | rahim@blood.test (O−) |
| Recipient | recipient@blood.test |
| Hospital (DMCH) | hospital@blood.test |
| Hospital (CMCH) | cmch@blood.test |

## Run on any Windows PC

Unzip the handover package and double-click `start.bat`. Everything (PHP 8.3 runtime, vendor libraries, database with demo data) is bundled — no XAMPP, Composer or internet needed. `reset-database.bat` restores the clean demo data.

## Instant donor dispatch (no admin approval)

A new blood request is **published to matching donors immediately** — the admin approval step is gone. `WorkflowService::autoDispatch()` sets the request to `approved`, writes a `auto_published` audit entry, notifies the family, the hospital staff, the pinned donor (if one was chosen) and every eligible donor of the same blood group. Matching donors see the request on `/requests/opportunities` within seconds and accept it themselves. Admins can still reject a request afterwards if it turns out to be invalid.
