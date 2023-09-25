<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import CalendarList from './Partials/CalendarList.vue';
    import SectionHeading from '@/Layouts/SectionHeading.vue';
    import { Head } from '@inertiajs/vue3';
    import { NTabs, NTabPane } from 'naive-ui';
    import UserList from './Partials/UserList.vue';

    const navigation = [
        { label: 'Calendars', key: 'calendars', component: CalendarList },
        { label: 'Users', key: 'users', component: UserList },
        // { label: 'Notifications', key: 'notifications' },
        // { label: 'Billing', key: 'billing' },
        // { label: 'Teams', key: 'teams' },
        // { label: 'Integrations', key: 'integrations' },
    ];

    function handleUpdateValue(value: string) {
        // create component for each tab with vue3
        // if (value === 'calendars') {
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Admin Center" />
        <div>
            <main>
                <SectionHeading
                    class="w-full shrink-0 border-b border-gray-200 pb-4"
                    title="Admin Center"></SectionHeading>
                <n-tabs type="line" animated @update:value="handleUpdateValue">
                    <n-tab-pane
                        :name="navigationItem.key"
                        :tab="navigationItem.label"
                        v-for="navigationItem in navigation">
                        <component :is="navigationItem.component"></component>
                    </n-tab-pane>
                </n-tabs>
            </main>
        </div>
    </AuthenticatedLayout>
</template>
