<script setup lang="ts">
const props = defineProps<{
    label: string
}>();
</script>

<template>
    <button
        class="bg-[#9a40eb] hover:bg-[#228587]
           text-white font-semibold
           inline-flex items-center justify-center
           w-full md:max-w-fit
           px-5 py-2.5 md:py-2.5
           text-md md:text-md
           rounded-xl
           gap-4 md:gap-2
           transition duration-300 ease-linear"
    >
        {{ props.label }}
    </button>
</template>
