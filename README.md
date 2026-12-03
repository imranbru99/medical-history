# Nimbusyard

In Dublin, Nimbusyard runs Medical History as the daily book of the clinic, from the first quote to the paid invoice.

![Dashboard of Nimbusyard](docs/screenshots/dashboard.svg)

Medical History is the healthcare desk Nimbusyard runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusyard
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0290`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusyard and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 390 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusyard uses Medical History to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0290`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusyard only.

## Books

### Medical History

Table `b0290_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Note** (`clinical_note`, text)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Medical History record 1 · Elena Horvat Nimbusyard · Nimbusyard · 750.00
- Medical History record 2 · Jonas Silva Nimbusyard · Nimbusyard · 774.00
- Medical History record 3 · Ines Horvat Nimbusyard · Nimbusyard · 798.00
- Medical History record 4 · Hugo Silva Nimbusyard · Nimbusyard · 822.00

### Accounts · Medical History

Table `b0290_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)

Sample rows already loaded:

- Medical History party 1 · Greta Horvat Nimbusyard · Nimbusyard · 761.00
- Medical History party 2 · Luca Silva Nimbusyard · Nimbusyard · 785.00
- Medical History party 3 · Freya Horvat Nimbusyard · Nimbusyard · 809.00
- Medical History party 4 · Mateo Silva Nimbusyard · Nimbusyard · 833.00

### Money · Nimbusyard

Table `b0290_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Medical History cash 1 · Clara Horvat Nimbusyard · Nimbusyard · 772.00
- Medical History cash 2 · Soren Silva Nimbusyard · Nimbusyard · 796.00
- Medical History cash 3 · Petra Horvat Nimbusyard · Nimbusyard · 820.00
- Medical History cash 4 · Nolan Silva Nimbusyard · Nimbusyard · 844.00

### Crew · Dublin

Table `b0290_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Medical History crew 1 · Elena Horvat Nimbusyard · Nimbusyard · 783.00
- Medical History crew 2 · Jonas Silva Nimbusyard · Nimbusyard · 807.00
- Medical History crew 3 · Ines Horvat Nimbusyard · Nimbusyard · 831.00
- Medical History crew 4 · Hugo Silva Nimbusyard · Nimbusyard · 855.00

### Suppliers · Medical History

Table `b0290_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Medical History supply 1 · Greta Horvat Nimbusyard · Nimbusyard · 794.00
- Medical History supply 2 · Luca Silva Nimbusyard · Nimbusyard · 818.00
- Medical History supply 3 · Freya Horvat Nimbusyard · Nimbusyard · 842.00
- Medical History supply 4 · Mateo Silva Nimbusyard · Nimbusyard · 866.00

### Diary · Nimbusyard

Table `b0290_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Medical History diary 1 · Clara Horvat Nimbusyard · Nimbusyard · 805.00
- Medical History diary 2 · Soren Silva Nimbusyard · Nimbusyard · 829.00
- Medical History diary 3 · Petra Horvat Nimbusyard · Nimbusyard · 853.00
- Medical History diary 4 · Nolan Silva Nimbusyard · Nimbusyard · 877.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Nimbusyard | manager@medical-history.test | password | Money, crew, and suppliers |
| Jonas Silva Nimbusyard | staff@medical-history.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Medical History**. The first sample already there is “Medical History record 1 · Elena Horvat Nimbusyard · Nimbusyard”.
3. The lead checks **Money · Nimbusyard** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Medical History**.
5. The day closes with a line on **Diary · Nimbusyard**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusyard uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusyard**, or turn a healthcare note into a customer message in the language of Ireland.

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

Nimbusyard uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `NIMB-0290`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Medical History stay readable in the local script. A post, a knowledge article, or a record title from **Medical History** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusyard in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

