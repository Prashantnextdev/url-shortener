# URL Shortener

A Laravel application for managing client companies, team members, and short URLs with role-based dashboards.

## Roles

- `SuperAdmin`: creates client companies and views all generated short URLs.
- `Admin`: manages one client company, invites team members, and creates short URLs for that company.
- `Member`: creates and views only their own short URLs.

## Main Features

- Superadmin dashboard with client listing and read-only short URL listing.
- Admin dashboard with short URL listing and team member listing.
- Member dashboard with personal short URL listing.
- Client invite creates a company and an admin user.
- Team member invite creates an admin/member user for the admin's company.
- Invited users are created with the static password `12345678`.


## Validation

Validation is handled with FormRequest classes:

- `StoreCompanyRequest`: validates client/company name and admin email.
- `StoreUserInvitationRequest`: validates team member name, email, role, and company when needed.
- `StoreShortUrlRequest`: validates URL format, max length, and uniqueness.
- `ProfileUpdateRequest`: validates profile name and email updates.

## Important Paths

- Routes: `routes/web.php`
- Dashboard controller: `app/Http/Controllers/DashboardController.php`
- Dashboard data service: `app/Services/DashboardService.php`
- Company creation service: `app/Services/CompanyService.php`
- User invitation service: `app/Services/UserInvitationService.php`
- Short URL service: `app/Services/ShortUrlService.php`
- Dashboard view: `resources/views/dashboard.blade.php`
- Dashboard table partials: `resources/views/dashboard/partials`
- Toast component: `resources/views/components/toast.blade.php`

## Setup

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Seed default data if needed:

```bash
php artisan db:seed
```

Build frontend assets:

```bash
npm run build
```

Start the Laravel server:

```bash
php artisan serve
```

## Tests

Run the test suite:

```bash
php artisan test
```

Current coverage includes:

- Superadmin client invite and dashboard listing.
- Superadmin read-only short URL listing.
- Admin short URL dashboard and team member invite.
- Member short URL dashboard.


## Notes

- Superadmins cannot generate short URLs.
- Admins can see all short URLs for their company.
- Members can see only URLs they created.
- The app stores passwords through Laravel's `hashed` cast on the `User` model.
