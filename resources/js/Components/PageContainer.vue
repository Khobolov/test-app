<script setup>
defineProps({
    maxWidth: {
        type: String,
        default: '7xl',
        validator: (value) => ['sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', '7xl'].includes(value),
    },
});
</script>

<template>
    <div class="bg-gray-100 py-10">
        <div :class="`mx-auto max-w-${maxWidth}`">
            <div class="px-4 sm:px-6 lg:px-8">
                <slot />
            </div>
        </div>
    </div>
</template>
