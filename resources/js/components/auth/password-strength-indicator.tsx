import { PasswordRequirement, validatePassword } from '@/utils/password-validator';
import { Check, X } from 'lucide-react';

interface PasswordStrengthIndicatorProps {
    password: string;
}

export function PasswordStrengthIndicator({ password }: PasswordStrengthIndicatorProps) {
    const validation = validatePassword(password);

    return (
        <div className="space-y-3">
            <div className="space-y-2">
                {validation.errors.map((requirement) => (
                    <RequirementItem key={requirement.id} requirement={requirement} />
                ))}
            </div>
        </div>
    );
}

interface RequirementItemProps {
    requirement: PasswordRequirement;
}

function RequirementItem({ requirement }: RequirementItemProps) {
    const met = requirement.met;

    return (
        <div className={`flex items-center gap-2 text-sm ${met ? 'text-green-600' : 'text-gray-500'}`}>
            {met ? <Check className="h-4 w-4 flex-shrink-0" /> : <X className="h-4 w-4 flex-shrink-0" />}
            <span>{requirement.label}</span>
        </div>
    );
}
