<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0">
        <div>
            <Link href="/" class="flex flex-col items-center gap-2">
                <ApplicationLogo class="h-16 w-16 fill-current text-gray-500" />
                <span class="text-2xl font-black tracking-tight text-gray-800">Armory</span>
            </Link>
        </div>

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
