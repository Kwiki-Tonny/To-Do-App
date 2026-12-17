<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    show: { type: Boolean, default: false },
});

const emit = defineEmits(['update:show']);

const isOpen = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val),
});

const form = useForm({
    title: '',
    description: '',
    priority: 'medium',
    due_at: null,
    notification_offset: null,
    snooze_duration: null,
});

// Reset the form each time the modal opens.
watch(
    () => props.show,
    (open) => {
        if (open) {
            form.reset();
            form.clearErrors();
        }
    }
);

function submit() {
    form.post(route('tasks.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            isOpen.value = false;
        },
    });
}

function close() {
    isOpen.value = false;
}
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40" @click="close" />

        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">New Task</h2>
                <button
                    type="button"
                    @click="close"
                    class="p-1 rounded-md text-slate-400 hover:text-slate-600 hover:bg-slate-100"
                    aria-label="Close"
                >
                    <XMarkIcon class="w-5 h-5" />
                </button>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        autofocus
                        class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                    <p v-if="form.errors.title" class="text-xs text-red-600 mt-1">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="2"
                        class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Priority</label>
                    <select
                        v-model="form.priority"
                        class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Due</label>
                    <input
                        v-model="form.due_at"
                        type="datetime-local"
                        class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                    <p v-if="form.errors.due_at" class="text-xs text-red-600 mt-1">
                        {{ form.errors.due_at }}
                    </p>
                </div>

                <details class="text-sm">
                    <summary class="cursor-pointer text-slate-600">Advanced (per-task overrides)</summary>
                    <div class="mt-2 space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">
                                Notification lead (minutes)
                            </label>
                            <input
                                v-model.number="form.notification_offset"
                                type="number"
                                min="0"
                                class="w-full border border-slate-300 rounded-md px-3 py-1.5 text-sm"
                                placeholder="Use global default"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">
                                Snooze (minutes)
                            </label>
                            <input
                                v-model.number="form.snooze_duration"
                                type="number"
                                min="1"
                                class="w-full border border-slate-300 rounded-md px-3 py-1.5 text-sm"
                                placeholder="Use global default"
                            />
                        </div>
                    </div>
                </details>

                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button"
                        @click="close"
                        class="px-4 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving…' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>