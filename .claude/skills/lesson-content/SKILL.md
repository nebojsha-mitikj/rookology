---
name: lesson-content
description: How Rookology models, stores, renders and imports course content. Use when working on courses, lectures, lecture steps, content blocks, lessons, exercises, chess questions or diagrams, on Markdown rendering or sanitizing, or when importing LabChess course and trainer data.
---

# Lesson content

`courses` → `lectures` → `lecture_steps` → `lecture_step_blocks`

- A lecture has type `lesson` or `exercise`, plus an integer `chapter` and `position`.
- A block has `position`, a `type` enum and a JSON `payload`. Each type has its own readonly DTO,
  validation and Vue component.
- All content is free. Don't carry over the legacy `free` flag.

## Blocks

| Type | Payload |
|---|---|
| `text`, `info`, `warning` | `markdown` |
| `chess_lesson` | `fen`, `orientation`, `moves[]`, and `arrows` and `highlights` for each position |
| `chess_exercise` | `fen`, `target` (`w` win / `d` draw), optional `mistake_depth`, `mistake_evaluation` |
| `chess_question` | `fen`, `question`, `answer` (boolean), optional pair of answer labels |
| `chess_image` | `fen`, `arrows`, `highlights` |

- Store what an author wrote. Derive last move, check, sounds and later FENs in the browser.
- Exercises have no solution line. Stockfish judges them; see the `chess-board` skill.
- What a block allows (drawing, moving, engine) follows from its type. Don't store it.
- Arrows are `{ orig, dest, style }`; highlights are `{ square, style }`.

## Text safety

Store Markdown and render it with raw HTML and unsafe links disabled. Never pass unsanitized
content to `v-html`.

## Importing LabChess

Use a repeatable Artisan command or seeder. Run it in a transaction, and report any row it can't
convert instead of skipping it silently.

- Types are hyphenated (`chess-lesson`). Legacy `html` becomes `text`.
- Text uses only `p`, `ol`, `ul`, `li` and `b`. Drop the classes.
- `lecture.number` is a decimal such as `1.10`: chapter 1, item 10. Read it as text, so `1.10`
  doesn't become `1.1`, then renumber positions.
- One lecture type is misspelled `exercsie`.
- `target` is win/draw, not white/black.
- Squares are numbered 1–64 from a8 to h1.
- Copy `mistakeDepth` and `mistakeEvaluation` unchanged into `mistake_depth` and
  `mistake_evaluation`. Leave missing values empty so the defaults apply.
- Lesson moves come from each `moveHistory` entry's `lastMoves` and FEN. Replay them and check that
  every FEN matches; see below.
- `rotate` becomes `orientation`. Without it, the side to move sits at the bottom.
- Four `chess-image` diagrams have no kings. They are valid content.
- Drop `movePointer`, `sound`, `newMove`, `toMove`, `checkSquare`, `exclude` and arrow ids.
- Expected totals: 133 lectures; 218 html, 70 info, 25 warning, 89 lesson, 105 exercise,
  18 question and 7 image blocks; 2,370 trainer positions.
- Import content only, never user rows or email addresses.

### Replaying moves

The importer is PHP and chess.js is JavaScript, so the work is split. This approach is approved:

1. A one-off Node script reads the legacy content, replays the moves with chess.js and writes clean
   JSON.
2. It reports every move that doesn't replay to the stored FEN, with its lecture, step, block and
   move number. It never skips one. If there are any, it exits with an error and writes no JSON.
3. The JSON is reviewed and committed. It holds course and trainer content only, never user data.
4. The PHP importer validates and loads that JSON. It needs no chess library, and contributors can
   seed content without the legacy database.

Adding chess.js to `package.json` is approved as part of building the importer; the board uses it
too. Ask before adding any other package.

## Test

Payload validation for each block type, script injection in Markdown, step and block order, and
an import of a small invented fixture.
