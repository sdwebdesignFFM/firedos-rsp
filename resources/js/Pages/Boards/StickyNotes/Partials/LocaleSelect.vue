<script setup lang="ts">
import InputLabel from '@/Components/InputLabel.vue';
import { usePage } from '@inertiajs/vue3';
import { NRadioButton, NRadioGroup } from 'naive-ui';
import { getLocaleLabel } from '@/Composables/getLocaleLabel';
import { ref, watch, onMounted } from 'vue';
import { LocaleType } from '../../../../types/locale-type';

const props = defineProps<{
    modelValue: string;
}>();
const emit = defineEmits(['update:modelValue']);

const value = ref(props.modelValue);
const page = usePage();
const availableLocales = ref<LocaleType[]>(['EN', 'DE']);

onMounted(() => {
    const locale = page.props.auth.user.locale;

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
        <InputLabel for="body" value="In which language do you want to write?" />
        <p class="text-xs text-gray-500">
            <i class="far fa-info-circle mr-1"></i>
            <span>We will automatically translate your text into other languages.</span>
        </p>
        <div class="mt-3 flex items-center">
            <i class="far fa-language mr-3"></i>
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
