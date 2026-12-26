import bB from '../../images/pieces/bB.svg';
import bK from '../../images/pieces/bK.svg';
import bN from '../../images/pieces/bN.svg';
import bP from '../../images/pieces/bP.svg';
import bQ from '../../images/pieces/bQ.svg';
import bR from '../../images/pieces/bR.svg';
import wB from '../../images/pieces/wB.svg';
import wK from '../../images/pieces/wK.svg';
import wN from '../../images/pieces/wN.svg';
import wP from '../../images/pieces/wP.svg';
import wQ from '../../images/pieces/wQ.svg';
import wR from '../../images/pieces/wR.svg';
import type { FenPiece } from '@/lib/fen';

export const pieceImages: Record<FenPiece, string> = {
    K: wK,
    Q: wQ,
    R: wR,
    B: wB,
    N: wN,
    P: wP,
    k: bK,
    q: bQ,
    r: bR,
    b: bB,
    n: bN,
    p: bP,
};
