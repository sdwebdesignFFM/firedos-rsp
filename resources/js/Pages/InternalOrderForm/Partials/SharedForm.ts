import { useForm } from '@inertiajs/vue3';
import { TradeShowRequest } from '../../../types/trade-show-request';

const showInformationForm = useForm<Partial<TradeShowRequest>>({
    // Details
    trade_show_name: '',
    location: '',
    starts_at: '',
    // type of exhibit
    exhibits_details: '',
    tools_needed: '',
    // Shipping Information
    shipping_method: '',
});

const marketingMaterials = useForm<Partial<TradeShowRequest>>({
    exhibits_details: '',
});

export function useTradeShowForm() {
    return { showInformationForm, marketingMaterials };
}
