<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    profile: { type: Object, default: null },
    idTypes: { type: Array, default: () => [] },
    states: { type: Array, default: () => [] },
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const idTypeLabels = {
    drivers_license: "Driver's License",
    state_id: 'State ID',
    passport: 'Passport',
    military_id: 'Military ID',
};

const statusStyles = {
    verified: 'bg-emerald-100 text-emerald-700',
    pending: 'bg-amber-100 text-amber-700',
    rejected: 'bg-rose-100 text-rose-700',
};

const form = useForm({
    _method: 'PATCH',
    date_of_birth: props.profile?.date_of_birth ?? '',
    phone: props.profile?.phone ?? '',
    id_type: props.profile?.id_type ?? '',
    id_number: '',
    ssn: '',
    address_line1: props.profile?.address_line1 ?? '',
    city: props.profile?.city ?? '',
    state: props.profile?.state ?? '',
    postal_code: props.profile?.postal_code ?? '',
    id_front: null,
    id_back: null,
    certified_eligible: props.profile?.certified_eligible ?? false,
    newsletter_opt_in: props.profile?.newsletter_opt_in ?? false,
});

function submit() {
    // Booleans -> 1/0 so they survive multipart/form-data validation, and method-spoof to PATCH.
    form
        .transform((data) => ({
            ...data,
            certified_eligible: data.certified_eligible ? 1 : 0,
            newsletter_opt_in: data.newsletter_opt_in ? 1 : 0,
        }))
        .post(route('account.update'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => form.reset('id_front', 'id_back', 'ssn', 'id_number'),
        });
}

const docUrl = (side) => route('account.document', side) + '?t=' + Date.now();
</script>

<template>
    <Head title="Account & Verification" />

    <StorefrontLayout>
        <div class="mx-auto max-w-3xl">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Account &amp; Verification</h1>
                <span
                    v-if="profile"
                    class="rounded-full px-3 py-1 text-xs font-semibold capitalize"
                    :class="statusStyles[profile.verification_status] ?? 'bg-gray-100 text-gray-600'"
                >
                    {{ profile.verification_status }}
                </span>
            </div>

            <div
                v-if="flashSuccess"
                class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
            >
                {{ flashSuccess }}
            </div>

            <form class="space-y-6" @submit.prevent="submit">
                <!-- Personal -->
                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Personal</h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Date of birth</label>
                            <input
                                v-model="form.date_of_birth"
                                type="date"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                            />
                            <p class="mt-1 text-xs text-gray-400">Must be 18 or older.</p>
                            <p v-if="form.errors.date_of_birth" class="mt-1 text-xs text-rose-600">
                                {{ form.errors.date_of_birth }}
                            </p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Phone</label>
                            <input
                                v-model="form.phone"
                                type="tel"
                                placeholder="(555) 555-5555"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                            />
                            <p v-if="form.errors.phone" class="mt-1 text-xs text-rose-600">{{ form.errors.phone }}</p>
                        </div>
                    </div>
                </section>

                <!-- Identity (radio + sensitive fields) -->
                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Identity</h2>

                    <fieldset class="mb-4">
                        <legend class="mb-2 text-sm font-medium text-gray-700">ID type</legend>
                        <div class="flex flex-wrap gap-3">
                            <label
                                v-for="type in idTypes"
                                :key="type"
                                class="flex cursor-pointer items-center gap-2 rounded-md border px-3 py-2 text-sm"
                                :class="form.id_type === type ? 'border-rose-500 bg-rose-50' : 'border-gray-200'"
                            >
                                <input v-model="form.id_type" type="radio" :value="type" class="text-rose-600 focus:ring-rose-500" />
                                {{ idTypeLabels[type] ?? type }}
                            </label>
                        </div>
                        <p v-if="form.errors.id_type" class="mt-1 text-xs text-rose-600">{{ form.errors.id_type }}</p>
                    </fieldset>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">ID number</label>
                            <input
                                v-model="form.id_number"
                                type="text"
                                :placeholder="profile?.id_type ? '•••••• (on file)' : 'ID / license number'"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                            />
                            <p v-if="form.errors.id_number" class="mt-1 text-xs text-rose-600">{{ form.errors.id_number }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Social Security Number
                                <span v-if="profile?.ssn_last4" class="font-normal text-gray-400">(on file: {{ profile.ssn_last4 }})</span>
                            </label>
                            <input
                                v-model="form.ssn"
                                type="text"
                                inputmode="numeric"
                                autocomplete="off"
                                :placeholder="profile?.ssn_last4 ? 'Enter to replace' : '123-45-6789'"
                                class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500"
                            />
                            <p class="mt-1 text-xs text-gray-400">Stored encrypted; never shown back in full.</p>
                            <p v-if="form.errors.ssn" class="mt-1 text-xs text-rose-600">{{ form.errors.ssn }}</p>
                        </div>
                    </div>
                </section>

                <!-- Address -->
                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Address</h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-6">
                        <div class="sm:col-span-6">
                            <label class="mb-1 block text-sm font-medium text-gray-700">Street address</label>
                            <input v-model="form.address_line1" type="text" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500" />
                            <p v-if="form.errors.address_line1" class="mt-1 text-xs text-rose-600">{{ form.errors.address_line1 }}</p>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="mb-1 block text-sm font-medium text-gray-700">City</label>
                            <input v-model="form.city" type="text" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500" />
                            <p v-if="form.errors.city" class="mt-1 text-xs text-rose-600">{{ form.errors.city }}</p>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="mb-1 block text-sm font-medium text-gray-700">State</label>
                            <select v-model="form.state" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                                <option value="" disabled>—</option>
                                <option v-for="st in states" :key="st" :value="st">{{ st }}</option>
                            </select>
                            <p v-if="form.errors.state" class="mt-1 text-xs text-rose-600">{{ form.errors.state }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-sm font-medium text-gray-700">ZIP</label>
                            <input v-model="form.postal_code" type="text" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500" />
                            <p v-if="form.errors.postal_code" class="mt-1 text-xs text-rose-600">{{ form.errors.postal_code }}</p>
                        </div>
                    </div>
                </section>

                <!-- ID document uploads -->
                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-1 text-sm font-bold uppercase tracking-wide text-gray-500">ID Photos</h2>
                    <p class="mb-4 text-xs text-gray-400">Stored privately; only you (and admins) can retrieve them.</p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div v-for="side in ['front', 'back']" :key="side">
                            <label class="mb-1 block text-sm font-medium capitalize text-gray-700">ID {{ side }}</label>
                            <img
                                v-if="(side === 'front' && profile?.has_id_front) || (side === 'back' && profile?.has_id_back)"
                                :src="docUrl(side)"
                                :alt="`ID ${side}`"
                                class="mb-2 h-28 w-full rounded-md border border-gray-200 object-cover"
                            />
                            <input
                                type="file"
                                accept="image/*"
                                class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-gray-900 file:px-3 file:py-1.5 file:text-white hover:file:bg-gray-700"
                                @input="form[side === 'front' ? 'id_front' : 'id_back'] = $event.target.files[0]"
                            />
                            <p v-if="form.errors[side === 'front' ? 'id_front' : 'id_back']" class="mt-1 text-xs text-rose-600">
                                {{ form.errors[side === 'front' ? 'id_front' : 'id_back'] }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Certifications (checkboxes) -->
                <section class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-500">Certifications</h2>
                    <label class="flex items-start gap-3 text-sm text-gray-700">
                        <input v-model="form.certified_eligible" type="checkbox" class="mt-0.5 rounded border-gray-300 text-rose-600 focus:ring-rose-500" />
                        <span>I certify that I am legally eligible to purchase firearms and am not a prohibited person.</span>
                    </label>
                    <p v-if="form.errors.certified_eligible" class="ml-7 mt-1 text-xs text-rose-600">{{ form.errors.certified_eligible }}</p>
                    <label class="mt-3 flex items-start gap-3 text-sm text-gray-700">
                        <input v-model="form.newsletter_opt_in" type="checkbox" class="mt-0.5 rounded border-gray-300 text-rose-600 focus:ring-rose-500" />
                        <span>Email me deals and new arrivals.</span>
                    </label>
                </section>

                <div class="flex items-center justify-end gap-3">
                    <span v-if="form.recentlySuccessful" class="text-sm text-emerald-600">Saved.</span>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-xl bg-gray-900 px-6 py-2.5 font-semibold text-white transition hover:bg-gray-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving…' : 'Save account details' }}
                    </button>
                </div>
            </form>
        </div>
    </StorefrontLayout>
</template>
