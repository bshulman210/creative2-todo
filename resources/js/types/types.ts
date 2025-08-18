export type Task = {
    id: number;
    title: string;
    is_completed: boolean;
    completed_at?: string | null;
    created_at: string;
    updated_at: string;
};
