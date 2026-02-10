/**
 * Requisitos de contraseña fuerte:
 * - Mínimo 8 caracteres
 * - Al menos una mayúscula
 * - Al menos una minúscula
 * - Al menos un número
 * - Al menos un carácter especial (@$!%*?&_-)
 */

export interface PasswordValidationResult {
    isValid: boolean;
    errors: PasswordRequirement[];
}

export interface PasswordRequirement {
    id: 'length' | 'uppercase' | 'lowercase' | 'number' | 'special';
    label: string;
    met: boolean;
}

const PASSWORD_PATTERN = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&_\-])[a-zA-Z0-9@$!%*?&_\-]{8,}$/;

const REQUIREMENTS: PasswordRequirement[] = [
    {
        id: 'length',
        label: 'Mínimo 8 caracteres',
        met: false,
    },
    {
        id: 'uppercase',
        label: 'Al menos una mayúscula (A-Z)',
        met: false,
    },
    {
        id: 'lowercase',
        label: 'Al menos una minúscula (a-z)',
        met: false,
    },
    {
        id: 'number',
        label: 'Al menos un número (0-9)',
        met: false,
    },
    {
        id: 'special',
        label: 'Al menos un carácter especial (@$!%*?&_-)',
        met: false,
    },
];

export function validatePassword(password: string): PasswordValidationResult {
    if (!password) {
        return {
            isValid: false,
            errors: REQUIREMENTS.map((req) => ({ ...req, met: false })),
        };
    }

    const requirements = REQUIREMENTS.map((req) => {
        let met = false;

        switch (req.id) {
            case 'length':
                met = password.length >= 8;
                break;
            case 'uppercase':
                met = /[A-Z]/.test(password);
                break;
            case 'lowercase':
                met = /[a-z]/.test(password);
                break;
            case 'number':
                met = /\d/.test(password);
                break;
            case 'special':
                met = /[@$!%*?&_\-]/.test(password);
                break;
        }

        return { ...req, met };
    });

    return {
        isValid: PASSWORD_PATTERN.test(password),
        errors: requirements,
    };
}
