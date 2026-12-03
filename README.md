# Riverline

Open Riverline when the fleet in Dhaka needs Invoice Transport handled beside payroll, vendors, and the week's cash.

![Dashboard of Riverline](docs/screenshots/dashboard.svg)

Invoice Transport is the transport desk Riverline runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverline
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0461`
- Three roles: owner, lead, and floor
- Sample rows that name Riverline and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 561 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverline uses Invoice Transport to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0461`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverline only.

## Books

### Invoice Transport

Table `b0461_record`.

- **Invoice number** (`invoice_no`, string)
- **Bill to** (`bill_to`, string)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Invoice Transport record 1 · Amina Rahman Riverline · Riverline · 3999.00
- Invoice Transport record 2 · Yusuf Khan Riverline · Riverline · 4023.00
- Invoice Transport record 3 · Noor Rahman Riverline · Riverline · 4047.00
- Invoice Transport record 4 · Farid Khan Riverline · Riverline · 4071.00

### Accounts · Invoice Transport

Table `b0461_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Invoice Transport party 1 · Hana Rahman Riverline · Riverline · 4010.00
- Invoice Transport party 2 · Imran Khan Riverline · Riverline · 4034.00
- Invoice Transport party 3 · Sadia Rahman Riverline · Riverline · 4058.00
- Invoice Transport party 4 · Rahim Khan Riverline · Riverline · 4082.00

### Money · Riverline

Table `b0461_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Invoice Transport cash 1 · Lamia Rahman Riverline · Riverline · 4021.00
- Invoice Transport cash 2 · Kabir Khan Riverline · Riverline · 4045.00
- Invoice Transport cash 3 · Nusrat Rahman Riverline · Riverline · 4069.00
- Invoice Transport cash 4 · Tariq Khan Riverline · Riverline · 4093.00

### Crew · Dhaka

Table `b0461_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Invoice Transport crew 1 · Amina Rahman Riverline · Riverline · 4032.00
- Invoice Transport crew 2 · Yusuf Khan Riverline · Riverline · 4056.00
- Invoice Transport crew 3 · Noor Rahman Riverline · Riverline · 4080.00
- Invoice Transport crew 4 · Farid Khan Riverline · Riverline · 4104.00

### Suppliers · Invoice Transport

Table `b0461_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Invoice Transport supply 1 · Hana Rahman Riverline · Riverline · 4043.00
- Invoice Transport supply 2 · Imran Khan Riverline · Riverline · 4067.00
- Invoice Transport supply 3 · Sadia Rahman Riverline · Riverline · 4091.00
- Invoice Transport supply 4 · Rahim Khan Riverline · Riverline · 4115.00

### Diary · Riverline

Table `b0461_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Invoice Transport diary 1 · Lamia Rahman Riverline · Riverline · 4054.00
- Invoice Transport diary 2 · Kabir Khan Riverline · Riverline · 4078.00
- Invoice Transport diary 3 · Nusrat Rahman Riverline · Riverline · 4102.00
- Invoice Transport diary 4 · Tariq Khan Riverline · Riverline · 4126.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverline Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Riverline | manager@invoice-transport.test | password | Money, crew, and suppliers |
| Yusuf Khan Riverline | staff@invoice-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Transport**. The first sample already there is “Invoice Transport record 1 · Amina Rahman Riverline · Riverline”.
3. The lead checks **Money · Riverline** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Invoice Transport**.
5. The day closes with a line on **Diary · Riverline**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverline uses it for the desk assistant: draft a reply, summarize **Diary · Riverline**, or turn a transport note into a customer message in the language of Bangladesh.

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

Riverline uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `RIVE-0461`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Transport stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverline in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

