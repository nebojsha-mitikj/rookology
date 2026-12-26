<script setup lang="ts">
import { computed, useId } from 'vue';

// Other attributes, such as autocomplete, go to the input.
defineOptions({ inheritAttrs: false });

const { hint, error } = defineProps<{
    label: string;
    hint?: string;
    error?: string;
}>();

const model = defineModel<string>({ required: true });

const id = useId();

const description = computed(() => error || hint);
</script>

<template>
    <div class="relative">
        <label :for="id" class="block text-sm font-medium">{{ label }}</label>
        <div class="relative mt-2">
            <input
                :id="id"
                v-model="model"
                v-bind="$attrs"
                :aria-invalid="Boolean(error)"
                :aria-describedby="
                    description ? `${id}-description` : undefined
                "
                class="h-11 w-full rounded-md border border-input bg-background px-3 transition-colors duration-150 focus:border-primary focus:outline-hidden aria-invalid:border-destructive aria-invalid:focus:border-destructive"
                :class="{ 'pr-12': $slots.trailing }"
            />
            <div
                v-if="$slots.trailing"
                class="absolute inset-y-0 right-0 flex items-center"
            >
                <slot name="trailing" />
            </div>
        </div>
        <!-- Shown next to the label, but after the input, so that Tab reaches the input first. -->
        <div v-if="$slots.corner" class="absolute -top-0.5 right-0 text-sm">
            <slot name="corner" />
        </div>
        <p
            v-if="description"
            :id="`${id}-description`"
            class="mt-2 text-sm"
            :class="error ? 'text-destructive' : 'text-muted-foreground'"
        >
            {{ description }}
        </p>
    </div>
</template>
