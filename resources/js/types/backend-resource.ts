export interface BackendResource<T> {
    data: T;
    links?: {
        first: string;
        last: string;
        prev: string;
        next: string;
    };
    meta?: any;
}
