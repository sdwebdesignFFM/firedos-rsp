<script setup lang="ts">
    import {
        Combobox,
        ComboboxButton,
        ComboboxInput,
        ComboboxLabel,
        ComboboxOption,
        ComboboxOptions,
    } from '@headlessui/vue';
    import { watch } from 'vue';
    import { onMounted } from 'vue';
    import { computed } from 'vue';
    import { ref } from 'vue';

    const props = withDefaults(
        defineProps<{
            modelValue: any;
            label?: string;
            bindLabel?: string;
            bindValue?: string;
            withImage?: boolean;
            items: any[];
        }>(),
        {
            modelValue: null,
            label: '',
            bindLabel: 'name',
            bindValue: 'id',
            withImage: false,
            items: () => [],
        }
    );

    const emit = defineEmits(['update:modelValue']);

    const comboBox = ref(null);
    const query = ref('');
    const selectedItem = ref(null);
    const filteredItems = computed(() =>
        query.value === ''
            ? props.items
            : props.items.filter((item) => {
                  return item[props.bindLabel].toLowerCase().includes(query.value.toLowerCase());
              })
    );

    watch(
        () => selectedItem.value,
        (value) => {
            emit('update:modelValue', value?.[props.bindValue]);
        }
    );

    onMounted(() => {
        selectedItem.value = props.modelValue[props.bindValue];
    });
</script>

<template>
    <Combobox as="div" ref="comboBox" v-model="selectedItem">
        <ComboboxLabel class="block text-sm font-medium leading-6 text-gray-900" v-if="label">{{
            label
        }}</ComboboxLabel>
        <div class="relative mt-2">
            <ComboboxInput
                class="w-full rounded-md border-0 bg-white py-1.5 pl-3 pr-12 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                @change="query = $event.target.value"
                :display-value="(item: any) => item?.[bindLabel]" />
            <ComboboxButton class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                <span class="icon h-5 w-5 text-sm text-gray-400">
                    <fa-icon :icon="['far', 'fa-angle-down']" />
                </span>
            </ComboboxButton>

            <ComboboxOptions
                v-if="filteredItems.length > 0"
                class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                <ComboboxOption
                    v-for="item in filteredItems"
                    :key="item[bindValue]"
                    :value="item"
                    as="template"
                    v-slot="{ active, selected }">
                    <li
                        :class="[
                            'relative cursor-default select-none py-2 pl-3 pr-9',
                            active ? 'bg-indigo-600 text-white' : 'text-gray-900',
                        ]">
                        <div class="flex items-center">
                            <img
                                :src="item.imageUrl"
                                alt=""
                                class="h-6 w-6 flex-shrink-0 rounded-full"
                                v-if="withImage" />
                            <span :class="['ml-3 truncate', selected && 'font-semibold']">
                                {{ item[bindLabel] }}
                            </span>
                        </div>

                        <span
                            v-if="selected"
                            :class="[
                                'absolute inset-y-0 right-0 flex items-center pr-4',
                                active ? 'text-white' : 'text-indigo-600',
                            ]">
                            <span class="icon h-5 w-5 text-sm">
                                <fa-icon :icon="['far', 'fa-check']" />
                            </span>
                            <!-- <CheckIcon class="h-5 w-5" aria-hidden="true" /> -->
                        </span>
                    </li>
                </ComboboxOption>
            </ComboboxOptions>
        </div>
    </Combobox>
</template>
