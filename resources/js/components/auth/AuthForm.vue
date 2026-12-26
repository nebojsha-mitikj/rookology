<script setup lang="ts">
import { nextTick, useTemplateRef, watch } from 'vue';

const { processing } = defineProps<{
    title: string;
    subtitle?: string;
    submitLabel: string;
    message: string;
    /** Good news from the previous step, such as a changed password. */
    notice?: string;
    processing: boolean;
}>();

const emit = defineEmits<{ submit: [] }>();

const form = useTemplateRef('form');

// After a failed submit, take the user to the first field that needs fixing.
async function focusFirstError() {
    await nextTick();

    if (!processing) {
        form.value
            ?.querySelector<HTMLElement>('[aria-invalid="true"]')
            ?.focus();
    }
}

watch(() => processing, focusFirstError);

function submit() {
    emit('submit');
    // Nothing was sent if the form already found a mistake.
    void focusFirstError();
}
</script>

<template>
    <section>
        <div class="rounded-lg border bg-card p-6 sm:p-8">
            <h1 class="text-center text-xl font-semibold text-balance">
                {{ title }}
            </h1>
            <p
                v-if="subtitle"
                class="mt-2 text-center text-sm text-balance text-muted-foreground"
            >
                {{ subtitle }}
            </p>

            <p
                v-if="message"
                role="alert"
                class="mt-6 rounded-md bg-destructive-background p-3 text-sm text-destructive"
            >
                {{ message }}
            </p>
            <p
                v-else-if="notice"
                role="status"
                class="mt-6 rounded-md bg-success-background p-3 text-sm text-success"
            >
                {{ notice }}
            </p>

            <slot name="top" />

            <form
                ref="form"
                class="mt-6 space-y-5"
                novalidate
                @submit.prevent="submit"
            >
                <slot />

                <button
                    type="submit"
                    :aria-disabled="processing"
                    class="h-11 w-full rounded-md bg-primary px-6 font-medium text-primary-foreground transition-colors duration-150 hover:bg-primary-hover aria-disabled:cursor-default aria-disabled:opacity-60"
                >
                    {{ submitLabel }}
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-muted-foreground">
            <slot name="footer" />
        </p>
    </section>
</template>
