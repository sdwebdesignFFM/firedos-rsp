import { Group } from '@models/group';
import { CalendarEvent } from './calendar-event';

export type CalendarViewType = 'monthly' | 'weekly' | 'daily' | 'list' | 'upcoming';

export type CalendarType = 'fair' | 'event';

export interface Calendar {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    type: CalendarType;
    events?: CalendarEvent[];
    is_public: boolean;
    groups?: Group[];
    created_at: string;
    updated_at: string;
}
