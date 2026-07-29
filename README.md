# College Event Registration Portal 🎓

A full-stack event registration system that lets students browse events, view details, and register online, with an admin panel to manage events and track live participant counts.

## Features
- **Student side** — browse events, view details, register with one click, view registration status on a personal dashboard.
- **Admin panel** — create/update/delete events, view registered participants per event, and track live registration counts.
- **Auto-close on capacity** — once an event hits its capacity, registration is automatically closed (checked atomically with a row lock so two students can't both grab the last seat).
- **Auth** — separate login for students and admins, passwords hashed with PHP's `password_hash()`.

## Tech Stack
- **Backend:** PHP (PDO for database access — no raw SQL string concatenation, all queries parameterized)
- **Database:** MySQL
- **Frontend:** HTML, CSS, vanilla JavaScript (minimal — mostly server-rendered PHP)

## Project Structure
```
EventPortal/
├── admin/              # Admin panel: login, dashboard, create/edit/delete events, participants
├── includes/           # db.php (connection), auth.php (session helpers), header/footer
├── css/                 # Stylesheet
├── index.php            # Public event listing
├── event.php             # Event detail + registration
├── register.php / login.php / logout.php / dashboard.php   # Student auth + dashboard
└── schema.sql             # Full MySQL schema
```

## Setup

1. Create the database and tables:
   ```
   mysql -u root -p < schema.sql
   ```
2. Set your DB credentials as environment variables (or edit the defaults in `includes/db.php` directly for local dev):
   ```
   export DB_HOST=localhost
   export DB_NAME=event_portal
   export DB_USER=root
   export DB_PASS=your_password
   ```
3. Serve the app with PHP's built-in server for local testing:
   ```
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000`

To create your first admin account, insert one directly since admin signup isn't exposed publicly:
```sql
INSERT INTO admins (name, email, password)
VALUES ('Admin', 'admin@example.com', '<bcrypt hash — generate with PHP password_hash()>');
```

## Design Decisions
- **Prepared statements everywhere** — all queries use PDO parameter binding, so user input is never concatenated directly into SQL (prevents SQL injection).
- **Race-condition-safe capacity check** — registration uses a transaction with `SELECT ... FOR UPDATE` to lock the event row while checking + inserting, so two students registering for the last open seat at the same instant can't both succeed.
- **Client- and server-side validation** — HTML `required` attributes for quick feedback, but every field is re-validated server-side since client checks can be bypassed.

## Possible Improvements
- Email confirmation on registration
- Waitlist for full events instead of a hard close
- CSV export of participants for admins
