<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    InboxIcon,
    ClockIcon,
    CheckCircleIcon,
    ChartBarIcon,
    Cog6ToothIcon,
    PlusCircleIcon,
    ClipboardDocumentCheckIcon,
} from '@heroicons/vue/24/outline';
import TaskFormModal from '@/Components/TaskFormModal.vue';

const page = usePage();
const showingTaskModal = ref(false);
const showingUserMenu = ref(false);

const navItems = [
    { label: 'Inbox',     route: 'inbox',     icon: InboxIcon },
    { label: 'Stale',     route: 'stale',     icon: ClockIcon },
    { label: 'Completed', route: 'completed', icon: CheckCircleIcon },
    { label: 'Insights',  route: 'insights',  icon: ChartBarIcon },
    { label: 'Settings',  route: 'settings',  icon: Cog6ToothIcon },
];
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <!-- Top navigation -->
        <nav class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Left: logo + desktop nav -->
                    <div class="flex items-center gap-6">
                        <Link :href="route('dashboard')" class="text-xl font-semibold text-slate-800">
                            <div class = "inline-flex items-center gap-2">
                                <ClipboardDocumentCheckIcon class="h-10 w-10 shrink-0 text-slate-900" />
                                <span>To-do</span>
                            </div>    
                        </Link>
                        <div class="hidden md:flex items-center gap-1">
                            <Link
                                v-for="item in navItems"
                                :key="item.route"
                                :href="route(item.route)"
                                class="px-3 py-2 rounded-md text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100"
                                :class="{ 'bg-slate-100 text-slate-900': route().current(item.route) }"
                            >
                                <div class="inline-flex items-center gap-2">
                                    <component :is="item.icon" class="w-5 h-5 shrink-0" />
                                    <span>{{ item.label }}</span>
                                </div>
                            </Link>
                        </div>
                    </div>

                    <!-- Right: Quick Add + user menu -->
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="showingTaskModal = true"
                            class="px-3 py-1.5 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                        >
                            <div class="inline-flex items-center gap-2">
                                <PlusCircleIcon class="w-5 h-5 shrink-0 stroke-[2]" />
                                <span>New Task</span>
                            </div>
                        </button>

                        <div class="relative">
                            <button
                                type="button"
                                @click="showingUserMenu = !showingUserMenu"
                                class="flex items-center gap-2 px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100"
                            >
                                {{ page.props.auth.user.name }}
                            </button>
                            <div
                                v-show="showingUserMenu"
                                class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-md shadow-lg z-40"
                            >
                                <Link
                                    :href="route('profile.edit')"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100"
                                >
                                    Profile
                                </Link>
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-100"
                                >
                                    Log Out
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile nav -->
                <div class="md:hidden pb-2 flex flex-wrap gap-1">
                    <Link
                        v-for="item in navItems"
                        :key="item.route"
                        :href="route(item.route)"
                        class="px-2 py-1.5 rounded text-xs font-medium text-slate-600 hover:bg-slate-100"
                        :class="{ 'bg-slate-100 text-slate-900': route().current(item.route) }"
                    >
                        
                        <div class="inline-flex items-center gap-2">
                            <component :is="item.icon" class="w-5 h-5 shrink-0" />
                            <span>{{ item.label }}</span>
                        </div>
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Flash message -->
        <div v-if="page.props.flash?.success" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded-md text-sm">
                {{ page.props.flash.success }}
            </div>
        </div>

        <!-- Optional page header slot (preserved from Breeze) -->
        <header v-if="$slots.header" class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Main content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <slot />
        </main>

        <!-- Task creation modal -->
        <TaskFormModal v-model:show="showingTaskModal" />
    </div>
</template>