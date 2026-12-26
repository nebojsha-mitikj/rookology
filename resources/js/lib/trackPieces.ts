import { type PlacedPiece, piecesFromFen } from '@/lib/fen';

export interface TrackedPiece extends PlacedPiece {
    id: number;
}

/**
 * Gives each piece an id that follows it to the next position, so that it can slide there.
 * Sorted by id to keep the images in the same order in the HTML: the browser forgets where an
 * image was when it is taken out and put back in, so the piece would jump instead of slide.
 */
export function trackPieces(
    previous: TrackedPiece[],
    fen: string,
): TrackedPiece[] {
    const unmatched = [...previous];
    const tracked: TrackedPiece[] = [];
    let remaining = piecesFromFen(fen);
    let nextId = Math.max(0, ...previous.map(({ id }) => id)) + 1;

    const match = (
        isSame: (before: PlacedPiece, after: PlacedPiece) => boolean,
    ): void => {
        remaining = remaining.filter((after) => {
            const index = unmatched.findIndex((before) =>
                isSame(before, after),
            );
            const [before] = index === -1 ? [] : unmatched.splice(index, 1);

            if (before) {
                tracked.push({ ...after, id: before.id });
            }

            return !before;
        });
    };

    // First the pieces that stayed, then those that moved, then a pawn that was promoted.
    match((a, b) => a.piece === b.piece && a.square === b.square);
    match((a, b) => a.piece === b.piece);
    match((a, b) => isWhite(a) === isWhite(b));

    remaining.forEach((piece) => tracked.push({ ...piece, id: nextId++ }));

    return tracked.sort((a, b) => a.id - b.id);
}

function isWhite({ piece }: PlacedPiece): boolean {
    return piece === piece.toUpperCase();
}
