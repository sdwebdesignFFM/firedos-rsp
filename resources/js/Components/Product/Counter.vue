<script setup lang="ts">
    const props = defineProps<{
        modelValue: number;
        min?: number;
        max?: number;
    }>();
    const emit = defineEmits(['update:modelValue']);

    function increment() {
        if (props.max === undefined) {
            emit('update:modelValue', props.modelValue + 1);
            return;
        }

        props.modelValue < props.max && emit('update:modelValue', props.modelValue + 1);
    }

    function decrement() {
        if (props.min === undefined) {
            emit('update:modelValue', props.modelValue - 1);
            return;
        }

        props.modelValue > props.min && emit('update:modelValue', props.modelValue - 1);
    }

    function onChange(event: Event) {
        const value = parseInt((event.target as HTMLInputElement).value);

        if (props.min === undefined && props.max === undefined) {
            emit('update:modelValue', value);
            return;
        }

        if (props.min === undefined && value < props.max!) {
            emit('update:modelValue', value);
            return;
        }

        if (props.max === undefined && value > props.min!) {
            emit('update:modelValue', value);
            return;
        }

        if (value > props.min! && value < props.max!) {
            emit('update:modelValue', value);
        }
    }
</script>

<template>
    <div class="flex flex-col">
        <h2 class="mb-1 text-sm font-semibold text-gray-900">Quantity</h2>
        <div class="flex items-center justify-center border border-gray-200 text-sm">
            <button
                type="button"
                class="flex items-center justify-center px-2 py-1.5 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-300"
                @click="decrement()">
                <fa-icon
                    :icon="['fas', 'minus']"
                    :class="{
                        'text-gray-300': modelValue === (min ?? 0),
                        'text-gray-700': modelValue !== (min ?? 0),
                    }" />
            </button>
            <input
                type="text"
                class="mx-px h-full w-12 border-none py-0 text-center text-sm outline-none"
                :value="modelValue"
                @input="onChange($event)" />
            <!-- <div class="mx-4 text-gray-700">{{ modelValue }}</div> -->
            <button
                type="button"
                class="flex items-center justify-center px-2 py-1.5 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-300"
                @click="increment()">
                <fa-icon
                    :icon="['fas', 'plus']"
                    :class="{
                        'text-gray-300': modelValue === (max ?? 0),
                        'text-gray-700': modelValue !== (max ?? 0),
                    }" />
            </button>
        </div>
    </div>
</template>
