<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { TradeShowRequest } from '@/types/trade-show-request';

    const props = defineProps<{}>();
    const emit = defineEmits<{}>();

    const form = useForm<TradeShowRequest>({
        first_name: '',
        last_name: '',
        email: '',
        trade_show_name: '',
        location: '',
        starts_at: '',
        ends_at: '',
        exhibits_details: '',
        tools_needed: '',
        shipping_method: '',
        // Banners
        banner_type: '',
        banner_quantity: 0,
        // Rollups
        rollup_type: '',
        rollup_quantity: 0,
        // Brochures
        brochure_type: '',
        brochure_quantity: 0,
        // Flyers
        flyer_type: '',
        flyer_quantity: 0,
        // Giveaways
        giveaway_type: '',
        giveaway_quantity: 0,
        // Documentation Stand
        documentation_stand_type: '',
        documentation_stand_quantity: 0,
        brochure_stand_needed: false,
        table_cloths_needed: 0,
        additional_equipment: '',
        exhibitor_pass_names: [],
        parking_tickets_quantity: 0,
    });
</script>

<template>
    <!--  -->
</template>
