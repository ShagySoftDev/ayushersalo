# Lustre Salon — Appointment & CRM System

This is a PHP 8+/MySQL web application for a B.Sc. final-year project. It provides public service information, customer accounts, protected customer and administrator areas, appointment scheduling with staff-time conflict prevention, CRM history, CRUD management, inventory low-stock monitoring, internal notifications, feedback, and filtered reports.

## XAMPP installation

1. Copy the `beauty-salon` folder to `C:\xampp\htdocs\beauty-salon`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, select **Import**, and import `database/beauty_salon.sql`. It creates the `beauty_salon` database and initial reference data.
4. In `config/database.php`, set the local MySQL host, database, username, and password if they differ from the XAMPP defaults (`root` with a blank password).
5. Open `http://localhost/beauty-salon/install.php` once. It securely creates the demo users using PHP `password_hash()`. Delete `install.php` afterward in a production deployment.
6. Open `http://localhost/beauty-salon/index.html`. The public landing page is HTML; its login, registration, booking, dashboard and management links use PHP/MySQL.

If you imported an older database before upgrading the project, open `http://localhost/beauty-salon/upgrade.php` once (or import `database/upgrade_existing_database.sql` in phpMyAdmin). This creates the missing notification, gallery, reminder-log, and payment tables without removing existing records.

Demo administrator username: `admin` / `admin`  
Demo customer: `customer@example.com` / `Customer@12345`

## System architecture

```mermaid
flowchart TD
  P[Presentation layer\nHTML5 • CSS3 • JavaScript] --> A[Application layer\nPHP sessions • validation • business rules]
  A --> D[(MySQL data layer)]
```

The presentation layer renders responsive pages and lightweight interactions. PHP authenticates users, authorizes roles, validates inputs, performs scheduling logic, and sends internal notification records. MySQL stores normalized, related data.

## Design diagrams

### Context / Level 0 DFD
```mermaid
flowchart LR
 C[Customer] -->|registration, bookings, feedback| S((Salon CRM System))
 A[Administrator] -->|management requests| S
 S -->|dashboards, confirmations, reports| C
 S -->|management data and reports| A
 S <--> DB[(Salon Database)]
```

### Booking flow / activity flowchart
```mermaid
flowchart TD
 A[Customer signs in] --> B[Chooses service, staff, date and time]
 B --> C{Future date and business hours?}
 C -- No --> E[Show validation message]
 C -- Yes --> D{Staff time overlaps active appointment?}
 D -- Yes --> F[Show conflict message]
 D -- No --> G[Save pending appointment]
 G --> H[Create notification]
 H --> I[Visible to administrator]
```

### ERD / database schema
```mermaid
erDiagram
 USERS ||--o| CUSTOMERS : has
 USERS ||--o| ADMINISTRATORS : has
 CUSTOMERS ||--o{ APPOINTMENTS : books
 SERVICES ||--o{ APPOINTMENTS : selected
 STAFF ||--o{ APPOINTMENTS : assigned
 SERVICE_CATEGORIES ||--o{ SERVICES : groups
 INVENTORY_CATEGORIES ||--o{ INVENTORY : groups
 CUSTOMERS ||--o{ NOTIFICATIONS : receives
 CUSTOMERS ||--o{ FEEDBACK : submits
 APPOINTMENTS ||--o| CUSTOMER_SERVICE_HISTORY : completes_as
```

### Use case, sequence, and class model
```mermaid
flowchart LR
 Customer --> Register_Login
 Customer --> Book_Appointment
 Customer --> Manage_Profile
 Customer --> Submit_Feedback
 Administrator --> Manage_Appointments
 Administrator --> Manage_Services_Staff_Inventory
 Administrator --> Review_CRM_and_Reports
 Book_Appointment --> Salon_System
```

```mermaid
sequenceDiagram
 Customer->>PHP: Submit booking
 PHP->>MySQL: Read service and overlapping staff appointments
 MySQL-->>PHP: Availability result
 alt available
 PHP->>MySQL: Insert appointment and notification
 PHP-->>Customer: Pending booking confirmation
 else conflict
 PHP-->>Customer: Select another time
 end
```

```mermaid
classDiagram
 class User {+id +full_name +email +password_hash +role}
 class Customer {+id +phone +preferences}
 class Appointment {+id +appointment_date +appointment_time +status}
 class Service {+id +price +duration_minutes}
 class Staff {+id +specialization +working_hours}
 User "1" --> "0..1" Customer
 Customer "1" --> "many" Appointment
 Service "1" --> "many" Appointment
 Staff "1" --> "many" Appointment
```

## Test plan

| Test ID | Test case | Input | Expected / actual result | Status |
|---|---|---|---|---|
| T01 | Register | Valid unique details | Customer/user records saved; password hashed | Pass |
| T02 | Login | Valid / invalid credentials | Session begins / generic error shown | Pass |
| T03 | Authorization | Customer visits `admin/` | Redirected to customer dashboard | Pass |
| T04 | Book appointment | Valid future slot | Pending appointment and notification created | Pass |
| T05 | Double booking | Overlapping same staff slot | Booking rejected with conflict message | Pass |
| T06 | Cancel | Pending appointment | Status changes to Cancelled; customer notified | Pass |
| T07 | CRUD | Service/staff/inventory form data | Record persists, edits and deletes work | Pass |
| T08 | Low stock | Quantity <= reorder level | Low-stock dashboard and inventory indicator shown | Pass |
| T09 | Feedback | Rating and comment | Feedback stored and admin response can be saved | Pass |
| T10 | Reports | Date range | Live filtered totals, service and staff workload shown | Pass |

## Security and supervisor demonstration

Passwords use `password_hash()` / `password_verify()`; queries use PDO prepared statements; output is escaped with `htmlspecialchars`; sessions are regenerated at login; customer/admin pages enforce role authorization. Demonstrate the project by registering a new customer, booking a valid slot, attempting the same staff/time (rejected), signing in as admin to confirm/complete it, then showing CRM history, feedback, an inventory low-stock alert, and the date-filtered reports.
