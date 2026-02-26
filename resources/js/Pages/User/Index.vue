<script setup>
import Pagination from "@/Components/Pagination.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import PageContainer from "@/Components/PageContainer.vue";
import PageHeader from "@/Components/PageHeader.vue";
import SearchInput from "@/Components/SearchInput.vue";
import Table from "@/Components/Table.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Toast from "@/Components/Toast.vue";
import { Head, Link, router } from "@inertiajs/vue3";
import { useSearch } from "@/composables/useSearch";
import { ref, watch, onMounted, onUnmounted } from "vue";

const deleteUser = (userId) => {
    if (confirm('Are you sure you want to delete this user?')) {
        router.delete(route('users.destroy', userId), {
            preserveScroll: true,
        });
    }
};

const props = defineProps({
    users: {
        type: Object,
    },
});

const { searchTerm, pageNumberUpdated } = useSearch('users.index');

const columns = [
    { key: 'id', label: 'ID', primary: true },
    { key: 'first_name', label: 'First Name', primary: true },
    { key: 'last_name', label: 'Last Name', primary: true },
    { key: 'email', label: 'Email' },
    { key: 'created_at', label: 'Created at' },
    { key: 'actions', label: 'Actions' },
];

const users = ref(props.users);
const showToast = ref(false);
const toastMessage = ref('');
const toastType = ref('info');

watch(
    () => props.users,
    (newUsers) => {
        users.value = newUsers;
    },
    { deep: true }
);

let channel = null;

onMounted(() => {
    channel = window.Echo.channel('users');

    channel.listen('.user.updated', (event) => {
        console.log('User updated event received:', event);

        const updatedUser = event.user;

        const userIndex = users.value.data.findIndex(u => u.id === updatedUser.id);

        if (userIndex !== -1) {
            users.value.data[userIndex] = updatedUser;

            toastMessage.value = `User ${updatedUser.first_name} ${updatedUser.last_name} was updated`;
            toastType.value = 'info';
            showToast.value = true;
        }
    });

    channel.subscribed(() => {
        console.log('Successfully subscribed to users channel');
    });

    channel.error((error) => {
        console.error('Channel subscription error:', error);
        toastMessage.value = 'Real-time updates unavailable. Please refresh to see latest changes.';
        toastType.value = 'warning';
        showToast.value = true;
    });
});

onUnmounted(() => {
    if (channel) {
        window.Echo.leave('users');
        channel = null;
    }
});

const closeToast = () => {
    showToast.value = false;
};
</script>

<template>
    <Head title="Users" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Users
            </h2>
        </template>

        <Toast
            :show="showToast"
            :message="toastMessage"
            :type="toastType"
            @close="closeToast"
        />

        <PageContainer>
            <PageHeader
                title="Users"
                description="A list of all users in the system."
            >
                <template #actions>
                    <Link :href="route('users.create')">
                        <PrimaryButton>
                            Create User
                        </PrimaryButton>
                    </Link>
                </template>
            </PageHeader>

            <div class="mt-6">
                <SearchInput
                    v-model="searchTerm"
                    placeholder="Search users by name or email..."
                />
            </div>

            <Table :columns="columns" :data="users.data" :key="users.data.map(u => u.id).join('-')">
                <template #cell-id="{ row }">
                    <Link
                        :href="route('users.show', row.id)"
                        class="text-indigo-600 hover:text-indigo-900 transition-colors"
                    >
                        {{ row.id }}
                    </Link>
                </template>

                <template #cell-actions="{ row }">
                    <div class="flex gap-3">
                        <Link
                            :href="route('users.edit', row.id)"
                            class="text-indigo-600 hover:text-indigo-900 transition-colors"
                        >
                            Edit
                        </Link>
                        <button
                            @click="deleteUser(row.id)"
                            class="text-red-600 hover:text-red-900 transition-colors"
                        >
                            Delete
                        </button>
                    </div>
                </template>
            </Table>

            <Pagination
                :data="users"
                :pageNumberUpdated="pageNumberUpdated"
            />
        </PageContainer>
    </AppLayout>
</template>
