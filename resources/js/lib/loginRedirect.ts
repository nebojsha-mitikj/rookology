import type { RouteLocationNormalized, RouteLocationRaw } from 'vue-router';

/**
 * Where to go after logging in: the page that asked for it, or the dashboard.
 *
 * The address bar can hold anything, so only paths inside this site are followed. "//example.com" and
 * "/\example.com" look like paths, but browsers read them as other sites. The server has the same rule in
 * GoogleAuthController.
 */
export function afterLogin(route: RouteLocationNormalized): RouteLocationRaw {
    return requestedPath(route) ?? { name: 'dashboard' };
}

/** Passes the wanted page on to the next step of logging in. */
export function redirectQuery(
    route: RouteLocationNormalized,
): Record<string, string> {
    const redirect = requestedPath(route);

    return redirect ? { redirect } : {};
}

function requestedPath(route: RouteLocationNormalized): string | null {
    const { redirect } = route.query;

    return typeof redirect === 'string' && /^\/(?![/\\])/.test(redirect)
        ? redirect
        : null;
}
