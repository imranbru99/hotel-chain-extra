# Yarrowhall

Hotel Chain Extra at Yarrowhall is how a Riyadh desk opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Yarrowhall](docs/screenshots/dashboard.svg)

Hotel Chain Extra is the local business desk Yarrowhall runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowhall
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0900`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowhall and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 1000 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowhall uses Hotel Chain Extra to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0900`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowhall only.

## Books

### Hotel Chain Extra

Table `b0900_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Rate** (`room_rate`, decimal)
- **Quantity** (`qty_done`, int)
- **Priority** (`priority_band`, select)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Hotel Chain Extra record 1 · Omar Saleh Yarrowhall · Yarrowhall · 2740.00
- Hotel Chain Extra record 2 · Layla Mansour Yarrowhall · Yarrowhall · 2764.00
- Hotel Chain Extra record 3 · Hassan Saleh Yarrowhall · Yarrowhall · 2788.00
- Hotel Chain Extra record 4 · Yara Mansour Yarrowhall · Yarrowhall · 2812.00

### Accounts · Hotel Chain Extra

Table `b0900_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Hotel Chain Extra party 1 · Karim Saleh Yarrowhall · Yarrowhall · 2751.00
- Hotel Chain Extra party 2 · Hiba Mansour Yarrowhall · Yarrowhall · 2775.00
- Hotel Chain Extra party 3 · Samir Saleh Yarrowhall · Yarrowhall · 2799.00
- Hotel Chain Extra party 4 · Dina Mansour Yarrowhall · Yarrowhall · 2823.00

### Money · Yarrowhall

Table `b0900_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)

Sample rows already loaded:

- Hotel Chain Extra cash 1 · Rashid Saleh Yarrowhall · Yarrowhall · 2762.00
- Hotel Chain Extra cash 2 · Salma Mansour Yarrowhall · Yarrowhall · 2786.00
- Hotel Chain Extra cash 3 · Farid Saleh Yarrowhall · Yarrowhall · 2810.00
- Hotel Chain Extra cash 4 · Amira Mansour Yarrowhall · Yarrowhall · 2834.00

### Crew · Riyadh

Table `b0900_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Hotel Chain Extra crew 1 · Omar Saleh Yarrowhall · Yarrowhall · 2773.00
- Hotel Chain Extra crew 2 · Layla Mansour Yarrowhall · Yarrowhall · 2797.00
- Hotel Chain Extra crew 3 · Hassan Saleh Yarrowhall · Yarrowhall · 2821.00
- Hotel Chain Extra crew 4 · Yara Mansour Yarrowhall · Yarrowhall · 2845.00

### Suppliers · Hotel Chain Extra

Table `b0900_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Hotel Chain Extra supply 1 · Karim Saleh Yarrowhall · Yarrowhall · 2784.00
- Hotel Chain Extra supply 2 · Hiba Mansour Yarrowhall · Yarrowhall · 2808.00
- Hotel Chain Extra supply 3 · Samir Saleh Yarrowhall · Yarrowhall · 2832.00
- Hotel Chain Extra supply 4 · Dina Mansour Yarrowhall · Yarrowhall · 2856.00

### Diary · Yarrowhall

Table `b0900_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Hotel Chain Extra diary 1 · Rashid Saleh Yarrowhall · Yarrowhall · 2795.00
- Hotel Chain Extra diary 2 · Salma Mansour Yarrowhall · Yarrowhall · 2819.00
- Hotel Chain Extra diary 3 · Farid Saleh Yarrowhall · Yarrowhall · 2843.00
- Hotel Chain Extra diary 4 · Amira Mansour Yarrowhall · Yarrowhall · 2867.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowhall Owner | admin@example.com | password | Every book, settings, and users |
| Omar Saleh Yarrowhall | manager@hotel-chain-extra.test | password | Money, crew, and suppliers |
| Layla Mansour Yarrowhall | staff@hotel-chain-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel Chain Extra**. The first sample already there is “Hotel Chain Extra record 1 · Omar Saleh Yarrowhall · Yarrowhall”.
3. The lead checks **Money · Yarrowhall** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Hotel Chain Extra**.
5. The day closes with a line on **Diary · Yarrowhall**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowhall uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowhall**, or turn a local business note into a customer message in the language of Saudi Arabia.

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

Yarrowhall uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `YARR-0900`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel Chain Extra stay readable in the local script. A post, a knowledge article, or a record title from **Hotel Chain Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowhall in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

