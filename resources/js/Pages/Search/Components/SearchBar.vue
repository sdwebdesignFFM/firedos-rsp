<script setup>
    import { ref, watch, computed, onMounted, onUnmounted } from 'vue';
    import { NInput, NInputGroup, NButton } from 'naive-ui';
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';

    const props = defineProps({
        modelValue: {
            type: String,
            default: '',
        },
        loading: {
            type: Boolean,
            default: false,
        },
        suggestions: {
            type: Array,
            default: () => [],
        },
    });

    const emit = defineEmits(['update:modelValue', 'search', 'suggestions', 'navigate']);

    const query = computed({
        get: () => props.modelValue,
        set: (value) => emit('update:modelValue', value),
    });

    const showSuggestions = ref(false);
    const inputRef = ref(null);

    const handleInput = (value) => {
        emit('suggestions', value);
        showSuggestions.value = value.length > 0;
    };

    const handleSearch = () => {
        if (query.value && query.value.length >= 2) {
            showSuggestions.value = false;
            emit('search');
        }
    };

    const selectSuggestion = (suggestion) => {
        // Handle different suggestion types
        if (typeof suggestion === 'object' && suggestion.type) {
            if (suggestion.type === 'folder' || suggestion.type === 'file') {
                // Navigate to the folder
                emit('navigate', suggestion.folder_id);
                showSuggestions.value = false;
            } else if (suggestion.type === 'search') {
                // Perform the search
                query.value = suggestion.text;
                showSuggestions.value = false;
                emit('search');
            }
        } else {
            // Fallback for plain string suggestions
            query.value = suggestion;
            showSuggestions.value = false;
            emit('search');
        }
    };

    // Hide suggestions when clicking outside
    const handleClickOutside = (event) => {
        if (!event.target.closest('.relative')) {
            showSuggestions.value = false;
        }
    };

    // Expose focus method
    const focus = () => {
        inputRef.value?.focus();
    };

    defineExpose({
        focus,
    });

    onMounted(() => {
        document.addEventListener('click', handleClickOutside);
    });

    onUnmounted(() => {
        document.removeEventListener('click', handleClickOutside);
    });
</script>

<template>
    <div class="relative">
        <n-input-group>
            <n-input
                ref="inputRef"
                v-model:value="query"
                placeholder="Search files and folders..."
                size="large"
                clearable
                :loading="loading"
                @input="handleInput"
                @keyup.enter="handleSearch">
                <template #prefix>
                    <font-awesome-icon icon="fa-regular fa-search" />
                </template>
            </n-input>
            <n-button type="primary" size="large" :loading="loading" @click="handleSearch"> Search </n-button>
        </n-input-group>

        <!-- Suggestions Dropdown -->
        <transition name="fade">
            <div
                v-if="showSuggestions && suggestions.length > 0"
                class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg max-h-60 overflow-auto">
                <ul class="py-1">
                    <li
                        v-for="(suggestion, index) in suggestions"
                        :key="index"
                        @click="selectSuggestion(suggestion)"
                        class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm flex items-center gap-2">
                        <font-awesome-icon
                            :icon="`fa-regular fa-${suggestion.icon || 'file'}`"
                            class="text-gray-500 w-4" />
                        <div class="flex-1">
                            <span>{{ suggestion.text || suggestion }}</span>
                            <span v-if="suggestion.folder_name" class="text-xs text-gray-500 ml-2">
                                in {{ suggestion.folder_name }}
                            </span>
                        </div>
                    </li>
                </ul>
            </div>
        </transition>
    </div>
</template>

<style scoped>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.2s ease;
    }

    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }
</style>
