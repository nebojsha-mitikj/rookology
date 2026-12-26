<script setup lang="ts">
import TrainerExample from '@/components/landing/TrainerExample.vue';
</script>

<template>
    <!-- The clipped shadow stretches the background to the full width of the window. -->
    <section
        class="bg-accent py-12 shadow-[0_0_0_100vmax_var(--accent)] [clip-path:inset(0_-100vmax)] md:py-20"
    >
        <h2
            class="text-center text-3xl font-semibold tracking-tight text-balance md:text-4xl"
        >
            Find the only move
        </h2>
        <p
            class="mx-auto mt-4 max-w-2xl text-center text-lg leading-relaxed text-balance"
        >
            Three positions, and one winning move in each. Can you see it?
        </p>

        <div
            class="mt-10 grid items-start gap-4 sm:grid-cols-2 md:grid-cols-3 lg:gap-6"
        >
            <TrainerExample
                goal="Win with the pawn"
                fen="8/8/4k3/8/8/5P1K/8/8"
                solved-fen="8/8/4k3/8/6K1/5P2/8/8"
                move="Kg4"
                reason="The king goes first, and the pawn follows."
                :arrow="{ orig: 'h3', dest: 'g4', style: 'yellow' }"
            />
            <TrainerExample
                goal="Win the queen"
                fen="4k3/q7/8/8/8/8/8/1K5Q"
                solved-fen="4k2Q/q7/8/8/8/8/8/1K6"
                move="Qh8+"
                reason="Next comes Qh7+. The king has to step aside, and the queen is lost."
                :arrow="{ orig: 'h1', dest: 'h8', style: 'yellow' }"
            />
            <TrainerExample
                goal="Win with two pawns"
                fen="8/kP6/8/P7/K7/8/8/8"
                solved-fen="8/kP6/P7/8/K7/8/8/8"
                move="a6"
                reason="Now the b-pawn is protected. If the king takes on a6, it becomes a queen."
                :arrow="{ orig: 'a5', dest: 'a6', style: 'yellow' }"
            />
        </div>

        <p class="mt-8 text-center text-balance">
            Finding the move is only the start. In the endgame trainer, you play
            on against a chess engine and prove the win.
        </p>
    </section>
</template>
