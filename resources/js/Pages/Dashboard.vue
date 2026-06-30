<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const userName = computed(() => page.props.auth?.user?.name ?? 'there');
const isAdmin = computed(() => page.props.auth?.user?.is_admin ?? false);

const tiles = computed(() => {
    const items = [
        { title: 'Shop', desc: 'Browse the catalog', route: 'catalog.index' },
        { title: 'Orders', desc: 'Your order history', route: 'orders.index' },
        { title: 'Account', desc: 'Identity & verification', route: 'account.edit' },
        { title: 'Profile & Login', desc: 'Name, email, password', route: 'profile.edit' },
    ];
    if (isAdmin.value) {
        items.push({ title: 'Compliance', desc: 'FFL dealer directory', route: 'compliance.ffl-dealers.index', external: true });
    }
    return items;
});
</script>

<template>
    <Head title="Dashboard" />

    <StorefrontLayout>
        <h1 class="mb-1 text-2xl font-bold text-gray-900">Welcome back, {{ userName }}.</h1>
        <p class="mb-6 text-sm text-gray-500">Jump back into your account.</p>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <component
                :is="tile.external ? 'a' : Link"
                v-for="tile in tiles"
                :key="tile.title"
                :href="route(tile.route)"
                class="rounded-xl border border-gray-200 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <h2 class="font-semibold text-gray-900">{{ tile.title }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ tile.desc }}</p>
            </component>
        </div>
    </StorefrontLayout>
</template>
