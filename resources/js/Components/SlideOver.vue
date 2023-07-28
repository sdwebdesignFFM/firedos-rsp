<script setup lang="ts">
    import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue';
    import { watch } from 'vue';
    import { ref } from 'vue';

    const props = defineProps<{
        isOpen: boolean;
    }>();
    const emit = defineEmits(['close']);

    const open = ref(props.isOpen);

    watch(
        () => props.isOpen,
        (isOpen) => {
            open.value = isOpen;
        }
    );
</script>

<template>
    <TransitionRoot as="template" :show="open">
        <Dialog as="div" class="relative z-50" @close="$emit('close')">
            <TransitionChild
                as="template"
                enter="ease-in-out duration-500"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in-out duration-500"
                leave-from="opacity-100"
                leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-4 right-0 flex max-w-full pl-10">
                        <TransitionChild
                            as="template"
                            enter="transform transition ease-in-out duration-300 sm:duration-500"
                            enter-from="translate-x-full"
                            enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-300 sm:duration-500"
                            leave-from="translate-x-0"
                            leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto relative max-w-2xl sm:w-[42rem]">
                                <TransitionChild
                                    as="template"
                                    enter="ease-in-out duration-500"
                                    enter-from="opacity-0"
                                    enter-to="opacity-100"
                                    leave="ease-in-out duration-500"
                                    leave-from="opacity-100"
                                    leave-to="opacity-0">
                                    <div class="absolute left-0 top-0 -ml-8 flex pr-2 pt-4 sm:-ml-10 sm:pr-4">
                                        <button
                                            type="button"
                                            class="flex items-center justify-center rounded-md text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                                            @click="$emit('close')">
                                            <span class="sr-only">Close panel</span>
                                            <fa-icon :icon="['fal', 'fa-times']" class="h-6 w-6" />
                                        </button>
                                    </div>
                                </TransitionChild>
                                <div class="flex h-full w-full flex-col overflow-y-auto rounded-l-md bg-white">
                                    <header class="mb-4 p-6">
                                        <h2 class="text-lg font-semibold leading-6 text-gray-900">
                                            <slot name="header-title" />
                                        </h2>
                                    </header>
                                    <div class="px-6 pb-20">
                                        <slot />
                                    </div>
                                    <footer
                                        class="absolute bottom-0 left-0 right-0 mt-auto flex w-full items-center justify-end gap-x-3 rounded-b-md bg-gray-50 px-4 py-3">
                                        <slot name="footer" />
                                    </footer>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
