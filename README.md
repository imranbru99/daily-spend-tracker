# Dayspend

Dayspend records only what left your pocket on one date, with a need-or-want mark.

![List of Daily Spend Tracker records in Dayspend](docs/screenshots/list.svg)

![New Today spend form in Dayspend](docs/screenshots/form.svg)

![Pocket view of Dayspend](docs/screenshots/pocket.svg)

Dayspend is the Daily Spend Tracker for a person in Valencia. The only working list in the admin is **Today spend**. Records live in `day_spends`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Dayspend when they need date written down before the day moves on. Dayspend records only what left your pocket on one date, with a need-or-want mark. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Today spend, and add a row. Each row is one daily spend tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Dayspend screens, not a shared mock. The list shows saved rows. The form shows a new today spend entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Item, Amount, Need.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Item | `item` | string | free value |
| Amount | `amount` | decimal | free value |
| Need | `need` | bool | free value |
| Note | `note` | text | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Dayspend. On the Today spend screen it is not optional decoration. Example: 2026-12-02.
- **Item** (`item`) is the string a person fills when they are working in Dayspend. On the Today spend screen it is not optional decoration. Example: Item 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Dayspend. On the Today spend screen it is not optional decoration. Example: 18.50.
- **Need** (`need`) is the bool a person fills when they are working in Dayspend. On the Today spend screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Dayspend. On the Today spend screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Date | Item | Amount | Need | Note |
| --- | --- | --- | --- | --- |
| 2026-12-02 | Item 1 | 18.50 | yes | Notes for note on record 1. |
| 2026-12-03 | Item 2 | 36.50 | no | Notes for note on record 2. |
| 2026-12-04 | Item 3 | 54.50 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many today spend rows exist.
3. Open **Today spend**.
4. Create a row. Start with **Date**.
5. Fill Item, Amount, Need, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Dayspend does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on daily spend tracker.

## Later

- Export the `day_spends` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Item** falls due.
- Let two people share one Dayspend login without overwriting each other's last edit.
- Add a quiet weekly email that lists open today spend rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

