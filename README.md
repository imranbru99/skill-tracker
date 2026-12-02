# Skillline

Skillline names a skill, a level word, the last practice date, and the next drill.

![List of Skill Tracker records in Skillline](docs/screenshots/list.svg)

![New Skills form in Skillline](docs/screenshots/form.svg)

![Pocket view of Skillline](docs/screenshots/pocket.svg)

Skillline is the Skill Tracker for a person in Taipei. The only working list in the admin is **Skills**. Records live in `skill_marks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Skillline when they need skill written down before the day moves on. Skillline names a skill, a level word, the last practice date, and the next drill. The city on the home page is Taipei because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Skills, and add a row. Each row is one skill tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Skillline screens, not a shared mock. The list shows saved rows. The form shows a new skills entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Skill, Level, Last practice, Next drill.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Skill | `skill` | string | free value |
| Level | `level` | select | new, shaky, steady, fluent |
| Last practice | `practiced_on` | date | free value |
| Next drill | `next_drill` | string | free value |

- **Skill** (`skill`) is the string a person fills when they are working in Skillline. On the Skills screen it is not optional decoration. Example: Skill 1.
- **Level** (`level`) is the select a person fills when they are working in Skillline. On the Skills screen it is not optional decoration. Example: new.
- **Last practice** (`practiced_on`) is the date a person fills when they are working in Skillline. On the Skills screen it is not optional decoration. Example: 2026-12-02.
- **Next drill** (`next_drill`) is the string a person fills when they are working in Skillline. On the Skills screen it is not optional decoration. Example: Next drill 1.

## A worked week

| Skill | Level | Last practice | Next drill |
| --- | --- | --- | --- |
| Skill 1 | new | 2026-12-02 | Next drill 1 |
| Skill 2 | shaky | 2026-12-03 | Next drill 2 |
| Skill 3 | steady | 2026-12-04 | Next drill 3 |

Read the first row as a real entry a person in Taipei would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many skills rows exist.
3. Open **Skills**.
4. Create a row. Start with **Skill**.
5. Fill Level, Last practice, Next drill.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Skillline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on skill tracker.

## Road ahead

- Export the `skill_marks` table when a person asks for their own copy.
- Remind Taipei users the day before a dated **Level** falls due.
- Let two people share one Skillline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open skills rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

