# Scorelead

Scorelead gives a lead a score, a reason, and a yes or no on calling this week.

![List of Lead Scoring Simple records in Scorelead](docs/screenshots/list.svg)

![New Scores form in Scorelead](docs/screenshots/form.svg)

![Pocket view of Scorelead](docs/screenshots/pocket.svg)

Scorelead is the Lead Scoring Simple for a person in Dhaka. The only working list in the admin is **Scores**. Records live in `scored_leads`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Scorelead when they need lead written down before the day moves on. Scorelead gives a lead a score, a reason, and a yes or no on calling this week. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Scores, and add a row. Each row is one lead scoring simple entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Scorelead screens, not a shared mock. The list shows saved rows. The form shows a new scores entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Lead, Score, Reason, Call this week.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Lead | `lead` | string | free value |
| Score | `score` | int | free value |
| Reason | `reason` | string | free value |
| Call this week | `call_week` | bool | free value |

- **Lead** (`lead`) is the string a person fills when they are working in Scorelead. On the Scores screen it is not optional decoration. Example: Lead 1.
- **Score** (`score`) is the int a person fills when they are working in Scorelead. On the Scores screen it is not optional decoration. Example: 3.
- **Reason** (`reason`) is the string a person fills when they are working in Scorelead. On the Scores screen it is not optional decoration. Example: Reason 1.
- **Call this week** (`call_week`) is the bool a person fills when they are working in Scorelead. On the Scores screen it is not optional decoration. Example: yes.

## A worked week

| Lead | Score | Reason | Call this week |
| --- | --- | --- | --- |
| Lead 1 | 3 | Reason 1 | yes |
| Lead 2 | 7 | Reason 2 | no |
| Lead 3 | 11 | Reason 3 | yes |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many scores rows exist.
3. Open **Scores**.
4. Create a row. Start with **Lead**.
5. Fill Score, Reason, Call this week.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Scorelead does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on lead scoring simple.

## Road ahead

- Export the `scored_leads` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Score** falls due.
- Let two people share one Scorelead login without overwriting each other's last edit.
- Add a quiet weekly email that lists open scores rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

