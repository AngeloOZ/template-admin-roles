import { AlertModal, ToastContainer } from '@/components/alert';
import { Sidebar } from '@/components/sidebar';
import { Breadcrumb, PageHeader } from '@/layouts/dashboard/page-header';
import type React from 'react';

interface DashboardLayoutProps {
    children: React.ReactNode;
    title: string;
    breadcrumbs?: Breadcrumb[];
    paddingContent?: string;
}

export default function DashboardLayout({
    children,
    title,
    breadcrumbs,
    paddingContent = 'px-10 py-8',
}: DashboardLayoutProps) {
    // const { flash } = usePage<SharedData>().props
    // useFlashMessages(flash)

    return (
        <>
            <div className="flex h-screen">
                <Sidebar />
                <main className="flex-1 overflow-auto">
                    <div className="flex h-full flex-col">
                        <PageHeader title={title} breadcrumbs={breadcrumbs} />
                        {/* <div className="h-12 bg-amber-600"></div> */}
                        <div className={`flex-1 overflow-auto bg-neutral-100 ${paddingContent}`}>{children}</div>
                    </div>
                </main>
            </div>
            {/* Componentes globales de alerta */}
            <AlertModal />
            <ToastContainer />
        </>
    );
}
