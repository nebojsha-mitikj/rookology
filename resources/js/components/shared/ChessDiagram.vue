<script setup lang="ts">
import { computed, useId } from 'vue';
import { describePosition, type Square } from '@/lib/fen';
import { pieceImages } from '@/lib/pieceImages';
import { type TrackedPiece, trackPieces } from '@/lib/trackPieces';

type ArrowStyle = 'yellow' | 'orange';

export interface Arrow {
    orig: Square;
    dest: Square;
    style: ArrowStyle;
}

const { fen, arrows = [] } = defineProps<{
    fen: string;
    arrows?: Arrow[];
}>();

const SQUARE_SIZE = 12.5;
const FILES = 'abcdefgh';

const arrowColour: Record<ArrowStyle, string> = {
    yellow: 'var(--annotation-yellow)',
    orange: 'var(--annotation-orange)',
};

const id = useId();

const darkSquares = Array.from({ length: 64 }, (_, index) => ({
    column: index % 8,
    row: Math.floor(index / 8),
})).filter(({ column, row }) => (column + row) % 2 === 1);

const trackedPieces = computed<TrackedPiece[]>((previous) =>
    trackPieces(previous ?? [], fen),
);

const pieces = computed(() =>
    trackedPieces.value.map(({ id, piece, square }) => {
        const { x, y } = corner(square);

        return {
            id,
            image: pieceImages[piece],
            transform: `translate(${x}px, ${y}px)`,
        };
    }),
);

const lines = computed(() =>
    arrows.map(({ orig, dest, style }) => {
        const start = centre(orig);
        const end = centre(dest);
        const dx = end.x - start.x;
        const dy = end.y - start.y;

        // Stop short of the centre, so that the arrowhead ends on it.
        const gap =
            (dx !== 0 && dy !== 0 ? 3.5 : 2) / (Math.abs(dx) + Math.abs(dy));

        return {
            key: `${orig}${dest}`,
            style,
            x1: start.x,
            y1: start.y,
            x2: end.x - dx * gap,
            y2: end.y - dy * gap,
        };
    }),
);

function corner(square: Square): { x: number; y: number } {
    return {
        x: FILES.indexOf(square.charAt(0)) * SQUARE_SIZE,
        y: (8 - Number(square.charAt(1))) * SQUARE_SIZE,
    };
}

function centre(square: Square): { x: number; y: number } {
    const { x, y } = corner(square);

    return { x: x + SQUARE_SIZE / 2, y: y + SQUARE_SIZE / 2 };
}
</script>

<template>
    <svg
        viewBox="0 0 100 100"
        role="img"
        :aria-label="describePosition(fen)"
        class="block aspect-square w-full rounded-md select-none"
    >
        <defs>
            <marker
                v-for="(colour, style) in arrowColour"
                :id="`${id}-${style}`"
                :key="style"
                markerWidth="4"
                markerHeight="8"
                refX="2.05"
                refY="2.01"
                orient="auto"
            >
                <path d="M0,0 V4 L3,2 Z" :fill="colour" />
            </marker>
        </defs>

        <rect width="100" height="100" class="fill-board-light" />
        <rect
            v-for="{ column, row } in darkSquares"
            :key="`${column}-${row}`"
            :x="column * SQUARE_SIZE"
            :y="row * SQUARE_SIZE"
            :width="SQUARE_SIZE"
            :height="SQUARE_SIZE"
            class="fill-board-dark"
        />

        <!-- Each label takes the colour of the opposite square. -->
        <g class="font-medium" font-size="3">
            <text
                v-for="rank in 8"
                :key="rank"
                x="0.8"
                :y="(8 - rank) * SQUARE_SIZE + 3.2"
                :class="rank % 2 === 0 ? 'fill-board-dark' : 'fill-board-light'"
            >
                {{ rank }}
            </text>
            <text
                v-for="(file, index) in FILES"
                :key="file"
                :x="(index + 1) * SQUARE_SIZE - 0.8"
                y="99"
                text-anchor="end"
                :class="
                    index % 2 === 0 ? 'fill-board-light' : 'fill-board-dark'
                "
            >
                {{ file }}
            </text>
        </g>

        <image
            v-for="{ id: pieceId, image, transform } in pieces"
            :key="pieceId"
            :href="image"
            :width="SQUARE_SIZE"
            :height="SQUARE_SIZE"
            :style="{ transform }"
            class="transition-transform duration-200 ease-in-out motion-reduce:transition-none"
        />

        <line
            v-for="{ key, style, x1, y1, x2, y2 } in lines"
            :key="key"
            :x1="x1"
            :y1="y1"
            :x2="x2"
            :y2="y2"
            :stroke="arrowColour[style]"
            stroke-width="1.8"
            stroke-linecap="round"
            opacity="0.8"
            :marker-end="`url(#${id}-${style})`"
        />
    </svg>
</template>
