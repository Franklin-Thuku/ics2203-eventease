# EventEase — ICS 2203 Final Project

**Campus Event Registration Platform**

EventEase is a dynamic web application that lets students browse campus events, filter by category, and register online with real-time capacity tracking. Organizers can add new events through an admin form. The project uses **PHP** and **MySQL** on the back-end and **JavaScript** on the front-end, with a fully **mobile-responsive** layout.

---

## Project Writeup

### What EventEase Does

Students visit the site to discover workshops, seminars, sports, career events, and social activities. Each event shows its date, time, location, and remaining spots. When a student registers, their information is validated on both the client (JavaScript) and server (PHP), then saved to a MySQL database. Duplicate registrations (same email or student ID for one event) are prevented.

---

## Distinctiveness and Complexity

EventEase stands apart from typical course projects (blogs, to-do lists, or simple contact forms) in several ways:

1. **Real-time capacity management** — The system tracks how many spots remain per event using SQL aggregation (`COUNT` + `LEFT JOIN`). Registration is blocked when an event is full, both in the UI and on the server.

2. **Dual-layer validation** — Registration uses JavaScript for instant feedback (blur/input validation, regex patterns) and PHP for secure server-side validation before any database write. This mirrors production web applications.

3. **AJAX form submission** — The registration form submits via `fetch()` to a JSON API endpoint without a full page reload, improving user experience while still persisting data through PHP/PDO.

4. **Live search and filtering** — The events page uses JavaScript to filter cards by category and search keyword without requesting the server again.

5. **Relational database design** — Two related tables (`events` and `registrations`) with foreign keys, unique constraints, and seed data for demonstration.

6. **Responsive admin workflow** — Organizers can create events through a separate PHP form with its own server-side validation.

**Complexities involved:**
- Coordinating client and server validation rules so they stay consistent
- Preventing race conditions on capacity (server checks count before insert)
- Handling duplicate key errors from MySQL gracefully
- Supporting correct asset/link paths from both root pages and the `admin/` subdirectory
- Building a mobile-first layout with a collapsible navigation menu

---

## Design Approach

| Decision | Why we used it |
|----------|----------------|
| **PHP + PDO + MySQL** | Required by the course; PDO provides prepared statements against SQL injection |
| **Mobile-first CSS** | Ensures the site works on phones first, then scales up with media queries |
| **Separation of concerns** | `config/`, `includes/`, `api/`, and `assets/` keep code organized and maintainable |
| **JSON API for registration** | Allows JavaScript validation UX while PHP handles persistence securely |
| **No front-end framework** | Keeps the project focused on course fundamentals (vanilla JS, PHP, SQL) |
| **Sticky header + card grid** | Modern, accessible layout that works across screen sizes |

---

## Group Member Contributions

> **Customize this section with your actual group member names and roles.**

| Member | Contributions |
|--------|---------------|
| **[Member 1 Name]** | Project concept, database schema (`database/schema.sql`), PHP API (`api/register.php`), documentation |
| **[Member 2 Name]** | Front-end pages (`index.php`, `events.php`, `register.php`), CSS responsive design |
| **[Member 3 Name]** | JavaScript validation (`validation.js`, `events.js`), admin page (`admin/create-event.php`) |
| **[Member 4 Name]** | Testing, UI polish, README writeup, reflection section |

---

## File Structure — What Each File Contains

```
ics2203-eventease/
├── index.php                 # Homepage: hero, stats, featured events from DB
├── events.php                # Full event listing with search/filter UI
├── register.php              # Registration form for a single event (by ?id=)
├── admin/
│   └── create-event.php      # Form to add new events (PHP server validation)
├── api/
│   └── register.php          # JSON endpoint: validates & inserts registrations
├── config/
│   ├── app.php               # Path helpers (url(), asset()) for subdirectories
│   └── database.php          # PDO connection settings and getDBConnection()
├── database/
│   └── schema.sql            # MySQL schema, tables, and sample seed data
├── includes/
│   ├── header.php            # HTML head, navigation, opens <main>
│   └── footer.php            # Footer, script tags, closes HTML
├── assets/
│   ├── css/
│   │   └── style.css         # Mobile-first responsive styles
│   └── js/
│       ├── main.js           # Mobile navigation toggle
│       ├── events.js         # Live search and category filtering
│       └── validation.js     # Form validation + AJAX submission
└── README.md                 # This documentation file
```

### File Details

- **`index.php`** — Queries upcoming events and registration counts; displays featured cards and site statistics.
- **`events.php`** — Lists all events; embeds `data-*` attributes for JavaScript filtering.
- **`register.php`** — Loads one event by ID; renders the validated registration form or a "fully booked" message.
- **`admin/create-event.php`** — POST handler for creating events with PHP validation.
- **`api/register.php`** — Accepts JSON POST; validates fields, checks capacity, inserts into `registrations`.
- **`config/database.php`** — Edit `DB_HOST`, `DB_USER`, `DB_PASS` to match your MySQL setup.
- **`database/schema.sql`** — Run once to create the `eventease` database and sample events.

---

## How to Run the Application

### Prerequisites

1. **PHP 8.0+** (with PDO MySQL extension)
2. **MySQL** or **MariaDB**
3. A local web server — choose one:
   - **XAMPP** / **WAMP** / **Laragon** (recommended on Windows)
   - **PHP built-in server** (for quick testing)
   - **IIS** with PHP installed

### Step 1: Set Up the Database

1. Start MySQL (via XAMPP Control Panel, WAMP, etc.).
2. Open **phpMyAdmin** or the MySQL command line.
3. Import or run the schema file:

```bash
mysql -u root -p < database/schema.sql
```

Or in phpMyAdmin: Import → select `database/schema.sql`.

### Step 2: Configure Database Credentials

Edit `config/database.php` if your MySQL username/password differs from the defaults:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'eventease');
define('DB_USER', 'root');
define('DB_PASS', '');  // your MySQL password
```

### Step 3: Start the Web Server

**Option A — XAMPP/WAMP/Laragon**

Copy the `ics2203-eventease` folder into your web root:
- XAMPP: `C:\xampp\htdocs\`
- WAMP: `C:\wamp64\www\`

Then open: `http://localhost/ics2203-eventease/`

**Option B — PHP Built-in Server**

From the project folder:

```bash
cd ics2203-eventease
php -S localhost:8000
```

Then open: `http://localhost:8000/`

### Step 4: Test the Application

1. Visit the **Home** page — you should see featured events.
2. Go to **Events** — try search and category filters.
3. Click **Register** on an event — submit the form with valid data.
4. Try invalid data (bad email, short student ID) — JavaScript should show errors.
5. Register twice with the same email — server should reject the duplicate.
6. Go to **Add Event** — create a new event and confirm it appears in the list.
7. Resize the browser or use phone view — layout should remain usable.

---

## Additional Information

### Technologies Used

- PHP 8+ (PDO, prepared statements, server-side validation)
- MySQL (InnoDB, foreign keys, unique constraints)
- JavaScript (ES6+, Fetch API, DOM manipulation, regex validation)
- HTML5 semantic markup
- CSS3 (Flexbox, Grid, media queries, custom properties)

### Security Measures

- Prepared statements for all database queries
- `htmlspecialchars()` for output escaping (XSS prevention)
- Server-side re-validation of all form inputs
- HTTP status codes for API errors (422, 409, 404, 500)

### Sample Login / Test Data

No login is required. Sample events are inserted by `schema.sql`. Use any valid registration data, for example:

- **Name:** Jane Doe  
- **Email:** jane.doe@university.edu  
- **Student ID:** STU2026001  
- **Phone:** 0712345678  

---

## Final Reflection

> **Customize this section with your group's actual experience.**

### Our Development Journey

We started by brainstorming project ideas that would meet the course requirements while being genuinely useful on campus. We chose event registration because it naturally requires forms, a database, validation, and a polished user interface.

### Challenges

- **Aligning JavaScript and PHP validation** — We had to keep regex rules and error messages consistent across `validation.js` and `api/register.php`.
- **Capacity tracking** — Understanding how to use `LEFT JOIN` and `GROUP BY` to count registrations per event took practice.
- **Responsive navigation** — Getting the mobile hamburger menu to toggle correctly without breaking desktop layout required careful CSS media queries.
- **Environment setup** — Ensuring PHP, MySQL, and the web server were all configured correctly on different group members' machines.

### Wins

- Successfully built a working end-to-end flow: browse → register → save to database.
- The live search/filter on the events page feels fast and professional.
- The mobile layout works well on small screens without a separate mobile site.
- Clear folder structure made it easy to divide work among group members.

### What We Learned

- How PHP and JavaScript work together in a modern (but framework-free) web app
- The importance of validating data on the server even when the client already validates
- How to design relational database schemas with constraints that enforce business rules
- Mobile-first CSS is easier to maintain than retrofitting desktop designs for phones
- Good documentation helps teammates and instructors understand the project quickly

---

## License

This project was created for **ICS 2203** coursework. All rights reserved by the project group.
