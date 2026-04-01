<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    product: Object
});
</script>

<template>
    <Head :title="`Product - ${product.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="mb-6">
                            <Link :href="route('products.index')" 
                                  class="text-blue-600 hover:text-blue-800">
                                ← Back to Products
                            </Link>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Product Information</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Name:</span>
                                        <span class="ml-2 text-gray-900">{{ product.name }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">SKU:</span>
                                        <span class="ml-2 text-gray-900">{{ product.sku }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Category:</span>
                                        <span class="ml-2 text-gray-900">{{ product.category }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Brand:</span>
                                        <span class="ml-2 text-gray-900">{{ product.brand }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Price:</span>
                                        <span class="ml-2 text-gray-900">${{ product.price }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Status:</span>
                                        <span :class="product.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                                              class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                            {{ product.is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Supplier Information</h3>
                                <div v-if="product.supplier" class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Supplier:</span>
                                        <span class="ml-2 text-gray-900">{{ product.supplier.name }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Email:</span>
                                        <span class="ml-2 text-gray-900">{{ product.supplier.email }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Phone:</span>
                                        <span class="ml-2 text-gray-900">{{ product.supplier.phone }}</span>
                                    </div>
                                </div>
                                <div v-else class="text-gray-500">No supplier assigned</div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                            <p class="text-gray-900">{{ product.description }}</p>
                        </div>

                        <div v-if="product.inventory" class="mt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Inventory Information</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="bg-gray-50 p-4 rounded">
                                    <div class="text-sm text-gray-500">Quantity on Hand</div>
                                    <div class="text-lg font-semibold text-gray-900">{{ product.inventory.quantity_on_hand }}</div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded">
                                    <div class="text-sm text-gray-500">Reserved</div>
                                    <div class="text-lg font-semibold text-gray-900">{{ product.inventory.quantity_reserved }}</div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded">
                                    <div class="text-sm text-gray-500">Available</div>
                                    <div class="text-lg font-semibold text-gray-900">{{ product.inventory.available_quantity }}</div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded">
                                    <div class="text-sm text-gray-500">Location</div>
                                    <div class="text-lg font-semibold text-gray-900">{{ product.inventory.location }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex space-x-3">
                            <Link :href="route('products.edit', product.id)" 
                                  class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Product
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
