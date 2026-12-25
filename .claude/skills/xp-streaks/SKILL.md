---
name: xp-streaks
description: Rules for XP, daily goals, streaks, user timezones, leaderboards and medals in Rookology. Use when awarding or showing XP, completing lectures or trainer positions, changing goal or streak logic, handling local dates or timezones, or building leaderboards and activity charts.
---

# XP, goals and streaks

## XP

Each award is a row in `xp_entries`.

- An item (lecture or trainer position) earns XP at most once per user per local day. Different
  items on the same day all earn XP.
- Each row has `created_at` (UTC timestamp) and `earned_on` (DATE, the user's local day,
  calculated on the server from `users.timezone`).
- Unique key: `(user_id, item_type, item_id, earned_on)`.
- Repeating an item the same day is allowed: it succeeds with 0 XP, never an error.
- Never change an existing `earned_on`, even when the timezone changes.
- The server sets the amounts: lecture 10, trainer position 15, or 10 if a take-back was used.

## Timezone

- The browser sends `Intl.DateTimeFormat().resolvedOptions().timeZone` at signup. Fall back to
  `UTC`. Never guess from the IP address.
- Store the name (`Europe/Skopje`), not an offset. Validate with `timezone:all_with_bc`.
- Users can edit it in settings. If the browser's timezone later differs, ask before updating.
- Get "today" from one shared helper. Do day arithmetic on dates, never by adding 24 hours.

## Daily goal

- Progress is the sum of XP where `earned_on` is the user's local today. Sum it in SQL.
- Levels: 10 very easy, 20 easy, 30 normal, 40 hard, 50 very hard.

## Streak

`user_streaks`: `user_id` (unique), `current_streak`, `longest_streak`, `last_reached_on` (DATE).

Apply this table after every XP award and after every goal change, when today's XP is at or above
the goal:

| `last_reached_on` | Action |
|---|---|
| today or later | No change |
| yesterday | `current_streak` + 1 |
| older or null | `current_streak` = 1 |

Then set `last_reached_on` to today (except on "no change") and raise `longest_streak` if needed.

- "Today" can be earlier than `last_reached_on` after travelling west. That must not reset the
  streak or move the date back.
- When displaying: alive if `last_reached_on` >= yesterday, otherwise show 0. Compute this on
  read. No middleware, scheduled job or reset write.
- If a user lowers their goal and today's XP already meets it, update the streak immediately, in the
  same transaction as the goal change and with the streak row locked. Share the logic with awarding.
- Raising the goal never takes back a day already reached.
- A streak is stored state. Don't recalculate it from XP: the goal may have changed since.

## Awarding

One `AddExperience` action does everything in one transaction:

1. Lock the user's streak row.
2. Insert the `xp_entries` row. If the unique key already exists, award 0 and stop.
3. Add to the cached total on `users`.
4. Sum today's XP and apply the streak table.

Return the XP added, today's total, the goal, whether it was just reached, and the streak.

## Leaderboards

- All-time uses the cached total. The 7- and 30-day boards sum `xp_entries` by `created_at`, so
  everyone shares the same window.
- Never delete old XP entries.

## Trainer medals

Gold: solved without a take-back. Bronze: first solve used one. Silver: solved again, still with
one. A medal never gets worse.

## Test

Freeze time. Always cover:

- the same item twice in one day, then again the next day
- different items on the same day
- travel east and west, including "today" before `last_reached_on`
- a daylight saving change
- XP earned just before and just after local midnight
- lowering the goal below, and exactly to, today's XP; raising it after the goal was reached
- two simultaneous requests for the same item

The simultaneous test must run on MySQL with two real connections and committed data. SQLite ignores
row locks, so a pass there proves nothing. The default test run uses in-memory SQLite: skip the test
there, and make sure it runs on MySQL.
