<script setup lang="ts">
import { ref } from 'vue';
import DesktopSidebar from './DesktopSidebar.vue';
import MobileSidebar from './MobileSidebar.vue';
import MainHeader from './MainHeader.vue';

const open = ref(false);
</script>

<template>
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
            <main class="py-10">
                <div class="px-4 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>
