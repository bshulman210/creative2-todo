<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';
import {router} from '@inertiajs/vue3';
import {ref, computed} from 'vue';
import type {Task} from '@/types';
import EditTaskModal from '@/Pages/EditTaskModal.vue';
import {EllipsisVerticalIcon, PencilSquareIcon, TrashIcon, CheckCircleIcon} from '@heroicons/vue/24/solid';
import AppButton from "@/Components/AppButton.vue";

const props = defineProps<{ todo: Task[]; done: Task[] }>();
const doneFxId = ref<number | null>(null);
const newTitle = ref('');
const openMenu = ref<number | null>(null);
const editOpen = ref(false);
const editingTask = ref<Task | null>(null);
const menuPos = ref<{ left: number; top: number } | null>(null);

// Setting maximum length for the new task title (set to 255 per the server side)
const MAX_TITLE = 255;
const titleLength = computed(() => newTitle.value.length);
const tooLong = computed(() => titleLength.value > MAX_TITLE);

// Marks the task as done with simple animation
function markDoneFxThenToggle(id: number) {
    doneFxId.value = id;

    setTimeout(() => {
        router.post(route('tasks.toggle', id), {}, {
            preserveScroll: true,
            onFinish: () => {
                doneFxId.value = null;
            }
        });
    }, 380); // <- slightly longer than the CSS animation
}

function startEdit(t: Task) {
    openMenu.value = null;
    editingTask.value = t;
    editOpen.value = true;
}

function destroyTask(id: number) {
    openMenu.value = null;
    router.delete(route('tasks.destroy', id), {preserveScroll: true});
}

function addTask() {
    if (!newTitle.value.trim() || tooLong.value) return;
    router.post(route('tasks.store'), {title: newTitle.value}, {preserveScroll: true});
    newTitle.value = '';
}

function openActionMenu(event: MouseEvent, id: number) {
    const btn = event.currentTarget as HTMLElement;
    const rect = btn.getBoundingClientRect();

    // toggling open & close
    openMenu.value = openMenu.value === id ? null : id;

    if (openMenu.value) {
        const menuWidth = 160; // ≈ w-32
        const left = Math.min(window.innerWidth - menuWidth - 8, rect.right - menuWidth);
        const top = rect.bottom + 8;
        menuPos.value = {left, top};
    } else {
        menuPos.value = null;
    }
}

// Added these listeners to close the action menu when scrolling or resizing
window.addEventListener('scroll', () => (openMenu.value = null), {passive: true});
window.addEventListener('resize', () => (openMenu.value = null));

</script>

<template>
    <Head title="Dashboard"/>

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                My Tasks
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="min-h-screen bg-slate-50 py-10">
                    <div class="mx-auto max-w-3xl rounded-2xl bg-white p-8 shadow-sm">
                        <h1 class="text-3xl font-extrabold tracking-tight">My Tasks</h1>

                        <!-- To-Do -->
                        <section class="mt-8">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">
                                To-Do
                            </h2>

                            <!-- scroll container -->
                            <div class="mt-3 max-h-[21rem] overflow-y-auto overscroll-contain pr-1 scroll-smoothbar">
                                <TransitionGroup name="list" tag="ul" class="space-y-2">
                                    <li
                                        v-for="task in props.todo"
                                        :key="task.id"
                                        class="h-12 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50/50 px-4 hover:bg-white transition"
                                    >
                                        <!-- Title & strikethrough when marking -->
                                        <div class="flex min-w-0 items-center gap-3">
                                            <span
                                                :title="task.title"
                                                class="min-w-0 text-slate-800 transition-colors duration-300 break-words line-clamp-2"
                                                :class="{ 'text-green-600 strike-sweep': doneFxId === task.id }"
                                            >
                                            {{ task.title }}
                                            </span>
                                        </div>

                                        <!-- Task actions -->
                                        <div class="relative task-menu flex items-center gap-3">
                                            <button
                                                @click="markDoneFxThenToggle(task.id)"
                                                class="relative rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-100"
                                            >
                                            <span :class="{ 'opacity-0': doneFxId === task.id }"
                                                  class="transition-opacity duration-150">
                                              Mark done
                                            </span>
                                                <span v-if="doneFxId === task.id"
                                                      class="absolute inset-0 flex items-center justify-center">
                                              <CheckCircleIcon class="h-4 w-4 text-green-600 animate-pop-in"/>
                                            </span>
                                            </button>

                                            <button
                                                @click="(event) => openActionMenu(event, task.id)"
                                                class="rounded-full p-1 hover:bg-slate-100 focus:outline-none"
                                            >
                                                <EllipsisVerticalIcon class="h-5 w-5 text-slate-500"/>
                                            </button>

                                            <!-- small actions dropdown -->
                                            <teleport to="body">
                                                <div
                                                    v-if="openMenu === task.id && menuPos"
                                                    :style="{ position: 'fixed', left: menuPos.left + 'px', top: menuPos.top + 'px', zIndex: 1000 }"
                                                    class="mt-2 w-32 rounded-md bg-white shadow-lg ring-1 ring-black/5"
                                                >
                                                    <button @click="startEdit(task)"
                                                            class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-100">
                                                        <PencilSquareIcon class="h-4 w-4 text-slate-500"/>
                                                        <span>Edit</span>
                                                    </button>
                                                    <button @click="destroyTask(task.id)"
                                                            class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                                        <TrashIcon class="h-4 w-4 text-red-500"/>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>
                                            </teleport>
                                        </div>
                                    </li>
                                </TransitionGroup>
                            </div>
                            <div class="mt-1 text-[11px] text-slate-400" v-if="props.todo.length > 6">
                                Showing 6 of {{ props.todo.length }} — scroll for more
                            </div>
                        </section>

                        <EditTaskModal
                            :open="editOpen"
                            :task="editingTask"
                            @close="editOpen = false"
                        />

                        <!-- Completed -->
                        <section class="mt-8">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">
                                Completed
                            </h2>

                            <div class="mt-3 max-h-[21rem] overflow-y-auto overscroll-contain pr-1 scroll-smoothbar">
                                <TransitionGroup name="list" tag="ul" class="space-y-2">
                                    <li
                                        v-for="task in props.done"
                                        :key="task.id"
                                        class="h-12 flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 text-slate-400"
                                    >
                                      <span class="min-w-0 line-clamp-2 break-words line-through" :title="task.title">
                                        {{ task.title }}
                                      </span>
                                    </li>
                                </TransitionGroup>
                            </div>

                            <div class="mt-1 text-[11px] text-slate-400" v-if="props.done.length > 6">
                                Showing 6 of {{ props.done.length }} — scroll for more
                            </div>
                        </section>

                        <!-- New task -->
                        <section class="mt-10 rounded-2xl bg-slate-50 p-4">
                            <label class="mb-2 block text-sm font-medium text-slate-700">New Task</label>
                            <div class="flex gap-2">
                                <input
                                    v-model="newTitle"
                                    @keyup.enter="!tooLong && addTask()"
                                    :maxlength="MAX_TITLE"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:ring-2 focus:ring-slate-400"
                                    placeholder="Type a task and press Enter"
                                />
                                <AppButton @click="addTask" :disabled="tooLong" label="Add"/>
                            </div>
                            <div class="mt-1 pl-0 text-xs" :class="tooLong ? 'text-red-500' : 'text-slate-400'">
                                {{ titleLength }} / {{ MAX_TITLE }}
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
