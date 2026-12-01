export interface Product {
    id: number;
    title: string;
    price: number;
    stock: number;
    image: string;
    created_at: string;
    updated_at: string;
}

export interface CreateProductRequest {
    title: string;
    price: number;
    stock: number;
    image: File | null;
}

export interface DeleteResponse {
    status: boolean;
    message: string;
}