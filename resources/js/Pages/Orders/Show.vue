<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    order: { type: Object, required: true },
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const money = (v) => Number(v).toLocaleString('en-US', { style: 'currency', currency: 'USD' });
const formatDate = (v) => (v ? new Date(v).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : '—');

const shippingLabels = {
    ffl_transfer: 'FFL Transfer',
    home_delivery: 'Home Delivery',
    in_store_pickup: 'In-Store Pickup',
};

const statusClasses = {
    pending: 'bg-amber-100 text-amber-700',
    processing: 'bg-blue-100 text-blue-700',
    shipped: 'bg-indigo-100 text-indigo-700',
    completed: 'bg-emerald-100 text-emerald-700',
    cancelled: 'bg-gray-200 text-gray-600',
};
</script>

<template>
    <Head :title="`Order ${order.order_number}`" />

    <StorefrontLayout>
        <div class="mx-auto max-w-3xl">
            <Link :href="route('orders.index')" class="text-sm text-gray-500 hover:underline">← All orders</Link>

            <div
                v-if="flashSuccess"
                class="my-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
            >
                {{ flashSuccess }}
            </div>

            <div class="mt-3 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Order {{ order.order_number }}</h1>
                <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize" :class="statusClasses[order.status] ?? 'bg-gray-100 text-gray-600'">
                    {{ order.status }}
                </span>
            </div>
            <p class="mt-1 text-sm text-gray-500">Placed {{ formatDate(order.placed_at) }}</p>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-gray-200 bg-white p-4 text-sm">
                    <h2 class="mb-1 text-xs font-bold uppercase tracking-wide text-gray-400">Shipping</h2>
                    <p class="font-medium text-gray-800">{{ shippingLabels[order.shipping_method] ?? order.shipping_method }}</p>
                    <p v-if="order.ffl_dealer" class="text-gray-500">
                        {{ order.ffl_dealer.business_name }} — {{ order.ffl_dealer.city }}, {{ order.ffl_dealer.state }}
                    </p>
                    <p v-if="order.pickup_date" class="text-gray-500">Pickup: {{ formatDate(order.pickup_date) }}</p>
                </div>
                <div v-if="order.notes" class="rounded-xl border border-gray-200 bg-white p-4 text-sm">
                    <h2 class="mb-1 text-xs font-bold uppercase tracking-wide text-gray-400">Notes</h2>
                    <p class="text-gray-600">{{ order.notes }}</p>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-xl border border-gray-200 bg-white">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="px-4 py-2 font-semibold">Item</th>
                            <th class="px-4 py-2 text-center font-semibold">Qty</th>
                            <th class="px-4 py-2 text-right font-semibold">Unit</th>
                            <th class="px-4 py-2 text-right font-semibold">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="item in order.items" :key="item.id">
                            <td class="px-4 py-2.5">
                                <div class="font-medium text-gray-800">{{ item.product_name }}</div>
                                <div class="text-xs text-gray-400">{{ item.sku }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-center">{{ item.quantity }}</td>
                            <td class="px-4 py-2.5 text-right">{{ money(item.unit_price) }}</td>
                            <td class="px-4 py-2.5 text-right font-medium">{{ money(item.line_total) }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="border-t border-gray-200 text-sm">
                        <tr><td colspan="3" class="px-4 py-1.5 text-right text-gray-500">Subtotal</td><td class="px-4 py-1.5 text-right">{{ money(order.subtotal) }}</td></tr>
                        <tr><td colspan="3" class="px-4 py-1.5 text-right text-gray-500">Tax</td><td class="px-4 py-1.5 text-right">{{ money(order.tax) }}</td></tr>
                        <tr class="font-bold"><td colspan="3" class="px-4 py-2 text-right">Total</td><td class="px-4 py-2 text-right">{{ money(order.total) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </StorefrontLayout>
</template>
