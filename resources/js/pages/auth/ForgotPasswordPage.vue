<script setup lang="ts">
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import AuthForm from '@/components/auth/AuthForm.vue';
import FormField from '@/components/shared/FormField.vue';
import { useForm } from '@/composables/useForm';
import { api } from '@/lib/api';
import { emailRule } from '@/lib/validation';

const sentTo = ref('');

const { values, errors, message, processing, submit, checkOnLeave } = useForm(
    { email: '' },
    { email: emailRule },
);

async function sendLink() {
    sentTo.value = '';

    if (await submit((data) => api.post('/forgot-password', data))) {
        sentTo.value = values.email;
    }
}
</script>

<template>
    <AuthForm
        title="Forgot password"
        subtitle="We'll send you a link to choose a new one"
        :submit-label="sentTo ? 'Send again' : 'Send link'"
        :message="message"
        :notice="
            sentTo
                ? `Check your email. We sent a link to ${sentTo}.`
                : undefined
        "
        :processing="processing"
        @submit="sendLink"
        @focusout="checkOnLeave"
    >
        <FormField
            v-model="values.email"
            label="Email"
            type="email"
            name="email"
            autocomplete="username"
            :error="errors.email"
        />

        <template #footer>
            <RouterLink
                :to="{ name: 'login' }"
                class="font-medium text-primary hover:underline"
                >Back to log in</RouterLink
            >
        </template>
    </AuthForm>
</template>
