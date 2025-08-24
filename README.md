# NotifyOnce

A Laravel 12 application for **centralized in-app notifications**.
It provides an admin interface for creating notifications and a user-facing interface for viewing, managing, and marking them as read.

---

## Features
- **Admin Panel**
  - Create notifications (global or targeted to specific users)
  - Set expiry dates (stored in UTC)
  - Manage users and view unread counts
  - Impersonate any user for troubleshooting
- **User Experience**
  - Notification bell with unread counter
  - Notifications page (Unread / All tabs)
  - Mark notifications as read (idempotent)
  - Personal settings: toggle notifications, update email & phone
- **Validation**
  - Phone numbers validated and normalized via Abstract API
  - Email validated with Laravel built-in rules
- **Technical**
  - Laravel 12 + PHP 8.3
  - Tailwind CSS + Blade UI Kit
  - Factories & Seeders for demo data
  - Database optimized with proper indexes
  - All datetimes stored in **UTC**

---

## Quickstart

### Requirements
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL / PostgreSQL / SQLite

### Install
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

### Credentials
The database seeder creates a default admin account:
```bash
email: admin@example.com
password: password
```

### API Keys
Phone validation requires an Abstract API key.<br>
Sign up at https://www.abstractapi.com (free tier available).

```bash
# Update .env with your key:
ABSTRACT_API_KEY=your_api_key_here
```

## Documentation
For full developer documentation, see:
[docs/DEVELOPER_GUIDE.md](docs/DEVELOPER_GUIDE.md)
