import type { User } from '@/types/user';

interface PageData {
    user: User | null;
    google_login: boolean;
}

/** What Laravel writes into the page (app.blade.php), which saves a request at the start. */
export const pageData = JSON.parse(
    document.getElementById('page-data')?.textContent ?? '',
) as PageData;
