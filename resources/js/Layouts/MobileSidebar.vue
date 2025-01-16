<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import ApplicationLogo from '../Components/ApplicationLogo.vue';
    import ResponsiveNavLink from '../Components/ResponsiveNavLink.vue';

    defineProps<{
        open: boolean;
    }>();

    let emit = defineEmits(['update:open']);

    const closeSidebar = () => {
        emit('update:open', false);
    };
</script>
<template>
    <div v-if="open" class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
        <transition
            name="fade"
            enter-active-class="transition-opacity ease-linear duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity ease-linear duration-300"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0">
            <div class="fixed inset-0 bg-gray-900/80" v-if="open"></div>
        </transition>

        <div class="fixed inset-0 flex">
            <div
                class="relative mr-16 flex w-full max-w-xs flex-1"
                v-if="open"
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full">
                <div
                    class="absolute left-full top-0 flex w-16 justify-center pt-5"
                    v-if="open"
                    x-transition:enter="ease-in-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in-out duration-300"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                    <button type="button" class="-m-2.5 p-2.5" @click="$emit('update:open', !open)">
                        <span class="sr-only">Close sidebar</span>
                        <svg
                            class="h-6 w-6 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-gray-900 px-6 pb-4 ring-1 ring-white/10">
                    <div class="flex h-24 shrink-0 items-center">
                        <!-- <Link :href="route('boards.show', 1)">
                            <ApplicationLogo class="block h-10 w-auto fill-current text-gray-600"></ApplicationLogo>
                        </Link> -->
                        <Link :href="route('dashboard')" prefetch>
                            <ApplicationLogo class="block h-10 w-auto fill-current text-gray-600"></ApplicationLogo>
                        </Link>
                    </div>
                    <nav class="flex flex-1 flex-col">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-1">
                                    <ResponsiveNavLink
                                        :href="route('dashboard')"
                                        :icon="'fa-home'"
                                        :active="route().current('dashboard')"
                                        @click="closeSidebar">
                                        Dashboard
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('boards.show', 1)"
                                        :icon="'fa-thumbtack'"
                                        :active="route().current('boards.show')"
                                        @click="closeSidebar">
                                        Pinboard
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('products.index')"
                                        :icon="'fa-cart-shopping'"
                                        :active="route().current('products.*')"
                                        @click="closeSidebar">
                                        Shop
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('billing.index')"
                                        :icon="'fa-file-invoice-dollar'"
                                        :active="route().current('billing.*')"
                                        @click="closeSidebar">
                                        Order History
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('threads.index')"
                                        :icon="'fa-comments'"
                                        :active="route().current('threads.*')"
                                        @click="closeSidebar">
                                        Forum
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('calendars.show', 1)"
                                        :icon="'fa-calendar'"
                                        :active="route().current('calendars.*', { calendar: 1 })"
                                        @click="closeSidebar">
                                        Trade shows
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('calendars.show', 2)"
                                        :icon="'fa-graduation-cap'"
                                        :active="route().current('calendars.*', { calendar: 2 })"
                                        @click="closeSidebar">
                                        Webinars & Trainings
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('calendars.show', 3)"
                                        :icon="'fa-graduation-cap'"
                                        :active="route().current('calendars.*', { calendar: 3 })"
                                        @click="closeSidebar">
                                        SAP
                                    </ResponsiveNavLink>
                                    <ResponsiveNavLink
                                        :href="route('folders.index')"
                                        :icon="'fa-database'"
                                        :active="route().current('folders.*')"
                                        @click="closeSidebar">
                                        Data Storage
                                    </ResponsiveNavLink>
                                </ul>
                            </li>
                            <li v-if="$can('view erp data')">
                                <div class="text-xs font-semibold leading-6 text-gray-400">Internal</div>
                                <ul role="list" class="-mx-2 mt-2 space-y-1">
                                    <ResponsiveNavLink
                                        :href="route('trade-show-request.create')"
                                        :icon="'fa-ballot-check'"
                                        :active="route().current('trade-show-request.*')"
                                        @click="closeSidebar">
                                        Trade Show Form
                                    </ResponsiveNavLink>
                                </ul>
                            </li>
                            <li class="mt-auto" v-if="$can('view erp data')">
                                <ResponsiveNavLink
                                    :href="route('admin-center.index')"
                                    :icon="'fa-cog'"
                                    :active="route().current('admin-center.*')"
                                    @click="closeSidebar">
                                    Admin Center
                                </ResponsiveNavLink>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</template>
