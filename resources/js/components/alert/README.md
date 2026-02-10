# Alert Modal (Global)

Este módulo define el modal global de confirmación y su sistema de configuración.

## Archivos clave

- `AlertModal.tsx`
- `AlertButton.tsx`
- `AlertIcon.tsx`
- `types.ts`
- `AlertModalContext` en `resources/js/contexts/AlertModalContext.tsx`

## Uso básico

Asegura que tu app esté envuelta por el `AlertModalProvider` y luego llama a `openModal`.

```tsx
import { useAlertModal } from '@/contexts/AlertModalContext';
import { Trash2 } from 'lucide-react';

export function DeleteUserButton() {
    const { openModal } = useAlertModal();

    const handleDelete = () => {
        openModal({
            title: 'Eliminar usuario',
            subtitle: 'Esta acción no se puede deshacer',
            description: '¿Estás seguro de que deseas eliminar el usuario?',
            icon: <Trash2 className="h-4 w-4" />,
            buttons: [
                { label: 'Cancelar', variant: 'secondary', onClick: () => {} },
                { label: 'Eliminar', variant: 'primary', onClick: () => {} },
            ],
        });
    };

    return (
        <button type="button" onClick={handleDelete}>
            Eliminar
        </button>
    );
}
```

## Icono vs Imagen

El modal muestra **icono o imagen**, pero nunca ambos:

- Si envías `icon`, se muestra el icono.
- Si no envías `icon`, se usa `imageSrc` o la imagen por defecto.

```tsx
openModal({
    title: '¿Desea continuar?',
    description: 'Se eliminará el envío a continuación.',
    imageSrc: '/images/alert-demo.png',
    imageAlt: 'modal image',
    buttons: [
        { label: 'Cancelar', variant: 'secondary', onClick: () => {} },
        { label: 'Continuar', variant: 'primary', onClick: () => {} },
    ],
});
```

## Configuración disponible

- `title` (string)
- `subtitle` (string, opcional)
- `description` (string)
- `icon` (ReactNode | string, opcional)
- `imageSrc` (string, opcional)
- `imageAlt` (string, opcional)
- `buttons` (array)
- `onClose` (function, opcional)
- `backdropDismiss` (boolean, opcional)
