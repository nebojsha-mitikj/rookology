/** The logged-in user, as sent by Laravel's UserResource. */
export interface User {
    uuid: string;
    username: string;
    email: string;
    email_verified: boolean;
    timezone: string;
}
