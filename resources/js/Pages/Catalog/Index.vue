<script setup>
import ProductCard from '@/Components/ProductCard.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    products: { type: Object, required: true }, // Laravel paginator
    filters: { type: Object, required: true },
    facets: { type: Object, required: true },
});

const sortMap = {
    newest: { sort: 'created_at', direction: 'desc', label: 'Newest' },
    price_asc: { sort: 'price', direction: 'asc', label: 'Price: low to high' },
    price_desc: { sort: 'price', direction: 'desc', label: 'Price: high to low' },
    name: { sort: 'name', direction: 'asc', label: 'Name: A to Z' },
};

function sortValueFromFilters(f) {
    for (const [key, val] of Object.entries(sortMap)) {
        if (val.sort === f.sort && val.direction === f.direction) return key;
    }
    return 'newest';
}

const typeLabels = {
    handgun: 'Handguns',
    rifle: 'Rifles',
    shotgun: 'Shotguns',
    ammunition: 'Ammunition',
    accessory: 'Accessories',
};

// Local control state, hydrated from the server-echoed filters.
const search = ref(props.filters.search ?? '');
const selectedTypes = ref([...(props.filters.types ?? [])]);
const selectedManufacturers = ref([...(props.filters.manufacturers ?? [])]);
const minPrice = ref(props.filters.min ?? '');
const maxPrice = ref(props.filters.max ?? '');
const inStock = ref(Boolean(props.filters.in_stock));
const sortValue = ref(sortValueFromFilters(props.filters));

function buildParams() {
    const chosen = sortMap[sortValue.value] ?? sortMap.newest;
    const params = { sort: chosen.sort, direction: chosen.direction };

    if (search.value) params.search = search.value;
    if (selectedTypes.value.length) params.types = selectedTypes.value;
    if (selectedManufacturers.value.length) params.manufacturers = selectedManufacturers.value;
    if (minPrice.value !== '' && minPrice.value !== null) params.min = minPrice.value;
    if (maxPrice.value !== '' && maxPrice.value !== null) params.max = maxPrice.value;
    if (inStock.value) params.in_stock = 1;

    return params;
}

function reload() {
    router.get(route('catalog.index'), buildParams(), {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

// Every control funnels through one debounced reload, so ticking several filters (or
// typing) collapses into a single request and avoids watcher storms.
let timer = null;
function debouncedReload() {
    clearTimeout(timer);
    timer = setTimeout(reload, 300);
}

watch(
    [search, selectedTypes, selectedManufacturers, minPrice, maxPrice, inStock, sortValue],
    debouncedReload,
    { deep: true },
);

function clearFilters() {
    search.value = '';
    selectedTypes.value = [];
    selectedManufacturers.value = [];
    minPrice.value = '';
    maxPrice.value = '';
    inStock.value = false;
    sortValue.value = 'newest';
}

const activeFilterCount = computed(() => {
    let n = selectedTypes.value.length + selectedManufacturers.value.length;
    if (search.value) n++;
    if (minPrice.value !== '' && minPrice.value !== null) n++;
    if (maxPrice.value !== '' && maxPrice.value !== null) n++;
    if (inStock.value) n++;
    return n;
});
</script>

<template>
    <Head title="Shop" />

    <StorefrontLayout>
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[260px_1fr]">
            <!-- Filter sidebar -->
            <aside class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Filters</h2>
                    <button
                        v-if="activeFilterCount"
                        type="button"
                        class="text-xs font-medium text-rose-600 hover:underline"
                        @click="clearFilters"
                    >
                        Clear ({{ activeFilterCount }})
                    </button>
                </div>

                <div>
                    <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-400">Category</h3>
                    <label
                        v-for="type in facets.types"
                        :key="type"
                        class="flex cursor-pointer items-center gap-2 py-1 text-sm text-gray-700"
                    >
                        <input
                            v-model="selectedTypes"
                            type="checkbox"
                            :value="type"
                            class="rounded border-gray-300 text-rose-600 focus:ring-rose-500"
                        />
                        {{ typeLabels[type] ?? type }}
                    </label>
                </div>

                <div>
                    <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-400">Price</h3>
                    <div class="flex items-center gap-2">
                        <input
                            v-model="minPrice"
                            type="number"
                            min="0"
                            placeholder="Min"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                        />
                        <span class="text-gray-400">–</span>
                        <input
                            v-model="maxPrice"
                            type="number"
                            min="0"
                            placeholder="Max"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                        />
                    </div>
                    <p class="mt-1 text-[11px] text-gray-400">
                        Catalog range: ${{ Math.floor(facets.priceBounds.min) }} – ${{ Math.ceil(facets.priceBounds.max) }}
                    </p>
                </div>

                <div>
                    <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-gray-400">Manufacturer</h3>
                    <div class="max-h-56 space-y-1 overflow-y-auto pr-1">
                        <label
                            v-for="maker in facets.manufacturers"
                            :key="maker.id"
                            class="flex cursor-pointer items-center gap-2 py-0.5 text-sm text-gray-700"
                        >
                            <input
                                v-model="selectedManufacturers"
                                type="checkbox"
                                :value="maker.id"
                                class="rounded border-gray-300 text-rose-600 focus:ring-rose-500"
                            />
                            {{ maker.name }}
                        </label>
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
                    <input
                        v-model="inStock"
                        type="checkbox"
                        class="rounded border-gray-300 text-rose-600 focus:ring-rose-500"
                    />
                    In stock only
                </label>
            </aside>

            <!-- Results -->
            <div>
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Search by name, SKU, or caliber…"
                            class="w-full rounded-lg border-gray-300 pl-4 pr-4 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500"
                        />
                    </div>
                    <select
                        v-model="sortValue"
                        class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500"
                    >
                        <option v-for="(opt, key) in sortMap" :key="key" :value="key">{{ opt.label }}</option>
                    </select>
                </div>

                <p class="mb-4 text-sm text-gray-500">
                    Showing <strong>{{ products.from ?? 0 }}–{{ products.to ?? 0 }}</strong>
                    of <strong>{{ products.total }}</strong> products
                </p>

                <div
                    v-if="products.data.length"
                    class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4"
                >
                    <ProductCard v-for="product in products.data" :key="product.id" :product="product" />
                </div>
                <div
                    v-else
                    class="rounded-xl border border-dashed border-gray-300 py-20 text-center text-gray-500"
                >
                    No products match your filters.
                    <button type="button" class="font-medium text-rose-600 hover:underline" @click="clearFilters">
                        Clear filters
                    </button>
                </div>

                <!-- Pagination -->
                <nav v-if="products.last_page > 1" class="mt-8 flex flex-wrap justify-center gap-1">
                    <component
                        :is="link.url ? Link : 'span'"
                        v-for="(link, i) in products.links"
                        :key="i"
                        :href="link.url || undefined"
                        preserve-scroll
                        preserve-state
                        class="min-w-9 rounded-md border px-3 py-1.5 text-center text-sm"
                        :class="[
                            link.active
                                ? 'border-gray-900 bg-gray-900 text-white'
                                : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50',
                            !link.url && 'cursor-default text-gray-300',
                        ]"
                        v-html="link.label"
                    />
                </nav>
            </div>
        </div>
    </StorefrontLayout>
</template>
