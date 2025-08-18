<script setup lang="ts">
    import { useAttrs } from 'vue'
    const attrs = useAttrs()
</script>

<template>
    <img
        v-bind="attrs"
        src="/c2-logo-main.png"
        alt="Application Logo"
        class="block h-16 w-auto object-contain"
    />
</template>
