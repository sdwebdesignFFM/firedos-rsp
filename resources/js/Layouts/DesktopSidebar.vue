<script setup lang="ts">
    import { Link, router, usePage } from '@inertiajs/vue3';
    import { NTooltip } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import ApplicationLogo from '../Components/ApplicationLogo.vue';
    import NavLink from '../Components/NavLink.vue';

    const props = defineProps<{
        hasSmallSidebar: boolean;
    }>();

    const page = usePage();
    const currentRoute = ref(undefined);
    const secondaryCalendarLinks = ref<{ label: string; href: string }[]>([]);

    onMounted(() => {
        setSecondaryCalendarLinks();
    });

    router.on('navigate', () => {
        currentRoute.value = route().current() as any;
    });

    function setSecondaryCalendarLinks() {
        page.props.calendars.forEach((calendar: any) => {
            secondaryCalendarLinks.value.push({
                label: calendar.title,
                href: route('calendars.show', calendar.id),
            });
        });
    }

    function updateSidebarSetting() {
        router.post(route('user-settings.store'), {
            settings: [
                {
                    key: 'hasCollapsedLeftSidebar',
                    value: !props.hasSmallSidebar,
                },
            ],
        });
    }
</script>
<template>
    <div
        class="relative hidden transition-all duration-150 lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:flex-col"
        :class="hasSmallSidebar ? 'rounded-md lg:w-16' : 'lg:w-72'">
        <div
            class="flex grow flex-col gap-y-5 overflow-visible overflow-y-auto bg-gray-900 pb-4"
            :class="hasSmallSidebar ? '' : 'px-6'">
            <div class="flex shrink-0 items-center" :class="hasSmallSidebar ? 'px-2 h-16' : 'pl-2 h-24'">
                <n-tooltip trigger="hover" placement="right" :duration="0">
                    <template #trigger>
                        <button
                            class="absolute -right-3 bottom-5 h-6 w-6 rounded bg-gray-700 text-white shadow hover:bg-gray-600"
                            @click="updateSidebarSetting()">
                            <fa-icon :icon="['far', 'chevron-right']" v-if="hasSmallSidebar" />
                            <fa-icon :icon="['far', 'chevron-left']" v-if="!hasSmallSidebar" />
                        </button>
                    </template>
                    <div>
                        <span v-if="hasSmallSidebar">Expand</span>
                        <span v-else>Collapse</span>
                    </div>
                </n-tooltip>
                <Link :href="route('dashboard')" prefetch>
                    <ApplicationLogo class="block w-auto fill-current text-gray-600" size="sm"></ApplicationLogo>
                </Link>
                <!-- <Link :href="route('boards.show', 1)">
                    <ApplicationLogo
                        class="block w-auto fill-current text-gray-600"
                        :size="hasSmallSidebar ? 'sm' : 'lg'" />
                </Link> -->
            </div>
            <nav :key="currentRoute" class="flex flex-1 flex-col">
                <ul role="list" class="flex flex-1 flex-col gap-y-7">
                    <li>
                        <!-- Primary Navigation -->
                        <ul role="list" class="space-y-1" :class="hasSmallSidebar ? '' : '-mx-2'">
                            <NavLink
                                :href="route('dashboard')"
                                :icon="'fa-home'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('dashboard')">
                                Dashboard
                            </NavLink>
                            <NavLink
                                :href="route('boards.show', 1)"
                                :icon="'fa-thumbtack'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('boards.show')">
                                Pinboard
                            </NavLink>
                            <NavLink
                                :href="route('products.index')"
                                :icon="'fa-cart-shopping'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('products.*')">
                                Shop
                            </NavLink>
                            <NavLink
                                :href="route('billing.index')"
                                :icon="'fa-file-invoice-dollar'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('billing.*')">
                                Order History
                            </NavLink>
                            <NavLink
                                :href="route('threads.index')"
                                :icon="'fa-comments'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('threads.*')">
                                Forum
                            </NavLink>
                            <NavLink
                                :href="route('calendars.show', 1)"
                                :icon="'fa-calendar'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('calendars.*', { calendar: 1 })">
                                Trade shows
                            </NavLink>
                            <NavLink
                                :href="route('calendars.show', 2)"
                                :icon="'fa-graduation-cap'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('calendars.*', { calendar: 2 })">
                                Webinars & Trainings
                            </NavLink>
                            <NavLink
                                :href="route('calendars.show', 3)"
                                :icon="'fa-calendar-week'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('calendars.*', { calendar: 3 })">
                                SAP
                            </NavLink>
                            <NavLink
                                :href="route('folders.index')"
                                :icon="'fa-database'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('folders.*')">
                                Data Storage
                            </NavLink>
                        </ul>
                    </li>
                    <li v-if="$can('view erp data')">
                        <div
                            class="text-xs font-semibold leading-6 text-gray-400"
                            :class="hasSmallSidebar ? 'text-center' : ''">
                            Internal
                        </div>
                        <ul role="list" class="-mx-2 mt-2 space-y-1">
                            <NavLink
                                :href="route('trade-show-request.create')"
                                :icon="'fa-ballot-check'"
                                :only-icon="hasSmallSidebar"
                                :active="route().current('trade-show-request.*')">
                                Trade Show Form
                            </NavLink>
                        </ul>
                    </li>
                    <li class="mb-8 mt-auto" v-if="$can('view erp data')">
                        <n-tooltip trigger="hover" placement="right" :duration="0">
                            <template #trigger>
                                <Link
                                    as="a"
                                    :href="route('admin-center.index')"
                                    class="group flex gap-x-3 rounded-md text-sm font-semibold leading-6 text-gray-400 hover:bg-gray-800 hover:text-white"
                                    :class="hasSmallSidebar ? 'justify-center py-3.5' : '-mx-2 p-2'"
                                    prefetch>
                                    <svg
                                        class="h-6 w-6 shrink-0"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.5"
                                        stroke="currentColor"
                                        aria-hidden="true">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span v-if="!hasSmallSidebar">Admin Center</span>
                                </Link>
                            </template>
                            <div>Admin Center</div>
                        </n-tooltip>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>
