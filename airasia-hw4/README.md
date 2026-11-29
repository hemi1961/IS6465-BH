# AirAsia Rewards Redemption System (HW4)

A PHP and SQLite web application implementing the AirAsia Rewards Redemption System with authentication, PHP session management, server-side role-based authorization, Gift Card CRUD management, customer creation, customer profiles, and transactional gift card redemption.

## Setup & Running in GitHub Codespaces

1. Start the PHP built-in development server from the project root:
   ```bash
   php -S 0.0.0.0:8000
   ```
2. Open `login.php` in your browser.
3. To rebuild the SQLite database from scratch at any time:
   ```bash
   rm -f database/rewards.db
   sqlite3 database/rewards.db < database/schema.sql
   sqlite3 database/rewards.db < database/seed.sql
   ```
4. To run the validation test harness from the terminal:
   ```bash
   php tests/validation-tests.php
   ```

## Test Accounts

| Role | Username | Password | Starting Points |
|------|----------|----------|-----------------|
| Admin | `bsmith` | `mysecret` | 10,000 |
| Customer | `pjones` | `acrobat` | 6,000 |

All passwords are stored as salted bcrypt hashes in `database/rewards.db` and `database/seed.sql`.

## Use Case Traceability

| Use case | PHP page(s) | Database table(s) | Test evidence |
|----------|-------------|-------------------|---------------|
| Login | login.php, authenticate.php | USER | Verified successful login for Admin (`bsmith`) and Customer (`pjones`), session regeneration, and generic error message on invalid credentials. |
| Logout | logout.php | Session only | Clicked Logout and confirmed session destruction and redirect to `login.php` when attempting to revisit protected URLs. |
| View a list of gift cards | card-list.php | GIFTCARD | Logged in and verified all 20 seeded Gift Card records render with images, names, and points. |
| View details of one gift card | card-details.php | GIFTCARD | Clicked a card link and confirmed read-only details load safely and role-appropriate action buttons display. |
| Add data for a new gift card | card-add.php | GIFTCARD | Logged in as Admin, submitted valid Gift Card data, and confirmed the new record appeared on `card-list.php`. |
| Update data for one gift card | card-update.php, card-details.php | GIFTCARD | Logged in as Admin, updated card fields, and verified updated values persisted on `card-details.php` and in SQLite. |
| Delete a card | card-delete.php, card-details.php | GIFTCARD | Logged in as Admin, confirmed POST deletion, and verified removal from `card-list.php`. |
| Add a customer | cust-add.php | USER, ACCOUNT | Logged in as Admin, created a new customer, verified duplicate username check, and confirmed the password is stored as a hash in SQLite. |
| View customer profile and points | customer-profile.php | USER, ACCOUNT, REDEMPTION | Logged in as `pjones` and confirmed only their own profile, point balance, and redemption history display regardless of URL parameters. |
| Redeem gift cards | redeem.php, process-redemption.php | ACCOUNT, GIFTCARD, REDEMPTION | Redeemed a 5,000-point card as `pjones` (record inserted and points reduced by 5,000) and attempted a 10,000-point card (blocked with no database changes). |
