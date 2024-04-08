import { CalendarEvent } from './calendar-event';

export interface Invitation {
    id: number;
    calendar_event_id: number;
    event?: CalendarEvent;
    invitee_id: number;
    invitation_status: 'pending' | 'accepted' | 'declined';
    created_at: string;
    updated_at: string;
}
