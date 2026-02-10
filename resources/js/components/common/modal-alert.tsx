import * as Dialog from '@radix-ui/react-dialog';
import { PackageX, X } from 'lucide-react';

type ConfirmModalProps = {
    open: boolean;
    onOpenChange: (open: boolean) => void;

    title?: string;
    description?: string;

    cancelText?: string;
    confirmText?: string;

    loading?: boolean;
    onConfirm: () => Promise<void> | void;
};

export function ModalAlert({
    open,
    onOpenChange,
    title = 'Title',
    description = 'Subtitle',
    cancelText = 'Cancelar',
    confirmText = 'Continuar',
    loading = false,
    onConfirm,
}: ConfirmModalProps) {
    const handleCancel = () => onOpenChange(false);

    const handleConfirm = async () => {
        await onConfirm();
        onOpenChange(false);
    };

    return (
        <Dialog.Root open={open} onOpenChange={onOpenChange}>
            <Dialog.Portal>
                <Dialog.Overlay className="fixed inset-0 z-50 bg-black/30" />

                <Dialog.Content className="fixed top-1/2 left-1/2 z-50 w-[92vw] max-w-md -translate-x-1/2 -translate-y-1/2 rounded-2xl border bg-white shadow-lg">
                    {/* header */}
                    <div className="relative px-6 pt-6 pb-4 text-center">
                        <div className="mx-auto mb-3 grid h-10 w-10 place-items-center rounded-full bg-orange-50 text-orange-600">
                            <PackageX className="h-5 w-5" />
                        </div>

                        <Dialog.Title className="text-base font-semibold text-foreground">{title}</Dialog.Title>

                        <Dialog.Description className="mt-1 text-sm text-muted-foreground">
                            {description}
                        </Dialog.Description>

                        <Dialog.Close asChild>
                            <button
                                type="button"
                                className="absolute top-4 right-4 grid h-8 w-8 place-items-center rounded-full hover:bg-muted/40"
                                aria-label="Cerrar"
                            >
                                <X className="h-4 w-4 text-muted-foreground" />
                            </button>
                        </Dialog.Close>
                    </div>

                    <div className="h-px w-full bg-border" />

                    {/* footer */}
                    <div className="flex gap-3 px-6 py-4">
                        <button
                            type="button"
                            onClick={handleCancel}
                            disabled={loading}
                            className="h-11 flex-1 rounded-full bg-orange-50 px-4 text-sm font-medium text-orange-600 hover:bg-orange-100 disabled:opacity-60"
                        >
                            {cancelText}
                        </button>

                        <button
                            type="button"
                            onClick={handleConfirm}
                            disabled={loading}
                            className="h-11 flex-1 rounded-full bg-orange-500 px-4 text-sm font-medium text-white hover:bg-orange-600 disabled:opacity-60"
                        >
                            {loading ? 'Procesando...' : confirmText}
                        </button>
                    </div>
                </Dialog.Content>
            </Dialog.Portal>
        </Dialog.Root>
    );
}
