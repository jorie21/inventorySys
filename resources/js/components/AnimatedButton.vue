<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    color: {
        type: String,
        default: '#000000',
    },
    duration: {
        type: Number,
        default: 600,
    },
    textHoverColor: {
        type: String,
        default: '#ffffff',
    },
    textColor: {
        type: String,
        default: '#000000',
    },
});

const hover = ref(false);

const waterStyle = computed(() => ({
    backgroundColor: props.color,
    transitionDuration: `${props.duration}ms`,
}));

const textStyle = computed(() => ({
    color: hover.value ? props.textHoverColor : props.textColor,
}));
</script>

<template>
    <button
        class="group relative overflow-hidden border border-black p-4 rounded-sm font-mono text-xs tracking-widest uppercase"
        @mouseenter="hover = true"
        @mouseleave="hover = false"
    >
        <!-- Water Layer -->
        <span
            class="absolute inset-0 origin-left scale-x-0 transition-transform ease-out group-hover:scale-x-100"
            :style="waterStyle"
        ></span>

        <!-- Text -->
        <span
            class="relative z-10 transition-colors duration-500"
            :style="textStyle"
        >
            <slot />
        </span>
    </button>
</template>
