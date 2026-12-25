<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router';
import AppLogo from '@/components/shared/AppLogo.vue';
</script>

<template>
    <div class="flex min-h-svh flex-col">
        <header class="border-b">
            <div
                class="mx-auto flex h-16 max-w-7xl items-center px-4 md:px-6 lg:px-8"
            >
                <RouterLink
                    :to="{ name: 'home' }"
                    class="flex h-11 items-center rounded-md"
                >
                    <AppLogo />
                </RouterLink>
            </div>
        </header>

        <main
            class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 md:px-6 lg:px-8"
        >
            <RouterView />
        </main>
    </div>
</template>
