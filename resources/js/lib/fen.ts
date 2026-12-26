/** A piece as FEN writes it: uppercase is White, lowercase is Black. */
export type FenPiece =
    'K' | 'Q' | 'R' | 'B' | 'N' | 'P' | 'k' | 'q' | 'r' | 'b' | 'n' | 'p';

export type Square =
    `${'a' | 'b' | 'c' | 'd' | 'e' | 'f' | 'g' | 'h'}${1 | 2 | 3 | 4 | 5 | 6 | 7 | 8}`;

export interface PlacedPiece {
    piece: FenPiece;
    square: Square;
}

/** Reads only the piece field, so diagrams without kings work too. */
export function piecesFromFen(fen: string): PlacedPiece[] {
    const pieces: PlacedPiece[] = [];

    fen.split(' ')[0]!
        .split('/')
        .forEach((row, rowIndex) => {
            let fileIndex = 0;

            for (const character of row) {
                if (/\d/.test(character)) {
                    fileIndex += Number(character);
                    continue;
                }

                pieces.push({
                    piece: character as FenPiece,
                    square: `${'abcdefgh'[fileIndex]}${8 - rowIndex}` as Square,
                });
                fileIndex++;
            }
        });

    return pieces;
}

const pieceNames: Record<Lowercase<FenPiece>, string> = {
    k: 'king',
    q: 'queen',
    r: 'rook',
    b: 'bishop',
    n: 'knight',
    p: 'pawn',
};

/** For screen readers, such as "White: king h8, pawn c6. Black: king a6, pawn h5." */
export function describePosition(fen: string): string {
    const pieces = piecesFromFen(fen);

    const describeSide = (isWhite: boolean): string =>
        pieces
            .filter(({ piece }) => (piece === piece.toUpperCase()) === isWhite)
            .map(({ piece, square }) => {
                const name =
                    pieceNames[piece.toLowerCase() as Lowercase<FenPiece>];

                return `${name} ${square}`;
            })
            .join(', ') || 'no pieces';

    return `White: ${describeSide(true)}. Black: ${describeSide(false)}.`;
}
