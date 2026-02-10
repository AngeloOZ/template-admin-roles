# 📦 AlertModal - Guía de Uso Completa

Componente de modal de confirmación global reutilizable para tu aplicación Inertia + React.

---

## 🚀 Quick Start

### 1. Asegúrate de que tu App esté envuelta con el Provider

En tu archivo principal (ej: `resources/js/app.tsx`):

```tsx
import { AlertModalProvider } from '@/contexts/AlertModalContext';
import { AlertModal } from '@/components/alert';

export default function App() {
    return (
        <AlertModalProvider>
            {/* Tu contenido */}
            <AlertModal /> {/* Aquí va el componente modal */}
        </AlertModalProvider>
    );
}
```

### 2. Usa en tu componente

```tsx
import { useAlertModal } from '@/contexts/AlertModalContext';
import { Trash2 } from 'lucide-react';

export function DeleteButton() {
    const { openModal } = useAlertModal();

    const handleDelete = () => {
        openModal({
            title: 'Eliminar usuario',
            description: '¿Estás seguro? Esta acción no se puede deshacer.',
            icon: <Trash2 className="h-4 w-4" />,
            buttons: [
                {
                    label: 'Cancelar',
                    variant: 'secondary',
                    onClick: () => console.log('Cancelado'),
                },
                {
                    label: 'Eliminar',
                    variant: 'primary',
                    onClick: () => console.log('Eliminado'),
                },
            ],
        });
    };

    return <button onClick={handleDelete}>Eliminar</button>;
}
```

---

## 📋 Configuración Completa

### Propiedades de `AlertConfig`

```typescript
interface AlertConfig {
    // Requerido
    title: string; // Título principal
    description: string; // Descripción del modal

    // Opcional
    subtitle?: string; // Subtítulo (aparece debajo del título)
    icon?: ReactNode | string; // Icono (lucide-react o SVG string)
    imageSrc?: string; // URL de imagen (si no hay icono)
    imageAlt?: string; // Texto alternativo de la imagen
    buttons: AlertButton[]; // Array de botones
    onClose?: () => void; // Callback al cerrar
    backdropDismiss?: boolean; // Permitir cerrar clickeando fondo (default: true)
}
```

### Propiedades de `AlertButton`

```typescript
interface AlertButton {
    label: string; // Texto del botón
    onClick: () => void; // Función al clickear
    variant?: 'primary' | 'secondary'; // Estilo (default: 'primary')
    isLoading?: boolean; // Mostrar estado de carga
}
```

---

## 📚 Ejemplos de Uso

### Ejemplo 1: Modal Simple de Confirmación

```tsx
const { openModal } = useAlertModal();

openModal({
    title: '¿Continuar?',
    description: 'Se procesará el envío inmediatamente.',
    buttons: [
        { label: 'Cancelar', variant: 'secondary', onClick: () => {} },
        {
            label: 'Confirmar',
            variant: 'primary',
            onClick: () => handleSubmit(),
        },
    ],
});
```

### Ejemplo 2: Modal con Icono (Lucide React)

```tsx
import { AlertCircle, CheckCircle, Trash2, LogOut } from 'lucide-react';

// Modal de error
openModal({
    title: 'Error en la operación',
    subtitle: 'Algo salió mal',
    description: 'No pudimos procesar tu solicitud. Intenta nuevamente.',
    icon: <AlertCircle className="h-4 w-4" />,
    buttons: [
        {
            label: 'Reintentar',
            variant: 'primary',
            onClick: () => handleRetry(),
        },
    ],
});

// Modal de éxito
openModal({
    title: 'Listo!',
    subtitle: 'Operación completada',
    description: 'El cambio se guardó correctamente.',
    icon: <CheckCircle className="h-4 w-4" />,
    buttons: [{ label: 'Cerrar', variant: 'primary', onClick: () => {} }],
});

// Modal de eliminar
openModal({
    title: 'Eliminar elemento',
    subtitle: 'Esta acción no se puede deshacer',
    description: '¿Estás seguro de que deseas eliminar este elemento?',
    icon: <Trash2 className="h-4 w-4" />,
    buttons: [
        { label: 'Cancelar', variant: 'secondary', onClick: () => {} },
        {
            label: 'Eliminar',
            variant: 'primary',
            onClick: () => handleDelete(),
        },
    ],
});

// Modal de logout
openModal({
    title: 'Cerrar sesión',
    subtitle: 'Confirma tu acción',
    description: '¿Deseas cerrar tu sesión actual?',
    icon: <LogOut className="h-4 w-4" />,
    buttons: [
        { label: 'Seguir en sesión', variant: 'secondary', onClick: () => {} },
        {
            label: 'Cerrar sesión',
            variant: 'primary',
            onClick: () => handleLogout(),
        },
    ],
});
```

### Ejemplo 3: Modal con Imagen

```tsx
openModal({
    title: '¡Bienvenido!',
    subtitle: 'Tu perfil está actualizado',
    description: 'Tu información se guardó correctamente.',
    imageSrc: 'https://example.com/success-image.png',
    imageAlt: 'Success illustration',
    buttons: [{ label: 'Continuar', variant: 'primary', onClick: () => {} }],
});
```

### Ejemplo 4: Modal con Callback al Cerrar

```tsx
openModal({
    title: 'Cambios guardados',
    description: 'Tu perfil fue actualizado correctamente.',
    icon: <CheckCircle className="h-4 w-4" />,
    onClose: () => console.log('Modal cerrado'), // Se ejecuta al cerrar
    buttons: [{ label: 'Cerrar', variant: 'primary', onClick: () => {} }],
});
```

### Ejemplo 5: Modal con Estado de Carga

```tsx
const [isLoading, setIsLoading] = useState(false);

const handleDelete = async () => {
    setIsLoading(true);
    try {
        await api.delete('/item/123');
        openModal({
            title: 'Eliminado',
            description: 'El elemento fue eliminado exitosamente.',
            icon: <CheckCircle className="h-4 w-4" />,
            buttons: [{ label: 'OK', variant: 'primary', onClick: () => {} }],
        });
    } catch (error) {
        openModal({
            title: 'Error',
            description: 'No pudimos eliminar el elemento.',
            icon: <AlertCircle className="h-4 w-4" />,
            buttons: [
                {
                    label: 'Reintentar',
                    variant: 'primary',
                    onClick: handleDelete,
                },
            ],
        });
    } finally {
        setIsLoading(false);
    }
};

openModal({
    title: '¿Eliminar?',
    description: 'Esta acción no se puede deshacer.',
    icon: <Trash2 className="h-4 w-4" />,
    buttons: [
        { label: 'Cancelar', variant: 'secondary', onClick: () => {} },
        {
            label: 'Eliminar',
            variant: 'primary',
            onClick: handleDelete,
            isLoading,
        },
    ],
});
```

### Ejemplo 6: Modal sin Backdrop Dismiss

```tsx
openModal({
    title: 'Confirmación importante',
    subtitle: 'Debes responder',
    description: 'Esta acción requiere tu confirmación explícita.',
    icon: <AlertCircle className="h-4 w-4" />,
    backdropDismiss: false, // Usuario DEBE clickear un botón
    buttons: [
        { label: 'No, cancelar', variant: 'secondary', onClick: () => {} },
        { label: 'Sí, continuar', variant: 'primary', onClick: () => {} },
    ],
});
```

---

## 🎨 Variantes de Botones

### Primary (Relleno Naranja)

```tsx
{ label: 'Continuar', variant: 'primary', onClick: () => {} }
// Diseño: Fondo naranja, texto blanco, hover más oscuro
```

### Secondary (Contorno Naranja)

```tsx
{ label: 'Cancelar', variant: 'secondary', onClick: () => {} }
// Diseño: Fondo naranja claro, texto naranja, hover más intenso
```

---

## 💡 Casos de Uso Comunes

### Eliminación de Recurso

```tsx
import { Trash2 } from 'lucide-react';

const deleteShipment = () => {
    openModal({
        title: 'Eliminar envío',
        subtitle: 'Acción permanente',
        description: `¿Deseas eliminar el envío #${shipmentId}? Esta acción no se puede deshacer.`,
        icon: <Trash2 className="h-4 w-4" />,
        buttons: [
            { label: 'Cancelar', variant: 'secondary', onClick: () => {} },
            {
                label: 'Eliminar',
                variant: 'primary',
                onClick: async () => {
                    await api.delete(`/shipments/${shipmentId}`);
                    router.reload();
                },
            },
        ],
    });
};
```

### Confirmación de Envío

```tsx
import { Send } from 'lucide-react';

const submitForm = () => {
    openModal({
        title: 'Enviar solicitud',
        subtitle: 'Confirma antes de continuar',
        description: 'Verifica que todos los datos sean correctos antes de enviar.',
        icon: <Send className="h-4 w-4" />,
        buttons: [
            { label: 'Revisar', variant: 'secondary', onClick: () => {} },
            { label: 'Enviar', variant: 'primary', onClick: handleSubmit },
        ],
    });
};
```

### Mensaje de Éxito

```tsx
import { CheckCircle } from 'lucide-react';

const showSuccess = (message: string) => {
    openModal({
        title: '¡Éxito!',
        subtitle: 'Operación completada',
        description: message,
        icon: <CheckCircle className="h-4 w-4" />,
        buttons: [{ label: 'Cerrar', variant: 'primary', onClick: () => {} }],
    });
};
```

### Mensaje de Error

```tsx
import { AlertCircle } from 'lucide-react';

const showError = (errorMessage: string) => {
    openModal({
        title: 'Error',
        subtitle: 'Algo salió mal',
        description: errorMessage,
        icon: <AlertCircle className="h-4 w-4" />,
        buttons: [{ label: 'Reintentar', variant: 'primary', onClick: () => {} }],
    });
};
```

---

## 🔧 Personalizaciones

### Cambiar Estilos

Los estilos están en `AlertModal.tsx` y `AlertButton.tsx`. Puedes modificar:

- **Color principal**: Cambiar `orange-500`, `orange-600`, `orange-50` a otros colores
- **Border radius**: Modificar `rounded-2xl`, `rounded-full`
- **Tamaño**: Ajustar `max-w-md`, `p-6`
- **Sombra**: Editar `shadow-[...]`

### Agregar Más Variantes de Botones

En `AlertButton.tsx`, puedes agregar nuevas variantes:

```tsx
variant === 'danger'
    ? 'bg-red-500 text-white hover:bg-red-600'
    : variant === 'success'
      ? 'bg-green-500 text-white hover:bg-green-600'
      : '...';
```

---

## ⚙️ Props Avanzadas

### Icono vs Imagen

El modal muestra **icono O imagen**, pero nunca ambos:

```tsx
// Opción 1: Usar icono (prioritario)
openModal({
    title: 'Título',
    description: 'Descripción',
    icon: <CheckCircle />, // ✅ Se muestra este
    imageSrc: 'url...', // ❌ Se ignora
});

// Opción 2: Usar imagen (si no hay icono)
openModal({
    title: 'Título',
    description: 'Descripción',
    imageSrc: 'https://example.com/image.png', // ✅ Se muestra
});

// Opción 3: Sin nada (usa imagen por defecto)
openModal({
    title: 'Título',
    description: 'Descripción',
    // ✅ Usa imagen por defecto de Unsplash
});
```

---

## 🎯 Hook Principal: `useAlertModal`

```tsx
const { openModal, closeModal, isOpen, config } = useAlertModal();

// openModal(config)  → Abre el modal con configuración
// closeModal()       → Cierra el modal
// isOpen             → Boolean indicando si está abierto
// config             → Configuración actual del modal
```

---

## 📱 Responsive Design

El modal es completamente responsive:

- En móvil: `w-[92%]` (usa el 92% del ancho disponible)
- En desktop: `max-w-md` (máximo 448px)
- Se centra automáticamente en la pantalla

---

## ♿ Accesibilidad

El componente incluye:

- `role="dialog"` y `aria-modal="true"` en el contenedor
- `aria-labelledby` en el título
- `aria-describedby` en la descripción
- Tecla `Escape` para cerrar (si `backdropDismiss` es true)
- Focus management automático

---

## 🐛 Troubleshooting

### El modal no aparece

- ✅ Verifica que `AlertModalProvider` envuelve tu app
- ✅ Verifica que `<AlertModal />` está en el árbol de componentes
- ✅ Revisa la consola para errores de contexto

### El icono no se muestra

- ✅ Si pasas `imageSrc`, el icono será ignorado
- ✅ Verifica que el icono es un ReactNode válido
- ✅ Intenta pasar el icono dentro de `<div>`: `icon: <div><YourIcon /></div>`

### Los botones no responden

- ✅ Verifica que `onClick` es una función válida
- ✅ Asegúrate de que `openModal` es destructurado correctamente
- ✅ Revisa que no hay errores en la consola

---

## 📖 Archivos Relacionados

```
resources/js/
├── components/alert/
│   ├── AlertModal.tsx          # Componente principal
│   ├── AlertButton.tsx          # Botón reutilizable
│   ├── AlertIcon.tsx            # Renderizador de iconos
│   ├── ToastContainer.tsx       # Sistema de toasts
│   ├── types.ts                 # Tipos TypeScript
│   └── index.ts                 # Exports
└── contexts/
    └── AlertModalContext.tsx    # Context y Hook useAlertModal
```

---

## ✅ Checklist de Implementación

- [ ] Envuelvo la app con `AlertModalProvider`
- [ ] Coloco `<AlertModal />` en el layout
- [ ] Importo `useAlertModal` en mis componentes
- [ ] Llamo a `openModal()` con config válida
- [ ] Defino callbacks en los botones
- [ ] Pruebo con icono y sin icono
- [ ] Pruebo en móvil y desktop
- [ ] Verifico accesibilidad (tabbing, Escape)

---

## 💬 Preguntas Frecuentes

**P: ¿Es correcta la forma de llamar funciones mediante callback?**
R: Sí, es correcta. Aquí están todas las formas disponibles:

### ✅ Forma 1: Función Inline Simple (Recomendada)

```tsx
buttons: [
    {
        label: 'Eliminar',
        onClick: () => handleDelete(), // ✅ Más legible
    },
];
```

### ✅ Forma 2: Sin Paréntesis (Si no hay argumentos)

```tsx
buttons: [
    {
        label: 'Eliminar',
        onClick: handleDelete, // ✅ También válido
    },
];
```

### ✅ Forma 3: Con Async/Await

```tsx
buttons: [
    {
        label: 'Eliminar',
        onClick: async () => {
            try {
                await api.delete(`/items/${itemId}`);
                showSuccess('Eliminado');
            } catch (error) {
                showError(error.message);
            }
        },
    },
];
```

### ✅ Forma 4: Con Closure (Datos contextuales)

```tsx
const itemId = 123;
const itemName = 'Producto A';

openModal({
    buttons: [
        {
            label: 'Eliminar',
            onClick: () => handleDelete(itemId, itemName), // Acceso a variables del scope
        },
    ],
});
```

### ✅ Forma 5: Función Separada (Para lógica compleja)

```tsx
const handleDelete = async () => {
    const result = await api.delete(`/items/${itemId}`);
    if (result.success) {
        openModal({
            title: '¡Listo!',
            description: 'Se eliminó correctamente',
            buttons: [{ label: 'OK', onClick: () => router.reload() }],
        });
    }
};

openModal({
    title: '¿Eliminar?',
    buttons: [
        { label: 'Cancelar', onClick: () => {} },
        { label: 'Eliminar', onClick: handleDelete },
    ],
});
```

### ✅ Forma 6: Con Estado y Validación

```tsx
const [isLoading, setIsLoading] = useState(false);

const handleSubmit = async () => {
    if (!isValid()) {
        showError('Datos inválidos');
        return;
    }

    setIsLoading(true);
    try {
        await api.post('/submit', data);
        showSuccess('Enviado');
    } finally {
        setIsLoading(false);
    }
};

openModal({
    buttons: [
        { label: 'Cancelar', onClick: () => {} },
        { label: 'Enviar', onClick: handleSubmit, isLoading },
    ],
});
```

### 📊 Comparativa de Métodos

| Método               | Uso                      | Ejemplo                         |
| -------------------- | ------------------------ | ------------------------------- |
| **Inline simple**    | Acciones rápidas         | `onClick: () => handleDelete()` |
| **Sin paréntesis**   | Sin argumentos           | `onClick: handleDelete`         |
| **Async/Await**      | Operaciones asincrónicas | `onClick: async () => { ... }`  |
| **Closure**          | Pasar datos contextuales | `onClick: () => delete(itemId)` |
| **Función separada** | Lógica compleja          | Define función y pásala         |
| **Con estado**       | Manejar loading          | Usa `useState` + callback       |

### 🎯 Recomendación por Caso

```tsx
// ✅ Caso 1: Acción simple
onClick: () => closeModal();

// ✅ Caso 2: Llamar función simple
onClick: () => handleDelete();

// ✅ Caso 3: Pasar parámetros
const userId = 123;
onClick: () => deleteUser(userId);

// ✅ Caso 4: Operación asincrónica
onClick: async () => {
    await api.delete('/item');
    refresh();
};

// ✅ Caso 5: Lógica compleja
const handleComplexAction = () => {
    if (condition) {
        doSomething();
    } else {
        doSomethingElse();
    }
};
onClick: handleComplexAction;

// ✅ Caso 6: Con feedback visual
const [loading, setLoading] = useState(false);
onClick: async () => {
    setLoading(true);
    try {
        await action();
    } finally {
        setLoading(false);
    }
};
isLoading: loading;
```

---

**P: ¿Puedo usar el modal sin context?**
R: No, necesitas `AlertModalProvider` porque usa React Context.

**P: ¿Puedo tener múltiples modales abiertos?**
R: No, solo uno a la vez. Es un modal "global" singleton.

**P: ¿Cómo paso datos a los callbacks?**
R: Usa closure o variables en el scope:

```tsx
const userId = 123;
openModal({
    buttons: [
        {
            onClick: () => deleteUser(userId), // userId está disponible
        },
    ],
});
```

**P: ¿Puedo customizar los colores?**
R: Sí, edita los valores Tailwind en `AlertModal.tsx` y `AlertButton.tsx`.

---

¡Listo! Ya estás preparado para usar `AlertModal` en tu aplicación. 🎉
