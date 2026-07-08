<script setup>
import MainHeader from "@/js/Layouts/header.vue";
import MainSidebar from "@/js/Layouts/sidebar.vue";
</script>

<template>
    <MainHeader />
    <MainSidebar />
    <slot />
</template>

<script>
var channel = Echo.channel("apiwa");
channel.listen(".message", function (data) {
    console.log(JSON.stringify(data));
});
</script>
