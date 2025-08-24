# NotifyOnce – Developer Guide

## Overview
NotifyOnce is a Laravel 12 application providing a centralized notification system:
- **Admin side**: create and manage notifications (global or targeted).
- **User side**: receive notifications, toggle preferences, mark read/unread.
- **Impersonation**: admin can impersonate any user for troubleshooting.
- **Validation**: phone numbers validated via Abstract API.
- **Persistence**: notifications stored in DB, reads tracked separately.
- **UI**: Tailwind CSS.

---

## Architecture

### Tech Stack
- **Backend**: Laravel 12, PHP 8.2
- **Frontend**: Blade + Tailwind CSS
- **Database**: MySQL / PostgreSQL / SQLite
- **Validation**: Abstract API (phone), built-in Laravel (email)
- **Tooling**:
  - `pint` pre-commit hook
  - Factories + Seeders for demo data

### Key Concepts
- **AppNotification** → the core notification entity
- **NotificationRead** → tracks which users have marked a notification as read
- **User Settings** → control notification opt-in, email, phone
- **Impersonation** → admin feature to act as another user

---

## Database Schema

### users
| Column                | Type     | Notes                                   |
|------------------------|----------|-----------------------------------------|
| id                     | bigint   | PK                                      |
| name                   | string   |                                         |
| email                  | string   | unique                                  |
| phone                  | string   | raw input                               |
| phone_e164             | string   | normalized to E.164                     |
| notifications_enabled  | boolean  | default true                            |

### app_notifications
| Column              | Type      | Notes                                   |
|---------------------|-----------|-----------------------------------------|
| id                  | bigint    | PK                                      |
| type                | enum      | marketing / invoices / system           |
| short_text          | string    | message snippet                         |
| destination_type    | enum      | all / user                              |
| destination_user_id | bigint    | nullable, set if destination_type=user  |
| expires_at          | datetime  | UTC                                     |
| created_by          | bigint    | admin user id                           |

Indexes:
- `(destination_type, destination_user_id, expires_at)`
- `created_by`

### notification_reads
| Column              | Type      | Notes                                   |
|---------------------|-----------|-----------------------------------------|
| id                  | bigint    | PK                                      |
| user_id             | bigint    |                                         |
| app_notification_id | bigint    |                                         |
| read_at             | datetime  | UTC                                     |

Indexes:
- unique `(user_id, app_notification_id)`
- index `(user_id)`

---

## Notification Lifecycle

1. **Admin creates notification**
   - Choose type (marketing, invoices, system)
   - Choose destination (all / user)
   - Optionally set expiry date (stored in UTC)

2. **User sees unread count**
   - Displayed in top-bar bell
   - Computed: `active notifications - already read`

3. **User views notifications list**
   - Tabs: **Unread** or **All**
   - Mark-as-read button inserts into `notification_reads`

4. **User manages settings**
   - Toggle `notifications_enabled`
   - Update email (unique)
   - Update phone → validated against Abstract API and stored normalized in `phone_e164`

---

## Impersonation

- **Start impersonation**: Admin clicks "Impersonate" on Users list.
- **Middleware** (`Impersonate`) swaps `auth()->user()` with impersonated user.
- **Stop impersonation**: Banner + button calls `ImpersonationController@stop`.
- **Storage**:
  - `impersonate_id` in session
  - `impersonator_id` to restore admin later

---

## Validation

- **Phone**: Abstract API
  - Frontend sends phone string, backend queries API, normalizes to E.164, ensures type=mobile.
- **Email**: built-in Laravel validator → `required|email|unique:users,email,{id}`

---

## Timezones

- All datetimes stored in **UTC**.
- Frontend `<input type="datetime-local">` → by default local system time.
- Options to normalize:
  - Send ISO-8601 with offset (`2025-08-24T19:30:00+05:30`)
  - Or send local + `tz` field (IANA name, e.g. `Asia/Kolkata`)
- On display: convert back to `config('app.timezone')` or per-user `timezone`.

---

## Developer Setup

```bash
git clone <repo-url>
cd notify-once
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run dev
php artisan serve
```
