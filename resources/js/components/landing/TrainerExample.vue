<script setup lang="ts">
import { ref } from 'vue';
import ChessDiagram, { type Arrow } from '@/components/shared/ChessDiagram.vue';

defineProps<{
    goal: string;
    fen: string;
    solvedFen: string;
    move: string;
    reason: string;
    arrow: Arrow;
}>();

const isSolved = ref(false);
</script>

<template>
    <div class="rounded-lg border bg-card p-3">
        <ChessDiagram
            :fen="isSolved ? solvedFen : fen"
            :arrows="isSolved ? [arrow] : []"
        />

        <div class="mt-4 px-1" aria-live="polite">
            <template v-if="isSolved">
                <p class="text-lg font-semibold text-primary">
                    Only {{ move }} wins
                </p>
                <p class="mt-1 text-sm leading-relaxed text-pretty">
                    {{ reason }}
                </p>
            </template>
            <template v-else>
                <h3 class="text-lg font-semibold">{{ goal }}</h3>
                <p class="mt-1 text-sm leading-relaxed text-muted-foreground">
                    White to move
                </p>
            </template>
        </div>

        <button
            type="button"
            class="mt-4 h-10 w-full cursor-pointer rounded-md border bg-background px-4 text-sm font-medium transition-colors duration-150 hover:bg-secondary"
            :aria-label="`${isSolved ? 'Take it back' : 'Show the move'}: ${goal}`"
            @click="isSolved = !isSolved"
        >
            {{ isSolved ? 'Take it back' : 'Show the move' }}
        </button>
    </div>
</template>
