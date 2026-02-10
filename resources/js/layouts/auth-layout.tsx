import AuthLayoutTemplate from '@/layouts/auth/auth-simple-layout';

export default function AuthLayout({
    children,
    title,
    description,
    subtitle,
    ...props
}: {
    children: React.ReactNode;
    title: string;
    description?: string;
    subtitle?: string;
}) {
    return (
        <AuthLayoutTemplate title={title} description={description} subtitle={subtitle} {...props}>
            {children}
        </AuthLayoutTemplate>
    );
}
