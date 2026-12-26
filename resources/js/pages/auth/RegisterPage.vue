<script setup lang="ts">
import { RouterLink, useRoute, useRouter } from 'vue-router';
import AuthForm from '@/components/auth/AuthForm.vue';
import GoogleLogin from '@/components/auth/GoogleLogin.vue';
import UsernameField from '@/components/auth/UsernameField.vue';
import FormField from '@/components/shared/FormField.vue';
import PasswordField from '@/components/shared/PasswordField.vue';
import { useForm } from '@/composables/useForm';
import { afterLogin, redirectQuery } from '@/lib/loginRedirect';
import {
    emailRule,
    newPasswordHint,
    newPasswordRule,
    usernameRule,
} from '@/lib/validation';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const { values, errors, message, processing, submit, checkOnLeave } = useForm(
    { email: '', password: '', username: '' },
    {
        email: emailRule,
        password: newPasswordRule,
        username: usernameRule,
    },
);

async function register() {
    if (await submit(auth.register)) {
        await router.push(afterLogin(route));
    }
}
</script>

<template>
    <AuthForm
        title="Create your account"
        submit-label="Register"
        :message="message"
        :processing="processing"
        @submit="register"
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
            autocomplete="new-password"
            :hint="newPasswordHint"
            :error="errors.password"
        />
        <UsernameField v-model="values.username" :error="errors.username" />

        <template #footer>
            Already have an account?
            <RouterLink
                :to="{ name: 'login', query: redirectQuery(route) }"
                class="font-medium text-primary hover:underline"
                >Log in</RouterLink
            >
        </template>
    </AuthForm>
</template>
