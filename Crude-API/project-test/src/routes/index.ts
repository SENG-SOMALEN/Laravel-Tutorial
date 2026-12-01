import { createRouter, createWebHistory } from "vue-router";

import Product from "../pages/Product.vue";
import DetailProduct from "../pages/DetailProduct.vue";
import Addproduct from "../pages/Addproduct.vue";
import Editproduct from "../pages/Editproduct.vue";

const routes = [
    {
        path: '/',
        redirect: '/products'
    },
    {
        path: '/products',
        name: 'products',
        component: Product
    },
    {
        path: '/products/:id',
        name: 'detailProduct',
        component: DetailProduct
    },
    {
        path: '/products/add',
        name: 'addProduct',
        component: Addproduct
    },
    {
        path: '/products/edit/:id',
        name: 'editProduct',
        component: Editproduct
    }
];
const router = createRouter({
    history: createWebHistory(),
    routes
});
export default router;