<script setup lang="ts">
    import ApplicationLogo from '@/Components/ApplicationLogo.vue';
    import { Link } from '@inertiajs/vue3';
    import naiveUiTheme from '../naive-ui-theme-overrides.json';
    import { NConfigProvider } from 'naive-ui';
    import { ref } from 'vue';

    const themeOverrides = naiveUiTheme;
    const props = withDefaults(
        defineProps<{
            maxWidthClass?: string;
        }>(),
        {
            maxWidthClass: 'sm:max-w-md',
        }
    );
</script>

<template>
    <n-config-provider class="h-full" :theme-overrides="themeOverrides">
        <div class="flex min-h-screen flex-col items-center bg-gray-100 pt-6 justify-center sm:pt-0">
            <div>
                <Link href="/">
                    <ApplicationLogo class="w-40 fill-current text-gray-500" :center="true" />
                </Link>
            </div>

            <div
                class="mt-6 w-full overflow-hidden bg-white px-6 py-8 sm:px-8 shadow-md sm:rounded-lg"
                :class="maxWidthClass">
                <slot />
            </div>
        </div>
    </n-config-provider>
</template>
