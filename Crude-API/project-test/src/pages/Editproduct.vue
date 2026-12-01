<script setup lang="ts">
    import { useRoute, useRouter } from 'vue-router';
    import apiClient from '../services/productService';
    import { onMounted, ref } from 'vue';
    import type { CreateProductRequest } from '../types/product';

    const route = useRoute();
    const router = useRouter();
    const imagePreview = ref("");
    
    const formData = ref<CreateProductRequest>({
        title: '',
        price: 0,
        stock: 0,
        image: null,
    });

    const fetchProduct = async () => {
        try {
            const id = Number(route.params.id);

            const product = await apiClient.getProductById(id)

            formData.value = {
                title: product.title,
                price: Number(product.price),
                stock: Number(product.stock),
                image: null
            };

            imagePreview.value = `http://127.0.0.1:8000/storage/${product.image}`;

        } catch (err) {
            console.log(err);
            
        }
    };

    const updateProduct = async () => {
        try {
            const id = Number(route.params.id);

            const data = new FormData();

            data.append("title", formData.value.title);
            data.append("price", String(formData.value.price));
            data.append("stock", String(formData.value.stock));

            if (formData.value.image) {

                data.append("image", formData.value.image)
            }

            await apiClient.updateProduct(id, data);

            alert("✅ Product update successfully!");

            router.push("/products");

        } catch (err) {
            console.error(err);
            
            alert("❌ Create Product Failed!");
        }
    }

    const handleImage = (event: Event) => {
        const input = event.target as HTMLInputElement;

        if (!input.files?.length) return;

        const file = input.files[0];

        formData.value.image = file;

        imagePreview.value = URL.createObjectURL(file);
    };

    onMounted(()=> {
        fetchProduct();
    });

</script>

<template>
  <div class="max-w-2xl mx-auto my-8 p-6 bg-white rounded-xl shadow-md border border-gray-100">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Edit Product</h1>
      <p class="text-sm text-gray-500 mt-1">....</p>
    </div>

    <form @submit.prevent="updateProduct" class="space-y-5">
      <!-- Product Name -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          Product Name <span class="text-red-500">*</span>
        </label>
        <input 
          v-model="formData.title" 
          type="text" 
          placeholder="e.g. Wireless Noise-Canceling Headphones"
          required
          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm text-gray-800 placeholder-gray-400"
        >
      </div>

      <!-- Price & Stock Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Price -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Price ($) <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">$</span>
            <input 
              v-model.number="formData.price" 
              type="number" 
              step="0.01"
              min="0"
              placeholder="0.00"
              required
              class="w-full pl-8 pr-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm text-gray-800 placeholder-gray-400"
            >
          </div>
        </div>

        <!-- Stock -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Stock Quantity <span class="text-red-500">*</span>
          </label>
          <input 
            v-model.number="formData.stock" 
            type="number" 
            min="0"
            placeholder="0"
            required
            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm text-gray-800 placeholder-gray-400"
          >
        </div>
      </div>

      <!-- Image Upload Area -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          Product Image
        </label>
        
        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-400 transition bg-gray-50/50">
          <div class="space-y-2 text-center">
            
            <!-- Image Preview or Placeholder Icon -->
            <div v-if="imagePreview" class="relative inline-block">
              <img :src="imagePreview" alt="Product Preview" class="max-h-40 rounded-lg shadow-sm object-cover mx-auto border border-gray-200">
            </div>
            <div v-else class="text-gray-400">
              <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20L28 8z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M28 8v12h12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </div>

            <!-- Upload Controls -->
            <div class="flex text-sm text-gray-600 justify-center">
              <label class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none px-2 py-1 border border-gray-200 shadow-sm">
                <span>{{ imagePreview ? 'Change Image' : 'Upload a file' }}</span>
                <input type="file" accept="image/*" @change="handleImage" class="sr-only">
              </label>
            </div>
            <p class="text-xs text-gray-500">PNG, JPG, WEBP up to 5MB</p>
          </div>
        </div>
      </div>

      <!-- Submit Action -->
      <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
        <button 
          type="button" 
          @click="router.back()"
          class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
        >
          Cancel
        </button>
        <button 
          type="submit" 
          class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium shadow-sm transition active:scale-[0.98]"
        >
          Save Product
        </button>
      </div>
    </form>
  </div>
</template>