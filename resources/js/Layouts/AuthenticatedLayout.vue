<script setup lang="ts">
    import { ref } from 'vue';
    import DesktopSidebar from './DesktopSidebar.vue';
    import MobileSidebar from './MobileSidebar.vue';
    import MainHeader from './MainHeader.vue';
    import { NConfigProvider, NThemeEditor, NDialogProvider, NMessageProvider } from 'naive-ui';
    import naiveUiTheme from '../naive-ui-theme-overrides.json';
    import Conversations from '@/Components/Chat/Conversations.vue';
    import SurveyPopup from '@/Components/SurveyPopup.vue';
    import { provide, computed } from 'vue';
    import { usePage } from '@inertiajs/vue3';
    import { UserSetting } from '@/types/user-setting';
    import FlashMessage from '@/Components/FlashMessage.vue';
    import { useOnlineUsers } from '@/Composables/useOnlineUsers';

    const themeOverrides = naiveUiTheme;

    const open = ref(false);
    const page = usePage();
    const isActiveInlayDrawer = ref(false);

    // Its a composable. so it cannot be initialized in the mount hook.
    useOnlineUsers();

    const toggleInlayDrawer = (isActive: boolean) => {
        isActiveInlayDrawer.value = isActive;
    };

    const hasSmallSidebar = computed(() => {
        return !!(
            page.props.auth.user.data.settings?.find(
                (setting: UserSetting) => setting.key === 'hasCollapsedLeftSidebar'
            )?.value ?? false
        );
    });

    provide('toggleInlayDrawer', toggleInlayDrawer);
    provide('isActiveInlayDrawer', isActiveInlayDrawer);
</script>

<template>
    <!-- <n-theme-editor></n-theme-editor> -->
    <n-config-provider class="h-full" :theme-overrides="themeOverrides">
        <n-dialog-provider>
            <n-message-provider :placement="'top-right'" :closable="true">
                <div class="h-full">
                    <FlashMessage />
                    <!-- Navigation -->
                    <MobileSidebar :open="open" @update:open="open = $event"></MobileSidebar>
                    <DesktopSidebar :hasSmallSidebar="hasSmallSidebar" />
                    <div
                        class="h-full overflow-y-auto transition-all duration-150"
                        :class="hasSmallSidebar ? 'lg:pl-16' : 'lg:pl-72'">
                        <MainHeader :open="open" @update:open="open = $event"></MainHeader>

                        <!-- Page Content -->
                        <div class="flex h-[calc(100vh-4rem)] transition-all duration-500 ease-in-out">
                            <main
                                class="relative h-[calc(100%-4rem)] py-10 transition-all duration-500 ease-in-out"
                                :class="!isActiveInlayDrawer ? 'w-full' : 'w-[calc(100%-20rem)]'">
                                <div class="h-full">
                                    <slot />
                                </div>
                            </main>
                            <aside id="fileAndFolderMetaDrawer"></aside>
                        </div>
                        <!-- Conversations -->
                        <aside class="pointer-events-none fixed bottom-0 right-4 top-0 flex items-end z-30">
                            <Conversations />
                        </aside>
                    </div>

                    <!-- Survey Popup -->
                    <SurveyPopup />
                </div>
            </n-message-provider>
        </n-dialog-provider>
    </n-config-provider>
</template>
