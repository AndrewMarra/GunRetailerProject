<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0">
        <Link href="/" class="flex items-center gap-2">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-lg bg-gray-900 font-mono text-2xl font-bold text-white">A</span>
            <span class="text-2xl font-black tracking-tight text-gray-800">Armory</span>
        </Link>

        <div class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg">
            <slot />
        </div>

        <Link
            :href="route('catalog.index')"
            class="mt-6 text-sm font-medium text-gray-500 hover:text-gray-800"
        >
            ← Back to the store
        </Link>
    </div>
</template>
