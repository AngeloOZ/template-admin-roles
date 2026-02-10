import TextLink from '@/components/common/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import AuthLayout from '@/layouts/auth-layout';

import { Head, useForm } from '@inertiajs/react';
import { ChevronRight, LoaderCircle } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';

const OTP_LENGTH = 4;

interface OtpCodeProps {
    email: string;
    status?: string;
}

export default function OtpCode({ email, status }: OtpCodeProps) {
    const [otp, setOtp] = useState(Array(OTP_LENGTH).fill(''));
    const inputsRef = useRef<Array<HTMLInputElement | null>>([]);

    const { setData, post, processing, errors } = useForm({
        email,
        code: '',
    });

    const focusIndex = (index: number) => {
        inputsRef.current[index]?.focus();
    };

    const handleChange = (value: string, index: number) => {
        if (!/^\d?$/.test(value)) return;

        const newOtp = [...otp];
        newOtp[index] = value;
        setOtp(newOtp);

        if (value && index < OTP_LENGTH - 1) {
            inputsRef.current[index + 1]?.focus();
        }
    };

    const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>, index: number) => {
        if (e.key === 'Backspace') {
            if (!otp[index] && index > 0) focusIndex(index - 1);
        }

        if (e.key === 'ArrowLeft' && index > 0) focusIndex(index - 1);
        if (e.key === 'ArrowRight' && index < OTP_LENGTH - 1) focusIndex(index + 1);
    };

    const handlePaste = (e: React.ClipboardEvent<HTMLInputElement>) => {
        const text = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, OTP_LENGTH);
        if (!text) return;

        e.preventDefault();

        const newOtp = Array(OTP_LENGTH).fill('');
        for (let i = 0; i < text.length; i++) newOtp[i] = text[i];

        setOtp(newOtp);

        const nextIndex = Math.min(text.length, OTP_LENGTH - 1);
        focusIndex(nextIndex);
    };

    const otpValue = otp.join('');

    useEffect(() => {
        setData('code', otpValue);
    }, [otpValue, setData]);

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('auth.forgot.verify'));
    };

    return (
        <AuthLayout
            title="Ingresa código OTP"
            description="Ingresa el código de 4 dígitos enviado a tu correo. El código es válido por 15 minutos."
        >
            <Head title="Código de verificación" />

            {status && <div className="mb-4 text-center text-sm font-medium text-green-600">{status}</div>}

            <div className="space-y-6">
                <form onSubmit={submit} className="space-y-6">
                    <input type="hidden" name="email" value={email} />
                    <input type="hidden" name="code" value={otpValue} />

                    <div className="flex justify-center gap-3">
                        {otp.map((digit, index) => (
                            <Input
                                key={index}
                                ref={(el) => {
                                    inputsRef.current[index] = el;
                                }}
                                value={digit}
                                onChange={(e) => handleChange(e.target.value, index)}
                                onKeyDown={(e) => handleKeyDown(e, index)}
                                onPaste={handlePaste}
                                maxLength={1}
                                inputMode="numeric"
                                pattern="\d*"
                                autoComplete={index === 0 ? 'one-time-code' : 'off'}
                                autoFocus={index === 0}
                                className="h-12 w-12 rounded-md border bg-background text-center text-lg transition outline-none focus:ring-2 focus:ring-primary"
                            />
                        ))}
                    </div>

                    {errors.code && <div className="text-center text-sm text-destructive">{errors.code}</div>}

                    <div className="my-6 flex items-center justify-start">
                        <Button
                            className="w-full"
                            disabled={processing || otpValue.length !== OTP_LENGTH}
                            data-test="email-password-reset-link-button"
                        >
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Verificar código <ChevronRight className="size-4" />
                        </Button>
                    </div>
                </form>

                <div className="space-x-1 text-center text-sm text-muted-foreground">
                    <span>¿No llegó el código?</span>
                    <TextLink
                        className="text-primary"
                        href={route('auth.forgot.resend')}
                        method="post"
                        as="button"
                        type="button"
                    >
                        Reenviar
                    </TextLink>
                </div>

                <div className="space-x-1 text-center text-sm text-muted-foreground">
                    <span>O, regresa a</span>
                    <TextLink href={route('login')}>Iniciar sesión</TextLink>
                </div>
            </div>
        </AuthLayout>
    );
}
