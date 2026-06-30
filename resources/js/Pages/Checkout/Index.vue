<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    items: { type: Array, default: () => [] },
    summary: { type: Object, required: true },
    shippingMethods: { type: Array, default: () => [] },
    fflDealers: { type: Array, default: () => [] },
});

const money = (v) => Number(v).toLocaleString('en-US', { style: 'currency', currency: 'USD' });
const today = new Date().toISOString().slice(0, 10);

const shippingLabels = {
    ffl_transfer: 'FFL Transfer — ship to a licensed dealer',
    home_delivery: 'Home Delivery',
    in_store_pickup: 'In-Store Pickup',
};

const form = useForm({
    shipping_method: 'ffl_transfer',
    ffl_dealer_id: '',
    pickup_date: '',
    notes: '',
    agree_terms: false,
});

function submit() {
    form.post(route('checkout.store'), { preserveScroll: true });
}
</script>

<template>
    <Head title="Checkout" />

    <StorefrontLayout>
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Checkout</h1>

        <form class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_320px]" @submit.prevent="submit">
            <div class="space-y-6">
                <!-- Shipping method (radio) -->
                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Shipping method</h2>
                    <div class="space-y-2">
                        <label
                            v-for="method in shippingMethods"
                            :key="method"
                            class="flex cursor-pointer items-center gap-3 rounded-lg border px-4 py-3 text-sm"
                            :class="form.shipping_method === method ? 'border-rose-500 bg-rose-50' : 'border-gray-200'"
                        >
                            <input v-model="form.shipping_method" type="radio" :value="method" class="text-rose-600 focus:ring-rose-500" />
                            {{ shippingLabels[method] ?? method }}
                        </label>
                    </div>
                    <p v-if="form.errors.shipping_method" class="mt-1 text-xs text-rose-600">{{ form.errors.shipping_method }}</p>

                    <!-- Conditional: FFL dealer select -->
                    <div v-if="form.shipping_method === 'ffl_transfer'" class="mt-4">
                        <label class="mb-1 block text-sm font-medium text-gray-700">Receiving FFL dealer</label>
                        <select v-model="form.ffl_dealer_id" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                            <option value="" disabled>Select a dealer…</option>
                            <option v-for="dealer in fflDealers" :key="dealer.id" :value="dealer.id">
                                {{ dealer.business_name }} — {{ dealer.city }}, {{ dealer.state }}
                            </option>
                        </select>
                        <p v-if="form.errors.ffl_dealer_id" class="mt-1 text-xs text-rose-600">{{ form.errors.ffl_dealer_id }}</p>
                    </div>

                    <!-- Conditional: pickup date -->
                    <div v-if="form.shipping_method === 'in_store_pickup'" class="mt-4">
                        <label class="mb-1 block text-sm font-medium text-gray-700">Pickup date</label>
                        <input v-model="form.pickup_date" type="date" :min="today" class="rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500" />
                        <p v-if="form.errors.pickup_date" class="mt-1 text-xs text-rose-600">{{ form.errors.pickup_date }}</p>
                    </div>
                </section>

                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Order notes</h2>
                    <textarea v-model="form.notes" rows="3" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="Optional instructions…"></textarea>
                    <p v-if="form.errors.notes" class="mt-1 text-xs text-rose-600">{{ form.errors.notes }}</p>
                </section>
            </div>

            <aside class="h-fit rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Order summary</h2>
                <ul class="mb-3 space-y-1 text-sm text-gray-600">
                    <li v-for="item in items" :key="item.product_id" class="flex justify-between gap-2">
                        <span class="truncate">{{ item.quantity }}× {{ item.name }}</span>
                        <span>{{ money(item.line_total) }}</span>
                    </li>
                </ul>
                <dl class="space-y-2 border-t border-gray-100 pt-3 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>{{ money(summary.subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Tax</dt><dd>{{ money(summary.tax) }}</dd></div>
                    <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd>{{ money(summary.total) }}</dd></div>
                </dl>

                <label class="mt-4 flex items-start gap-2 text-xs text-gray-600">
                    <input v-model="form.agree_terms" type="checkbox" class="mt-0.5 rounded border-gray-300 text-rose-600 focus:ring-rose-500" />
                    <span>I agree that firearms ship only to a licensed FFL and I'll complete a background check on transfer.</span>
                </label>
                <p v-if="form.errors.agree_terms" class="mt-1 text-xs text-rose-600">{{ form.errors.agree_terms }}</p>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-4 w-full rounded-xl bg-gray-900 px-6 py-3 font-semibold text-white hover:bg-gray-700 disabled:opacity-50"
                >
                    {{ form.processing ? 'Placing order…' : 'Place order' }}
                </button>
            </aside>
        </form>
    </StorefrontLayout>
</template>
