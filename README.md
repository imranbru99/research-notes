# Sourcenote

Sourcenote ties a claim to a source, a quote, and whether you have checked the page.

![List of Research Notes records in Sourcenote](docs/screenshots/list.svg)

![New Research form in Sourcenote](docs/screenshots/form.svg)

![Pocket view of Sourcenote](docs/screenshots/pocket.svg)

Sourcenote is the Research Notes for a person in Porto. The only working list in the admin is **Research**. Records live in `research_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Sourcenote when they need claim written down before the day moves on. Sourcenote ties a claim to a source, a quote, and whether you have checked the page. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Research, and add a row. Each row is one research notes entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Sourcenote screens, not a shared mock. The list shows saved rows. The form shows a new research entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Claim, Source, Quote, Checked.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Claim | `claim` | string | free value |
| Source | `source` | string | free value |
| Quote | `quote` | text | free value |
| Checked | `checked` | bool | free value |

- **Claim** (`claim`) is the string a person fills when they are working in Sourcenote. On the Research screen it is not optional decoration. Example: Claim 1.
- **Source** (`source`) is the string a person fills when they are working in Sourcenote. On the Research screen it is not optional decoration. Example: Source 1.
- **Quote** (`quote`) is the text a person fills when they are working in Sourcenote. On the Research screen it is not optional decoration. Example: Notes for quote on record 1..
- **Checked** (`checked`) is the bool a person fills when they are working in Sourcenote. On the Research screen it is not optional decoration. Example: yes.

## Three saved records

| Claim | Source | Quote | Checked |
| --- | --- | --- | --- |
| Claim 1 | Source 1 | Notes for quote on record 1. | yes |
| Claim 2 | Source 2 | Notes for quote on record 2. | no |
| Claim 3 | Source 3 | Notes for quote on record 3. | yes |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many research rows exist.
3. Open **Research**.
4. Create a row. Start with **Claim**.
5. Fill Source, Quote, Checked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Sourcenote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on research notes.

## What ships next

- Export the `research_notes` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Source** falls due.
- Let two people share one Sourcenote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open research rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

