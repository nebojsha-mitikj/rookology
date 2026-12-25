<script setup lang="ts">
import { RouterLink } from 'vue-router';
</script>

<template>
    <section
        class="flex flex-1 flex-col items-center justify-center py-12 text-center"
    >
        <h1 class="text-2xl font-semibold md:text-3xl">Page not found</h1>
        <p class="mt-2 text-muted-foreground">
            This page doesn't exist or has moved.
        </p>
        <RouterLink
            :to="{ name: 'home' }"
            class="mt-6 inline-flex h-11 items-center rounded-md bg-primary px-5 font-medium text-primary-foreground transition-colors duration-150 hover:bg-primary-hover"
        >
            Go to the home page
        </RouterLink>
    </section>
</template>
