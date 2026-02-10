/**
 * Componentes de iconos SVG personalizados
 *
 * Para iconos específicos del Figma que no existan en Lucide React,
 * agrégalos aquí como componentes SVG.
 *
 * Ejemplo de uso en icon-mapper.tsx:
 *
 * import { CustomIconName } from './custom-icons'
 *
 * export const iconMap = {
 *   ...
 *   'custom-icon': CustomIconName,
 * }
 */

import type { SVGProps } from 'react';

/**
 * Ejemplo: Icono custom de Vuesax o Figma
 * Reemplaza el path con el SVG real del Figma
 */
export function VuesaxIcon(props: SVGProps<SVGSVGElement>) {
    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinecap="round"
            strokeLinejoin="round"
            {...props}
        >
            {/* Reemplaza este path con el contenido real del SVG */}
            <path d="M12 2L2 7l10 5 10-5-10-5z" />
            <path d="M2 17l10 5 10-5" />
            <path d="M2 12l10 5 10-5" />
        </svg>
    );
}

/**
 * Agrega más iconos custom aquí siguiendo el mismo patrón
 */
export function AnotherCustomIcon(props: SVGProps<SVGSVGElement>) {
    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinecap="round"
            strokeLinejoin="round"
            {...props}
        >
            {/* SVG path aquí */}
        </svg>
    );
}
