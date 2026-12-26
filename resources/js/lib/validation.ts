/**
 * The same rules and messages as Laravel, so that people see a mistake before they submit. Laravel
 * still checks everything. When you change a rule here, change it there too:
 * app/Rules/Username.php, app/Actions/Auth/RegistrationRules.php, and Password::defaults() in AppServiceProvider.php.
 */

/** Returns what is wrong with the value, or nothing when it is fine. */
export type Rule = (value: string) => string | undefined;

export function required(field: string): Rule {
    return (value) =>
        value.trim() ? undefined : `The ${field} field is required.`;
}

export const emailRule: Rule = (value) => {
    // Laravel trims everything except passwords.
    const email = value.trim();

    if (!email) {
        return required('email')(value);
    }

    // name@domain.ending, with no dot at either end or two in a row. Laravel also knows rarer cases.
    if (!/^[^\s@.]+(\.[^\s@.]+)*@[^\s@.]+(\.[^\s@.]+)+$/.test(email)) {
        return 'The email field must be a valid email address.';
    }

    if (email.length > 255) {
        return 'The email field must not be greater than 255 characters.';
    }
};

export const newPasswordHint =
    'At least 8 characters, with an uppercase letter, a lowercase letter and a number.';

export const newPasswordRule: Rule = (value) => {
    if (!value.trim()) {
        return required('password')(value);
    }

    // Counts characters like PHP does: an emoji is one, not two.
    if ([...value].length < 8) {
        return 'The password field must be at least 8 characters.';
    }

    if (!/\p{Ll}/u.test(value) || !/\p{Lu}/u.test(value)) {
        return 'The password field must contain at least one uppercase and one lowercase letter.';
    }

    if (!/\p{N}/u.test(value)) {
        return 'The password field must contain at least one number.';
    }
};

/** The format only. Whether a username is taken is for the server to say. */
export const usernameRule: Rule = (value) => {
    const username = value.trim();

    if (!username) {
        return required('username')(value);
    }

    if (!/^[a-z0-9._-]+$/i.test(username)) {
        return 'Use only letters, numbers, dots, underscores and dashes.';
    }

    if (username.length < 3 || username.length > 20) {
        return 'Use between 3 and 20 characters.';
    }

    if (/^[._-]|[._-]$/.test(username)) {
        return 'Start and end with a letter or number.';
    }

    if (username.includes('..')) {
        return 'Use only one dot in a row.';
    }

    if (!/[a-z]/i.test(username)) {
        return 'Include at least one letter.';
    }
};
