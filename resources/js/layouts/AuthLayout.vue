<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router';
import AppLogo from '@/components/shared/AppLogo.vue';
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center gap-4 bg-secondary px-4 py-6 sm:justify-center sm:py-10"
    >
        <header>
            <RouterLink
                :to="{ name: 'home' }"
                class="flex h-11 items-center rounded-md"
            >
                <AppLogo />
            </RouterLink>
        </header>

        <main class="w-full max-w-sm">
            <RouterView />
        </main>
    </div>
</template>
