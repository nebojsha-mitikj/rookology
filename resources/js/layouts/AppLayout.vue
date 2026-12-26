<script setup lang="ts">
import { ref } from 'vue';
import { RouterLink, RouterView, useRouter } from 'vue-router';
import VerifyEmailNotice from '@/components/auth/VerifyEmailNotice.vue';
import AppLogo from '@/components/shared/AppLogo.vue';
import { useForm } from '@/composables/useForm';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

// Keeps the name in the header while the page changes after logging out.
const username = ref(auth.user?.username);

const { message, submit } = useForm({});

async function logOut() {
    if (await submit(auth.logOut)) {
        await router.push({ name: 'home' });
    }
}
</script>

<template>
    <div class="flex min-h-svh flex-col">
        <header class="sticky top-0 z-10 border-b bg-background">
            <div
                class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 md:px-6 lg:px-8"
            >
                <RouterLink
                    :to="{ name: 'dashboard' }"
                    class="flex h-11 shrink-0 items-center rounded-md"
                >
                    <AppLogo />
                </RouterLink>

                <div class="flex min-w-0 items-center gap-1 sm:gap-3">
                    <span class="truncate text-sm max-sm:hidden">
                        {{ username }}
                    </span>
                    <button
                        type="button"
                        class="h-10 shrink-0 rounded-md border px-3 text-sm font-medium transition-colors duration-150 hover:bg-secondary sm:px-4 sm:text-base"
                        @click="logOut"
                    >
                        Log out
                    </button>
                </div>
            </div>
        </header>

        <main
            class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 md:px-6 lg:px-8"
        >
            <p
                v-if="message"
                role="alert"
                class="mt-4 rounded-md bg-destructive-background p-3 text-sm text-destructive"
            >
                {{ message }}
            </p>
            <VerifyEmailNotice />
            <RouterView />
        </main>
    </div>
</template>
