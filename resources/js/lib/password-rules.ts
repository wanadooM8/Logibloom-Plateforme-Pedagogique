/**
 * Traduit les règles de mot de passe envoyées par le serveur
 * (format `passwordrules`, ex. « minlength: 12; required: lower; required: digit; »)
 * en une liste lisible, vérifiable pendant la saisie.
 */
export type PasswordRule = {
    label: string;
    isMet: (password: string) => boolean;
};

const requirementRules: Record<string, PasswordRule> = {
    lower: {
        label: 'une lettre minuscule',
        isMet: (value) => /\p{Ll}/u.test(value),
    },
    upper: {
        label: 'une lettre majuscule',
        isMet: (value) => /\p{Lu}/u.test(value),
    },
    digit: { label: 'un chiffre', isMet: (value) => /\d/.test(value) },
    special: {
        label: 'un caractère spécial (par exemple ! ? @ #)',
        isMet: (value) => /[^\p{L}\d]/u.test(value),
    },
};

export function parsePasswordRules(rules: string): PasswordRule[] {
    const parsed: PasswordRule[] = [];

    for (const declaration of rules.split(';')) {
        const [name, value] = declaration.split(':').map((part) => part.trim());

        if (name === 'minlength' && Number(value) > 0) {
            const minimum = Number(value);
            parsed.push({
                label: `${minimum} caractères minimum`,
                isMet: (password) => password.length >= minimum,
            });
        } else if (name === 'required' && requirementRules[value]) {
            parsed.push(requirementRules[value]);
        }
    }

    return parsed;
}
