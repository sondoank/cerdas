<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: false,
    },
    to: {
        type: String,
        required: false,
    },
    active: {
        type: Boolean,
    },
});

const classes = computed(() =>
    props.active
        ? 'active'
        : '',
);


</script>

<template>
    <Link :href="props.to" :class="classes">
        <slot />
    </Link>
</template>
