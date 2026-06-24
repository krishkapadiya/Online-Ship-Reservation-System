# Online Ship Reservation System - Code Guide

This document provides a technical overview of the "Online Ship Reservation System" to help you understand, manage, and extend the codebase.

## 1. Project Overview

The system is a PHP-based web application allowing passengers to book ship tickets and admins/owners to manage the fleet and schedules.

-   **Frontend**: HTML, CSS, JavaScript (Bootstrap 4, AdminLTE).
-   **Backend**: Core PHP (Non-framework).
-   **Database**: MySQL.

## 2. Directory Structure

The project is organized as follows:

-   **`root/`**: Contains the landing page and global configurations.
    -   `index.php`: The main landing page visible to public users.
    -   `conn.php`: Database connection settings.
    -   `pro/`: **The Core Application Logic**. almost all functionality resides here.

### The `pro/` Directory
This is where the user, admin, and owner dashboards live.

-   **`pro/individual.php`**: **Passenger Dashboard Controller**.  It handles the logic forlogged-in passengers.
-   **`pro/admin.php`**: **Admin Dashboard Controller**. Handles logic for system administrators.
-   **`pro/signin.php`**: Passenger login page.
-   **`pro/owner-login.php`**: Boat owner login page.
-   **`pro/individual/`**: Contains the *content* files for the passenger dashboard (e.g., `reg.php` for booking, `status.php` for history).
-   **`pro/admin/`**: Contains the *content* files for the admin dashboard (e.g., `boat.php`, `route.php`).

## 3. How logic Works

### The "Controller" Pattern
The dashboards (`individual.php`, `admin.php`) act as **Single Page Controllers**. Instead of having separate files for every visible full page, they include different content snippets based on the URL.

**Example:**
When you visit: `individual.php?page=reg`

1.  **`individual.php`** loads.
2.  It checks the `page` parameter: `$_GET['page']`.
3.  It sees `page` is `reg`.
4.  It **includes** the file `individual/reg.php` into the main content area.

Code Snippet from `individual.php`:
```php
if (!isset($_GET['page']))
    include 'individual/index.php'; // Default Home
elseif ($_GET['page'] == 'reg')
    include 'individual/reg.php';   // Booking Page
elseif ($_GET['page'] == 'logout') {
    // Handle logout
}
```

**Why this is good**:
-   **Consistent Look**: The Header, Sidebar, and Footer are loaded once in the main file (`individual.php`), so you don't repeat that code in every sub-page.
-   **Security**: Authentication checks are done at the top of the main file.

### file Inclusion Map

| URL Parameter (`?page=`) | Controller File | Included Content File | Purpose |
| :--- | :--- | :--- | :--- |
| **(none)** | `individual.php` | `individual/index.php` | Dashboard Home |
| `reg` | `individual.php` | `individual/reg.php` | New Booking |
| `paid` | `individual.php` | `individual/paid.php` | View Bookings |
| `feedback` | `individual.php` | `individual/feedback.php` | User Feedback |
| **(none)** | `admin.php` | `admin/index.php` | Admin Home |
| `boat` | `admin.php` | `admin/boat.php` | Manage Ships |
| `route` | `admin.php` | `admin/route.php` | Manage Routes |

## 4. Key Files to Know

-   **`conn.php`**:
    -   Use this to change database credentials (`$servername`, `$username`, `$password`, `$dbname`).
-   **`pro/session.php`**:
    -   Included at the top of protected pages. It checks if `$_SESSION['user_id']` exists. If not, it redirects to the login page.
-   **`pro/includes/`**:
    -   `inc-header.php` & `inc-nav.php`: Common header/nav used by some standalone pages (like signup).

## 5. How to Modify Things

### To Change the Dashboard Menu:
Edit `pro/individual.php` (lines ~76-121). Add a new `<li>` entry pointing to `?page=your_new_page`.

### To Add a New Page:
1.  Create a file `your_new_page.php` inside `pro/individual/`.
2.  Open `pro/individual.php`.
3.  Add a generic `elseif` block in the PHP section (lines ~142+):
    ```php
    elseif ($_GET['page'] == 'your_new_page')
        include 'individual/your_new_page.php';
    ```

### To Change Styles:
-   **Global Styles**: Look for `dist/css/adminlte.min.css` (This uses the AdminLTE template).
-   **Landing Page**: Styles are embedded in `index.php` head or separate CSS in `css/`.

## 6. Easy Learning Path
1.  **Start with `index.php`**: See how the landing page works.
2.  **Check `conn.php`**: Ensure you know the DB connection.
3.  **Trace the Login**: Open `signin.php` -> See how it sets `$_SESSION['user_id']` -> Redirects to `individual.php`.
4.  **Explore the Dashboard**: Open `individual.php` -> See how it includes files from the `individual/` folder.

---

## 7. Recent Changes & New Features

This section documents all important new additions and modifications made to the project. Use this as a **changelog** when you return to the codebase after a break.

---

### 7.1 ✅ Super Admin Panel (`pro/superadmin/`)

This is a **completely new** role and panel added to the system. It sits above the regular Admin and Boat Owner roles.

**What it does:**
-   A **Super Admin** has a bird's-eye view of the entire platform — all owners, all passengers, all ships, all revenue.
-   It is a **separate panel** from the normal `/pro/admin.php` panel (which is now used by Boat Owners).

**New Files:**

| File | Purpose |
| :--- | :--- |
| `pro/superadmin/login.php` | Super Admin login page |
| `pro/superadmin/session.php` | Session guard — protects all superadmin pages. Checks for `$_SESSION['superadmin']` |
| `pro/superadmin/dashboard.php` | Main dashboard showing system-wide stats (Owners, Passengers, Ships, Bookings, Revenue) |
| `pro/superadmin/owners.php` | Full owner management (Add, Activate, Deactivate, Delete, Approve/Reject pending owners) |
| `pro/superadmin/owner-details.php` | Deep-dive into a specific owner's data (their ships, schedules, bookings) |
| `pro/superadmin/reports.php` | System-wide reports |
| `pro/superadmin/settings.php` | Super Admin account settings |
| `pro/superadmin/logout.php` | Handles logout and session destroy |

**How to login as Super Admin:**
-   Visit: `pro/superadmin/login.php`
-   It authenticates against the `users` table (same table as the regular Admin, but with superadmin flag)

**Session Variable Used:** `$_SESSION['superadmin']` (stores the super admin's user ID)

---

### 7.2 ✅ Boat Owner Role & Dashboard (`pro/owner-dashboard.php`)

Previously, the site only had **Passengers** and **Admins**. A new **Boat Owner** role was introduced. Owners are independent operators who manage their own fleet.

**What changed:**
-   `pro/admin.php` is now **shared / repurposed** — Boat Owners use `pro/owner-dashboard.php` which includes content from `pro/admin/` sub-pages.
-   The Owner Dashboard uses the **AdminLTE** template (Bootstrap-based sidebar) with a custom **purple gradient sidebar** theme.

**How the Owner Dashboard works:**
It uses the same "Controller" pattern (see Section 3), including pages from `pro/admin/`:

| URL (`?page=`) | Included File | Purpose |
| :--- | :--- | :--- |
| *(none)* | `admin/index.php` | Owner Home / Stats |
| `dynamic` | `admin/dynamic_schedule.php` | Manage Schedules |
| `ship` | `admin/ship.php` | Manage Ships (with image upload) |
| `route` | `admin/route.php` | Manage Routes |
| `users` | `admin/users.php` | View Passengers |
| `payment` | `admin/sales.php` | View Payments |
| `report` | `admin/report.php` | Generate PDF Reports |
| `feedback` | `admin/feedback.php` | View Passenger Feedback |
| `search` | `admin/search.php` | Search Bookings |

**Session Variable Used:** `$_SESSION['owner_id']` and `$_SESSION['owner_name']`

---

### 7.3 ✅ Owner Self-Registration with Approval Flow (`pro/owner-register.php`)

Boat Owners can now **self-register** instead of being added manually by an admin.

**The workflow is:**
1.  Owner fills in the registration form at `pro/owner-register.php` (Name, Email, Password, Phone, Company Name, Address).
2.  The record is saved in the `owners` table with **`status = 0`** (pending).
3.  The **Super Admin** sees a "Pending Registrations" alert in `pro/superadmin/owners.php`.
4.  Super Admin clicks **Approve** → `status` is updated to **`1`** (active) → An **email notification** is sent to the owner automatically.
5.  Super Admin clicks **Reject** → The pending record is permanently deleted.
6.  Only after approval can the owner log in via `pro/owner-login.php`.

**Key Status Values (`owners.status`):**

| Value | Meaning |
| :---: | :--- |
| `0` | Pending Approval |
| `1` | Active (can login) |
| `2` | Inactive / Deactivated |

---

### 7.4 ✅ Public Ships Page with Search (`ships.php`)

A new **public-facing ships gallery** page was added at the root: `ships.php`.

**What it shows:**
-   A card-based grid of all available ships from the fleet (only those with active/future schedules).
-   Each card shows: Ship name, Routes, Timings, First Class price, Second Class price, and a photo gallery.
-   Clicking a ship photo opens a **lightbox** with multiple images and navigation arrows.

**Search Feature:**
-   A search bar at the top allows users to find ships by **ship name** or **route**.
-   The search uses `GET` form method (`?search=...`) so results are shareable as URLs.
-   Backend query uses `HAVING` clause to filter after `GROUP_CONCAT`:
    ```php
    // In ships.php
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

    if (!empty($search)) {
        $query .= " GROUP BY b.id HAVING b.name LIKE '%$search%' OR routes LIKE '%$search%'";
    }
    ```
-   If no results are found, a friendly "No ships found" message with a "View all ships" link is displayed.

**How to access:**
-   Public URL: `http://localhost/online-ship-php/ships.php`
-   Linked from the main `index.php` navbar.

---

### 7.5 ✅ Owner Session Guard (`pro/owner-session.php`)

A new session file was added specifically for the Boat Owner role, similar to `pro/session.php` for passengers.

-   **`pro/session.php`** → Protects Passenger pages, checks `$_SESSION['user_id']`
-   **`pro/owner-session.php`** → Protects Owner pages, checks `$_SESSION['owner_id']`
-   **`pro/superadmin/session.php`** → Protects Super Admin pages, checks `$_SESSION['superadmin']`

---

### 7.6 ✅ PHPMailer Integration

The `PHPMailer/` library is now available at the root level. It is used for sending transactional emails (e.g., owner approval notifications). The standard PHP `mail()` function is also used as a fallback in some places.

---

### 7.7 Updated File Inclusion Map (Complete)

Here is the **updated and complete** version of the file map from Section 3, now covering all roles:

**Passenger Routes (`individual.php`):**

| URL (`?page=`) | Included File | Purpose |
| :--- | :--- | :--- |
| *(none)* | `individual/index.php` | Passenger Home |
| `reg` | `individual/reg.php` | New Booking |
| `paid` | `individual/paid.php` | Booking History |
| `feedback` | `individual/feedback.php` | Submit Feedback |

**Owner Routes (`owner-dashboard.php`):**

| URL (`?page=`) | Included File | Purpose |
| :--- | :--- | :--- |
| *(none)* | `admin/index.php` | Owner Home / Stats |
| `dynamic` | `admin/dynamic_schedule.php` | Manage Schedules |
| `ship` | `admin/ship.php` | Manage Ships |
| `route` | `admin/route.php` | Manage Routes |
| `users` | `admin/users.php` | View Passengers |
| `payment` | `admin/sales.php` | View Payments |
| `report` | `admin/report.php` | PDF Reports |
| `feedback` | `admin/feedback.php` | Passenger Feedback |
| `search` | `admin/search.php` | Search Bookings |

**Super Admin Routes (standalone files in `pro/superadmin/`):**

| File | Purpose |
| :--- | :--- |
| `dashboard.php` | Platform overview with stats |
| `owners.php` | Manage all boat owners |
| `owner-details.php` | Individual owner details |
| `reports.php` | Global reports |
| `settings.php` | Account settings |

---

### 7.8 ✅ Custom Confirmation Modal (Global)

In `pro/owner-dashboard.php`, the browser's default `confirm()` dialog was **replaced with a custom-styled modal** for a much better UX.

**How to use it in any sub-page included by `owner-dashboard.php`:**

```html
<!-- Method 1: Using a class (for form submit buttons) -->
<button type="submit"
        class="btn-confirm-action"
        data-confirm-msg="Are you sure you want to delete this ship?">
    Delete
</button>

<!-- Method 2: Using onclick (for links) -->
<a href="..." onclick="return confirmAction(event, 'Are you sure?')">Delete</a>
```

The `showCustomConfirm(message)` function returns a Promise and handles cleanup (keyboard Escape key, clicking outside modal) automatically.

---

> **Last Updated:** March 2026
