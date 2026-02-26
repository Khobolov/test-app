<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import PageContainer from "@/Components/PageContainer.vue";
import Card from "@/Components/Card.vue";
import DetailRow from "@/Components/DetailRow.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import EmptyState from "@/Components/EmptyState.vue";
import ArrowLeft from "@/Components/Icons/ArrowLeft.vue";
import Edit from "@/Components/Icons/Edit.vue";

defineProps({
    user: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="User Details" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                User Details
            </h2>
        </template>

        <PageContainer>
            <div class="mb-6 flex gap-3">
                <Link :href="route('users.index')">
                    <SecondaryButton>
                        <ArrowLeft class="mr-2" />
                        Back to Users
                    </SecondaryButton>
                </Link>
                <Link :href="route('users.edit', user.data.id)">
                    <PrimaryButton>
                        <Edit class="mr-2" />
                        Edit User
                    </PrimaryButton>
                </Link>
            </div>

            <Card
                title="User Information"
                description="Personal details and information."
                class="mb-6"
                no-padding
            >
                <dl>
                    <DetailRow label="ID" :value="user.data.id" stripe />
                    <DetailRow label="First Name" :value="user.data.first_name" />
                    <DetailRow label="Last Name" :value="user.data.last_name" stripe />
                    <DetailRow label="Email Address" :value="user.data.email" />
                    <DetailRow label="Created at" :value="user.data.created_at" stripe />
                    <DetailRow label="Updated at" :value="user.data.updated_at" />
                </dl>
            </Card>

            <Card
                title="Addresses"
                description="List of all addresses for this user."
                no-padding
            >
                <div v-if="user.data.addresses && user.data.addresses.length > 0">
                    <div
                        v-for="(address, index) in user.data.addresses"
                        :key="address.id"
                        class="px-4 py-5 sm:px-6"
                        :class="{ 'bg-gray-50': index % 2 === 0, 'bg-white': index % 2 !== 0 }"
                    >
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Country
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ address.country }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    City
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ address.city }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Post Code
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ address.post_code }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Street
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ address.street }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
                <EmptyState v-else message="No addresses found for this user." />
            </Card>
        </PageContainer>
    </AppLayout>
</template>
