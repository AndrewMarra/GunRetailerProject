<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    product: { type: Object, required: true },
});

// Inline SVG placeholder shown if the (fictitious) image URL fails to load — keeps the
// grid intact offline instead of showing broken-image icons.
const fallbackImage =
    'data:image/svg+xml;utf8,' +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400">' +
            '<rect width="600" height="400" fill="#1f2937"/>' +
            '<text x="50%" y="50%" fill="#6b7280" font-family="sans-serif" font-size="28" ' +
            'text-anchor="middle" dominant-baseline="middle">No image</text></svg>',
    );

function onImageError(event) {
    event.target.src = fallbackImage;
}

const formattedPrice = computed(() =>
    Number(props.product.price).toLocaleString('en-US', { style: 'currency', currency: 'USD' }),
);

const formattedMsrp = computed(() =>
    props.product.msrp
        ? Number(props.product.msrp).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
        : null,
);

const onSale = computed(
    () => props.product.msrp && Number(props.product.msrp) > Number(props.product.price),
);

const typeLabel = computed(() => {
    const map = {
        handgun: 'Handgun',
        rifle: 'Rifle',
        shotgun: 'Shotgun',
        ammunition: 'Ammo',
        accessory: 'Accessory',
    };
    return map[props.product.type] ?? props.product.type;
});
</script>

<template>
    <Link
        :href="route('catalog.show', product.slug)"
        class="group flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
    >
        <div class="relative aspect-[3/2] overflow-hidden bg-gray-100">
            <img
                :src="product.image_url || fallbackImage"
                :alt="product.name"
                loading="lazy"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                @error="onImageError"
            />
            <span
                class="absolute left-2 top-2 rounded-full bg-gray-900/85 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-white"
            >
                {{ typeLabel }}
            </span>
            <span
                v-if="onSale"
                class="absolute right-2 top-2 rounded-full bg-rose-600 px-2 py-0.5 text-[11px] font-bold text-white"
            >
                SALE
            </span>
            <div
                v-if="!product.in_stock"
                class="absolute inset-0 flex items-center justify-center bg-white/70 text-sm font-bold uppercase tracking-wider text-gray-700"
            >
                Out of stock
            </div>
        </div>

        <div class="flex flex-1 flex-col gap-1 p-3">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                {{ product.manufacturer?.name }}
            </p>
            <h3 class="line-clamp-2 text-sm font-semibold text-gray-900 group-hover:text-rose-700">
                {{ product.name }}
            </h3>
            <p v-if="product.caliber" class="text-xs text-gray-500">{{ product.caliber }}</p>

            <div class="mt-auto flex items-end justify-between pt-2">
                <div>
                    <span class="text-lg font-bold text-gray-900">{{ formattedPrice }}</span>
                    <span v-if="onSale" class="ml-1 text-xs text-gray-400 line-through">{{ formattedMsrp }}</span>
                </div>
                <span
                    v-if="product.requires_ffl"
                    class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold uppercase text-amber-700"
                    title="Federal Firearms License transfer required"
                >
                    FFL
                </span>
            </div>
        </div>
    </Link>
</template>
