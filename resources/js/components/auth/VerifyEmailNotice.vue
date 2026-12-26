<script setup lang="ts">
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useForm } from '@/composables/useForm';
import { api } from '@/lib/api';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

// Laravel adds ?verified=1 or ?verified=0 after someone opens the link from the email.
const verified = ref(route.query.verified);

if (verified.value) {
    void router.replace({ query: { ...route.query, verified: undefined } });
}

const sent = ref(false);
const { message, processing, submit } = useForm({});

const status = computed(() => {
    if (message.value) {
        return message.value;
    }

    if (sent.value) {
        return `We sent a new link to ${auth.user?.email}.`;
    }

    return verified.value === '0'
        ? 'That link has expired or belongs to another account.'
        : `Verify your email. We sent a link to ${auth.user?.email}.`;
});

async function sendAgain() {
    sent.value = await submit(async () => {
        await api.post('/email/verification-notification');
        // It may have been verified in another tab.
        await auth.loadUser();
    });
}
</script>

<template>
    <div
        v-if="auth.user && !auth.user.email_verified"
        class="mt-4 flex flex-wrap items-center justify-between gap-x-4 rounded-md border bg-secondary px-4 py-2 text-sm"
    >
        <p role="status" class="py-1 wrap-anywhere">{{ status }}</p>
        <button
            type="button"
            :aria-disabled="processing"
            class="h-10 font-medium text-primary hover:underline aria-disabled:opacity-60"
            @click="sendAgain"
        >
            Send again
        </button>
    </div>
    <p
        v-else-if="verified"
        role="status"
        class="mt-4 rounded-md px-4 py-3 text-sm"
        :class="
            verified === '1'
                ? 'bg-success-background text-success'
                : 'border bg-secondary'
        "
    >
        {{
            verified === '1'
                ? 'Your email is verified.'
                : 'That link has expired or belongs to another account.'
        }}
    </p>
</template>
