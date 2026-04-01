<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    supplier: Object
});
</script>

<template>
    <Head :title="`Supplier - ${supplier.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Supplier Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="mb-6">
                            <Link :href="route('suppliers.index')" 
                                  class="text-blue-600 hover:text-blue-800">
                                ← Back to Suppliers
                            </Link>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Supplier Information</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Name:</span>
                                        <span class="ml-2 text-gray-900">{{ supplier.name }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Email:</span>
                                        <span class="ml-2 text-gray-900">{{ supplier.email }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Phone:</span>
                                        <span class="ml-2 text-gray-900">{{ supplier.phone }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Contact Person:</span>
                                        <span class="ml-2 text-gray-900">{{ supplier.contact_person }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Status:</span>
                                        <span :class="supplier.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                                              class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                            {{ supplier.is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Address</h3>
                                <p class="text-gray-900">{{ supplier.address }}</p>
                            </div>
                        </div>

                        <div v-if="supplier.products && supplier.products.length > 0" class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Products</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Name
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                SKU
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Price
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Stock
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <tr v-for="product in supplier.products" :key="product.id">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ product.name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ product.sku }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                ${{ product.price }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ product.inventory?.quantity_on_hand || 'N/A' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6 flex space-x-3">
                            <Link :href="route('suppliers.edit', supplier.id)" 
                                  class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Supplier
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
