<script setup>
import FormInput from '@/Components/FormInput.vue';

const props = defineProps({
    address: {
        type: Object,
        required: true,
    },
    index: {
        type: Number,
        required: true,
    },
    errors: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(['update:address', 'remove']);

const updateField = (field, value) => {
    emit('update:address', { ...props.address, [field]: value });
};
</script>

<template>
    <div class="mb-6 border border-gray-300 rounded-md p-4 bg-white shadow-sm hover:shadow-md transition-shadow">
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-md font-medium text-gray-900">Address {{ index + 1 }}</h4>
            <button
                type="button"
                @click="$emit('remove')"
                class="text-red-600 hover:text-red-800 text-sm font-medium transition-colors duration-200"
            >
                Remove
            </button>
        </div>

        <div class="grid grid-cols-6 gap-4">
            <div class="col-span-6 sm:col-span-3">
                <FormInput
                    :id="`country_${index}`"
                    label="Country"
                    :model-value="address.country"
                    @update:model-value="updateField('country', $event)"
                    :error="errors[`addresses.${index}.country`]"
                />
            </div>

            <div class="col-span-6 sm:col-span-3">
                <FormInput
                    :id="`city_${index}`"
                    label="City"
                    :model-value="address.city"
                    @update:model-value="updateField('city', $event)"
                    :error="errors[`addresses.${index}.city`]"
                />
            </div>

            <div class="col-span-6 sm:col-span-3">
                <FormInput
                    :id="`post_code_${index}`"
                    label="Post Code"
                    :model-value="address.post_code"
                    @update:model-value="updateField('post_code', $event)"
                    :error="errors[`addresses.${index}.post_code`]"
                />
            </div>

            <div class="col-span-6 sm:col-span-3">
                <FormInput
                    :id="`street_${index}`"
                    label="Street"
                    :model-value="address.street"
                    @update:model-value="updateField('street', $event)"
                    :error="errors[`addresses.${index}.street`]"
                />
            </div>
        </div>
    </div>
</template>
