<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const cartCount = computed(() => page.props.cart?.count ?? 0);
</script>

<template>
    <div class="min-h-screen bg-gray-50 text-gray-900">
        <header class="sticky top-0 z-20 border-b border-gray-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
                <Link :href="route('catalog.index')" class="flex items-center gap-2 text-xl font-black tracking-tight">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-gray-900 font-mono text-white">A</span>
                    <span>Armory</span>
                </Link>

                <nav class="flex items-center gap-1 text-sm font-medium sm:gap-4">
                    <Link :href="route('catalog.index')" class="rounded px-2 py-1 hover:bg-gray-100">Shop</Link>
                    <Link :href="route('cart.index')" class="relative rounded px-2 py-1 hover:bg-gray-100">
                        Cart
                        <span
                            v-if="cartCount"
                            class="ml-0.5 rounded-full bg-rose-600 px-1.5 py-0.5 text-[10px] font-bold text-white"
                        >{{ cartCount }}</span>
                    </Link>
                    <template v-if="user">
                        <Link :href="route('orders.index')" class="rounded px-2 py-1 hover:bg-gray-100">Orders</Link>
                        <Link :href="route('account.edit')" class="rounded px-2 py-1 hover:bg-gray-100">Account</Link>
                        <a
                            v-if="user.is_admin"
                            :href="route('compliance.ffl-dealers.index')"
                            class="rounded px-2 py-1 hover:bg-gray-100"
                        >Compliance</a>
                        <Link :href="route('profile.edit')" class="rounded px-2 py-1 hover:bg-gray-100">{{ user.name }}</Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="rounded px-2 py-1 text-gray-500 hover:bg-gray-100 hover:text-gray-900"
                        >
                            Log out
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="rounded px-2 py-1 hover:bg-gray-100">Log in</Link>
                        <Link
                            :href="route('register')"
                            class="rounded-md bg-gray-900 px-3 py-1.5 text-white hover:bg-gray-700"
                        >
                            Register
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6">
            <slot />
        </main>

        <footer class="mt-12 border-t border-gray-200 py-8 text-center text-xs text-gray-400">
            Armory — demo storefront. All products & images are fictitious.
        </footer>
    </div>
</template>
