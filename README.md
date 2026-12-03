# Northdock

Staff Performance Wholesale is the operating desk Northdock uses in Rome for wholesale work: customers, stock, money, and the people on the warehouse.

![Dashboard of Northdock](docs/screenshots/dashboard.svg)

Staff Performance Wholesale is the wholesale desk Northdock runs in Rome, Italy. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 22%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northdock
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0801`
- Three roles: owner, lead, and floor
- Sample rows that name Northdock and are not the rows of another app
- Chat on the public site
- Italy profile: EUR, IVA 22%, timezone Europe/Rome, locale it_IT, address 901 Via del Corso
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northdock uses Staff Performance Wholesale to keep the day's work in Rome: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0801`

This copy is seeded for Italy (EUR, IVA 22%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northdock only.

## Books

### Staff Performance Wholesale

Table `b0801_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Staff Performance Wholesale record 1 · Elena Berg Northdock · Northdock · 859.00
- Staff Performance Wholesale record 2 · Jonas Rossi Northdock · Northdock · 883.00
- Staff Performance Wholesale record 3 · Ines Berg Northdock · Northdock · 907.00
- Staff Performance Wholesale record 4 · Hugo Rossi Northdock · Northdock · 931.00

### Accounts · Staff Performance Wholesale

Table `b0801_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Staff Performance Wholesale party 1 · Greta Berg Northdock · Northdock · 870.00
- Staff Performance Wholesale party 2 · Luca Rossi Northdock · Northdock · 894.00
- Staff Performance Wholesale party 3 · Freya Berg Northdock · Northdock · 918.00
- Staff Performance Wholesale party 4 · Mateo Rossi Northdock · Northdock · 942.00

### Money · Northdock

Table `b0801_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Staff Performance Wholesale cash 1 · Clara Berg Northdock · Northdock · 881.00
- Staff Performance Wholesale cash 2 · Soren Rossi Northdock · Northdock · 905.00
- Staff Performance Wholesale cash 3 · Petra Berg Northdock · Northdock · 929.00
- Staff Performance Wholesale cash 4 · Nolan Rossi Northdock · Northdock · 953.00

### Crew · Rome

Table `b0801_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Staff Performance Wholesale crew 1 · Elena Berg Northdock · Northdock · 892.00
- Staff Performance Wholesale crew 2 · Jonas Rossi Northdock · Northdock · 916.00
- Staff Performance Wholesale crew 3 · Ines Berg Northdock · Northdock · 940.00
- Staff Performance Wholesale crew 4 · Hugo Rossi Northdock · Northdock · 964.00

### Suppliers · Staff Performance Wholesale

Table `b0801_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Staff Performance Wholesale supply 1 · Greta Berg Northdock · Northdock · 903.00
- Staff Performance Wholesale supply 2 · Luca Rossi Northdock · Northdock · 927.00
- Staff Performance Wholesale supply 3 · Freya Berg Northdock · Northdock · 951.00
- Staff Performance Wholesale supply 4 · Mateo Rossi Northdock · Northdock · 975.00

### Diary · Northdock

Table `b0801_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Staff Performance Wholesale diary 1 · Clara Berg Northdock · Northdock · 914.00
- Staff Performance Wholesale diary 2 · Soren Rossi Northdock · Northdock · 938.00
- Staff Performance Wholesale diary 3 · Petra Berg Northdock · Northdock · 962.00
- Staff Performance Wholesale diary 4 · Nolan Rossi Northdock · Northdock · 986.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northdock Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Northdock | manager@staff-performance-wholesale.test | password | Money, crew, and suppliers |
| Jonas Rossi Northdock | staff@staff-performance-wholesale.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Performance Wholesale**. The first sample already there is “Staff Performance Wholesale record 1 · Elena Berg Northdock · Northdock”.
3. The lead checks **Money · Northdock** and marks what was paid.
4. Crew changes go on **Crew · Rome**. Supplier changes go on **Suppliers · Staff Performance Wholesale**.
5. The day closes with a line on **Diary · Northdock**.
6. Settings is where the owner changes the logo, the Italy tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northdock uses it for the desk assistant: draft a reply, summarize **Diary · Northdock**, or turn a wholesale note into a customer message in the language of Italy.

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

Northdock uses it when a EUR document has to print in the script Rome actually uses. An invoice prefix `NORT-0801`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Performance Wholesale stay readable in the local script. A post, a knowledge article, or a record title from **Staff Performance Wholesale** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northdock in Rome
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Italy and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

