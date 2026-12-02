# Sentledger

Sentledger names a sent worker, the field they serve, the monthly gift, and the date of the last letter the church received.

![List in Sentledger](docs/screenshots/list.svg)

![Form in Sentledger](docs/screenshots/form.svg)

![Pocket view of Sentledger](docs/screenshots/pocket.svg)

Sentledger is a Christianity desk for **Missionary Support Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sent** and **Households**.

## Why it exists now

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Sentledger, that week is not a banner. You open **Sent** and write **Worker** while the date is still true. Sentledger names a sent worker, the field they serve, the monthly gift, and the date of the last letter the church received.

## Pictures

The three pictures are this product. The list shows saved sent rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Worker | `worker_name` | string | written by the steward |
| Field | `field_name` | string | written by the steward |
| Monthly gift | `monthly_gift` | decimal | written by the steward |
| Last letter | `last_letter` | date | written by the steward |
| Newsletter this month | `newsletter` | bool | written by the steward |
| Sending church | `sending_church` | string | written by the steward |
| Prayer need | `prayer_need` | text | written by the steward |

**Worker.** On the Sent form this is the string a steward fills for Sentledger. A saved example from the seeder looks like: Worker 1.

**Field.** On the Sent form this is the string a steward fills for Sentledger. A saved example from the seeder looks like: Field 1.

**Monthly gift.** On the Sent form this is the decimal a steward fills for Sentledger. A saved example from the seeder looks like: 18.50.

**Last letter.** On the Sent form this is the date a steward fills for Sentledger. A saved example from the seeder looks like: 2026-12-02.

**Newsletter this month.** On the Sent form this is the bool a steward fills for Sentledger. A saved example from the seeder looks like: yes.

**Sending church.** On the Sent form this is the string a steward fills for Sentledger. A saved example from the seeder looks like: Sending church 1.

**Prayer need.** On the Sent form this is the text a steward fills for Sentledger. A saved example from the seeder looks like: Notes for prayer need on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Worker | Field | Monthly gift | Last letter | Newsletter this month | Sending church | Prayer need |
| --- | --- | --- | --- | --- | --- | --- |
| Worker 1 | Field 1 | 18.50 | 2026-12-02 | yes | Sending church 1 | Notes for prayer need on record 1. |
| Worker 2 | Field 2 | 36.50 | 2026-12-03 | no | Sending church 2 | Notes for prayer need on record 2. |
| Worker 3 | Field 3 | 54.50 | 2026-12-04 | yes | Sending church 3 | Notes for prayer need on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Sent can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sent rows and households.
3. Open **Sent**. Edit a seeded row or create one.
4. Fill Worker, Field, Monthly gift, Last letter, Newsletter this month, Sending church, Prayer need.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Sentledger does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `sent_workers` when a household asks for its own copy.
- Remind stewards the day before a dated **Field** falls due.
- Let two people edit the same Sentledger row without overwriting each other’s last note.
- Keep a weekly digest that lists open sent rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

