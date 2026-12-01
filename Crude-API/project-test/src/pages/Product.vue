<script setup lang="ts">
    import Swal from "sweetalert2";
    import { onMounted, ref } from 'vue';
    import apiClient from '../services/productService';
    import type { Product } from '../types/product';

    const deleteProduct = async (id: number) => {
        const result = await Swal.fire({
            title: "Delete Product?",
            text: "You won't be able to recover this product!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel"
        });

        if (!result.isConfirmed) {
            return;
        }

        try {

            await apiClient.deleteProduct(id);

            await Swal.fire({
                icon: "success",
                title: "Deleted",
                text: "Product deleted successfully!"
            });

            // Reload Product List
            await fetchProducts();

        } catch (error) {
          
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Delete failed!"
            });

          console.error(error);
        }
    }

    const products = ref<Product[]>([]);

    const fetchProducts = async () =>  {
        try {
            const res = await apiClient.getAllProduct();

            products.value = res;

        } catch (error) {
            console.error(error);
        
        }
    }

    const formData = (data: string) => {
        return new Date(data).toLocaleString();
    }

    onMounted(()=>{
        fetchProducts();
    });
</script>

<template>
  <div class="max-w-7xl mx-auto p-6 bg-white rounded-xl shadow-sm border border-slate-200">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
      <div>
        <h1 class="text-2xl font-bold text-slate-800">Products Directory</h1>
        <p class="text-sm text-slate-500 mt-1">Manage and monitor your store inventory</p>
      </div>
      
      <!-- Quick Action / Search bar container -->
      <div class="flex items-center gap-3">
        <router-link :to="`/products/add`">
          <button 
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors shadow-sm"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Product
          </button>
        </router-link>
      </div>
    </div>

    <!-- Table Container -->
    <div class="mt-6 overflow-x-auto rounded-lg border border-slate-200">
      <table class="w-full text-left text-sm text-slate-600">
        <!-- Table Head -->
        <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200">
          <tr>
            <th scope="col" class="px-6 py-4">ID</th>
            <th scope="col" class="px-6 py-4">Product</th>
            <th scope="col" class="px-6 py-4">Price</th>
            <th scope="col" class="px-6 py-4">Stock</th>
            <th scope="col" class="px-6 py-4">Created</th>
            <th scope="col" class="px-6 py-4">Updated</th>
            <th scope="col" class="px-6 py-4 text-right">Actions</th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="divide-y divide-slate-200 bg-white">
          <tr 
            v-for="product in products" 
            :key="product.id"
            class="hover:bg-slate-50/80 transition-colors"
          >
            <!-- ID -->
            <td class="px-6 py-4 font-medium text-slate-400">
              #{{ product.id }}
            </td>

            <!-- Image & Product Name -->
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="h-12 w-12 flex-shrink-0 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                  <img 
                    :src="`http://127.0.0.1:8000/storage/${product.image}`" 
                    :alt="product.title" 
                    class="h-full w-full object-cover"
                  >
                </div>
                <span class="font-semibold text-slate-800 line-clamp-1">{{ product.title }}</span>
              </div>
            </td>

            <!-- Price -->
            <td class="px-6 py-4 font-semibold text-slate-700">
              ${{ Number(product.price).toFixed(2) }}
            </td>

            <!-- Stock (With Conditional Badge Styling) -->
            <td class="px-6 py-4">
              <span 
                :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  product.stock > 10 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                  product.stock > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                  'bg-rose-50 text-rose-700 border border-rose-200'
                ]"
              >
                {{ product.stock > 0 ? `${product.stock} in stock` : 'Out of Stock' }}
              </span>
            </td>

            <!-- Created At -->
            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
              {{ formData(product.created_at) }}
            </td>

            <!-- Updated At -->
            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
              {{ formData(product.updated_at) }}
            </td>

            <!-- Action Buttons (View, Edit, Delete) -->
            <td class="px-6 py-4 text-right whitespace-nowrap">
              <div class="flex items-center justify-end gap-2">
                <!-- View -->
                <router-link :to="`/products/${product.id}`">
                  <button 
                    class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-slate-100 rounded-md transition-colors"
                    title="View Product"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                  </button>
                </router-link>

                <!-- Edit -->
                <router-link :to="`/products/edit/${product.id}`">
                  <button 
                    class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-slate-100 rounded-md transition-colors"
                    title="Edit Product"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </button>
                </router-link>

                <!-- Delete -->
                <button 
                  @click="deleteProduct(product.id)"
                  class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-slate-100 rounded-md transition-colors"
                  title="Delete Product"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </div>
            </td>
          </tr>

          <!-- Empty State -->
          <tr v-if="!products || products.length === 0">
            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
              No products available.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>