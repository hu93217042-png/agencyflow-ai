# AgencyFlow AI

> A personal full-stack SaaS prototype for managing digital agencies, projects, clients, tasks, invoices, team collaboration, and AI-assisted workflows.

**AgencyFlow AI** is a self-initiated portfolio project designed to demonstrate how a multi-module agency management platform can be structured. The project was developed with support from AI-assisted tools, while the architecture, codebase, workflows, and main features were reviewed and understood by the developer.

## Highlights

- Agency dashboard with revenue, projects, tasks, and invoice summaries.
- Client relationship management with pipeline stages, contacts, activities, and client portal access.
- Project management with milestones, team members, progress tracking, and Kanban boards.
- Task management with priorities, checklists, comments, attachments, and time tracking.
- Invoicing, payments, PDF invoices, and revenue reporting.
- Meetings, notes, AI-assisted meeting summaries, and reminders.
- File and folder management.
- Role-based access for super administrators, agency owners, employees, and clients.
- Internal conversations, support tickets, notifications, and audit logs.
- AI-assisted workflows such as task generation, proposal writing, email drafting, contract drafting, and summaries.

## Technology Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 11, PHP 8.2 |
| Frontend | Vue.js 3, Inertia.js, Tailwind CSS |
| Database | MySQL 8 |
| Authentication and permissions | Laravel authentication, Spatie Laravel Permission |
| AI integration | Google Gemini through environment configuration |
| Assets and files | Vite, Laravel Filesystem, Laravel Media Library |

## Project Structure

```text
app/
├── Http/Controllers/       # Application and API controllers
├── Models/                 # Domain models and relationships
├── Services/               # AI, invoices, projects, notifications, and payments
└── Notifications/          # Application notifications

database/
├── migrations/             # Database schema
└── seeders/                # Demo data and roles

resources/js/
├── Pages/                  # Inertia/Vue pages
├── Layouts/                # Shared layouts
└── Components/             # Reusable UI components

routes/
├── web.php                 # Web routes
└── api.php                 # API routes
```

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure the local database and AI settings in `.env`, then run:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Never commit `.env`, API keys, passwords, or payment credentials. Use `.env.example` with placeholder values for public documentation.

## Portfolio Note

This is a personal portfolio prototype and not a deployed commercial product. Any sample numbers, accounts, or records are demonstration data. The developer can explain, debug, and extend the main application flows and is continuing to strengthen testing and production-readiness.

## Author

**Hussein Munther Hussein Al-Awaini** — Junior Full-Stack Web Developer | Front-End Developer

[GitHub Profile](https://github.com/hu93217042-png)
