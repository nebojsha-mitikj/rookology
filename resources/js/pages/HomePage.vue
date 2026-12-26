<script setup lang="ts">
import FadingPieces from '@/components/landing/FadingPieces.vue';
import LandingCourses from '@/components/landing/LandingCourses.vue';
import LandingHero from '@/components/landing/LandingHero.vue';
import LandingNumbers from '@/components/landing/LandingNumbers.vue';
import LandingTrainer from '@/components/landing/LandingTrainer.vue';
import StartLearningLink from '@/components/landing/StartLearningLink.vue';
</script>

<template>
    <LandingHero />
    <LandingNumbers />

    <section
        class="grid items-center gap-8 border-t py-12 md:grid-cols-2 md:gap-12 md:py-20"
    >
        <div class="max-md:text-center">
            <h2
                class="text-3xl font-semibold tracking-tight text-balance md:text-4xl"
            >
                Fewer pieces, clearer ideas
            </h2>
            <p
                class="mt-4 max-w-lg text-lg leading-relaxed text-pretty max-md:mx-auto lg:text-xl lg:leading-relaxed"
            >
                With only a few pieces left, there's nowhere for a good idea to
                hide. Start here, and the full board makes more sense.
            </p>
        </div>
        <FadingPieces class="mx-auto w-full max-w-xs md:mr-0 md:max-w-md" />
    </section>

    <LandingTrainer />
    <LandingCourses />

    <section
        class="mb-12 flex flex-col items-center rounded-lg bg-accent px-6 py-12 text-center md:mb-16 md:py-16"
    >
        <h2
            class="text-3xl font-semibold tracking-tight text-balance md:text-4xl"
        >
            Start with your first checkmate
        </h2>
        <StartLearningLink class="mt-6" />
    </section>
</template>
