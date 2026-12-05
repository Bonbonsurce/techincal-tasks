export type ParseStatus = 'pending' | 'processing' | 'completed' | 'failed';

export type Organization = {
    id: number;
    source_url: string;
    yandex_org_id: string | null;
    name: string | null;
    rating: string | null;
    ratings_count: number;
    reviews_count: number;
    parse_status: ParseStatus;
    parse_failure_reason: string | null;
    parse_error_message: string | null;
    parse_progress: number;
    last_parsed_at: string | null;
};

export type ParseStatusPayload = {
    status: ParseStatus;
    progress: number;
    failure_reason: string | null;
    error_message: string | null;
    last_parsed_at: string | null;
};

export type Review = {
    id: number;
    external_id: string;
    author: string;
    published_at: string;
    text: string;
    rating: number;
};

export type ReviewsPage = {
    data: Review[];
    meta: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
};
