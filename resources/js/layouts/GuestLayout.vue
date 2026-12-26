<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router';
import AppLogo from '@/components/shared/AppLogo.vue';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
</script>

<template>
    <div class="flex min-h-svh flex-col">
        <header class="sticky top-0 z-10 border-b bg-background">
            <div
                class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 md:px-6 lg:px-8"
            >
                <RouterLink
                    :to="{ name: 'home' }"
                    class="flex h-11 items-center rounded-md"
                >
                    <AppLogo />
                </RouterLink>

                <nav
                    aria-label="Account"
                    class="flex items-center gap-1 text-sm font-medium whitespace-nowrap sm:gap-3 sm:text-base"
                >
                    <RouterLink
                        v-if="!auth.user"
                        :to="{ name: 'login' }"
                        class="flex h-10 items-center rounded-md px-2 transition-colors duration-150 hover:text-primary sm:px-3"
                    >
                        Log in
                    </RouterLink>
                    <RouterLink
                        :to="{ name: auth.user ? 'dashboard' : 'register' }"
                        class="flex h-10 items-center rounded-md border px-3 transition-colors duration-150 hover:bg-secondary sm:px-4"
                    >
                        {{ auth.user ? 'Dashboard' : 'Register' }}
                    </RouterLink>
                </nav>
            </div>
        </header>

        <main
            class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 md:px-6 lg:px-8"
        >
            <RouterView />
        </main>

        <footer class="border-t bg-secondary">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center gap-4 px-4 py-8 sm:flex-row sm:justify-between md:px-6 lg:px-8"
            >
                <AppLogo />

                <nav
                    aria-label="Footer"
                    class="flex text-sm font-medium sm:-mr-3"
                >
                    <a
                        href="https://github.com/nebojsha-mitikj/rookology"
                        class="flex h-10 items-center rounded-md px-2 hover:text-primary hover:underline sm:px-3"
                    >
                        GitHub
                    </a>
                    <RouterLink
                        v-if="!auth.user"
                        :to="{ name: 'login' }"
                        class="flex h-10 items-center rounded-md px-2 hover:text-primary hover:underline sm:px-3"
                    >
                        Log in
                    </RouterLink>
                    <RouterLink
                        :to="{ name: auth.user ? 'dashboard' : 'register' }"
                        class="flex h-10 items-center rounded-md px-2 hover:text-primary hover:underline sm:px-3"
                    >
                        {{ auth.user ? 'Dashboard' : 'Register' }}
                    </RouterLink>
                </nav>
            </div>
        </footer>
    </div>
</template>
