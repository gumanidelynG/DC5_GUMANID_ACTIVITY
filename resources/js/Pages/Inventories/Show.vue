<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    inventory: Object
});
</script>

<template>
    <Head :title="`Inventory - ${inventory.product?.name || 'Unknown Product'}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="mb-6">
                            <Link :href="route('inventories.index')" 
                                  class="text-blue-600 hover:text-blue-800">
                                ← Back to Inventories
                            </Link>
                        </div>

                        <div v-if="inventory.product" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Product Information</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Product Name:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.name }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">SKU:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.sku }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Category:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.category }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Brand:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.brand }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Price:</span>
                                        <span class="ml-2 text-gray-900">${{ inventory.product.price }}</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Stock Information</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-4 rounded">
                                        <div class="text-sm text-gray-500">Quantity on Hand</div>
                                        <div class="text-lg font-semibold text-gray-900">{{ inventory.quantity_on_hand }}</div>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded">
                                        <div class="text-sm text-gray-500">Reserved</div>
                                        <div class="text-lg font-semibold text-gray-900">{{ inventory.quantity_reserved }}</div>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded">
                                        <div class="text-sm text-gray-500">Available</div>
                                        <div class="text-lg font-semibold text-gray-900">{{ inventory.available_quantity }}</div>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded">
                                        <div class="text-sm text-gray-500">Reorder Level</div>
                                        <div class="text-lg font-semibold text-gray-900">{{ inventory.reorder_level }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Location & Cost</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Location:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.location }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Unit Cost:</span>
                                        <span class="ml-2 text-gray-900">${{ inventory.unit_cost }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Total Value:</span>
                                        <span class="ml-2 text-gray-900">${{ (inventory.quantity_on_hand * inventory.unit_cost).toFixed(2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Stock Status</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Last Stock Update:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.last_stock_update }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Stock Status:</span>
                                        <span v-if="inventory.is_below_reorder_level" 
                                              class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Low Stock - Reorder Required
                                        </span>
                                        <span v-else 
                                              class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Adequate Stock
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="inventory.product.supplier" class="mt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Supplier Information</h3>
                            <div class="bg-gray-50 p-4 rounded">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <span class="font-medium text-gray-700">Supplier:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.supplier.name }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Email:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.supplier.email }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Phone:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.supplier.phone }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Contact Person:</span>
                                        <span class="ml-2 text-gray-900">{{ inventory.product.supplier.contact_person }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex space-x-3">
                            <Link :href="route('inventories.edit', inventory.id)" 
                                  class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Inventory
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
