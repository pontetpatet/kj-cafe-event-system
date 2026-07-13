# KJ Café — Coffee Shop Event Management System

A full-stack event management and RSVP system built for a coffee shop, letting customers browse and reserve seats at events (open mics, trivia nights, tastings, book clubs) while staff manage the shop's full event calendar.

Originally a group project showcasing a simple CRUD functionality, later rebuilt with bug fixes, security hardening, new features, and a full visual redesign.

## Features

- User registration and login (with hashed passwords)
- Create, edit, and delete events (title, date, time, location, category, seat capacity)
- RSVP system with live seat tracking — events auto-lock once full
- Staff/employee role — staff can view and manage every event shop-wide, not just their own
- Search and filter events by title, location, or category
- Styled delete-confirmation modal (no browser popups)
- Flash message system for clear success/error feedback
- Warm, coffee-shop-themed responsive design

## Tech stack

**Backend:** PHP (procedural, `mysqli`), MySQL
**Frontend:** Bootstrap 4, custom CSS, vanilla JS
**Environment:** XAMPP (Apache + PHP + MySQL) for local development

## Want to run locally?

1. Install [XAMPP](https://www.apachefriends.org)
2. Copy this folder into `htdocs` as `kj-cafe` (folder name matters — internal links are absolute, e.g. `/kj-cafe/...`)
3. Start Apache and MySQL in the XAMPP Control Panel
4. Open `http://localhost/phpmyadmin`, create a database named `event_db`
5. Import `event_db.sql` into that database
6. Visit `http://localhost/kj-cafe/index.php`

## Notes

- Default DB credentials in `includes/config.php` match XAMPP's defaults (`root` / no password) — update if yours differ.
- This project intentionally keeps auth simple (session-based, no JWT/OAuth) since it's a single small-business use case, not a multi-tenant system.