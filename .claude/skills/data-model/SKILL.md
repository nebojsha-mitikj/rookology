---
name: data-model
description: Database and Eloquent conventions for Rookology, and how LabChess tables map to the new schema. Use when creating or changing migrations, models, enums, casts, factories or seeders, when naming tables or columns, or when porting anything from the LabChess schema.
---

# Data model

## Conventions

- Plural snake_case tables and Laravel naming. No `$table` overrides.
- Fixed sets of values are backed enums, cast in `casts()`. Lookup tables only for data that
  carries more than a label.
- Order with an integer `position`, never a decimal.
- Local calendar days are `DATE`; moments are UTC timestamps.
- Structured data uses native JSON with a DTO.
- Hex colours are `char(7)`. Money, if it ever exists, is integer minor units.
- Expose `uuid` publicly and keep `id` internal. `uuid` is never null.
- Every foreign key states its delete rule. Rows owned by a user cascade.
- MySQL 8.4 is the only database, for the app and for tests. Don't add SQLite workarounds.

## Creating a user

A user always has its settings, notification and streak rows. Signup creates them in one
transaction, and `UserFactory` creates them too. Missing rows caused crashes in legacy.

## Mapping from LabChess

| Legacy | New |
|---|---|
| `lecture_step.content` | `lecture_step_blocks` |
| `lecture.type`, `lecture.number` | enum; `chapter` + `position` |
| `trainer_position.target` | enum: win (`w`) / draw (`d`) |
| `user_goal` | `user_streaks` |
| `experience` | `xp_entries`, with the unique key from the `xp-streaks` skill |
| `following` (`user_id` is the followed user) | `follows` (`follower_id`, `followee_id`) |
| `user_follow_email_history` | `follow_email_logs`: one row per (`follower_id`, `followee_id`) with `last_sent_at`; kept after an unfollow |
| `user_trainer_position.trainer_id` | dropped; reach it through the position |
| `daily_goal`, `medal`, `user.role` | enums |
| `board_theme.image_url`, `course.image_url` | storage keys |
| `user.social_media_links` | JSON |
| `oauth_*`, `password_resets` | Sanctum and Laravel defaults |
| `customers`, `subscriptions`, `receipts` | dropped |
| `error`, `email_failure` | dropped; use logging and error tracking |

## Seed data

Seeders build a complete demo: users with all their rows, XP and leaderboards. Use invented
people and `example.com` addresses, never legacy user data.
