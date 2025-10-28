<script setup>
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    courses: Array,
});
</script>
<template>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div
            v-for="course in courses"
            class="col-span-1 border bg-white rounded-lg shadows p-4"
        >
            <h3 class="font-bold text-gray-900">{{ course.name }}</h3>
            <p class="text-gray-600">{{ course.description }}</p>
            <div class="mt-4">
                <Link
                    :href="route('courses.view', { course: course.id })"
                    class="mr-2"
                    >View</Link
                >
                <Link :href="route('courses.edit', { course: course.id })"
                    >Edit</Link
                >
            </div>
        </div>
    </div>
</template>
