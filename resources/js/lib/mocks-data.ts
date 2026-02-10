import { PaymentMethod } from '@/features/billing/types';
import { OptionSelect } from '@/types/form';

export const provinces: OptionSelect[] = [
    { id: 'pichincha', label: 'Pichincha' },
    { id: 'guayas', label: 'Guayas' },
    { id: 'azuay', label: 'Azuay' },
    { id: 'manabi', label: 'Manabí' },
];

export const cantons: OptionSelect[] = [
    { id: 'quito', label: 'Quito' },
    { id: 'ruminahui', label: 'Rumiñahui' },
    { id: 'mejia', label: 'Mejía' },
    { id: 'pedro_vicente_maldonado', label: 'Pedro Vicente Maldonado' },
    { id: 'san_miguel_de_los_bancos', label: 'San Miguel de los Bancos' },
    { id: 'puerto_quito', label: 'Puerto Quito' },
];

export const parishes: OptionSelect[] = [
    { id: 'la_mariscal', label: 'La Mariscal' },
    { id: 'belisario_quevedo', label: 'Belisario Quevedo' },
    { id: 'itchimbia', label: 'Itchimbía' },
    { id: 'centro_historico', label: 'Centro Histórico' },
    { id: 'carcelen', label: 'Carcelén' },
    { id: 'calderon', label: 'Calderón' },
];

export const paymentMethodsMock: PaymentMethod[] = [
    {
        id: 1,
        method: 'Efectivo',
        name: 'Pago contraentrega físico',
        active: true,
    },
    {
        id: 2,
        method: 'Transferencia bancaria',
        name: 'Transferencia directa a cuenta',
        active: true,
    },
    {
        id: 3,
        method: 'Tarjeta de crédito',
        name: 'Pago con tarjeta Visa / Mastercard',
        active: true,
    },
    {
        id: 4,
        method: 'Tarjeta de débito',
        name: 'Pago inmediato con débito bancario',
        active: true,
    },
    {
        id: 5,
        method: 'Pago móvil',
        name: 'Pago mediante billetera digital',
        active: false,
    },
    {
        id: 6,
        method: 'Financiamiento',
        name: 'Pago diferido con crédito aprobado',
        active: true,
    },
    {
        id: 7,
        method: 'Cheque',
        name: 'Pago mediante cheque certificado',
        active: false,
    },
];
