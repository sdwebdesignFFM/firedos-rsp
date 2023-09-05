import dayjs from 'dayjs';

export default function useDateFormat(date: string, format?: string) {
    if (format) return dayjs(date).format(format || 'YYYY/MM/DD');
    return dayjs(date).format('YYYY/MM/DD');
}
