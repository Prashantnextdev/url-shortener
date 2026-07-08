# URL Shortener Assessment

## Implemented Features

### Authentication

- Laravel authentication scaffolding is implemented.
- Authenticated users are redirected to a role-based dashboard.

### User Roles

- `SuperAdmin`
- `Admin`
- `Member`

### SuperAdmin Dashboard

- Client/company listing with pagination.
- Invite client button.
- Client creation form with:
  - client/company name
  - admin email
- Client creation also creates an admin user for that company.
- Client admin password is saved as `12345678`.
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
- Admin can generate short URLs for their company.
- Admin can invite team members.
- Team member invite form includes:
  - name
  - email
  - role
- Invited team member password is saved as `12345678`.

### Member Dashboard

- URL shortener listing with pagination.
- Generate button.
- Members can view only their own generated short URLs.

### Short URL Management

- Short URL generation is available for Admin and Member users.
- Original URL validation includes:
  - required
  - valid URL format
  - max length
  - unique original URL
- Generated short URLs redirect to the original URL.

### Validation

- Validation is handled through FormRequest classes:
  - `StoreCompanyRequest`
  - `StoreShortUrlRequest`
  - `StoreUserInvitationRequest`
  - `ProfileUpdateRequest`

### UI

- Header navigation is simplified.
- Dashboard content changes based on user role.
- Success messages are shown as green toast notifications.
- Dashboard table/card markup is split into reusable Blade components and partials.

### Testing

- Feature tests cover:
  - SuperAdmin client invite
  - SuperAdmin client listing
  - SuperAdmin read-only short URL listing
  - Admin short URL dashboard
  - Admin team member invite
  - Member short URL dashboard
  - unique original URL validation
