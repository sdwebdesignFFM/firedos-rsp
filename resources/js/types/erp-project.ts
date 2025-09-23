export interface ERPProject {
    pronum: string;
    client: string;
    client_name?: string;
    title: string;
    contact_number: string;
    status: string;
    phase: string;
    project_start: string | null;
    probability: number | null;
    client_country: string;
    country: string;
    information: string;
    volume: number | null;
    created_by: string;
    created_at: string;
    changed_by: string;
    changed_at: string;
    project_number: number | null;
    relation_id: string;
    won_lost: string;
    additional_info: string;
    sp_protect: string;
    is_sp_protect: boolean;
    company: string;
    is_deleted: boolean;
}