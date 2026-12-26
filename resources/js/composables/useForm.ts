import { reactive, ref, toRaw, watch } from 'vue';
import { ApiError } from '@/lib/api';
import type { Rule } from '@/lib/validation';

/**
 * Holds a form's values and its errors, and ignores a second submit while the first is running.
 *
 * `errors` go next to the fields. `message` is for everything else, such as a lost connection.
 *
 * With `rules`, a field is checked when someone leaves it, and from then on while they type.
 */
export function useForm<T extends Record<string, string>>(
    initial: T,
    rules: Partial<Record<keyof T, Rule>> = {},
) {
    const fields: (keyof T)[] = Object.keys(initial);
    const values = reactive({ ...initial }) as T;
    const errors = ref<Partial<Record<keyof T, string>>>({});
    const message = ref('');
    const processing = ref(false);

    // The fields to check while someone types. Not all from the start: nobody wants to read
    // "at least 8 characters" after typing the first one.
    const liveFields = new Set<keyof T>();

    for (const field of fields) {
        watch(
            () => values[field],
            () => {
                if (liveFields.has(field)) {
                    check(field);
                }
            },
        );
    }

    function check(field: keyof T) {
        errors.value[field] = rules[field]?.(values[field] ?? '');
    }

    /** Use as `@focusout` around the fields. */
    function checkOnLeave({ target, relatedTarget }: FocusEvent) {
        const name = target instanceof HTMLInputElement ? target.name : '';
        const left = fields.find((field) => field === name);

        if (left && values[left]) {
            liveFields.add(left);
        }

        // A new error moves what is below it, and the click on this link or button would miss.
        if (
            relatedTarget instanceof Element &&
            relatedTarget.closest('a, button')
        ) {
            return;
        }

        liveFields.forEach((field) => {
            // Don't replace what the server said about this value.
            if (!errors.value[field]) {
                check(field);
            }
        });
    }

    /** Returns whether it succeeded. */
    async function submit(
        send: (values: T) => Promise<unknown>,
    ): Promise<boolean> {
        if (processing.value) {
            return false;
        }

        errors.value = {};
        message.value = '';

        for (const field of fields) {
            liveFields.add(field);
            check(field);
        }

        if (fields.some((field) => errors.value[field])) {
            return false;
        }

        processing.value = true;

        try {
            await send({ ...toRaw(values) });

            return true;
        } catch (error) {
            showError(error);

            return false;
        } finally {
            processing.value = false;
        }
    }

    function showError(error: unknown) {
        if (!(error instanceof ApiError)) {
            message.value = 'Something went wrong. Please try again.';
            console.error(error);

            return;
        }

        const fieldErrors = Object.entries(error.fieldErrors)
            .filter(([field]) => field in values)
            .map(([field, messages]) => [field, messages[0]]);

        errors.value = Object.fromEntries(fieldErrors);

        if (fieldErrors.length === 0) {
            message.value = error.message;
        }
    }

    return { values, errors, message, processing, submit, checkOnLeave };
}
