<script setup lang="ts">
import { computed, onBeforeUnmount, ref, useTemplateRef } from 'vue';
import ChessDiagram, { type Arrow } from '@/components/shared/ChessDiagram.vue';
import { useFirstSeen } from '@/composables/useFirstSeen';

interface Step {
    fen: string;
    title: string;
    text: string;
    arrows?: Arrow[];
}

const steps: [Step, ...Step[]] = [
    {
        fen: '7K/8/k1P5/7p/8/8/8/8',
        title: 'White to move and draw',
        text: "Black's pawn looks too far away to catch. Is White lost?",
    },
    {
        fen: '8/6K1/k1P5/7p/8/8/8/8',
        title: '1. Kg7',
        text: 'The king steps down the diagonal, closer to both pawns.',
        arrows: [{ orig: 'h8', dest: 'g7', style: 'yellow' }],
    },
    {
        fen: '8/6K1/k1P5/8/7p/8/8/8',
        title: '1… h4',
        text: 'Black runs. White is still too slow to catch the pawn.',
        arrows: [{ orig: 'h5', dest: 'h4', style: 'yellow' }],
    },
    {
        fen: '8/8/k1P2K2/8/7p/8/8/8',
        title: '2. Kf6',
        text: 'The king keeps going down the same diagonal.',
        arrows: [{ orig: 'g7', dest: 'f6', style: 'yellow' }],
    },
    {
        fen: '8/8/1kP2K2/8/7p/8/8/8',
        title: '2… Kb6',
        text: "Black stops to attack White's pawn.",
        arrows: [{ orig: 'a6', dest: 'b6', style: 'yellow' }],
    },
    {
        fen: '8/8/1kP5/4K3/7p/8/8/8',
        title: '3. Ke5!',
        text: 'Two threats: d6 helps the white pawn, f4 catches the black one.',
        arrows: [
            { orig: 'f6', dest: 'e5', style: 'yellow' },
            { orig: 'e5', dest: 'd6', style: 'orange' },
            { orig: 'e5', dest: 'f4', style: 'orange' },
        ],
    },
    {
        fen: '8/8/1kP5/4K3/8/7p/8/8',
        title: '3… h3',
        text: "Black can't stop both, so the pawn runs again.",
        arrows: [{ orig: 'h4', dest: 'h3', style: 'yellow' }],
    },
    {
        fen: '8/8/1kPK4/8/8/7p/8/8',
        title: '4. Kd6',
        text: 'Now the king protects its own pawn.',
        arrows: [{ orig: 'e5', dest: 'd6', style: 'yellow' }],
    },
    {
        fen: '8/8/1kPK4/8/8/8/7p/8',
        title: '4… h2',
        text: 'Black is one step from a new queen.',
        arrows: [{ orig: 'h3', dest: 'h2', style: 'yellow' }],
    },
    {
        fen: '8/2P5/1k1K4/8/8/8/7p/8',
        title: '5. c7',
        text: 'And so is White.',
        arrows: [{ orig: 'c6', dest: 'c7', style: 'yellow' }],
    },
    {
        fen: '8/2P5/1k1K4/8/8/8/8/7q',
        title: '5… h1=Q',
        text: 'Black gets a queen first.',
        arrows: [{ orig: 'h2', dest: 'h1', style: 'yellow' }],
    },
    {
        fen: '2Q5/8/1k1K4/8/8/8/8/7q',
        title: '6. c8=Q',
        text: 'White gets one too. The game is a draw.',
        arrows: [{ orig: 'c7', dest: 'c8', style: 'yellow' }],
    },
];

const index = ref(0);
const isPlaying = ref(false);
const step = computed(() => steps[index.value] ?? steps[0]);
const isLast = computed(() => index.value === steps.length - 1);

const playLabel = computed(() => {
    if (isPlaying.value) {
        return 'Pause';
    }

    return isLast.value ? 'Replay' : 'Play';
});

const figure = useTemplateRef('figure');
let timer: ReturnType<typeof setTimeout> | undefined;

const cancelAutoplay = useFirstSeen(figure, () => {
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        play();
    }
});

function play(): void {
    // Cancels the pending autoplay too, so that only one timer ever runs.
    pause();

    if (isLast.value) {
        index.value = 0;
    }

    isPlaying.value = true;
    scheduleNextMove();
}

function pause(): void {
    cancelAutoplay();
    clearTimeout(timer);
    isPlaying.value = false;
}

function scheduleNextMove(): void {
    // Longer texts stay on screen for longer.
    const readingTime = 700 + step.value.text.length * 22;

    timer = setTimeout(() => {
        index.value++;

        if (isLast.value) {
            isPlaying.value = false;
        } else {
            scheduleNextMove();
        }
    }, readingTime);
}

function goTo(newIndex: number): void {
    pause();
    index.value = newIndex;
}

onBeforeUnmount(pause);
</script>

<template>
    <figure ref="figure">
        <ChessDiagram :fen="step.fen" :arrows="step.arrows" />

        <figcaption class="mt-4">
            <div :aria-live="isPlaying ? 'off' : 'polite'" class="min-h-19">
                <p class="flex items-baseline justify-between gap-3">
                    <span class="font-semibold tabular-nums">
                        {{ step.title }}
                    </span>
                    <span class="text-sm text-muted-foreground tabular-nums">
                        Réti, 1921
                    </span>
                </p>
                <p class="mt-1 text-sm leading-relaxed">{{ step.text }}</p>
            </div>

            <div class="mt-3 grid grid-cols-3 gap-2">
                <button
                    type="button"
                    class="h-10 rounded-md border text-sm font-medium transition-colors duration-150 enabled:cursor-pointer enabled:hover:bg-secondary disabled:text-muted-foreground"
                    :disabled="index === 0"
                    @click="goTo(index - 1)"
                >
                    Back
                </button>
                <button
                    type="button"
                    class="h-10 cursor-pointer rounded-md border border-primary text-sm font-medium text-primary transition-colors duration-150 hover:bg-accent"
                    @click="isPlaying ? pause() : play()"
                >
                    {{ playLabel }}
                </button>
                <button
                    type="button"
                    class="h-10 rounded-md border text-sm font-medium transition-colors duration-150 enabled:cursor-pointer enabled:hover:bg-secondary disabled:text-muted-foreground"
                    :disabled="isLast"
                    @click="goTo(index + 1)"
                >
                    Next
                </button>
            </div>
        </figcaption>
    </figure>
</template>
