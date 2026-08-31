# AgencyFlow AI

> A full-stack SaaS platform for managing digital agencies, clients, projects, tasks, teams, invoices, meetings, files, and AI-assisted workflows.

## Overview

**AgencyFlow AI** is a self-initiated full-stack SaaS portfolio project designed to demonstrate the development of a multi-module agency management platform.

The system brings common agency workflows into one platform, including client management, project management, task tracking, team collaboration, time tracking, invoicing, meetings, file management, reporting, internal communication, and AI-assisted productivity features.

This project was built as a personal portfolio project to demonstrate practical full-stack development, database design, authentication and authorization, business workflows, and third-party AI integration.

## Main Features

### 📊 Agency Dashboard

* Revenue and invoice summaries
* Project and task statistics
* Activity overview
* Business performance information

### 👥 Client Management

* Client profiles
* Contacts and activities
* CRM pipeline stages
* Client notes
* Client portal

### 📁 Project Management

* Projects and project members
* Milestones
* Progress tracking
* Project status and priorities
* Kanban task boards

### ✅ Task Management

* Task creation and assignment
* Priorities and statuses
* Checklists
* Comments
* Attachments
* Due dates
* Time tracking

### 💰 Invoicing & Payments

* Invoice management
* Invoice items
* Payment records
* Outstanding balances
* PDF invoice generation
* Revenue reporting

### 🕒 Time Tracking

* Manual time entries
* Start/stop timer
* Project-based time tracking
* Hourly rates and cost calculations

### 📅 Meetings

* Meeting management
* Attendees
* Meeting notes
* Meeting reminders
* AI-assisted meeting summaries

### 📂 File Management

* Files and folders
* File uploads
* Downloads
* Folder organization

### 💬 Communication

* Internal conversations
* Notifications
* Support tickets
* Audit logs

### 📈 Reports

* Agency reports
* Revenue information
* Export functionality
* Activity and audit information

### 🔐 Authentication & Authorization

The application supports multiple user roles:

* **Super Admin** — manages the platform and agencies
* **Agency Owner** — manages an agency and its business operations
* **Employee** — has controlled access to agency resources
* **Client** — accesses the client portal

Role-based access control is implemented using Laravel authentication and **Spatie Laravel Permission**.

### 🤖 AI Assistant

The platform integrates **Google Gemini** to provide AI-assisted workflows, including:

* AI chat
* Project summaries
* Automatic task generation
* Quote/proposal drafting
* Email drafting
* Contract drafting
* Content generation
* Meeting summaries

The AI task-generation feature uses structured response schemas to request valid JSON output from the AI provider.

---

## Technology Stack

| Layer           | Technologies                       |
| --------------- | ---------------------------------- |
| Backend         | Laravel 12, PHP 8.2+               |
| Frontend        | Vue 3, Inertia.js, Tailwind CSS    |
| Database        | MySQL 8 / MariaDB                  |
| Authentication  | Laravel Authentication, Sanctum    |
| Authorization   | Spatie Laravel Permission          |
| AI              | Google Gemini API                  |
| Build Tool      | Vite                               |
| Real-time       | Laravel Reverb / Pusher            |
| Payments        | Stripe                             |
| PDF Generation  | DomPDF                             |
| Data Export     | League CSV                         |
| File Management | Laravel Filesystem / Media Library |
| Development     | Git, GitHub, Composer, npm         |

---

## Project Architecture

The application follows a Laravel-based MVC architecture with Vue and Inertia for the frontend.

```text
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Services/
├── Notifications/
└── Console/

database/
├── migrations/
├── seeders/
└── factories/

resources/
└── js/
    ├── Components/
    ├── Layouts/
    └── Pages/

routes/
├── web.php
└── api.php
```

The application separates major business domains such as clients, projects, tasks, invoices, meetings, files, AI features, team management, reporting, and administration.

---

## Local Installation

### Requirements

* PHP 8.2+
* Composer 2.x
* Node.js 18+
* npm 9+
* MySQL 8+ or MariaDB 10.6+

### Setup

Clone the repository:

```bash
git clone https://github.com/hu93217042-png/agencyflow-ai.git
cd agencyflow-ai
```

Install PHP dependencies:

```bash
composer install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Create a MySQL database named:

```text
agencyflow
```

Configure the database credentials in `.env`.

Run migrations and seed the database:

```bash
php artisan migrate:fresh --seed
```

Install frontend dependencies:

```bash
npm install
```

Build frontend assets:

```bash
npm run build
```

Create the storage link:

```bash
php artisan storage:link
```

Start the development server:

```bash
php artisan serve
```

Then open:

```text
http://127.0.0.1:8000
```

---

## AI Configuration

To enable the AI features, add a valid Google Gemini API key to your local `.env` file:

```env
GEMINI_API_KEY=your_key_here
GEMINI_MODEL=gemini-2.5-flash
```

Never commit `.env`, API keys, passwords, or payment credentials to the repository.

---

## Demo Accounts

The project includes seeded demo accounts for local development.

These credentials are intended only for local/demo environments and should never be used as production credentials.

| Role         | Email                                             |
| ------------ | ------------------------------------------------- |
| Super Admin  | [admin@agencyflow.ai](mailto:admin@agencyflow.ai) |
| Agency Owner | [owner@demo.com](mailto:owner@demo.com)           |
| Employee     | [sara@demo.com](mailto:sara@demo.com)             |

The passwords are defined only in the local demo seeders.

---

## Project Status

**Status: Portfolio Project**

AgencyFlow AI is a personal portfolio project and is not presented as a production commercial SaaS product.

The application demonstrates practical full-stack development concepts and continues to be improved in areas such as testing, production hardening, deployment, and scalability.

---

## Developer

**Hussein Munther Hussein Al-Awaini**

Junior Full-Stack Web Developer

Software Development Graduate — Islamic University of Gaza

* GPA: **85.76%**
* Graduation: **November 2025**
* Rank: **6th in cohort**

GitHub: https://github.com/hu93217042-png
