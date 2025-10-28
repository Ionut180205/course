<script setup>
import ActionSection from "@/Components/ActionSection.vue";
import ConfirmationModal from "@/Components/ConfirmationModal.vue";
import DangerButton from "@/Components/DangerButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
const open = ref(false);
const props = defineProps({
    course: Object,
});
const deleteCourse = () => {
    router.delete(route("courses.delete", { course: props.course.id }));
};
</script>

<template>
    <ActionSection>
        <template #title> Delete your course </template>

        <template #description> This section deletes your course </template>

        <template #content>
            <DangerButton @click="open = true">Delete Course</DangerButton>
            <ConfirmationModal @close="open = false" :show="open">
                <template #title>Are you sure ?</template>
                <template #content
                    >Are you sure you want to delete course #{{ course.id }}
                    {{ course.name }}</template
                >
                <template #footer>
                    <DangerButton @click="deleteCourse()" class="mr-2"
                        >Delete</DangerButton
                    >
                    <SecondaryButton @click="open = false"
                        >Cancel</SecondaryButton
                    >
                </template>
            </ConfirmationModal>
        </template>
    </ActionSection>
</template>
