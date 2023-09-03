import dayjs from 'dayjs';

export default function useDateFormat(date: string, format?: string) {
    if (format) return dayjs(date).format(format || 'MM/DD/YYYY');
    return dayjs(date).format('MM/DD/YYYY');
}
