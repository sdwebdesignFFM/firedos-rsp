<script setup lang="ts">
    import { ref } from 'vue';
    import DesktopSidebar from './DesktopSidebar.vue';
    import MobileSidebar from './MobileSidebar.vue';
    import MainHeader from './MainHeader.vue';
    import { NConfigProvider, NThemeEditor, NDialogProvider, NMessageProvider } from 'naive-ui';
    import naiveUiTheme from '../naive-ui-theme-overrides.json';
    import Conversations from '../Components/Chat/Conversations.vue';
    import { provide } from 'vue';

    const themeOverrides = naiveUiTheme;

    const open = ref(false);
    const isActiveInlayDrawer = ref(false);

    function toggleInlayDrawer(isActive: boolean) {
        isActiveInlayDrawer.value = isActive;
    }

    provide('toggleInlayDrawer', toggleInlayDrawer);
    provide('isActiveInlayDrawer', isActiveInlayDrawer);
</script>

<template>
    <!-- <n-theme-editor></n-theme-editor> -->
    <n-config-provider class="h-full" :theme-overrides="themeOverrides">
        <n-dialog-provider>
            <n-message-provider :placement="'top-right'" :closable="true">
                <div class="h-full">
                    <!-- Navigation -->
                    <MobileSidebar :open="open" @update:open="open = $event"></MobileSidebar>
                    <DesktopSidebar></DesktopSidebar>
                    <div class="h-full lg:pl-72">
                        <MainHeader :open="open" @update:open="open = $event"></MainHeader>

                        <!-- Page Content -->
                        <div class="flex h-full transition-all duration-500 ease-in-out">
                            <main
                                class="relative h-[calc(100%-4rem)] py-10 transition-all duration-500 ease-in-out"
                                :class="!isActiveInlayDrawer ? 'w-full' : 'w-[calc(100%-20rem)]'">
                                <div class="h-full px-4 sm:px-6 lg:px-10">
                                    <slot />
                                </div>
                            </main>
                            <aside id="fileAndFolderMetaDrawer"></aside>
                        </div>
                        <!-- Conversations -->
                        <aside class="pointer-events-none fixed bottom-0 right-4 top-0 flex items-end">
                            <Conversations />
                        </aside>
                    </div>
                </div>
            </n-message-provider>
        </n-dialog-provider>
    </n-config-provider>
</template>
