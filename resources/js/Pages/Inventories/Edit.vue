<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    inventory: Object,
    products: Array
});

const form = useForm({
    product_id: props.inventory.product_id,
    quantity_on_hand: props.inventory.quantity_on_hand,
    quantity_reserved: props.inventory.quantity_reserved,
    reorder_level: props.inventory.reorder_level,
    location: props.inventory.location,
    last_stock_update: props.inventory.last_stock_update,
    unit_cost: props.inventory.unit_cost,
});

const submit = () => {
    form.put(route('inventories.update', props.inventory.id));
};
</script>

<template>
    <Head :title="`Edit Inventory - ${inventory.product?.name || 'Unknown Product'}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Inventory Record</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Product</label>
                                    <select v-model="form.product_id" 
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                            required>
                                        <option value="">Select a product</option>
                                        <option v-for="product in products" :key="product.id" :value="product.id">
                                            {{ product.name }} ({{ product.sku }})
                                        </option>
                                    </select>
                                    <div v-if="form.errors.product_id" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.product_id }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Quantity on Hand</label>
                                    <input v-model="form.quantity_on_hand" type="number" min="0" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           required>
                                    <div v-if="form.errors.quantity_on_hand" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.quantity_on_hand }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Quantity Reserved</label>
                                    <input v-model="form.quantity_reserved" type="number" min="0" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <div v-if="form.errors.quantity_reserved" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.quantity_reserved }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Reorder Level</label>
                                    <input v-model="form.reorder_level" type="number" min="0" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           required>
                                    <div v-if="form.errors.reorder_level" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.reorder_level }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Location</label>
                                    <input v-model="form.location" type="text" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           required>
                                    <div v-if="form.errors.location" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.location }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Last Stock Update</label>
                                    <input v-model="form.last_stock_update" type="date" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           required>
                                    <div v-if="form.errors.last_stock_update" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.last_stock_update }}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Unit Cost</label>
                                    <input v-model="form.unit_cost" type="number" step="0.01" min="0" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           required>
                                    <div v-if="form.errors.unit_cost" class="text-red-600 text-sm mt-1">
                                        {{ form.errors.unit_cost }}
                                    </div>
                                </div>

                                <div class="md:col-span-2 flex justify-end space-x-3">
                                    <Link :href="route('inventories.index')" 
                                          class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                        Cancel
                                    </Link>
                                    <button type="submit" :disabled="form.processing"
                                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50">
                                        Update Inventory Record
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
