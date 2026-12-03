# Fieldhall

In Nairobi, Fieldhall runs Video Production Manager as the daily book of the desk, from the first quote to the paid invoice.

![Dashboard of Fieldhall](docs/screenshots/dashboard.svg)

Video Production Manager is the local business desk Fieldhall runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldhall
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0858`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldhall and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 958 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldhall uses Video Production Manager to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0858`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldhall only.

## Books

### Video Production Manager

Table `b0858_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Video Production Manager record 1 · Amara Bello Fieldhall · Fieldhall · 1942.00
- Video Production Manager record 2 · Chika Diallo Fieldhall · Fieldhall · 1966.00
- Video Production Manager record 3 · Kwame Bello Fieldhall · Fieldhall · 1990.00
- Video Production Manager record 4 · Amina Diallo Fieldhall · Fieldhall · 2014.00

### Accounts · Video Production Manager

Table `b0858_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Video Production Manager party 1 · Jelani Bello Fieldhall · Fieldhall · 1953.00
- Video Production Manager party 2 · Zuri Diallo Fieldhall · Fieldhall · 1977.00
- Video Production Manager party 3 · Kofi Bello Fieldhall · Fieldhall · 2001.00
- Video Production Manager party 4 · Ayo Diallo Fieldhall · Fieldhall · 2025.00

### Money · Fieldhall

Table `b0858_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Video Production Manager cash 1 · Imani Bello Fieldhall · Fieldhall · 1964.00
- Video Production Manager cash 2 · Thabo Diallo Fieldhall · Fieldhall · 1988.00
- Video Production Manager cash 3 · Nia Bello Fieldhall · Fieldhall · 2012.00
- Video Production Manager cash 4 · Sefu Diallo Fieldhall · Fieldhall · 2036.00

### Crew · Nairobi

Table `b0858_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Video Production Manager crew 1 · Amara Bello Fieldhall · Fieldhall · 1975.00
- Video Production Manager crew 2 · Chika Diallo Fieldhall · Fieldhall · 1999.00
- Video Production Manager crew 3 · Kwame Bello Fieldhall · Fieldhall · 2023.00
- Video Production Manager crew 4 · Amina Diallo Fieldhall · Fieldhall · 2047.00

### Suppliers · Video Production Manager

Table `b0858_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Video Production Manager supply 1 · Jelani Bello Fieldhall · Fieldhall · 1986.00
- Video Production Manager supply 2 · Zuri Diallo Fieldhall · Fieldhall · 2010.00
- Video Production Manager supply 3 · Kofi Bello Fieldhall · Fieldhall · 2034.00
- Video Production Manager supply 4 · Ayo Diallo Fieldhall · Fieldhall · 2058.00

### Diary · Fieldhall

Table `b0858_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Video Production Manager diary 1 · Imani Bello Fieldhall · Fieldhall · 1997.00
- Video Production Manager diary 2 · Thabo Diallo Fieldhall · Fieldhall · 2021.00
- Video Production Manager diary 3 · Nia Bello Fieldhall · Fieldhall · 2045.00
- Video Production Manager diary 4 · Sefu Diallo Fieldhall · Fieldhall · 2069.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldhall Owner | admin@example.com | password | Every book, settings, and users |
| Amara Bello Fieldhall | manager@video-production-manager.test | password | Money, crew, and suppliers |
| Chika Diallo Fieldhall | staff@video-production-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Video Production Manager**. The first sample already there is “Video Production Manager record 1 · Amara Bello Fieldhall · Fieldhall”.
3. The lead checks **Money · Fieldhall** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Video Production Manager**.
5. The day closes with a line on **Diary · Fieldhall**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldhall uses it for the desk assistant: draft a reply, summarize **Diary · Fieldhall**, or turn a local business note into a customer message in the language of Kenya.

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

Fieldhall uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `FIEL-0858`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Video Production Manager stay readable in the local script. A post, a knowledge article, or a record title from **Video Production Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldhall in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

