# URL Shortener Assessment

A Laravel 12 URL shortener application with role-based dashboards for SuperAdmin, Admin, and Member users.

## Installation

1. Clone the repository.

```bash
git clone https://github.com/Prashantnextdev/url-shortener.git
cd url-shortener
```

2. Install PHP dependencies.

```bash
composer install
```

3. Install frontend dependencies.

```bash
npm install
```

4. Create the environment file.

```bash
cp .env.example .env
```

5. Generate the application key.

```bash
php artisan key:generate
```

6. Configure the database in `.env`.

```env
DB_CONNECTION=sqlite

```

7. Run migrations.

```bash
php artisan migrate
```

8. Seed the default SuperAdmin user.

```bash
php artisan db:seed
```

Default SuperAdmin login:

```text
Email: superadmin@example.com
Password: password
```

9. Build frontend assets.

```bash
npm run build
```

10. Start the application.

```bash
php artisan serve
```

## Tech Stack

- Laravel 12
- PHP 8.2+
- Laravel Breeze authentication
- Blade templates
- Tailwind CSS
- Alpine.js
- Vite
- PHPUnit feature tests

## Implemented Features

### Authentication

- Laravel Breeze authentication is implemented.
- Authenticated users access `/dashboard`.
- Dashboard content changes based on user role.

### User Roles

- `SuperAdmin`
- `Admin`
- `Member`

Roles are stored on the `users.role` column.

### SuperAdmin Dashboard

- Client/company listing with pagination.
- Invite client button.
- Client creation form includes:
  - client/company name
  - admin email
- Creating a client also creates an Admin user for that company.
- Client Admin password is saved as `12345678`.
- Read-only short URL listing across all clients.
- SuperAdmin cannot generate short URLs.

### Admin Dashboard

- URL shortener card with:
  - generate button
  - short URL listing
  - pagination
- Team member card with:
  - invite button
  - team member listing
  - pagination
- Admin can generate short URLs for their own company.
- Admin can invite team members.
- Team member invite form includes:
  - name
  - email
  - role
- Invited team member password is saved as `12345678`.

### Member Dashboard

- URL shortener listing with pagination.
- Generate button.
- Members can generate short URLs.
- Members can view only their own generated short URLs.

### Short URL Management

- Short URL generation is available for Admin and Member users.
- Generated links use `/s/{shortCode}`.
- Visiting `/s/{shortCode}` redirects to the original URL.
- Original URL validation includes:
  - required
  - valid URL format
  - max length `2048`
  - unique original URL

## Technical Implementation

### Routes

Main routes are defined in `routes/web.php`.

- `GET /dashboard`: role-based dashboard.
- `GET /companies/create`: client invite form.
- `POST /companies`: creates client company and Admin user.
- `GET /users/invite`: team member invite form.
- `POST /users/invite`: creates invited user.
- `GET /short-urls/create`: short URL generation form.
- `POST /short-urls`: creates short URL.
- `GET /s/{shortCode}`: redirects to original URL.

### Controllers

- `DashboardController`: renders the role-based dashboard.
- `CompanyController`: handles client/company listing and creation.
- `UserInvitationController`: handles team member creation.
- `ShortUrlController`: handles short URL listing, generation, and redirects.
- `UserController`: handles user listing.

### Services

- `DashboardService`: prepares dashboard data for each role.
- `CompanyService`: creates companies and their Admin users.
- `UserInvitationService`: creates invited Admin/Member users.
- `ShortUrlService`: creates and resolves short URLs.
- `UserDirectoryService`: returns visible users based on role.

### Validation Requests

Validation is handled through FormRequest classes:

- `StoreCompanyRequest`
  - validates client/company name
  - validates admin email
- `StoreShortUrlRequest`
  - validates original URL
  - enforces unique original URL
- `StoreUserInvitationRequest`
  - validates name
  - validates email
  - validates role
  - validates company when required
- `ProfileUpdateRequest`
  - validates profile name and email updates

### Database Tables

- `companies`
  - stores client/company information
- `users`
  - stores users with `company_id` and `role`
- `short_urls`
  - stores original URL, generated short code, company, and creator

### UI Structure

- Dashboard page: `resources/views/dashboard.blade.php`
- Dashboard card component: `resources/views/components/dashboard-card.blade.php`
- Dashboard partials:
  - `resources/views/dashboard/partials/clients-table.blade.php`
  - `resources/views/dashboard/partials/short-urls-table.blade.php`
  - `resources/views/dashboard/partials/team-members-table.blade.php`
- Toast component:
  - `resources/views/components/toast.blade.php`



## Testing

Run all tests:

```bash
php artisan test
```

Feature tests cover:

- SuperAdmin client invite.
- SuperAdmin client listing.
- SuperAdmin read-only short URL listing.
- Admin short URL dashboard.
- Admin team member invite.
- Member short URL dashboard.
- Unique original URL validation.
