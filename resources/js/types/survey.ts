import { Group } from './group';
import { Organization } from './organization';
import { User } from './user';

export type SurveyResponseStatus = 'pending' | 'participated' | 'declined' | 'remind_later';

export interface SurveyTarget {
    id: string;
    survey_id: string;
    targetable_type: 'User' | 'Group' | 'Organization';
    targetable_id: string;
    targetable?: User | Group | Organization;
}

export interface SurveyUserResponse {
    id: string;
    survey_id: string;
    user_id: number;
    status: SurveyResponseStatus;
    display_count: number;
    remind_at?: string;
    completed_at?: string;
    created_at: string;
    updated_at: string;
}

export interface Survey {
    id: string;
    title: string;
    description?: string;
    forms_url: string;
    token_question_id?: string;
    starts_at: string;
    ends_at: string;
    max_displays: number;
    is_active: boolean;
    created_by: number;
    created_at: string;
    updated_at: string;
    deleted_at?: string;
    creator?: User;
    targets?: SurveyTarget[];
    user_responses?: SurveyUserResponse[];
    targeted_users_count?: number;
    responses_count?: number;
    participated_count?: number;
}

export interface SurveyPopup {
    id: string;
    title: string;
    description?: string;
    forms_url: string;
    token_question_id?: string;
    user_greeting: string;
}
