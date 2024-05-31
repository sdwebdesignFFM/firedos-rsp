import { useForm } from '@inertiajs/vue3';

const showInformationForm = useForm({
    trade_show_name: '',
    location: '',
    starts_at: '',
});

const typeOfExhibitForm = useForm({
    exhibits_details: '',
});

export function useTradeShowForm() {
    return { showInformationForm, typeOfExhibitForm };
}
