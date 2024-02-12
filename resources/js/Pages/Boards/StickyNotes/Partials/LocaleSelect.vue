<script setup lang="ts">
    import InputLabel from '@/Components/InputLabel.vue';
    import { usePage } from '@inertiajs/vue3';
    import { NRadioButton, NRadioGroup } from 'naive-ui';
    import { getLocaleLabel } from '@/Composables/getLocaleLabel';
    import { ref, watch, onMounted } from 'vue';
    import { LocaleType } from '../../../../types/locale-type';

    const props = defineProps<{
        modelValue: string;
        label?: string;
        message?: string;
    }>();
    const emit = defineEmits(['update:modelValue']);

    const value = ref(props.modelValue);
    const page = usePage();
    const availableLocales = ref<LocaleType[]>(['EN', 'DE']);

    onMounted(() => {
        const locale = page.props.auth.user.data.locale;

        if (!availableLocales.value.includes(locale)) {
            availableLocales.value.unshift(locale);
        }

        value.value = (props.modelValue as LocaleType) || locale;
        emit('update:modelValue', value.value);
    });

    watch(
        () => props.modelValue,
        (newValue) => {
            value.value = newValue;
        }
    );
</script>

<template>
    <div>
        <InputLabel for="body" :value="label" v-if="label" />
        <p class="text-xs text-gray-500" v-if="message">
            <fa-icon :icon="['far', 'fa-info-circle']" class="mr-1" />
            <span>{{ message }}</span>
        </p>
        <div class="mt-3 flex items-center">
            <fa-icon :icon="['far', 'fa-language']" class="mr-3" />
            <n-radio-group
                v-model:value="value"
                name="radiobuttongroup1"
                size="small"
                @update-value="$emit('update:modelValue', $event)">
                <n-radio-button :value="locale" :label="getLocaleLabel(locale)" v-for="locale in availableLocales" />
            </n-radio-group>
        </div>
    </div>
</template>
