<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import PageContainer from "@/Components/PageContainer.vue";
import FormInput from "@/Components/FormInput.vue";
import AddressForm from "@/Components/AddressForm.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import EmptyState from "@/Components/EmptyState.vue";

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    first_name: props.user.data.first_name || "",
    last_name: props.user.data.last_name || "",
    email: props.user.data.email || "",
    addresses: props.user.data.addresses && props.user.data.addresses.length > 0
        ? props.user.data.addresses.map(addr => ({
            country: addr.country || "",
            city: addr.city || "",
            post_code: addr.post_code || "",
            street: addr.street || "",
        }))
        : [],
});

const addAddress = () => {
    form.addresses.push({
        country: "",
        city: "",
        post_code: "",
        street: "",
    });
};

const removeAddress = (index) => {
    form.addresses.splice(index, 1);
};

const updateAddress = (index, updatedAddress) => {
    form.addresses[index] = updatedAddress;
};

const submit = () => {
    form.put(route("users.update", props.user.data.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Edit User" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit User
            </h2>
        </template>

        <PageContainer>
            <form @submit.prevent="submit">
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="bg-white py-6 px-4 space-y-6 sm:p-6">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                User Information
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Update user information below.
                            </p>
                        </div>

                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <FormInput
                                    id="first_name"
                                    v-model="form.first_name"
                                    label="First Name"
                                    type="text"
                                    :error="form.errors.first_name"
                                />
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <FormInput
                                    id="last_name"
                                    v-model="form.last_name"
                                    label="Last Name"
                                    type="text"
                                    :error="form.errors.last_name"
                                />
                            </div>

                            <div class="col-span-6">
                                <FormInput
                                    id="email"
                                    v-model="form.email"
                                    label="Email Address"
                                    type="email"
                                    autocomplete="email"
                                    :error="form.errors.email"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 py-6 px-4 sm:p-6 border-t border-gray-200">
                        <div class="mb-4 flex justify-between items-center">
                            <div>
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    Addresses
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    Add one or more addresses for this user.
                                </p>
                            </div>
                            <PrimaryButton type="button" @click="addAddress">
                                Add Address
                            </PrimaryButton>
                        </div>

                        <EmptyState
                            v-if="form.addresses.length === 0"
                            message='No addresses added yet. Click "Add Address" to get started.'
                        />

                        <AddressForm
                            v-for="(address, index) in form.addresses"
                            :key="index"
                            :address="address"
                            :index="index"
                            :errors="form.errors"
                            @update:address="updateAddress(index, $event)"
                            @remove="removeAddress(index)"
                        />
                    </div>

                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6 flex justify-end gap-4">
                        <Link :href="route('users.index')">
                            <SecondaryButton type="button">
                                Cancel
                            </SecondaryButton>
                        </Link>
                        <PrimaryButton type="submit" :disabled="form.processing">
                            Update
                        </PrimaryButton>
                    </div>
                </div>
            </form>
        </PageContainer>
    </AppLayout>
</template>

