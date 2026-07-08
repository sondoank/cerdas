<script setup>
import MainHeader from "@/Layouts/header.vue";
import MainSidebar from "@/Layouts/sidebar.vue";
import ExpiredPopup from "@/Components/ExpiredPopup.vue";
import FloatingTutorial from "@/Components/FloatingTutorial.vue";
</script>

<template>
    <MainHeader />
    <MainSidebar />
    <slot />
    <ExpiredPopup />
</template>

<!-- <script>
export default {
  name: 'MainLayout'
};
</script> -->

<script>
import { ref, onMounted, onUnmounted } from "vue";
import { router } from "@inertiajs/vue3";

export default {
    name: "MainLayout",
    setup() {
        const isLoading = ref(false);

        const startHandler = () => {
            isLoading.value = true;
        };

        const finishHandler = () => {
            isLoading.value = false;
        };

        onMounted(() => {
            // Using Inertia v1+ router for event management
            router.on("start", startHandler);
            router.on("finish", finishHandler);
            router.on("error", finishHandler);
        });

        // Clean up listeners when component is unmounted
        onUnmounted(() => {
            router.off("start", startHandler);
            router.off("finish", finishHandler);
            router.off("error", finishHandler);
        });

        return {
            isLoading,
        };
    },
};
</script>
