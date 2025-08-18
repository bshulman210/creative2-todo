<script setup lang="ts">
import {ref, watch, onMounted, onBeforeUnmount} from 'vue';
import {router} from '@inertiajs/vue3';
import AppButton from "@/Components/AppButton.vue";

type Task = {
    id: number
    title: string
}

const props = defineProps<{
    open: boolean
    task: Task | null
}>();

const emit = defineEmits<{
    (e: 'close'): void
    (e: 'saved'): void
}>();

const title = ref('');

// this keeps local input in sync when a new task is passed in
watch(() => props.task, (task) => {
    title.value = task?.title ?? '';
}, {immediate: true});

function close() {
    emit('close');
}

function save() {
    if (!props.task) return;
    router.patch(route('tasks.update', props.task.id), {title: title.value}, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            emit('saved');
            emit('close');
        }
    });
}

function onKey(e: KeyboardEvent) {
    if (e.key === 'Escape') close();
}

onMounted(() => document.addEventListener('keydown', onKey));
onBeforeUnmount(() => document.removeEventListener('keydown', onKey));
</script>

<template>
    <teleport to="body">
        <div
            v-if="open"
            class="fixed inset-0 z-[1000] flex items-center justify-center"
            aria-modal="true"
            role="dialog"
        >
            <!-- backdrop -->
            <div class="absolute inset-0 bg-black/40" @click="close"/>

            <!-- panel -->
            <div
                class="relative z-10 w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-black/10"
            >
                <h3 class="text-lg font-semibold text-slate-900">Edit task</h3>

                <label class="mt-4 block text-sm font-medium text-slate-700">Task name</label>
                <input
                    v-model="title"
                    type="text"
                    class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-400"
                    placeholder="Enter task title"
                    @keyup.enter="save"
                    autofocus
                />

                <div class="mt-6 flex justify-end gap-2">
                    <button @click="close"
                            class="rounded-xl border border-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-100">
                        Cancel
                    </button>
                    <AppButton label="Save" @click="save"/>
                </div>
            </div>
        </div>
    </teleport>
</template>
