# HomeFix

Home maintenance booking platform (PHP + MySQL).

## Structure

```
HOMEFIX_APP/
│
├── index.php                 (redirects to Frontend/index.php)
│
├── Backend/
│   ├── db.php                (database connection)
│   ├── schema.sql            (database schema + seed data)
│   ├── auth.php              (login / register / session helpers)
│   ├── services_db.php       (service catalog queries)
│   ├── user_db.php           (user profile queries)
│   ├── admin_db.php          (admin queries)
│   ├── login_handler.php
│   ├── register_handler.php
│   ├── profile_handler.php
│   ├── book_handler.php
│   ├── admin_handlers.php
│   └── logout.php
│
├── Frontend/
│   ├── index.php             (homepage)
│   ├── auth.php              (login / register page)
│   ├── services.php          (full catalog)
│   ├── book.php              (booking form)
│   ├── success.php           (booking confirmation)
│   ├── profile.php           (user profile)
│   ├── style.css
│   └── script.js
│
└── admin/
    ├── index.php             (dashboard)
    ├── manage_users.php
    ├── manage_technicians.php
    ├── manage_categories.php
    ├── manage_services.php
    ├── manage_bookings.php   (dispatch board)
    ├── view_bookings.php     (transaction logs)
    ├── manage_payments.php
    ├── manage_reviews.php
    └── manage_warranties.php
```

## Setup

1. Import `Backend/schema.sql` into MySQL (creates `homefix_db` with seed data).
2. Adjust the database credentials in `Backend/db.php` if needed.
3. Sign in with the seeded admin account `admin@homefix.com` / `admin123` and change the password immediately (it is upgraded to a secure hash on first login).

Note: the folder names `Backend` and `Frontend` are case-sensitive on Linux hosts; all internal paths use the exact casing.
