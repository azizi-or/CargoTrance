# CargoTrace — Real-Time Maritime Shipment Visibility & Tracking System

**CargoTrace** is a full-stack maritime logistics and general cargo tracking web application built with **Laravel 12**, **MySQL**, **Tailwind CSS**, and **Leaflet.js**. It provides end-to-end operational visibility from shipment request submission to real-time vessel GPS tracking and deterministic Estimated Time of Arrival (ETA) evaluation.

## Tech Stack
* **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM, RESTful JSON API
* **Database:** MySQL / MariaDB
* **Frontend:** Blade Templates, Tailwind CSS, Vanilla JavaScript (Fetch API polling)
* **Mapping & GIS:** Leaflet.js with OpenStreetMap tiles

## Key Features
* **Role-Based Access Control (RBAC):** Dedicated permissions and dashboards for `Admin`, `Operator`, and `Customer` roles via custom middleware.
* **Maritime Master Data Management:** Full CRUD operations for ports (`locations`), shipping lines (`carriers`), and cargo ships (`vessels`).
* **Shipment Request & Approval Workflow:** Supports online customer submissions and operator walk-in entries, complete with review, revision requests, and atomic conversion into official shipments.
* **Voyage Scheduling & Live GPS Tracking:** Manage vessel voyages, intermediate transit ports (`voyage_stops`), real-time GPS coordinate updates on an interactive map, and live vessel movement simulation.
* **Deterministic ETA & Exception Handling:** Automated `ON_TIME` vs. `DELAYED` status evaluation, operational incident reporting (`exceptions`), in-app customer notifications, and comprehensive `AuditLog` tracking.
* **Public Shipment Tracking:** Guest-accessible tracking portal allowing anyone to track cargo status, live vessel coordinates, and event timelines using a shipment number without logging in.

## Demo Accounts (Default Seeder)
Default password for all demo accounts: `password123`
* **Admin:** `admin@cargotrace.test`
* **Operator:** `operator@cargotrace.test`
* **Customer:** `customer@cargotrace.test`

## Local Installation
1. Clone the repository and navigate to the project directory:
   `cd cargo-trace`
2. Install PHP dependencies:
   `composer install`
3. Configure environment variables:
   `cp .env.example .env && php artisan key:generate`
   Update the `DB_*` credentials in `.env` to match your local MySQL database.
4. Run database migrations and seeders:
   `php artisan migrate --seed`
5. Start the local development server:
   `php artisan serve`
   Open `http://127.0.0.1:8000` in your browser.
