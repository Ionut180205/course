<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { router, usePage } from "@inertiajs/vue3";
import MyCourses from "./MyCourses.vue";
import Container from "@/Components/Container.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const page = usePage();

const props = defineProps({
    courses: Array,
});

const createCourse = () => {
    router.post(route("courses.create", { user: page.props.auth.user.id }));
};
</script>

<template>
    <AppLayout title="Courses">
        <template #header> Courses </template>
        <div>This is where our courses will be.</div>
        <Container class="py-16">
            <MyCourses :courses="courses" />
            <div class="mt-8">
                <PrimaryButton @click="createCourse()"
                    >Create Course</PrimaryButton
                >
            </div>
        </Container>
    </AppLayout>
</template>
