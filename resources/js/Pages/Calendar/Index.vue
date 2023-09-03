<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import { Calendar } from '@/types/calendar';
    import { Head, Link } from '@inertiajs/vue3';
    import { NEmpty, NButton } from 'naive-ui';
    import SectionHeading from '../../Layouts/SectionHeading.vue';

    const props = defineProps<{
        calendars: Calendar[];
    }>();
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Calendars" />
        <div class="flex h-full flex-col items-center justify-center">
            <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Calendars"></SectionHeading>
            <div class="flex flex-1 items-center gap-4">
                <Link
                    as="button"
                    class="flex h-56 w-56 flex-col items-center justify-center gap-y-3 bg-white shadow hover:bg-gray-50"
                    :href="route('calendars.show', calendar.id)"
                    v-for="calendar in calendars">
                    <fa-icon :icon="['fas', 'fa-calendar-alt']" class="text-5xl text-red-500" />
                    <h1 class="text-lg font-semibold">{{ calendar.title }}</h1>
                </Link>
            </div>
        </div>
        <n-empty
            class="rounded bg-white py-16 shadow-sm"
            size="large"
            :show-description="false"
            v-if="calendars.length === 0">
            <template #icon>
                <fa-icon :icon="['fal', 'fa-calendar']" class="text-gray-500" />
            </template>
            <template #extra>
                <div class="flex flex-col">
                    <span class="mb-2 text-gray-500">No calendars yet</span>
                    <n-button size="small" @click="$emit('create')"> Create New Calendar </n-button>
                </div>
            </template>
        </n-empty>
    </AuthenticatedLayout>
</template>
