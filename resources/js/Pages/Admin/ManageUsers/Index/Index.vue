<script setup>
import Container from "@/Components/Container.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { usePage } from "@inertiajs/vue3";

const page = usePage();

const props = defineProps({
    all_users: Array,
});
</script>
<template>
    <AppLayout>
        <template #header> Manage Users (ADMIN)</template>
        <Container class="py-16">
            {{ page }}
        </Container>
    </AppLayout>
</template>
