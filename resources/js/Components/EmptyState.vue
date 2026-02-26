<script setup>
defineProps({
    message: {
        type: String,
        required: true,
    },
    centered: {
        type: Boolean,
        default: true,
    },
});
</script>

<template>
    <div :class="['py-6 text-gray-500', { 'text-center': centered }]">
        {{ message }}
    </div>
</template>
