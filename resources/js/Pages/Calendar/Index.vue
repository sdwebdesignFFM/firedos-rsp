<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import { Calendar } from '@/types/calendar';
    import { Head, Link } from '@inertiajs/vue3';

    const props = defineProps<{
        calendars: Calendar[];
    }>();
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Calendars" />
        <Link :href="route('calendars.show', calendar.id)" v-for="calendar in calendars">
            <h1>{{ calendar.title }}</h1>
        </Link>
    </AuthenticatedLayout>
</template>
