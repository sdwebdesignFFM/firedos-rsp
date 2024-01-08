<script setup lang="ts">
    import { ref, computed } from 'vue';

    const props = defineProps<{
        modelValue: any[];
        items: any[];
        bindValue: string;
        bindLabel: string;
    }>();

    const emit = defineEmits(['update:modelValue', 'search']);

    const inputValue = ref('');
    const currentIndex = ref(-1);
    const selectedItems = ref([...props.modelValue]);
    const selectedBadgeIndex = ref(-1);
    const autocompleteInput = ref<HTMLElement | null>(null);

    const filteredItems = computed(() => {
        if (isValidEmail(inputValue.value) && !props.items.map((v) => v[props.bindValue]).includes(inputValue.value)) {
            return [
                ...props.items
                    .filter(
                        (item) => !selectedItems.value.map((v) => v[props.bindValue]).includes(item[props.bindValue])
                    )
                    .slice(0, 4),
                { [props.bindValue]: inputValue.value, [props.bindLabel]: inputValue.value },
            ];
        } else {
            return props.items
                .filter((item) => !selectedItems.value.map((v) => v[props.bindValue]).includes(item[props.bindValue]))
                .slice(0, 4);
        }
    });

    function onInput() {
        currentIndex.value = -1;
        selectedBadgeIndex.value = -1; // Reset badge selection when there's input
        emit('search', inputValue.value);
    }

    function focusInput() {
        autocompleteInput.value?.focus();
    }

    function incrementIndex() {
        if (currentIndex.value < filteredItems.value.length - 1) {
            currentIndex.value++;
        }
    }

    function decrementIndex() {
        if (currentIndex.value > 0) {
            currentIndex.value--;
        }
    }

    function onBackspace() {
        if (!inputValue.value.length) {
            if (selectedBadgeIndex.value >= 0) {
                removeItem(selectedBadgeIndex.value);
            } else {
                selectedBadgeIndex.value = selectedItems.value.length - 1;
            }
        }
    }

    function onEnter() {
        if (inputValue.value.length < 2) return;

        if (currentIndex.value === -1 && !isValidEmail(inputValue.value)) {
            return;
        }

        if (currentIndex.value === -1 && isValidEmail(inputValue.value)) {
            selectItem({ [props.bindValue]: inputValue.value, [props.bindLabel]: inputValue.value });
            return;
        }

        if (currentIndex.value > -1 && currentIndex.value < filteredItems.value.length) {
            selectItem(filteredItems.value[currentIndex.value]);
            currentIndex.value = -1;
        } else if (inputValue.value.trim()) {
            selectItem({ [props.bindValue]: inputValue.value, [props.bindLabel]: inputValue.value });
        }
    }

    function selectItem(item: any): void {
        if (!selectedItems.value.map((v) => v[props.bindValue]).includes(item[props.bindValue])) {
            selectedItems.value.push(item);
            emit('update:modelValue', selectedItems.value);
            inputValue.value = '';
            selectedBadgeIndex.value = -1;
        }
    }

    function removeItem(index: number): void {
        selectedItems.value.splice(index, 1);
        emit('update:modelValue', selectedItems.value ?? []);
        selectedBadgeIndex.value = -1;
    }

    function isValidEmail(email: string): boolean {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
</script>

<template>
    <div class="relative w-full">
        <div class="flex items-center gap-x-3">
            <span class="shrink-0 font-semibold"> To: </span>
            <div class="relative flex w-full flex-wrap items-center gap-1.5 rounded p-1" @click="focusInput">
                <div
                    v-for="(item, index) in selectedItems"
                    :key="item[bindValue]"
                    :class="[
                        ' flex items-center px-2 py-0.5',
                        index === selectedBadgeIndex ? 'border-2 border-blue-400' : 'rounded bg-gray-100 text-gray-800',
                    ]">
                    {{ item[bindLabel] }}
                    <span @click="removeItem(index)" class="ml-2 cursor-pointer">×</span>
                </div>
                <input
                    ref="autocompleteInput"
                    v-model="inputValue"
                    @input="onInput"
                    @keydown.down="incrementIndex"
                    @keydown.up="decrementIndex"
                    @keydown.backspace="onBackspace"
                    @keydown.enter="onEnter"
                    autocomplete="off"
                    aria-autocomplete="none"
                    :placeholder="selectedItems.length ? '' : 'Type a name or email address'"
                    class="w-full flex-grow border-none bg-transparent px-0 py-1 text-sm outline-none focus:ring-0" />
                <div
                    v-if="filteredItems.length && inputValue.length >= 2"
                    class="absolute top-full z-10 w-full rounded-b bg-white py-1.5 shadow-lg ring-1 ring-black ring-opacity-5">
                    <div
                        v-for="(item, index) in filteredItems"
                        :key="index"
                        :class="{ 'bg-gray-300': index === currentIndex }"
                        @click="selectItem(item)"
                        class="cursor-pointer p-2 hover:bg-gray-300">
                        {{ item[bindLabel] }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
