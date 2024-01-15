import { ref } from 'vue';

export function useDraftIdGenerator() {
    const draftId = ref('');

    const generateDraftId = async () => {
        return await window.axios.get(route('temporary-media-drafts.store')).then((response) => {
            draftId.value = response.data.draftId;
        });
    };

    const deleteDraftId = () => {
        draftId.value = '';
    };

    return {
        draftId,
        generateDraftId,
        deleteDraftId,
    };
}
