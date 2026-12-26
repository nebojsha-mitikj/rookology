<script setup lang="ts">
import type { FenPiece } from '@/lib/fen';
import { pieceImages } from '@/lib/pieceImages';

const courses: { pieces: FenPiece[]; name: string; topics: string }[] = [
    {
        pieces: ['K'],
        name: 'Elementary mates',
        topics: 'Checkmate with a queen, two rooks or one rook',
    },
    {
        pieces: ['P'],
        name: 'Pawn endgames',
        topics: 'The rule of the square, key squares, opposition',
    },
    {
        pieces: ['B'],
        name: 'Bishop endgames',
        topics: 'Bishop and rook pawn, opposite-coloured bishops',
    },
    {
        pieces: ['N'],
        name: 'Knight endgames',
        topics: 'Checkmates with a knight, knight against a passed pawn',
    },
    {
        pieces: ['B', 'N'],
        name: 'Pieces endgames',
        topics: 'Checkmate with bishop and knight, bishop against knight',
    },
    {
        pieces: ['R'],
        name: 'Rook endgames',
        topics: 'Rook against rook and pawn',
    },
    {
        pieces: ['R', 'B', 'N'],
        name: 'Rook and pieces endgames',
        topics: 'Rook against knight, rook against bishop',
    },
    {
        pieces: ['Q'],
        name: 'Queen endgames',
        topics: 'Queen against rook, queen against queen and pawn',
    },
];
</script>

<template>
    <section class="py-12 md:py-20">
        <h2
            class="text-center text-3xl font-semibold tracking-tight text-balance md:text-4xl"
        >
            Learn the ideas
        </h2>
        <p
            class="mx-auto mt-4 max-w-2xl text-center text-lg leading-relaxed text-balance"
        >
            Eight courses, from the first checkmates to queen endgames. Each one
            explains an idea on the board, then lets you try it yourself.
        </p>

        <ul class="mt-8 grid gap-3 sm:grid-cols-2 md:gap-4 lg:grid-cols-4">
            <li v-for="course in courses" :key="course.name">
                <RouterLink
                    :to="{ name: 'login' }"
                    class="flex h-full gap-4 rounded-md border p-4 transition-colors duration-150 hover:border-primary/50 sm:flex-col sm:items-center sm:gap-3 sm:p-5 sm:text-center"
                >
                    <span class="-ml-1 flex w-10 shrink-0 sm:ml-0 sm:w-auto">
                        <img
                            v-for="(piece, index) in course.pieces"
                            :key="piece"
                            :src="pieceImages[piece]"
                            alt=""
                            class="size-10"
                            :class="{ 'hidden sm:block': index > 0 }"
                        />
                    </span>
                    <div>
                        <h3 class="font-semibold">{{ course.name }}</h3>
                        <p
                            class="mt-1 text-sm text-balance text-muted-foreground"
                        >
                            {{ course.topics }}
                        </p>
                    </div>
                </RouterLink>
            </li>
        </ul>
    </section>
</template>
