# Juniperworks

Penang is where Juniperworks put Recipe Cost Calculator. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Juniperworks](docs/screenshots/dashboard.svg)

Recipe Cost Calculator is the restaurant desk Juniperworks runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperworks
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0086`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperworks and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 186 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperworks uses Recipe Cost Calculator to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0086`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperworks only.

## Books

### Recipe Cost Calculator

Table `b0086_record`.

- **Recipe** (`recipe_name`, string)
- **Portions** (`portion_count`, int)
- **Food cost** (`food_cost`, decimal)
- **Tested on** (`tested_on`, date)
- **Ticket** (`ticket_no`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Recipe Cost Calculator record 1 · Hana Suzuki Juniperworks · Juniperworks · 1674.00
- Recipe Cost Calculator record 2 · Kenji Sato Juniperworks · Juniperworks · 1698.00
- Recipe Cost Calculator record 3 · Mei Suzuki Juniperworks · Juniperworks · 1722.00
- Recipe Cost Calculator record 4 · Sora Sato Juniperworks · Juniperworks · 1746.00

### Accounts · Recipe Cost Calculator

Table `b0086_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Recipe Cost Calculator party 1 · Minh Suzuki Juniperworks · Juniperworks · 1685.00
- Recipe Cost Calculator party 2 · Aya Sato Juniperworks · Juniperworks · 1709.00
- Recipe Cost Calculator party 3 · Wei Suzuki Juniperworks · Juniperworks · 1733.00
- Recipe Cost Calculator party 4 · Haruto Sato Juniperworks · Juniperworks · 1757.00

### Money · Juniperworks

Table `b0086_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Recipe Cost Calculator cash 1 · Linh Suzuki Juniperworks · Juniperworks · 1696.00
- Recipe Cost Calculator cash 2 · Jiwoo Sato Juniperworks · Juniperworks · 1720.00
- Recipe Cost Calculator cash 3 · An Suzuki Juniperworks · Juniperworks · 1744.00
- Recipe Cost Calculator cash 4 · Riku Sato Juniperworks · Juniperworks · 1768.00

### Crew · Penang

Table `b0086_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Recipe Cost Calculator crew 1 · Hana Suzuki Juniperworks · Juniperworks · 1707.00
- Recipe Cost Calculator crew 2 · Kenji Sato Juniperworks · Juniperworks · 1731.00
- Recipe Cost Calculator crew 3 · Mei Suzuki Juniperworks · Juniperworks · 1755.00
- Recipe Cost Calculator crew 4 · Sora Sato Juniperworks · Juniperworks · 1779.00

### Suppliers · Recipe Cost Calculator

Table `b0086_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Recipe Cost Calculator supply 1 · Minh Suzuki Juniperworks · Juniperworks · 1718.00
- Recipe Cost Calculator supply 2 · Aya Sato Juniperworks · Juniperworks · 1742.00
- Recipe Cost Calculator supply 3 · Wei Suzuki Juniperworks · Juniperworks · 1766.00
- Recipe Cost Calculator supply 4 · Haruto Sato Juniperworks · Juniperworks · 1790.00

### Diary · Juniperworks

Table `b0086_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Recipe Cost Calculator diary 1 · Linh Suzuki Juniperworks · Juniperworks · 1729.00
- Recipe Cost Calculator diary 2 · Jiwoo Sato Juniperworks · Juniperworks · 1753.00
- Recipe Cost Calculator diary 3 · An Suzuki Juniperworks · Juniperworks · 1777.00
- Recipe Cost Calculator diary 4 · Riku Sato Juniperworks · Juniperworks · 1801.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperworks Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Juniperworks | manager@recipe-cost-calculator.test | password | Money, crew, and suppliers |
| Kenji Sato Juniperworks | staff@recipe-cost-calculator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Recipe Cost Calculator**. The first sample already there is “Recipe Cost Calculator record 1 · Hana Suzuki Juniperworks · Juniperworks”.
3. The lead checks **Money · Juniperworks** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Recipe Cost Calculator**.
5. The day closes with a line on **Diary · Juniperworks**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperworks uses it for the desk assistant: draft a reply, summarize **Diary · Juniperworks**, or turn a restaurant note into a customer message in the language of Malaysia.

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

Juniperworks uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `JUNI-0086`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Recipe Cost Calculator stay readable in the local script. A post, a knowledge article, or a record title from **Recipe Cost Calculator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperworks in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

