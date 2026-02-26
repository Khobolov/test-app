<script setup>
import { computed } from 'vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: 'text',
    },
    error: {
        type: String,
        default: '',
    },
    modelValue: {
        type: [String, Number],
        default: '',
    },
    placeholder: {
        type: String,
        default: '',
    },
    autocomplete: {
        type: String,
        default: '',
    },
    required: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue']);

const hasError = computed(() => !!props.error);

const inputClasses = computed(() => {
    const baseClasses = 'mt-1 block w-full border rounded-md shadow-sm py-2 px-3 focus:outline-none sm:text-sm';
    const normalClasses = 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500';
    const errorClasses = 'text-red-900 focus:ring-red-500 focus:border-red-500 border-red-300';

    return `${baseClasses} ${hasError.value ? errorClasses : normalClasses}`;
});

const handleInput = (event) => {
    emit('update:modelValue', event.target.value);
};
</script>

<template>
    <div>
        <InputLabel :for="id" :value="label" :required="required" />
        <input
            :id="id"
            :type="type"
            :value="modelValue"
            @input="handleInput"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            :class="inputClasses"
            :required="required"
        />
        <InputError v-if="hasError" class="mt-2" :message="error" />
    </div>
</template>
