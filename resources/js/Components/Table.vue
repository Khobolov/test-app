<script setup>
defineProps({
    columns: {
        type: Array,
        required: true,
    },
    data: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <div class="mt-8 flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    v-for="column in columns"
                                    :key="column.key"
                                    scope="col"
                                    class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6"
                                >
                                    {{ column.label }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="(row, rowIndex) in data" :key="rowIndex">
                                <td
                                    v-for="column in columns"
                                    :key="column.key"
                                    :class="[
                                        'py-4 pl-4 pr-3 text-sm sm:pl-6',
                                        column.primary ? 'whitespace-nowrap font-medium text-gray-900' : 'whitespace-nowrap text-gray-500',
                                        column.key === 'actions' ? 'px-3' : ''
                                    ]"
                                >
                                    <slot :name="`cell-${column.key}`" :row="row" :index="rowIndex">
                                        {{ row[column.key] }}
                                    </slot>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
