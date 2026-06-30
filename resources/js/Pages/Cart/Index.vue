<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    items: { type: Array, default: () => [] },
    summary: { type: Object, required: true },
});

const money = (v) => Number(v).toLocaleString('en-US', { style: 'currency', currency: 'USD' });

function updateQty(productId, quantity) {
    router.patch(route('cart.update', productId), { quantity: Number(quantity) }, { preserveScroll: true });
}

function removeItem(productId) {
    router.delete(route('cart.destroy', productId), { preserveScroll: true });
}
</script>

<template>
    <Head title="Cart" />

    <StorefrontLayout>
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Your Cart</h1>

        <div v-if="items.length" class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_320px]">
            <div class="divide-y divide-gray-100 rounded-xl border border-gray-200 bg-white">
                <div v-for="item in items" :key="item.product_id" class="flex items-center gap-4 p-4">
                    <img :src="item.image_url" :alt="item.name" class="h-16 w-20 rounded-md object-cover" />
                    <div class="min-w-0 flex-1">
                        <Link :href="route('catalog.show', item.slug)" class="font-semibold text-gray-900 hover:text-rose-700">
                            {{ item.name }}
                        </Link>
                        <p class="text-xs text-gray-400">{{ item.sku }}</p>
                        <span
                            v-if="item.requires_ffl"
                            class="mt-1 inline-block rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold uppercase text-amber-700"
                        >FFL</span>
                    </div>
                    <input
                        type="number"
                        min="0"
                        :value="item.quantity"
                        class="w-16 rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                        @change="updateQty(item.product_id, $event.target.value)"
                    />
                    <div class="w-24 text-right font-semibold text-gray-900">{{ money(item.line_total) }}</div>
                    <button type="button" class="text-gray-400 hover:text-rose-600" @click="removeItem(item.product_id)">
                        &times;
                    </button>
                </div>
            </div>

            <aside class="h-fit rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Summary</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>{{ money(summary.subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Tax</dt><dd>{{ money(summary.tax) }}</dd></div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 text-base font-bold">
                        <dt>Total</dt><dd>{{ money(summary.total) }}</dd>
                    </div>
                </dl>
                <p v-if="summary.requires_ffl" class="mt-3 rounded bg-amber-50 px-3 py-2 text-xs text-amber-700">
                    Your cart contains items requiring an FFL transfer.
                </p>
                <Link
                    :href="route('checkout.index')"
                    class="mt-5 block rounded-xl bg-gray-900 px-6 py-3 text-center font-semibold text-white hover:bg-gray-700"
                >
                    Proceed to checkout
                </Link>
            </aside>
        </div>

        <div v-else class="rounded-xl border border-dashed border-gray-300 py-20 text-center text-gray-500">
            Your cart is empty.
            <Link :href="route('catalog.index')" class="font-medium text-rose-600 hover:underline">Start shopping</Link>
        </div>
    </StorefrontLayout>
</template>
