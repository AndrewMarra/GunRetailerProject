<script setup>
import ProductCard from '@/Components/ProductCard.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    product: { type: Object, required: true },
    related: { type: Array, default: () => [] },
});

const fallbackImage =
    'data:image/svg+xml;utf8,' +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600">' +
            '<rect width="800" height="600" fill="#1f2937"/>' +
            '<text x="50%" y="50%" fill="#6b7280" font-family="sans-serif" font-size="32" ' +
            'text-anchor="middle" dominant-baseline="middle">No image</text></svg>',
    );

function onImageError(event) {
    event.target.src = fallbackImage;
}

const money = (v) =>
    Number(v).toLocaleString('en-US', { style: 'currency', currency: 'USD' });

const onSale = computed(
    () => props.product.msrp && Number(props.product.msrp) > Number(props.product.price),
);

// attributes is a JSON column cast to an object on the model.
const specs = computed(() => {
    const p = props.product;
    const rows = [
        ['SKU', p.sku],
        ['Type', p.type],
        ['Condition', p.condition],
        ['Caliber', p.caliber],
        ['Capacity', p.capacity],
    ];
    for (const [k, v] of Object.entries(p.attributes ?? {})) {
        rows.push([k.replace(/_/g, ' '), v]);
    }
    return rows.filter(([, v]) => v !== null && v !== undefined && v !== '');
});

const cartForm = useForm({ product_id: props.product.id, quantity: 1 });

function addToCart() {
    cartForm.post(route('cart.store'), { preserveScroll: true });
}
</script>

<template>
    <Head :title="product.name" />

    <StorefrontLayout>
        <nav class="mb-4 text-sm text-gray-500">
            <Link :href="route('catalog.index')" class="hover:underline">Shop</Link>
            <span class="px-1">/</span>
            <span>{{ product.category?.name }}</span>
            <span class="px-1">/</span>
            <span class="text-gray-700">{{ product.name }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                <img
                    :src="product.image_url || fallbackImage"
                    :alt="product.name"
                    class="aspect-[4/3] w-full object-cover"
                    @error="onImageError"
                />
            </div>

            <div>
                <p class="text-sm font-medium uppercase tracking-wide text-gray-400">
                    {{ product.manufacturer?.name }}
                </p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">{{ product.name }}</h1>

                <div class="mt-4 flex items-baseline gap-3">
                    <span class="text-3xl font-bold text-gray-900">{{ money(product.price) }}</span>
                    <span v-if="onSale" class="text-lg text-gray-400 line-through">{{ money(product.msrp) }}</span>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span
                        v-if="product.in_stock"
                        class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700"
                    >
                        In stock ({{ product.stock_qty }})
                    </span>
                    <span v-else class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-600">
                        Out of stock
                    </span>
                    <span
                        v-if="product.requires_ffl"
                        class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700"
                    >
                        FFL transfer required
                    </span>
                </div>

                <p v-if="product.description" class="mt-5 text-sm leading-relaxed text-gray-600">
                    {{ product.description }}
                </p>

                <button
                    type="button"
                    :disabled="!product.in_stock || cartForm.processing"
                    @click="addToCart"
                    class="mt-6 w-full rounded-xl bg-gray-900 px-6 py-3 font-semibold text-white transition hover:bg-gray-700 disabled:cursor-not-allowed disabled:bg-gray-300 sm:w-auto"
                >
                    {{ product.in_stock ? (cartForm.processing ? 'Adding…' : 'Add to cart') : 'Notify me' }}
                </button>

                <dl class="mt-8 divide-y divide-gray-100 rounded-xl border border-gray-200 bg-white">
                    <div v-for="[label, value] in specs" :key="label" class="flex justify-between px-4 py-2.5 text-sm">
                        <dt class="font-medium capitalize text-gray-500">{{ label }}</dt>
                        <dd class="capitalize text-gray-900">{{ value }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <section v-if="related.length" class="mt-14">
            <h2 class="mb-4 text-lg font-bold text-gray-900">More in {{ product.category?.name }}</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <ProductCard v-for="item in related" :key="item.id" :product="item" />
            </div>
        </section>
    </StorefrontLayout>
</template>
