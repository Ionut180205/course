<script setup>
import Container from "@/Components/Container.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import UpdateForm from "./UpdateForm.vue";
import DeleteForm from "./DeleteForm.vue";
import SectionBorder from "@/Components/SectionBorder.vue";
const props = defineProps({
    course: Object,
});
</script>
<template>
    <AppLayout title="Edit course">
        <template #header> Edit {{ course.id }} </template>

        <Container class="py-16">
            <UpdateForm :course="course"></UpdateForm>
            <SectionBorder></SectionBorder>
            <DeleteForm :course="course"></DeleteForm>
        </Container>
    </AppLayout>
</template>
