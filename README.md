# Catequiz

Catequiz writes one question, the verse that answers it, and the age group that should hear it in class this month.

![List in Catequiz](docs/screenshots/list.svg)

![Form in Catequiz](docs/screenshots/form.svg)

![Pocket view of Catequiz](docs/screenshots/pocket.svg)

Catequiz is a Christianity desk for **Bible Quiz**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quiz** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Catequiz, that week is not a banner. You open **Quiz** and write **Question** while the date is still true. Catequiz writes one question, the verse that answers it, and the age group that should hear it in class this month.

## Screens

The three pictures are this product. The list shows saved quiz rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question_text` | string | written by the steward |
| Answer verse | `answer_verse` | string | written by the steward |
| Age | `age_band` | select | children, youth, adults |
| Points | `points` | int | written by the steward |
| Teacher reviewed | `reviewed` | bool | written by the steward |
| Book | `book_name` | string | written by the steward |
| Explanation | `explanation` | text | written by the steward |

**Question.** On the Quiz form this is the string a steward fills for Catequiz. A saved example from the seeder looks like: Question 1.

**Answer verse.** On the Quiz form this is the string a steward fills for Catequiz. A saved example from the seeder looks like: Answer verse 1.

**Age.** On the Quiz form this is the select a steward fills for Catequiz. A saved example from the seeder looks like: children.

**Points.** On the Quiz form this is the int a steward fills for Catequiz. A saved example from the seeder looks like: 3.

**Teacher reviewed.** On the Quiz form this is the bool a steward fills for Catequiz. A saved example from the seeder looks like: yes.

**Book.** On the Quiz form this is the string a steward fills for Catequiz. A saved example from the seeder looks like: Book 1.

**Explanation.** On the Quiz form this is the text a steward fills for Catequiz. A saved example from the seeder looks like: Notes for explanation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Question | Answer verse | Age | Points | Teacher reviewed | Book | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| Question 1 | Answer verse 1 | children | 3 | yes | Book 1 | Notes for explanation on record 1. |
| Question 2 | Answer verse 2 | youth | 7 | no | Book 2 | Notes for explanation on record 2. |
| Question 3 | Answer verse 3 | adults | 11 | yes | Book 3 | Notes for explanation on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Quiz can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts quiz rows and households.
3. Open **Quiz**. Edit a seeded row or create one.
4. Fill Question, Answer verse, Age, Points, Teacher reviewed, Book, Explanation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Catequiz does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `quiz_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Answer verse** falls due.
- Let two people edit the same Catequiz row without overwriting each other’s last note.
- Keep a weekly digest that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

