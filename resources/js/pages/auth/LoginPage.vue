<script setup lang="ts">
import { RouterLink, useRoute, useRouter } from 'vue-router';
import AuthForm from '@/components/auth/AuthForm.vue';
import GoogleLogin from '@/components/auth/GoogleLogin.vue';
import FormField from '@/components/shared/FormField.vue';
import PasswordField from '@/components/shared/PasswordField.vue';
import { useForm } from '@/composables/useForm';
import { googleLoginMessage } from '@/lib/googleLogin';
import { afterLogin, redirectQuery } from '@/lib/loginRedirect';
import { emailRule, required } from '@/lib/validation';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const { values, errors, message, processing, submit, checkOnLeave } = useForm(
    { email: '', password: '' },
    { email: emailRule, password: required('password') },
);

message.value = googleLoginMessage(route.query.google_error);

async function logIn() {
    if (await submit(auth.logIn)) {
        await router.push(afterLogin(route));
    }
}
</script>

<template>
    <AuthForm
        title="Welcome back"
        submit-label="Log in"
        :message="message"
        :notice="
            route.query.reset
                ? 'Your password is changed. Log in with the new one.'
                : undefined
        "
        :processing="processing"
        @submit="logIn"
        @focusout="checkOnLeave"
    >
        <template #top><GoogleLogin /></template>

        <FormField
            v-model="values.email"
            label="Email"
            type="email"
            name="email"
            autocomplete="username"
            :error="errors.email"
        />
        <PasswordField
            v-model="values.password"
            name="password"
            autocomplete="current-password"
            :error="errors.password"
        >
            <template #corner>
                <RouterLink
                    :to="{ name: 'forgot-password' }"
                    class="block py-0.5 text-muted-foreground hover:text-foreground focus-visible:text-foreground focus-visible:underline focus-visible:outline-hidden"
                >
                    Forgot password?
                </RouterLink>
            </template>
        </PasswordField>

        <template #footer>
            New to Rookology?
            <RouterLink
                :to="{ name: 'register', query: redirectQuery(route) }"
                class="font-medium text-primary hover:underline"
                >Register</RouterLink
            >
        </template>
    </AuthForm>
</template>
