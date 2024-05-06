export interface GlossaryEntry {
    id: number;
    glossary_id: string;
    source_lang: string;
    target_lang: string;
    created_at: string;
}

export interface Glossary {
    id: number;
    glossary_id: string;
    name: string;
    source_lang: string;
    entries?: GlossaryEntry[];
    target_lang: string;
    created_at: string;
}
