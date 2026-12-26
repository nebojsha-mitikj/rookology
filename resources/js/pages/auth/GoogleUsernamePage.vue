<script setup lang="ts">
import { RouterLink, useRoute, useRouter } from 'vue-router';
import AuthForm from '@/components/auth/AuthForm.vue';
import UsernameField from '@/components/auth/UsernameField.vue';
import { useForm } from '@/composables/useForm';
import { afterLogin, redirectQuery } from '@/lib/loginRedirect';
import { usernameRule } from '@/lib/validation';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const { values, errors, message, processing, submit, checkOnLeave } = useForm(
    { username: '' },
    { username: usernameRule },
);

async function register() {
    if (await submit(auth.registerWithGoogle)) {
        await router.push(afterLogin(route));
    }
}
</script>

<template>
    <AuthForm
        title="Choose a username"
        subtitle="One last step, and your account is ready"
        submit-label="Create account"
        :message="message"
        :processing="processing"
        @submit="register"
        @focusout="checkOnLeave"
    >
        <UsernameField
            v-model="values.username"
            prefill
            :error="errors.username"
        />

        <template #footer>
            Not you?
            <RouterLink
                :to="{ name: 'login', query: redirectQuery(route) }"
                class="font-medium text-primary hover:underline"
                @click="auth.cancelGoogleRegistration"
                >Back to log in</RouterLink
            >
        </template>
    </AuthForm>
</template>
