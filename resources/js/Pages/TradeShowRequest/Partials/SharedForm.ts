import { useForm } from 'laravel-precognition-vue-inertia';
import { TradeShowRequest } from '../../../types/trade-show-request';

const showInformationForm = useForm<Partial<TradeShowRequest>>('post', route('trade-show-request.store'), {
    // Details
    trade_show_name: '',
    location: '',
    starts_at: '',
    ends_at: '',
    // type of exhibit
    exhibits_details: '',
    tools_needed: '',
    // Shipping Information
    shipping_method: '',
});

const marketingMaterialForm = useForm<Partial<TradeShowRequest>>('post', route('trade-show-request.store'), {
    banners: [],
    rollups: [],
    brochures: [],
    flyers: [],
    giveaways: [],
    documentation_stands: [],
    // Other
    brochure_stand_needed: false,
    table_cloth_quantity: 'No',
    additional_equipment: '',
    exhibitor_pass_names: [],
    parking_tickets_quantity: 0,
});

const contactInformationForm = useForm<Partial<TradeShowRequest>>('post', route('trade-show-request.store'), {
    first_name: '',
    last_name: '',
    email: '',
});

export function useTradeShowForm() {
    return { showInformationForm, marketingMaterialForm, contactInformationForm };
}
