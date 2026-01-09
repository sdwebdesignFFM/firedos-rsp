<script setup lang="ts">
    import SectionHeading from '@/Layouts/SectionHeading.vue';
    import { Head } from '@inertiajs/vue3';
    import { NTabPane, NTabs, TabsInst } from 'naive-ui';
    import { nextTick, onMounted, ref } from 'vue';
    import CalendarList from './Partials/CalendarList.vue';
    import GlossaryList from './Partials/GlossaryList.vue';
    import GroupList from './Partials/GroupList.vue';
    import NewsList from './Partials/NewsList.vue';
    import OrderList from './Partials/OrderList.vue';
    import OrganizationList from './Partials/OrganizationList.vue';
    import UserList from './Partials/UserList.vue';
    import OneDriveSyncList from './Partials/OneDriveSyncList.vue';
    import TradeShowRequestMaterialList from './Partials/TradeShowRequestMaterialList.vue';
    import SurveyList from './Partials/SurveyList.vue';
    const navigation = [
        { label: 'Orders', key: 'orders', component: OrderList },
        { label: 'Organizations', key: 'organizations', component: OrganizationList },
        { label: 'Users', key: 'users', component: UserList },
        { label: 'Groups', key: 'groups', component: GroupList },
        { label: 'News & Post-its', key: 'news', component: NewsList },
        { label: 'Calendars', key: 'calendars', component: CalendarList },
        { label: 'Glossaries', key: 'glossaries', component: GlossaryList },
        {
            label: 'Trade Show Materials',
            key: 'trade-show-request-materials',
            component: TradeShowRequestMaterialList,
        },
        { label: 'Surveys', key: 'surveys', component: SurveyList },
        { label: 'OneDrive Syncs', key: 'onedrive-syncs', component: OneDriveSyncList },
    ];

    const tabsInstRef = ref<TabsInst | null>(null);
    const currentTab = ref('orders');

    onMounted(() => {
        const fragment = window.location.hash.substr(1);
        if (fragment) {
            currentTab.value = fragment;
            nextTick(() => tabsInstRef.value?.syncBarPosition());
        }
    });

    function handleUpdateValue(value: string) {
        currentTab.value = value;
        window.location.hash = value;
    }
</script>

<template>
    <Head title="Admin Center" />
    <div>
        <main class="container mx-auto sm:px-6 lg:px-8">
            <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Admin Center" />
            <n-tabs ref="tabs" type="line" animated v-model:value="currentTab" @update:value="handleUpdateValue">
                <n-tab-pane :name="navigationItem.key" :tab="navigationItem.label" v-for="navigationItem in navigation">
                    <component :is="navigationItem.component"></component>
                </n-tab-pane>
            </n-tabs>
        </main>
    </div>
</template>
