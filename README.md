# PHP Mini Tools (WAMP)

A small multi-page PHP mini-project built with plain PHP for Apache/PHP via WAMP.

## Project Files

- index.php: redirects to TP2 page for backward compatibility
- day1.php: TP2 tools page (calculator, age check, table, weekday)
- day2.php: TP3 contacts page with search and KPI statistics
- bonus.php: bonus page for small exercises
- secret.php: dedicated password-protected exercise page
- tp4.php: TP4 utility functions page
- tp5-login/: TP5 session login mini project
- tp6-galerie/: TP6 image upload gallery mini project
- tp7-blog/: TP7 MySQL blog CRUD mini project
- calculator.php: validation helpers and calculation logic used by TP2
- data/visit_counter.txt: visit counter storage (auto-created)
- data/guestbook.txt: guestbook storage (auto-created)

## Included Tools

- TP2:
   - Calculator for add, subtract, multiply, and divide
   - Age verification form
   - Multiplication table generator
   - Weekday calendar switch with Monday through Sunday only
- TP3:
   - Contacts page with 6 mock users (nom, prénom, tel, email, ville)
   - Search bar across all contact fields
   - KPI statistics: total contacts and percentage distribution by city
- Bonus page:
   - Contains small exercises only
   - TP routes are available directly in the header
- TP4:
   - Utility functions: age, email validation, price format, slug, text truncation
- TP5:
   - Login flow with sessions (login, verify, profile, logout)
- TP6:
   - Image upload with MIME and size validation + gallery listing
- TP7:
   - PDO CRUD blog (list, add, read, edit, delete) + schema.sql

## Run on WAMP

1. Make sure WAMP is running (Apache and PHP active).
2. Place this folder at:

   C:\wamp64\www\calculator-php

3. Open this URL in your browser:

   http://localhost/calculator-php/

4. Open TP pages directly if needed:

   - http://localhost/calculator-php/day1.php
   - http://localhost/calculator-php/day2.php
   - http://localhost/calculator-php/bonus.php
   - http://localhost/calculator-php/secret.php
   - http://localhost/calculator-php/tp4.php
   - http://localhost/calculator-php/tp5-login/
   - http://localhost/calculator-php/tp6-galerie/
   - http://localhost/calculator-php/tp7-blog/
   - http://localhost/calculator-php/final.php

## Final Project (Mock Data)

- Final page route: http://localhost/calculator-php/final.php
- No database is used; users and contacts are stored in PHP session.
- Demo login: admin@final.local / admin123
- Features available: register, login, logout, contacts CRUD, photo upload with type/size checks, and name search.

## Manual Test Cases

- 5 + 3 -> 8
- 9 - 4 -> 5
- 6 * 7 -> 42
- 8 / 2 -> 4
- 8 / 0 -> Division by zero error
- Empty or non-numeric fields -> validation error
- Age 18+ -> access granted
- Any number plus limit -> multiplication table rows
- Weekday selector -> shows the selected weekday from the weekday list
- TP3 search "paris" -> returns contacts from Paris
- TP3 search by partial email or tel -> returns matching contacts
- TP3 KPI city percentages -> based on all 6 contacts
- Bonus page visit counter increments on each refresh
- Bonus page guestbook writes and displays messages from file storage
- Secret page unlocks protected content with password: php2026
