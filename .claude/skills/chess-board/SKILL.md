---
name: chess-board
description: Rookology's custom chess board and Stockfish integration. Use when working on the board, pieces, squares, moves, drag and touch input, arrows, highlights, premoves, promotion, board or piece themes, move sounds, chess.js, exercises played against the engine, mistake detection or analysis.
---

# Chess board

We keep our own board. Do not add chessground or copy Lichess's look. Port the legacy look and
feel to Vue 3 + TypeScript, not its code.

For engine play, mistake detection or analysis, also read `references/engine.md`.

## Structure

- Position, selection, highlights, arrows and premoves are reactive state. Legacy changed square
  classes through `getElementById`; never do that.
- Split behaviour into typed composables (moves, pointer input, premoves, arrows, sound, engine).
- Use algebraic squares (`e4`) everywhere. Legacy numbered squares 1–64 from a8 to h1; convert only
  when importing.
- Draw pieces from the FEN's piece field, not through chess.js. Some teaching diagrams have no
  kings, and chess.js 1.x rejects them.
- chess.js 1.x differs from legacy 0.12: `move()` throws on illegal moves, and methods are
  camelCase (`isCheck()`, `isGameOver()`).

## Must support

Mouse and touch drag, click-to-move, promotion, flipping, coordinates, legal-move and capture
markers, last-move and check highlights, sounds, arrows, premoves, take-back, move navigation.

## Arrows

Preserve this visual style. Smoother rendering and touch drawing are welcome; a restyle is not.

- SVG over the board, `viewBox="0 0 100 100"`; one square is 12.5 units.
- Straight line between square centres, width 1.8, round cap, opacity 0.8.
- Arrowhead marker: 4 × 8, path `M0,0 V4 L3,2 Z`, `refX` 2.05, `refY` 2.01.
- Shorten the tip by 2 units, or 3.5 when both file and rank change, split between x and y in
  proportion to each distance.
- Styles: `yellow` (default), `orange` (Ctrl) and `engine`. Square highlights use `yellow`, `orange`
  and `blue`.
- Each style's colour is the `--annotation-*` token of the same name; see the `design-system` skill.
- Store `{ orig, dest, style }`. Never store colours, generated ids or the engine arrow.

## Premoves

One premove, as in legacy. It is checked for legality when its turn comes and dropped if illegal.
Queued premoves are undecided: ask before building them, but don't make them impossible.

## Themes

- Users choose the board theme. Mineral is the default.
- Themes set `--board-light`, `--board-dark` and `--board-highlight` at runtime.
- Never tint pieces with brand colours.

## Accessibility

Show correct, wrong and check with an icon or text, never colour alone. Support the keyboard and
announce moves to screen readers. The board stays square with no horizontal scroll at 320px.

## Test

Unit-test move, premove and arrow logic without rendering the board. Cover promotion, a flipped
board, touch input and a diagram without kings.
