# Jobcosting

Jobcosting adds labor and materials against a job and compares them to the quote.

![List of Job Costing records in Jobcosting](docs/screenshots/list.svg)

![New Job cost form in Jobcosting](docs/screenshots/form.svg)

![Pocket view of Jobcosting](docs/screenshots/pocket.svg)

Jobcosting is the Job Costing for a person in Medellin. The only working list in the admin is **Job cost**. Records live in `job_costs`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Jobcosting when they need job written down before the day moves on. Jobcosting adds labor and materials against a job and compares them to the quote. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Job cost, and add a row. Each row is one job costing entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Jobcosting screens, not a shared mock. The list shows saved rows. The form shows a new job cost entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Job, Labor, Materials, Quoted.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Job | `job` | string | free value |
| Labor | `labor` | decimal | free value |
| Materials | `materials` | decimal | free value |
| Quoted | `quoted` | decimal | free value |

- **Job** (`job`) is the string a person fills when they are working in Jobcosting. On the Job cost screen it is not optional decoration. Example: Job 1.
- **Labor** (`labor`) is the decimal a person fills when they are working in Jobcosting. On the Job cost screen it is not optional decoration. Example: 18.50.
- **Materials** (`materials`) is the decimal a person fills when they are working in Jobcosting. On the Job cost screen it is not optional decoration. Example: 18.50.
- **Quoted** (`quoted`) is the decimal a person fills when they are working in Jobcosting. On the Job cost screen it is not optional decoration. Example: 18.50.

## Three saved records

| Job | Labor | Materials | Quoted |
| --- | --- | --- | --- |
| Job 1 | 18.50 | 18.50 | 18.50 |
| Job 2 | 36.50 | 36.50 | 36.50 |
| Job 3 | 54.50 | 54.50 | 54.50 |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many job cost rows exist.
3. Open **Job cost**.
4. Create a row. Start with **Job**.
5. Fill Labor, Materials, Quoted.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Jobcosting does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on job costing.

## What ships next

- Export the `job_costs` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Labor** falls due.
- Let two people share one Jobcosting login without overwriting each other's last edit.
- Add a quiet weekly email that lists open job cost rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

