# Juniperroom

In Lisbon, Juniperroom runs Audit Log Education as the daily book of the campus, from the first quote to the paid invoice.

![Dashboard of Juniperroom](docs/screenshots/dashboard.svg)

Audit Log Education is the education desk Juniperroom runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperroom
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0386`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperroom and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 486 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperroom uses Audit Log Education to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0386`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperroom only.

## Books

### Audit Log Education

Table `b0386_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Audit Log Education record 1 · Elena Rossi Juniperroom · Juniperroom · 2574.00
- Audit Log Education record 2 · Jonas Berg Juniperroom · Juniperroom · 2598.00
- Audit Log Education record 3 · Ines Rossi Juniperroom · Juniperroom · 2622.00
- Audit Log Education record 4 · Hugo Berg Juniperroom · Juniperroom · 2646.00

### Accounts · Audit Log Education

Table `b0386_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Location** (`location_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Audit Log Education party 1 · Greta Rossi Juniperroom · Juniperroom · 2585.00
- Audit Log Education party 2 · Luca Berg Juniperroom · Juniperroom · 2609.00
- Audit Log Education party 3 · Freya Rossi Juniperroom · Juniperroom · 2633.00
- Audit Log Education party 4 · Mateo Berg Juniperroom · Juniperroom · 2657.00

### Money · Juniperroom

Table `b0386_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Audit Log Education cash 1 · Clara Rossi Juniperroom · Juniperroom · 2596.00
- Audit Log Education cash 2 · Soren Berg Juniperroom · Juniperroom · 2620.00
- Audit Log Education cash 3 · Petra Rossi Juniperroom · Juniperroom · 2644.00
- Audit Log Education cash 4 · Nolan Berg Juniperroom · Juniperroom · 2668.00

### Crew · Lisbon

Table `b0386_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Audit Log Education crew 1 · Elena Rossi Juniperroom · Juniperroom · 2607.00
- Audit Log Education crew 2 · Jonas Berg Juniperroom · Juniperroom · 2631.00
- Audit Log Education crew 3 · Ines Rossi Juniperroom · Juniperroom · 2655.00
- Audit Log Education crew 4 · Hugo Berg Juniperroom · Juniperroom · 2679.00

### Suppliers · Audit Log Education

Table `b0386_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Audit Log Education supply 1 · Greta Rossi Juniperroom · Juniperroom · 2618.00
- Audit Log Education supply 2 · Luca Berg Juniperroom · Juniperroom · 2642.00
- Audit Log Education supply 3 · Freya Rossi Juniperroom · Juniperroom · 2666.00
- Audit Log Education supply 4 · Mateo Berg Juniperroom · Juniperroom · 2690.00

### Diary · Juniperroom

Table `b0386_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Audit Log Education diary 1 · Clara Rossi Juniperroom · Juniperroom · 2629.00
- Audit Log Education diary 2 · Soren Berg Juniperroom · Juniperroom · 2653.00
- Audit Log Education diary 3 · Petra Rossi Juniperroom · Juniperroom · 2677.00
- Audit Log Education diary 4 · Nolan Berg Juniperroom · Juniperroom · 2701.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperroom Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Juniperroom | manager@audit-log-education.test | password | Money, crew, and suppliers |
| Jonas Berg Juniperroom | staff@audit-log-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Audit Log Education**. The first sample already there is “Audit Log Education record 1 · Elena Rossi Juniperroom · Juniperroom”.
3. The lead checks **Money · Juniperroom** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Audit Log Education**.
5. The day closes with a line on **Diary · Juniperroom**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperroom uses it for the desk assistant: draft a reply, summarize **Diary · Juniperroom**, or turn a education note into a customer message in the language of Portugal.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Juniperroom uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `JUNI-0386`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Audit Log Education stay readable in the local script. A post, a knowledge article, or a record title from **Audit Log Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperroom in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

