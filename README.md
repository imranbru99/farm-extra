# Atlaspoint

Farm Extra is the operating desk Atlaspoint uses in Lagos for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Atlaspoint](docs/screenshots/dashboard.svg)

Farm Extra is the local business desk Atlaspoint runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Atlaspoint
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ATLA-0905`
- Three roles: owner, lead, and floor
- Sample rows that name Atlaspoint and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 1005 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Atlaspoint uses Farm Extra to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ATLA-0905`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Atlaspoint only.

## Books

### Farm Extra

Table `b0905_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Farm Extra record 1 · Amara Osei Atlaspoint · Atlaspoint · 2835.00
- Farm Extra record 2 · Chika Boateng Atlaspoint · Atlaspoint · 2859.00
- Farm Extra record 3 · Kwame Osei Atlaspoint · Atlaspoint · 2883.00
- Farm Extra record 4 · Amina Boateng Atlaspoint · Atlaspoint · 2907.00

### Accounts · Farm Extra

Table `b0905_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Farm Extra party 1 · Jelani Osei Atlaspoint · Atlaspoint · 2846.00
- Farm Extra party 2 · Zuri Boateng Atlaspoint · Atlaspoint · 2870.00
- Farm Extra party 3 · Kofi Osei Atlaspoint · Atlaspoint · 2894.00
- Farm Extra party 4 · Ayo Boateng Atlaspoint · Atlaspoint · 2918.00

### Money · Atlaspoint

Table `b0905_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Farm Extra cash 1 · Imani Osei Atlaspoint · Atlaspoint · 2857.00
- Farm Extra cash 2 · Thabo Boateng Atlaspoint · Atlaspoint · 2881.00
- Farm Extra cash 3 · Nia Osei Atlaspoint · Atlaspoint · 2905.00
- Farm Extra cash 4 · Sefu Boateng Atlaspoint · Atlaspoint · 2929.00

### Crew · Lagos

Table `b0905_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Farm Extra crew 1 · Amara Osei Atlaspoint · Atlaspoint · 2868.00
- Farm Extra crew 2 · Chika Boateng Atlaspoint · Atlaspoint · 2892.00
- Farm Extra crew 3 · Kwame Osei Atlaspoint · Atlaspoint · 2916.00
- Farm Extra crew 4 · Amina Boateng Atlaspoint · Atlaspoint · 2940.00

### Suppliers · Farm Extra

Table `b0905_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Farm Extra supply 1 · Jelani Osei Atlaspoint · Atlaspoint · 2879.00
- Farm Extra supply 2 · Zuri Boateng Atlaspoint · Atlaspoint · 2903.00
- Farm Extra supply 3 · Kofi Osei Atlaspoint · Atlaspoint · 2927.00
- Farm Extra supply 4 · Ayo Boateng Atlaspoint · Atlaspoint · 2951.00

### Diary · Atlaspoint

Table `b0905_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Farm Extra diary 1 · Imani Osei Atlaspoint · Atlaspoint · 2890.00
- Farm Extra diary 2 · Thabo Boateng Atlaspoint · Atlaspoint · 2914.00
- Farm Extra diary 3 · Nia Osei Atlaspoint · Atlaspoint · 2938.00
- Farm Extra diary 4 · Sefu Boateng Atlaspoint · Atlaspoint · 2962.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Atlaspoint Owner | admin@example.com | password | Every book, settings, and users |
| Amara Osei Atlaspoint | manager@farm-extra.test | password | Money, crew, and suppliers |
| Chika Boateng Atlaspoint | staff@farm-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Extra**. The first sample already there is “Farm Extra record 1 · Amara Osei Atlaspoint · Atlaspoint”.
3. The lead checks **Money · Atlaspoint** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Farm Extra**.
5. The day closes with a line on **Diary · Atlaspoint**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Atlaspoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Atlaspoint uses it for the desk assistant: draft a reply, summarize **Diary · Atlaspoint**, or turn a local business note into a customer message in the language of Nigeria.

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

Atlaspoint uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `ATLA-0905`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Extra stay readable in the local script. A post, a knowledge article, or a record title from **Farm Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Atlaspoint in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

