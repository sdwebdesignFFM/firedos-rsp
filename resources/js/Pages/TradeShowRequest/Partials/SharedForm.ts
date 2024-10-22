import { useForm } from 'laravel-precognition-vue-inertia';
import { TradeShowRequest } from '../../../types/trade-show-request';

const showInformationForm = useForm<
    Pick<
        TradeShowRequest,
        'trade_show_name' | 'location' | 'starts_at' | 'ends_at' | 'exhibits_details' | 'tools' | 'shipping_method'
    >
>('post', route('trade-show-request.store'), {
    // Details
    trade_show_name: '',
    location: '',
    starts_at: '',
    ends_at: '',
    // type of exhibit
    exhibits_details: '',
    tools: [],
    // Shipping Information
    shipping_method: '',
});

const marketingMaterialForm = useForm<
    Pick<
        TradeShowRequest,
        | 'banners'
        | 'rollups'
        | 'brochures'
        | 'flyers'
        | 'giveaways'
        | 'data_sheet_stands_quantity'
        | 'exhibitor_pass_names'
        | 'parking_tickets_quantity'
        | 'additional_equipment'
        | 'brochure_stand_needed'
    >
>('post', route('trade-show-request.store'), {
    banners: [],
    rollups: [],
    brochures: [],
    flyers: [],
    giveaways: [],
    data_sheet_stands_quantity: 0,
    // Other
    brochure_stand_needed: false,
    additional_equipment: '',
    exhibitor_pass_names: [],
    parking_tickets_quantity: 0,
});

const contactInformationForm = useForm<Pick<TradeShowRequest, 'first_name' | 'last_name' | 'email'>>(
    'post',
    route('trade-show-request.store'),
    {
        first_name: '',
        last_name: '',
        email: '',
    }
);

export function useTradeShowForm() {
    return { showInformationForm, marketingMaterialForm, contactInformationForm };
}
