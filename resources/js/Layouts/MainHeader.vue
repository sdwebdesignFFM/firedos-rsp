<script setup lang="ts">
    import Avatar from '../Components/Avatar.vue';
    import Dropdown from '../Components/Dropdown.vue';
    import DropdownLink from '../Components/DropdownLink.vue';

    defineProps<{
        open: boolean;
    }>();

    let emit = defineEmits(['update:open']);
</script>
<template>
    <div
        class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
        <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" @click="$emit('update:open', !open)">
            <span class="sr-only">Open sidebar</span>
            <svg
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <!-- Separator -->
        <div class="h-6 w-px bg-gray-900/10 lg:hidden" aria-hidden="true"></div>

        <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
            <form class="relative flex flex-1" action="#" method="GET">
                <!-- <label for="search-field" class="sr-only">Search</label>
                <span
                    class="pointer-events-none absolute inset-y-0 left-0 flex h-full w-5 items-center justify-center text-gray-400">
                    <fa-icon :icon="['far', 'fa-search']" class="text-lg" />
                </span>
                <input
                    id="search-field"
                    class="form-input block h-full w-full border-0 py-0 pl-8 pr-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm"
                    placeholder="Search..."
                    type="search"
                    name="search" /> -->
            </form>
            <div class="flex items-center gap-x-4 lg:gap-x-6">
                <!-- <button type="button" class="-m-2.5 p-2.5 text-gray-400 hover:text-gray-500">
                    <span class="sr-only">View notifications</span>
                    <span class="flex h-6 w-6 items-center justify-center text-xl">
                        <fa-icon :icon="['far', 'fa-bell']" />
                    </span>
                </button> -->

                <!-- Separator -->
                <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true"></div>

                <!-- Profile dropdown -->
                <div class="relative">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <span class="inline-flex rounded-md">
                                <button type="button" class="flex items-center rounded-md p-1.5 hover:bg-gray-100">
                                    <span class="sr-only">Open user menu</span>
                                    <Avatar :size="32" :user="$page.props?.auth?.user.data" />
                                    <span class="hidden lg:flex lg:items-center">
                                        <div
                                            class="ml-4 flex flex-col items-start text-sm font-semibold leading-4 text-gray-900"
                                            aria-hidden="true">
                                            <span>
                                                {{ $page.props?.auth?.user?.data.name }}
                                            </span>
                                            <small
                                                class="font-medium"
                                                v-if="$page.props.auth.user.data.role === 'partner'">
                                                {{ $page.props.auth.user.data.organization?.name }}
                                            </small>
                                            <small class="font-medium first-letter:uppercase text-left" v-else>
                                                {{ $page.props.auth.user.data.role }}
                                            </small>
                                        </div>
                                        <span class="ml-2 h-5 w-5 text-base text-gray-400">
                                            <fa-icon :icon="['far', 'fa-angle-down']" />
                                        </span>
                                    </span>
                                </button>
                            </span>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')" :icon="'fa-cog'"> Profile </DropdownLink>
                            <DropdownLink :href="route('logout')" :icon="'fa-sign-out-alt'" method="post" as="button">
                                Log Out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </div>
        </div>
    </div>
</template>
