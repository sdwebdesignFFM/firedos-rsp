<script setup lang="ts">
    import { ref } from 'vue';
    import DesktopSidebar from './DesktopSidebar.vue';
    import MobileSidebar from './MobileSidebar.vue';
    import MainHeader from './MainHeader.vue';
    import { NConfigProvider, NThemeEditor, NDialogProvider, NMessageProvider } from 'naive-ui';
    import naiveUiTheme from '../naive-ui-theme-overrides.json';
    import Conversations from '../Components/Chat/Conversations.vue';

    const themeOverrides = naiveUiTheme;

    const open = ref(false);
</script>

<template>
    <!-- <n-theme-editor></n-theme-editor> -->
    <n-config-provider :theme-overrides="themeOverrides">
        <n-dialog-provider>
            <n-message-provider :placement="'top-right'" :closable="true">
                <div>
                    <MobileSidebar :open="open" @update:open="open = $event"></MobileSidebar>
                    <DesktopSidebar></DesktopSidebar>
                    <!-- Page Heading -->
                    <!-- <header class="bg-white shadow" v-if="$slots.header">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header> -->
                    <div class="lg:pl-72">
                        <MainHeader :open="open" @update:open="open = $event"></MainHeader>
                        <!-- Page Content -->
                        <main id="drawer-target" class="relative h-full py-10">
                            <div class="px-4 sm:px-6 lg:px-10">
                                <slot />
                            </div>
                        </main>
                        <aside class="pointer-events-none fixed bottom-0 right-4 top-0 flex items-end">
                            <Conversations />
                        </aside>
                    </div>
                </div>
            </n-message-provider>
        </n-dialog-provider>
    </n-config-provider>
</template>
