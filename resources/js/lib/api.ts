import axios, { type AxiosRequestConfig } from 'axios';

type FieldErrors = Record<string, string[]>;

/** Every failed request throws this. `status` is null when no response arrived. */
export class ApiError extends Error {
    constructor(
        message: string,
        readonly status: number | null,
        readonly fieldErrors: FieldErrors = {},
    ) {
        super(message);
        this.name = 'ApiError';
    }
}

const CSRF_TOKEN_EXPIRED = 419;

// Axios copies Laravel's XSRF-TOKEN cookie into a header on same-origin requests.
const client = axios.create({ headers: { Accept: 'application/json' } });

async function send<T>(config: AxiosRequestConfig): Promise<T> {
    try {
        return (await client.request<T>(config)).data;
    } catch (error) {
        throw toApiError(error);
    }
}

async function request<T>(config: AxiosRequestConfig): Promise<T> {
    try {
        return await send<T>(config);
    } catch (error) {
        if (
            !(error instanceof ApiError) ||
            error.status !== CSRF_TOKEN_EXPIRED
        ) {
            throw error;
        }

        await send({ url: '/sanctum/csrf-cookie' });

        return send<T>(config);
    }
}

function toApiError(error: unknown): ApiError {
    if (
        !axios.isAxiosError<{ message?: string; errors?: FieldErrors }>(error)
    ) {
        throw error;
    }

    if (!error.response) {
        return new ApiError(
            "Couldn't reach the server. Check your connection and try again.",
            null,
        );
    }

    const { status, data } = error.response;

    return new ApiError(
        data?.message || 'Something went wrong. Please try again.',
        status,
        data?.errors,
    );
}

export const api = {
    get: <T>(url: string, params?: object) =>
        request<T>({ method: 'get', url, params }),
    post: <T>(url: string, data?: object) =>
        request<T>({ method: 'post', url, data }),
    put: <T>(url: string, data?: object) =>
        request<T>({ method: 'put', url, data }),
    delete: <T>(url: string) => request<T>({ method: 'delete', url }),
};
