<script setup lang="ts">
import { RouterLink } from 'vue-router';

defineProps<{ large?: boolean }>();
</script>

<template>
    <RouterLink
        :to="{ name: 'register' }"
        class="inline-flex items-center justify-center rounded-md bg-primary font-medium text-primary-foreground transition-colors duration-150 hover:bg-primary-hover max-sm:w-full"
        :class="large ? 'h-11 px-6 xl:h-14 xl:px-8 xl:text-lg' : 'h-11 px-6'"
    >
        Start learning
    </RouterLink>
</template>
