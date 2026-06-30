<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile" />

    <StorefrontLayout>
        <div class="mx-auto max-w-3xl space-y-6">
            <h1 class="text-2xl font-bold text-gray-900">Profile &amp; Login</h1>

            <div class="rounded-xl border border-gray-200 bg-white p-6">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-xl"
                />
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </StorefrontLayout>
</template>
