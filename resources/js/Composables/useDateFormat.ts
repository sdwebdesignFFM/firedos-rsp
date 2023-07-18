import dayjs from 'dayjs';

export default function useDateFormat(date: string, format?: string) {
    if (format) return dayjs(date).format(format || 'DD/MM/YYYY');
    return dayjs(date).format('DD/MM/YYYY');
}
