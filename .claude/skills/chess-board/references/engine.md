# Engine

Stockfish WASM runs in the browser and is part of the MVP. Exercises and trainer positions have
no stored solution: the user plays from a FEN against the engine.

## Rules

- Run it in a Web Worker behind one typed interface. Components never send UCI commands.
- Load it only on screens that need it, and terminate workers on unmount.
- Ignore results for a position that is no longer current.
- Convert Stockfish's centipawns to pawns inside the engine layer. Scores are numbers and mate is a
  separate typed value; never pass or parse scores as text.
- Start single-threaded. Threaded builds need cross-origin isolation headers (COOP/COEP).
- Stockfish is GPL. Keep it as a separate file with its licence and a link to the exact source.
  Don't bundle it into app code or describe it as MIT.

## Target

`target` is what the user must achieve: win (`w`) or draw (`d`). It is not a colour. The user plays
the side to move in the starting FEN.

## Mistakes

- Convert the evaluation to the user's side first, then apply one rule to both colours. Legacy
  missed white-to-draw and black-to-win.
- Win target: a mistake if the result is a draw, or the evaluation falls below +1.0.
- Draw target: a mistake if the opponent has a forced mate, or leads by at least 0.1 pawns and by
  more than `mistake_evaluation`. Smaller leads count as equal.
- `mistake_evaluation` is in pawns and applies only to draw targets.
- Judge only after search passes `mistake_depth`.
- Defaults: depth 20, evaluation 0. An exercise can override either one.
- Don't judge before the user's first move, after the position ends, or during free analysis.
- On a mistake, show the move played and the best move, and offer a take-back.

## Legacy search settings (starting point, tune on real devices)

| Use | Setting |
|---|---|
| Opponent move | depth 35, at most 6.5 s, shown after at least 1 s |
| Mistake check | depth 40, judged once past `mistake_depth` |
| Free analysis | depth 30, at most 4.5 s |

## Test

Use a fake engine in unit tests. Cover win and draw for both colours, mate scores, stale results,
leads just under and over 0.1 pawns, and take-back while the engine is thinking.

## Before launch

With the real engine, test the imported draw exercises and trainer positions, plus the black-to-win
positions. Legacy never checked white-to-draw or black-to-win, so their limits are unproven. Add an
override only where a good move gets flagged.

Trainer positions have no override columns. Add nullable `mistake_depth` and `mistake_evaluation` to
`trainer_positions` only if this check shows they are needed.
