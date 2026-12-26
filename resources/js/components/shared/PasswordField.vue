<script setup lang="ts">
import { ref } from 'vue';
import FormField from '@/components/shared/FormField.vue';

defineProps<{ hint?: string; error?: string }>();

const model = defineModel<string>({ required: true });

const visible = ref(false);
</script>

<template>
    <FormField
        v-model="model"
        label="Password"
        :hint="hint"
        :error="error"
        :type="visible ? 'text' : 'password'"
        autocapitalize="none"
        spellcheck="false"
    >
        <template #trailing>
            <button
                type="button"
                class="group flex h-full items-center px-2 text-muted-foreground hover:text-foreground focus-visible:text-primary focus-visible:outline-hidden"
                :aria-label="visible ? 'Hide password' : 'Show password'"
                @click="visible = !visible"
            >
                <!-- The "eye" and "eye-off" icons from Lucide (ISC). -->
                <svg
                    viewBox="0 0 24 24"
                    class="size-7 rounded-sm fill-none stroke-current stroke-2 p-1 group-focus-visible:bg-accent"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <template v-if="visible">
                        <path
                            d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"
                        />
                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                        <path
                            d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"
                        />
                        <path d="m2 2 20 20" />
                    </template>
                    <template v-else>
                        <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                        />
                        <circle cx="12" cy="12" r="3" />
                    </template>
                </svg>
            </button>
        </template>
        <template v-if="$slots.corner" #corner>
            <slot name="corner" />
        </template>
    </FormField>
</template>
