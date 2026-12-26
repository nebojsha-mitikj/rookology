<script setup lang="ts">
import RetiStudy from '@/components/landing/RetiStudy.vue';
import StartLearningLink from '@/components/landing/StartLearningLink.vue';
</script>

<template>
    <section
        class="grid items-center gap-12 py-10 md:grid-cols-2 md:py-14 lg:grid-cols-[1fr_28rem] xl:gap-16"
    >
        <div class="max-md:text-center">
            <h1
                class="text-4xl leading-tight font-semibold tracking-tight text-balance lg:text-[4rem] lg:leading-[1.05] xl:text-[5.5rem]"
            >
                The science of
                <span class="relative inline-block"
                    >better<svg
                        viewBox="0 0 200 12"
                        preserveAspectRatio="none"
                        class="absolute top-[88%] left-0 h-[0.13em] w-full fill-none stroke-primary"
                        aria-hidden="true"
                    >
                        <path
                            d="M3 8 C 50 3, 130 2, 197 6"
                            stroke-width="5"
                            stroke-linecap="round"
                        /></svg
                ></span>
                chess.
            </h1>
            <p
                class="mt-5 max-w-lg text-lg leading-relaxed text-pretty max-md:mx-auto lg:mt-6 lg:max-w-none lg:text-xl xl:mt-8 xl:text-2xl xl:leading-relaxed"
            >
                Improve your endgames step by step. Learn each idea, then
                practise it against a chess engine until it sticks.
            </p>
            <StartLearningLink large class="mt-8 xl:mt-10" />
        </div>

        <RetiStudy class="mx-auto w-full max-w-md md:mr-0 lg:max-w-none" />
    </section>
</template>
