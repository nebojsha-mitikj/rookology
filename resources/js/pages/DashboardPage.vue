<script setup lang="ts">
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
</script>

<template>
    <section class="py-10 md:py-16">
        <h1 class="text-2xl font-semibold wrap-anywhere md:text-3xl">
            Welcome, {{ auth.user?.username }}
        </h1>
        <p class="mt-2 text-muted-foreground">
            The courses and the endgame trainer will appear here.
        </p>
    </section>
</template>
