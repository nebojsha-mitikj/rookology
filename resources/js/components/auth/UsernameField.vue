<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';
import FormField from '@/components/shared/FormField.vue';
import { api } from '@/lib/api';
import { usernameRule } from '@/lib/validation';

const { prefill } = defineProps<{
    error?: string;
    /** Start with a suggestion, so that one click is enough. */
    prefill?: boolean;
}>();

const model = defineModel<string>({ required: true });

const unused = ref<string[]>([]);
const suggested = ref('');
const loading = ref(false);
const failed = ref(false);

async function suggest() {
    if (loading.value) {
        return;
    }

    loading.value = true;
    failed.value = false;

    const before = model.value;

    try {
        if (!unused.value.length) {
            unused.value = (
                await api.get<{ data: string[] }>('/api/username-suggestions')
            ).data;
        }

        // Someone started typing while this was loading. Keep what they typed.
        if (model.value !== before) {
            return;
        }

        suggested.value = unused.value.shift() ?? '';
        model.value = suggested.value || model.value;
    } catch {
        failed.value = true;
    } finally {
        loading.value = false;
    }
}

// Ask the server whether the username is taken, once someone stops typing for a moment.
const takenError = ref('');

watch(model, (username, _previous, onCleanup) => {
    takenError.value = '';

    if (username === suggested.value || usernameRule(username)) {
        return;
    }

    let outdated = false;
    const timer = setTimeout(async () => {
        try {
            const { data } = await api.get<{ data: { error: string | null } }>(
                '/api/username-check',
                { username },
            );

            if (!outdated) {
                takenError.value = data.error ?? '';
            }
        } catch {
            // Only a help: registering checks it again.
        }
    }, 400);

    onCleanup(() => {
        outdated = true;
        clearTimeout(timer);
    });
});

onMounted(() => {
    if (prefill && !model.value) {
        void suggest();
    }
});
</script>

<template>
    <div>
        <FormField
            v-model="model"
            label="Username"
            :hint="
                failed ? 'No suggestions right now. Type your own.' : undefined
            "
            :error="error || takenError"
            name="username"
            autocomplete="off"
            autocapitalize="none"
            spellcheck="false"
            maxlength="20"
        >
            <template #corner>
                <button
                    type="button"
                    class="py-0.5 text-muted-foreground hover:text-foreground focus-visible:text-foreground focus-visible:underline focus-visible:outline-hidden"
                    @click="suggest"
                >
                    {{ suggested ? 'Suggest another' : 'Suggest one' }}
                </button>
            </template>
        </FormField>
        <p role="status" class="sr-only">{{ suggested }}</p>
    </div>
</template>
