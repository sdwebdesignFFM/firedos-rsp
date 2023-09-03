import dayjs from 'dayjs';
import { CalendarEvent } from './calendar-event';

export interface Day {
    date: dayjs.Dayjs;
    events: CalendarEvent[];
    isCurrentMonth: boolean;
    isToday: boolean;
    isSelected: boolean;
}
