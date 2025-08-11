import { User } from '@models/user';
import { Invitee } from './invitee';

export type CalendarEventType = 'default' | 'webinar' | 'training' | 'vacation';

export interface CalendarEvent {
    id: number;
    calendar_id: number;
    user_id: number;
    creator?: User;
    title: string;
    description: string | null;
    type: CalendarEventType;
    starts_at: string;
    ends_at: string;
    is_full_day: boolean;
    location: string | null;
    link: string | null;
    reminder_time_in_minutes: number | null;
    timezone: string | null;
    approval_status: 'pending' | 'approved' | 'rejected';
    invitees?: Invitee[];
    created_at: string;
    updated_at: string;
}
