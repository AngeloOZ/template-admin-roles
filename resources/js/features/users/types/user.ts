export interface User {
    id: number;
    fullName?: string;
    firstName: string;
    lastName: string;
    email: string;
    userType: string;
    phone: string;
    documentType: string;
    documentNumber: string;
    profilePhotoUrl: string | null;
    status: 'active' | 'inactive';
    emailVerifiedAt: string | null;
    createdAt: string;
    updatedAt: string;
    deletedAt: string | null;
    role?: Role;
}

export interface Role {
    id: number;
    name: string;
    displayName: string;
    createdAt: string;
    updatedAt: string;
}

export interface CreateUserFormData {
    firstName: string;
    lastName: string;
    email: string;
    password: string;
    passwordConfirmation: string;
    userType: string;
    rol: string;
    phone: string;
    documentType: string;
    documentNumber: string;
    profilePhotoUrl: string | null;
    status: 'active' | 'inactive';
}
