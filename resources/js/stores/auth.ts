import { defineStore } from 'pinia';
import { ref } from 'vue';
import { api, ApiError } from '@/lib/api';
import { pageData } from '@/lib/pageData';
import type { User } from '@/types/user';

export const useAuthStore = defineStore('auth', () => {
    const user = ref<User | null>(pageData.user);

    async function loadUser() {
        user.value = (await api.get<{ data: User }>('/api/user')).data;
    }

    async function register(details: {
        email: string;
        password: string;
        username: string;
    }) {
        await api.post('/register', {
            ...details,
            timezone: browserTimezone(),
            remember: true,
        });
        await loadUser();
    }

    /** The last step after a first Google login. The server remembers the Google account. */
    async function registerWithGoogle(details: { username: string }) {
        await api.post('/auth/google/register', {
            ...details,
            timezone: browserTimezone(),
        });
        await loadUser();
    }

    /** Someone left that last step. If this fails, the server forgets the account after ten minutes. */
    async function cancelGoogleRegistration() {
        await api.delete('/auth/google/register').catch(() => {});
    }

    async function logIn(details: { email: string; password: string }) {
        try {
            await api.post('/login', { ...details, remember: true });
        } catch (error) {
            // Laravel puts "wrong email or password" on the email field, but it is about both.
            throw error instanceof ApiError
                ? new ApiError(error.message, error.status)
                : error;
        }

        await loadUser();
    }

    async function logOut() {
        await api.post('/logout');
        user.value = null;
    }

    return {
        user,
        loadUser,
        register,
        registerWithGoogle,
        cancelGoogleRegistration,
        logIn,
        logOut,
    };
});

function browserTimezone(): string {
    return Intl.DateTimeFormat().resolvedOptions().timeZone;
}
