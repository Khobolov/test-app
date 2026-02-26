<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
    description: {
        type: String,
        default: '',
    },
    noPadding: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div v-if="title || description || $slots.header" class="px-4 py-5 sm:px-6">
            <slot name="header">
                <h3 v-if="title" class="text-lg leading-6 font-medium text-gray-900">
                    {{ title }}
                </h3>
                <p v-if="description" class="mt-1 max-w-2xl text-sm text-gray-500">
                    {{ description }}
                </p>
            </slot>
        </div>
        <div :class="{ 'border-t border-gray-200': title || description || $slots.header }">
            <div :class="{ 'px-4 py-5 sm:px-6': !noPadding }">
                <slot />
            </div>
        </div>
    </div>
</template>
