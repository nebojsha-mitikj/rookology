<script setup lang="ts">
import { RouterLink, useRoute, useRouter } from 'vue-router';
import AuthForm from '@/components/auth/AuthForm.vue';
import PasswordField from '@/components/shared/PasswordField.vue';
import { useForm } from '@/composables/useForm';
import { api } from '@/lib/api';
import { newPasswordHint, newPasswordRule } from '@/lib/validation';

const { token } = defineProps<{ token: string }>();

const route = useRoute();
const router = useRouter();

const { values, errors, message, processing, submit, checkOnLeave } = useForm(
    { password: '' },
    { password: newPasswordRule },
);

async function resetPassword() {
    const succeeded = await submit((data) =>
        api.post('/reset-password', {
            ...data,
            token,
            email: route.query.email,
        }),
    );

    if (succeeded) {
        await router.push({ name: 'login', query: { reset: '1' } });
    }
}
</script>

<template>
    <AuthForm
        title="Choose a new password"
        submit-label="Save password"
        :message="message"
        :processing="processing"
        @submit="resetPassword"
        @focusout="checkOnLeave"
    >
        <PasswordField
            v-model="values.password"
            name="password"
            autocomplete="new-password"
            :hint="newPasswordHint"
            :error="errors.password"
        />

        <template #footer>
            Link not working?
            <RouterLink
                :to="{ name: 'forgot-password' }"
                class="font-medium text-primary hover:underline"
                >Get a new one</RouterLink
            >
        </template>
    </AuthForm>
</template>
