<script setup lang="ts">
    import { onMounted, ref } from 'vue';
    import { useRoute, useRouter } from 'vue-router';
    import apiClient from '../services/productService';
    import type { Product } from '../types/product';

    const route = useRoute();
    const product = ref<Product|null>(null);
    const router = useRouter();

    const fetchProduct = async () => {
        try {
            const id = Number(route.params.id);

            product.value = await apiClient.getProductById(id);
        } catch (error) {

            console.log(error);
            
        }
    };

    onMounted(()=> {
        fetchProduct();
    });
    
    
</script>

<template>
    <h1>Product Detail</h1>
    <button type="button" @click="router.back()"> ← back</button>
    <div v-if="product">
        <div>
            <img :src="`http://127.0.0.1:8000/storage/${product.image}`" :alt="product.title" width="150">
        </div>
        <h1>{{ product.title }}</h1>
        <span>{{ product.id }}</span>
        <span>{{ product.price }}</span>
        <span>{{ product.stock }}</span>
    </div>
</template>