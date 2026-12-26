import { createRouter, createWebHistory } from 'vue-router';
import { onUnauthenticated } from '@/lib/api';
import { afterLogin } from '@/lib/loginRedirect';
import { useAuthStore } from '@/stores/auth';

declare module 'vue-router' {
    interface RouteMeta {
        title?: string;
        /** Who may open the page. Everyone, when left out. */
        only?: 'guests' | 'users';
    }
}

export const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/dashboard',
            component: () => import('@/layouts/AppLayout.vue'),
            meta: { only: 'users' },
            children: [
                {
                    path: '',
                    name: 'dashboard',
                    component: () => import('@/pages/DashboardPage.vue'),
                    meta: { title: 'Dashboard' },
                },
            ],
        },
        {
            path: '/',
            component: () => import('@/layouts/GuestLayout.vue'),
            children: [
                {
                    path: '',
                    name: 'home',
                    component: () => import('@/pages/HomePage.vue'),
                },
                {
                    // Laravel handles this address, so leave the Vue app. People get here when they
                    // open the link from the email before logging in.
                    path: 'email/verify/:id/:hash',
                    component: { render: () => null },
                    beforeEnter: (to) => {
                        window.location.assign(to.fullPath);

                        return false;
                    },
                },
                {
                    path: ':pathMatch(.*)*',
                    name: 'not-found',
                    component: () => import('@/pages/NotFoundPage.vue'),
                    meta: { title: 'Page not found' },
                },
            ],
        },
        {
            // Keep this below the layout above. Both start at "/", and the first one gets the home page.
            path: '/',
            component: () => import('@/layouts/AuthLayout.vue'),
            children: [
                {
                    path: 'login',
                    name: 'login',
                    component: () => import('@/pages/auth/LoginPage.vue'),
                    meta: { title: 'Log in', only: 'guests' },
                },
                {
                    path: 'register',
                    name: 'register',
                    component: () => import('@/pages/auth/RegisterPage.vue'),
                    meta: { title: 'Register', only: 'guests' },
                },
                {
                    path: 'register/google',
                    name: 'google-username',
                    component: () =>
                        import('@/pages/auth/GoogleUsernamePage.vue'),
                    meta: { title: 'Choose a username', only: 'guests' },
                },
                {
                    path: 'forgot-password',
                    name: 'forgot-password',
                    component: () =>
                        import('@/pages/auth/ForgotPasswordPage.vue'),
                    meta: { title: 'Forgot password', only: 'guests' },
                },
                {
                    path: 'reset-password/:token',
                    name: 'reset-password',
                    component: () =>
                        import('@/pages/auth/ResetPasswordPage.vue'),
                    props: true,
                    meta: { title: 'Choose a new password', only: 'guests' },
                },
            ],
        },
    ],
    scrollBehavior: (_to, _from, savedPosition) => savedPosition ?? { top: 0 },
});

router.beforeEach((to) => {
    const { user } = useAuthStore();

    if (to.meta.only === 'users' && !user) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (to.meta.only === 'guests' && user) {
        return afterLogin(to);
    }
});

router.afterEach((to) => {
    document.title = to.meta.title
        ? `${to.meta.title} · Rookology`
        : 'Rookology';
});

onUnauthenticated(() => {
    useAuthStore().user = null;

    const { meta, fullPath } = router.currentRoute.value;

    if (meta.only === 'users') {
        void router.push({ name: 'login', query: { redirect: fullPath } });
    }
});
