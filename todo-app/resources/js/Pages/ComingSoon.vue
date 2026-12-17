<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    section: { type: String, required: true },
});
</script>

<template>
    <AppLayout>
        <div class="text-center py-12">
            <h1 class="text-2xl font-semibold text-slate-700">{{ section }}</h1>
            <p class="text-slate-500 mt-2">This view is scheduled for a later sprint slice.</p>
        </div>
    </AppLayout>
</template>