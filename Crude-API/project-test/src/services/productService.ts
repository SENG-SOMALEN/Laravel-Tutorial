import axios from "axios";
import type { DeleteResponse, Product } from "../types/product";
import type { ApiResponse } from "../types/apiResponse";

const baseUrl = "http://127.0.0.1:8000/api";

const apiClient = {
    /*
    /  ======  GET ALL
    */
    async getAllProduct (): Promise<Product[]> {
        try {
            const response = await axios.get<ApiResponse<Product[]>>(`${baseUrl}/product`);
            
            return response.data.data;

        } catch (error) {

            console.error(error);

            throw error;
        }
    },
    /*
    /  ======  GET BY ID
    */
    async getProductById (id: number): Promise<Product> {
        try {
            const response = await axios.get<ApiResponse<Product>>(`${baseUrl}/product/${id}`)
            
            return response.data.data;

        } catch (error) {
            console.error(error);

            throw error;
        }
    },
    /*
    /  ======  CREATE
    */
    async createProduct (data: FormData): Promise<Product> {
        try {
            const response = await axios.post<ApiResponse<Product>>(`${baseUrl}/product`, data);

            return response.data.data;
        } catch(error) {
            console.error(error);
            
            throw error;
        }
    },
    /*
    /  ======  UPDATE
    */
    async updateProduct (id: number, data: FormData): Promise<Product> {
        try {
            const response = await axios.post<ApiResponse<Product>>(`${baseUrl}/product/update/${id}`, data);

            return response.data.data;
        } catch (error) {
            
            console.error(error);

            throw error;
            
        }
    },
    /*
    /  ======  DELETE
    */
    async deleteProduct (id: number): Promise<DeleteResponse> {
        try {
            const response = await axios.delete<ApiResponse<DeleteResponse>>(`${baseUrl}/product/delete/${id}`);

            return response.data.data;

        } catch (error) {
            console.error(error);
            
            throw error;
        }
    }
}

export default apiClient;