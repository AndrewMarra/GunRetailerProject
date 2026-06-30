<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    createColumnHelper,
    FlexRender,
    getCoreRowModel,
    getFilteredRowModel,
    getSortedRowModel,
    useVueTable,
} from '@tanstack/vue-table';
import { h, ref } from 'vue';

const props = defineProps({
    orders: { type: Array, default: () => [] },
});

const money = (v) => Number(v).toLocaleString('en-US', { style: 'currency', currency: 'USD' });
const formatDate = (v) => (v ? new Date(v).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : '—');

// Full literal class strings so Tailwind's scanner keeps them in the build.
const statusClasses = {
    pending: 'rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700',
    processing: 'rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-700',
    shipped: 'rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700',
    completed: 'rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700',
    cancelled: 'rounded-full bg-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-600',
};

const sorting = ref([{ id: 'placed_at', desc: true }]);
const globalFilter = ref('');

const columnHelper = createColumnHelper();
const columns = [
    columnHelper.accessor('order_number', { header: 'Order #' }),
    columnHelper.accessor('placed_at', { header: 'Placed', cell: (info) => formatDate(info.getValue()) }),
    columnHelper.accessor('item_count', { header: 'Items' }),
    columnHelper.accessor('status', {
        header: 'Status',
        cell: (info) => h('span', { class: statusClasses[info.getValue()] ?? statusClasses.pending }, info.getValue()),
    }),
    columnHelper.accessor('total', { header: 'Total', cell: (info) => money(info.getValue()) }),
    columnHelper.display({
        id: 'view',
        header: '',
        cell: ({ row }) => h(Link, { href: route('orders.show', row.original.id), class: 'font-semibold text-rose-600 hover:underline' }, () => 'View'),
    }),
];

const table = useVueTable({
    get data() {
        return props.orders;
    },
    columns,
    state: {
        get sorting() {
            return sorting.value;
        },
        get globalFilter() {
            return globalFilter.value;
        },
    },
    onSortingChange: (updater) => {
        sorting.value = typeof updater === 'function' ? updater(sorting.value) : updater;
    },
    onGlobalFilterChange: (updater) => {
        globalFilter.value = typeof updater === 'function' ? updater(globalFilter.value) : updater;
    },
    getCoreRowModel: getCoreRowModel(),
    getSortedRowModel: getSortedRowModel(),
    getFilteredRowModel: getFilteredRowModel(),
});
</script>

<template>
    <Head title="Orders" />

    <StorefrontLayout>
        <div class="mb-6 flex items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900">Order History</h1>
            <input
                v-model="globalFilter"
                type="search"
                placeholder="Filter orders…"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500"
            />
        </div>

        <div v-if="orders.length" class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-left">
                    <tr>
                        <th
                            v-for="header in table.getHeaderGroups()[0].headers"
                            :key="header.id"
                            class="select-none px-4 py-3 font-semibold text-gray-600"
                            :class="header.column.getCanSort() ? 'cursor-pointer hover:text-gray-900' : ''"
                            @click="header.column.getToggleSortingHandler()?.($event)"
                        >
                            <span class="inline-flex items-center gap-1">
                                <FlexRender :render="header.column.columnDef.header" :props="header.getContext()" />
                                <span v-if="header.column.getIsSorted() === 'asc'">▲</span>
                                <span v-else-if="header.column.getIsSorted() === 'desc'">▼</span>
                            </span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="row in table.getRowModel().rows" :key="row.id" class="hover:bg-gray-50">
                        <td v-for="cell in row.getVisibleCells()" :key="cell.id" class="px-4 py-3 text-gray-800">
                            <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                        </td>
                    </tr>
                    <tr v-if="!table.getRowModel().rows.length">
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">No orders match your filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="rounded-xl border border-dashed border-gray-300 py-20 text-center text-gray-500">
            You haven't placed any orders yet.
            <Link :href="route('catalog.index')" class="font-medium text-rose-600 hover:underline">Browse the catalog</Link>
        </div>
    </StorefrontLayout>
</template>
