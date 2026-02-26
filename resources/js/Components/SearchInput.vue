<script setup>
import MagnifyingGlass from '@/Components/Icons/MagnifyingGlass.vue';

defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Search...',
    },
    id: {
        type: String,
        default: 'search',
    },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <div class="relative text-sm text-gray-800">
        <div class="absolute pl-2 left-0 top-0 bottom-0 flex items-center pointer-events-none text-gray-500">
            <MagnifyingGlass />
        </div>
        <input
            :id="id"
            type="text"
            :value="modelValue"
            @input="emit('update:modelValue', $event.target.value)"
            :placeholder="placeholder"
            class="block rounded-lg border-0 py-2 pl-10 text-gray-900 ring-1 ring-inset ring-gray-200 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
        />
    </div>
</template>
