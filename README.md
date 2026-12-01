# Tradehaven Vocational High

<p align="center">
  <img src="https://images.unsplash.com/photo-1504914039237-892dcc534a7d?auto=format&fit=crop&w=1800&q=80" alt="Tradehaven campus hero" width="100%" />
</p>

<p align="center">
  <strong>Grades 9-12 vocational campus with shop certifications, apprenticeship matching, and employer showcase nights Pittsburgh families can track online.</strong><br/>
  <em>Pittsburgh, PA · Laravel 13 + Filament 3 institution platform</em>
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img alt="Filament" src="https://img.shields.io/badge/Filament-3-FDAE4B?style=for-the-badge" />
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img alt="SQLite/MySQL" src="https://img.shields.io/badge/DB-SQLite%20%7C%20MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img alt="AI Ready" src="https://img.shields.io/badge/AI-OpenAI%20%7C%20Gemini-10A37F?style=for-the-badge" />
</p>

Complete vocational high school website a real campus can run day one: marketing site, admissions CRM, scheduling, invoicing, inventory, knowledge base, and AI assistants in one Laravel app.

## Why this repo
- Institution-ready public site with hero, programs, about, contact, blog, and knowledge base
- Full Filament admin ERP with roles, reports, settings, and seeded walkthrough data
- 🔧 Service pages for shop tours, trade pathways, safety certs, apprenticeships, placement & showcases
- WhatsApp float + FAQ-trained public chatbot (live when API keys are set)

## Public website
- Marketing home with hero, proof metrics, and program highlights
- Dedicated service/program pages for the vocational high school offer set
- Blog / campus journal with seeded posts
- Knowledge base (issues, guides, admin notes, troubleshooting)
- Contact form that saves leads to the database
- Floating WhatsApp button
- Public AI chatbot (FAQ demo mode without keys)

## Admin ERP (`/admin`)
- Customers / families / institutional clients
- Jobs / enrollments / program cases
- Inventory & products (tuition packs + supplies)
- Invoices & payments
- Appointments / campus scheduling
- Roles: Admin, Manager, Staff (Spatie Permission)
- Reports dashboard with stats and charts
- Company settings
- AI Studio: content drafts, automation ideas, troubleshooting help
- Seeded demo data for a complete walkthrough
- Lead pipeline with scoring, follow-ups, and conversion into estimates
- Estimates with line items, validity dates, and acceptance tracking
- Work orders with priority, checklists, scheduling, and assignment
- Vendor directory, purchase orders, and expenses
- Employee roster, time entries, and asset assignments
- Service contracts/retainers with billing cycle and renewals
- Invoice line items, payment terms, and receivables widgets

## Program catalog

| Slug | Program | Summary |
|------|---------|---------|
| `shop-tour` | Shop Tour | Walk-through of welding, culinary, and health labs. |
| `trade-pathways` | Trade Pathways | Welding, culinary arts, automotive, and health sciences. |
| `shop-safety-cert` | Shop Safety Certification | OSHA-style modules with drill logs. |
| `apprenticeship-intake` | Apprenticeship Intake | Employer matching and contract starters. |
| `job-placement` | Job Placement Coaching | Resume, interview, and co-op scheduling. |
| `industry-showcase` | Industry Showcase | Employer booths, tool demos, and hiring fairs. |

## AI assistants
- Public chatbot widget
- Admin content generator
- Automation suggestions panel
- Troubleshooting assistant
- OpenAI or Gemini via HTTP — FAQ demo mode when keys are empty

## Technology

| Layer | Stack |
|-------|--------|
| Backend | Laravel 13, PHP 8.3+ |
| Admin | Filament 3 |
| UI | Livewire, Alpine.js, Tailwind CSS |
| Auth / roles | Spatie Laravel Permission |
| Database | MySQL or SQLite (local demo) |
| AI | OpenAI / Gemini REST (`App\Services\AiService`) |
| Tooling | Composer, Vite, Artisan |

## Screenshots

| Hero | Campus life | Ops mood |
|------|-------------|----------|
| ![Tradehaven hero](https://images.unsplash.com/photo-1504914039237-892dcc534a7d?auto=format&fit=crop&w=1800&q=80) | ![Tradehaven campus](https://images.unsplash.com/photo-1581092162383-8987c1d20f2c?auto=format&fit=crop&w=1400&q=80) | ![Tradehaven ops](https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1400&q=80) |

| Program A | Program B | Program C |
|-----------|-----------|-----------|
| ![Tradehaven program 1](https://images.unsplash.com/photo-1504306190776-6a8b3a94e222?auto=format&fit=crop&w=1200&q=80) | ![Tradehaven program 2](https://images.unsplash.com/photo-1621906340657-45994215f451?auto=format&fit=crop&w=1200&q=80) | ![Tradehaven program 3](https://images.unsplash.com/photo-1581091226037-6dc5bc6095e8?auto=format&fit=crop&w=1200&q=80) |

## Getting started

```bash
git clone https://github.com/imranbru99/vocational-high-school.git
cd vocational-high-school
composer install
cp .env.example .env
php artisan key:generate
# SQLite demo: create database/database.sqlite if needed
php artisan migrate --seed
php artisan serve
```

| Surface | URL |
|---------|-----|
| Public site | http://localhost:8000 |
| Admin | http://localhost:8000/admin |

**Demo login:** `admin@example.com` / `password`

Optional in `.env`:

```
OPENAI_API_KEY=
OPENAI_MODEL=gpt-4o-mini
GEMINI_API_KEY=
GEMINI_MODEL=gemini-1.5-flash
```

## Live demo
Deploy to Forge, Vapor, or any PHP 8.3+ host, then replace this section with your public URL.

Phone: (412) 555-4403 · Email: hello@tradehavenvoc.example · Area: Pittsburgh, Allegheny County, Monroeville, McKeesport & Steel Valley

---

## Let's Connect & Collaborate
I am open to Senior Remote Full-Stack Roles, AI Platform Architecture Contracts, and Enterprise Technical Advisory.
Timezone: UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
Delivery Mode: Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---------|------------------|--------------|
| Primary Portfolio | imrandev.bd | Visit Site |
| Packagist Packages | packagist.org/packages/imrandevbd/ | View Packages |
| LinkedIn Profile | linkedin.com/in/imranbru99 | Connect |
| GitHub Profile | github.com/imranbru99 | Follow |
| WhatsApp Direct | +880 1576-918420 | Chat Now |
| Direct Email | me@imrandev.bd | Send Email |
| X (Twitter) | @imrandev_bd | Follow |
| YouTube Tech | @ImranDevBD | Subscribe |

