<script setup>
import Container from "@/Components/Container.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
const props = defineProps({
    course: Object,
});
</script>
<template>
    <AppLayout title="view course">
        <template #header>{{ course.name }}</template>
        <Container>
            <h2>Course Details</h2>
            <p>{{ course.id }}</p>
            <p>{{ course.name }}</p>
            <p>{{ course.description }}</p>
        </Container>
    </AppLayout>
</template>
