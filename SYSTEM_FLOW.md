# BillMo System Flow Reviewer

## 1. System Overview
BillMo is a CodeIgniter 4 web application with two main roles:

- `admin`: manages users and reviews audit logs
- `normal`: computes bills, saves client information, and views personal billing history

The system follows a basic MVC flow:

1. A route receives the request.
2. A controller validates the session and role.
3. The controller calls models or query logic.
4. Data is passed to a view.
5. Some pages use JavaScript only for UI updates, but saving still happens on the server.

## 2. Main Entry Flow
### Login flow
File references:
- [app/Config/Routes.php](c:/xampp/htdocs/BillMo/app/Config/Routes.php)
- [app/Controllers/Home.php](c:/xampp/htdocs/BillMo/app/Controllers/Home.php)
- [app/Models/usermodel.php](c:/xampp/htdocs/BillMo/app/Models/usermodel.php)
- [app/Views/user/login.php](c:/xampp/htdocs/BillMo/app/Views/user/login.php)

Flow:

1. User opens `/`.
2. `Home::index()` loads the login page.
3. Login form submits to `POST /login`.
4. `Home::login()` reads `email` and `password`.
5. The controller checks the `users` table by email.
6. Password is validated with `password_verify()`, with a plain-text fallback for older records.
7. If login succeeds, session data is stored:
   - `user_id`
   - `name`
   - `email`
   - `role`
   - `is_logged_in`
8. The system writes an audit log entry to `audit_logs`.
9. Redirect depends on role:
   - `admin` -> `/admin`
   - `normal` -> `/local`

### Bootstrap admin recovery flow
This is a safety fallback in `Home::restoreBootstrapAdmin()`.

Flow:

1. If login fails against the database, the controller checks for:
   - email: `admin@gmail.com`
   - password: `admin123`
2. If there is no remaining admin in the `users` table, the system recreates a bootstrap admin.
3. The restored admin is logged in and redirected to `/admin`.

Purpose:
This prevents total admin lockout if the last admin account was deleted.

### Logout flow
Flow:

1. User submits `POST /logout`.
2. `Home::logout()` writes a logout entry to `audit_logs`.
3. Session is destroyed.
4. User is redirected back to login.

## 3. Admin Flow
File references:
- [app/Controllers/admincontroller.php](c:/xampp/htdocs/BillMo/app/Controllers/admincontroller.php)
- [app/Views/client/admin.php](c:/xampp/htdocs/BillMo/app/Views/client/admin.php)
- [app/Views/manage/m_user.php](c:/xampp/htdocs/BillMo/app/Views/manage/m_user.php)
- [app/Views/logs/auditrails.php](c:/xampp/htdocs/BillMo/app/Views/logs/auditrails.php)

### Admin dashboard flow
1. Admin opens `/admin`.
2. `AdminController::index()` checks `session('role')`.
3. If the role is not `admin`, access is denied.
4. The controller loads all rows from:
   - `users`
   - `audit_logs`
5. Data is passed to the admin dashboard view.

### Manage users flow
Routes involved:
- `GET /admin/manage-users`
- `GET /admin/users`
- `POST /admin/users`
- `PUT /admin/users/{id}`
- `DELETE /admin/users/{id}`

Flow:

1. Admin opens `/admin/manage-users`.
2. `AdminController::manageUsers()` loads the page with initial user data.
3. The page uses JavaScript and fetches the user API endpoints for CRUD actions.

#### Create user
1. Frontend submits form data to `POST /admin/users`.
2. `AdminController::createUser()` validates required fields.
3. Password is hashed.
4. User is inserted into `users`.
5. Audit entry `create_user` is written.
6. JSON response returns the new ID.

#### Update user
1. Frontend sends JSON to `PUT /admin/users/{id}`.
2. `AdminController::updateUser()` loads the existing user.
3. If role is being changed from admin to non-admin, the system checks whether that account is the last admin.
4. If it is the last admin, update is blocked.
5. Otherwise, changed fields are updated.
6. If a new password is provided, it is hashed and saved.
7. Audit entry `update_user` is written.

#### Delete user
1. Frontend sends `DELETE /admin/users/{id}`.
2. `AdminController::deleteUser()` loads the target user.
3. If the user is the last admin, deletion is blocked.
4. Otherwise the row is deleted from `users`.
5. Audit entry `delete_user` is written.

### Audit trails flow
1. Admin opens `/admin/audit-trails` or views audit sections from the dashboard.
2. `AdminController::auditTrails()` loads rows from `audit_logs`.
3. The controller enriches each log by matching `user_id` with the `users` table.
4. The view shows:
   - actor name
   - actor role
   - actor email
   - action
   - description
   - timestamp

## 4. Normal User Flow
File references:
- [app/Controllers/localcontroller.php](c:/xampp/htdocs/BillMo/app/Controllers/localcontroller.php)
- [app/Models/billsmodel.php](c:/xampp/htdocs/BillMo/app/Models/billsmodel.php)
- [app/Models/clientsmodel.php](c:/xampp/htdocs/BillMo/app/Models/clientsmodel.php)
- [app/Views/client/local.php](c:/xampp/htdocs/BillMo/app/Views/client/local.php)
- [public/assets/js/local-dashboard.js](c:/xampp/htdocs/BillMo/public/assets/js/local-dashboard.js)

### Local dashboard flow
1. Normal user opens `/local`.
2. `LocalController::index()` verifies:
   - `is_logged_in`
   - role is `normal`
3. The system writes `view_local_dashboard` to `audit_logs`.
4. The dashboard loads:
   - user-scoped billing records from `bills`
   - user-scoped action logs from `audit_logs`

### Bill computation flow
This is the most important business flow in the app.

Input fields:
- client name
- address
- meter number
- billing month
- units consumed

Frontend behavior:
- [public/assets/js/local-dashboard.js](c:/xampp/htdocs/BillMo/public/assets/js/local-dashboard.js) updates the preview live.
- It calculates rate and total on-screen for instant feedback.
- This preview does not replace server saving.

Server flow:

1. User submits the form to `POST /local/compute`.
2. `LocalController::compute()` validates the session role.
3. Form input is collected.
4. `BillsModel::computeBill()` calculates the computed bill payload.
5. `ClientsModel::saveClientProfile()` stores or updates the client in `clients`.
6. `BillsModel::saveComputedBill()` stores the computed bill in `bills` under the logged-in `user_id`.
7. Audit entry is written:
   - `compute_bill` when save succeeds
   - `compute_bill_preview` when the bill could not be saved
8. The dashboard reloads with:
   - computed summary
   - save status message
   - cleared form inputs

### Billing formula flow
Inside `BillsModel`, the bill uses slab pricing:

- first 1 to 200 units -> `10.00`
- next 201 to 500 units -> `13.00`
- 501 and above -> `15.00`

Computation process:

1. Split total units into three tier buckets.
2. Multiply each bucket by its rate.
3. Add all tier charges.
4. Add service fee, which is currently `0` in the form flow.
5. Save:
   - `billing_month`
   - `units_consumed`
   - `rate_per_unit`
   - `total_amount`

## 5. Database Table Roles
### `users`
Purpose:
- stores login credentials and roles

Important fields:
- `id`
- `name`
- `email`
- `role`
- `password`

### `clients`
Purpose:
- stores client profile information used during bill computation

Important fields:
- `id`
- `name`
- `address`
- `m_num`
- `created_at`

Behavior:
- if meter number matches an existing client, the client profile is updated
- if no match exists, a new client row is created

### `bills`
Purpose:
- stores saved billing records for the logged-in normal user

Important fields:
- `id`
- `user_id`
- `name`
- `billing_month`
- `units_consumed`
- `rate_per_unit`
- `total_amount`

### `audit_logs`
Purpose:
- stores activity history for admin and normal users

Important fields:
- `id`
- `user_id`
- `action`
- `description`
- `created_at`

## 6. Security and Guard Logic
### Role guards
- `AdminController::requireAdmin()` protects admin-only pages and APIs.
- `LocalController::requireUser()` protects normal-user pages and billing actions.

### Last-admin protection
The system blocks two risky actions:

- deleting the last admin
- demoting the last admin to a non-admin role

This logic lives in `AdminController::isLastAdmin()`.

### Password handling
- New and updated passwords are hashed with `password_hash()`.
- Login uses `password_verify()` first.
- There is also a plain-text fallback for older records.

## 7. Frontend Flow Summary
### Login page
- Branded login screen
- submits credentials to `Home::login()`

### Admin dashboard
- shows user counts and audit information
- links to manage users and audit trails

### Manage users page
- admin CRUD screen
- uses fetch-based JavaScript for async user operations
- now styled like the front page and includes a looping video panel

### Local dashboard
- compute bill form
- live preview panel
- billing history table
- action trail table

## 8. End-to-End Flow Examples
### Example A: Admin creates a normal user
1. Admin logs in.
2. Admin opens Manage Users.
3. Admin fills create form.
4. User is inserted into `users`.
5. Audit log records the creation.
6. New user can log in from the login page.

### Example B: Normal user computes a bill
1. Normal user logs in.
2. User opens Local Dashboard.
3. User enters client info, meter number, billing month, and units.
4. Frontend preview updates automatically.
5. User submits the form.
6. Client info is stored in `clients`.
7. Bill is stored in `bills` under that user.
8. Audit log records the compute action.
9. Saved bill appears in billing history.

### Example C: Last admin protection
1. Admin tries to delete or demote the only remaining admin account.
2. Controller checks admin count.
3. Request is rejected.
4. The system preserves at least one admin account.

## 9. Quick Review Questions
1. What decides whether a user goes to `/admin` or `/local` after login?
2. Why does the system keep both `clients` and `bills` tables?
3. What model contains the slab billing computation?
4. What stops the last admin from being deleted?
5. Which table stores activity history?
6. What part of the system updates the live bill preview before submit?
7. What session values are required for the normal-user dashboard to open?

## 10. One-Line Summary
BillMo is a role-based billing system where admins manage users and audit logs, while normal users compute electric bills, save client profiles, and store billing records through a guarded MVC flow.
