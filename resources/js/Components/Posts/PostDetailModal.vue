<script setup lang="ts">
import { computed, onMounted, onUnmounted } from 'vue';
import type { Post } from '@/types';
import { XMarkIcon, ClockIcon, FlagIcon, CheckIcon } from '@heroicons/vue/24/outline';

const props = defineProps<{
    post: Post | null;
    show: boolean;
}>();

const emit = defineEmits<{ close: []; 'toggle-flag': [] }>();

const MOOD_DOT: Record<string, string> = {
    excited:  'bg-amber-400',
    content:  'bg-green-500',
    drained:  'bg-purple-400',
    stressed: 'bg-orange-500',
};

const MOOD_LABEL: Record<string, string> = {
    excited:  'Excited',
    content:  'Content',
    drained:  'Drained',
    stressed: 'Stressed',
};

const MOOD_BADGE: Record<string, string> = {
    excited:  'bg-amber-50 text-amber-500 border border-amber-200',
    content:  'bg-green-50 text-green-600 border border-green-200',
    drained:  'bg-purple-50 text-purple-500 border border-purple-200',
    stressed: 'bg-orange-50 text-orange-500 border border-orange-200',
};

const AVATAR_PALETTE = [
    'bg-amber-400',
    'bg-emerald-500',
    'bg-sky-500',
    'bg-violet-500',
    'bg-rose-400',
    'bg-teal-500',
    'bg-indigo-400',
    'bg-orange-400',
];

function avatarColor(name: string | null): string {
    if (!name) return 'bg-gray-400';
    return AVATAR_PALETTE[name.charCodeAt(0) % AVATAR_PALETTE.length];
}

const moodKey = computed(() => props.post?.mood?.toLowerCase() ?? '');

const formattedDate = computed(() => {
    if (!props.post) return '';
    const today = new Date().toISOString().slice(0, 10);
    return props.post.date === today ? 'Today' : props.post.date;
});

function onEscape(e: KeyboardEvent) {
    if (e.key === 'Escape' && props.show) emit('close');
}

onMounted(() => document.addEventListener('keydown', onEscape));
onUnmounted(() => document.removeEventListener('keydown', onEscape));
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show && post"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
                @click.self="emit('close')"
            >
                <Transition
                    enter-active-class="ease-out duration-200"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="ease-in duration-150"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-95"
                >
                    <div
                        v-if="show && post"
                        class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden"
                    >
                        <!-- Header -->
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                            <h2 class="text-base font-semibold text-gray-900">Post Detail</h2>
                            <button
                                @click="emit('close')"
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all"
                            >
                                <XMarkIcon class="w-4 h-4" />
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="px-6 py-5 flex flex-col gap-4">

                            <!-- Profile row -->
                            <div class="flex items-start gap-4">
                                <!-- Colored avatar -->
                                <div
                                    :class="['w-12 h-12 rounded-full flex items-center justify-center text-lg font-bold text-white shrink-0', avatarColor(post.anonymous_name)]"
                                >
                                    {{ (post.anonymous_name ?? 'U').charAt(0).toUpperCase() }}
                                </div>

                                <!-- Name + section -->
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">
                                        {{ post.anonymous_name ?? 'Anonymous' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        Section {{ post.section }}
                                    </p>
                                </div>

                                <!-- Mood + status badges -->
                                <div class="flex flex-col items-end gap-1.5 shrink-0">
                                    <span :class="['inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full', MOOD_BADGE[moodKey] ?? 'bg-gray-100 text-gray-500 border border-gray-200']">
                                        <span :class="['w-2 h-2 rounded-full', MOOD_DOT[moodKey] ?? 'bg-gray-400']"></span>
                                        {{ MOOD_LABEL[moodKey] ?? post.mood }}
                                    </span>
                                    <span :class="[
                                        'inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full border',
                                        post.status === 'flagged'
                                            ? 'bg-red-50 text-red-500 border-red-200'
                                            : 'bg-green-50 text-green-600 border-green-200',
                                    ]">
                                        <component :is="post.status === 'flagged' ? FlagIcon : CheckIcon" class="w-3 h-3" />
                                        {{ post.status === 'flagged' ? 'Flagged' : 'Safe' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Info grid -->
                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-gray-50 rounded-xl px-4 py-3">
                                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-1">Section</p>
                                    <p class="text-sm font-bold text-gray-800">{{ post.section }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl px-4 py-3">
                                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-1">Mood</p>
                                    <p class="text-sm font-bold text-gray-800 capitalize">{{ post.mood }}</p>
                                </div>
                            </div>

                            <!-- Timestamp -->
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <ClockIcon class="w-3 h-3" />
                                Posted {{ formattedDate }} at {{ post.time }}
                            </div>

                            <!-- Post content -->
                            <div class="bg-gray-50 rounded-xl px-4 py-4">
                                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-2">Post Content</p>
                                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">
                                    {{ post.content ?? 'No content provided.' }}
                                </p>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-2">
                            <button
                                @click="emit('toggle-flag')"
                                :class="[
                                    'inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg border transition-all',
                                    post.status === 'flagged'
                                        ? 'border-green-500 text-green-600 hover:bg-green-500 hover:text-white'
                                        : 'border-red-400 text-red-500 hover:bg-red-500 hover:text-white',
                                ]"
                            >
                                <component :is="post.status === 'flagged' ? CheckIcon : FlagIcon" class="w-3 h-3" />
                                {{ post.status === 'flagged' ? 'Clear Flag' : 'Flag Post' }}
                            </button>
                            <button
                                @click="emit('close')"
                                class="px-5 py-2 text-xs font-semibold rounded-lg bg-[#4a5e3a] text-white hover:bg-[#3d4f30] transition-all"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
