<script setup lang="ts">
import { ref, useTemplateRef } from 'vue';
import { useFirstSeen } from '@/composables/useFirstSeen';
import type { FenPiece } from '@/lib/fen';
import { pieceImages } from '@/lib/pieceImages';

// The starting back row. "fadesAt" is the order in which pieces go; the others stay.
const pieces: { piece: FenPiece; fadesAt?: number }[] = [
    { piece: 'R', fadesAt: 4 },
    { piece: 'N', fadesAt: 1 },
    { piece: 'B', fadesAt: 3 },
    { piece: 'Q', fadesAt: 5 },
    { piece: 'K' },
    { piece: 'B', fadesAt: 0 },
    { piece: 'N', fadesAt: 2 },
    { piece: 'R' },
];

const grid = useTemplateRef('grid');
const isSeen = ref(false);

useFirstSeen(grid, () => {
    isSeen.value = true;
});
</script>

<template>
    <div ref="grid" class="grid grid-cols-4" aria-hidden="true">
        <img
            v-for="({ piece, fadesAt }, index) in pieces"
            :key="index"
            :src="pieceImages[piece]"
            alt=""
            class="aspect-square w-full transition-opacity duration-500 motion-reduce:transition-none"
            :class="{ 'opacity-15': isSeen && fadesAt !== undefined }"
            :style="{ transitionDelay: `${400 + (fadesAt ?? 0) * 250}ms` }"
        />
    </div>
</template>
