<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import FilterTabs from '@/Components/Filters/FilterTabs.vue';
import PostCard from '@/Components/Posts/PostCard.vue';
import PostDetailModal from '@/Components/Posts/PostDetailModal.vue';
import type { Post, PaginatedPosts, PostFilters } from '@/types';
import type { FilterTab } from '@/Components/Filters/FilterTabs.vue';
import { DocumentTextIcon } from '@heroicons/vue/24/outline';

const props = defineProps<{
    posts: PaginatedPosts;
    filters: PostFilters;
}>();

const selectedPost = ref<Post | null>(null);

function openPost(post: Post) {
    selectedPost.value = post;
}

function closePost() {
    selectedPost.value = null;
}

/** Server-side filtering triggered via Inertia request */
const activeFilter = computed<string>(() => {
    const cap = (s: string) => s.charAt(0).toUpperCase() + s.slice(1);
    if (props.filters.status) return cap(props.filters.status);
    if (props.filters.section) return props.filters.section;
    if (props.filters.mood) return cap(props.filters.mood);
    return 'All';
});

const tabs: FilterTab[] = [
    { label: 'All', value: 'All' },
    { label: 'Flagged', value: 'Flagged', badgeInactiveClass: 'bg-status-flagged-bg text-status-flagged' },
    { label: 'Safe', value: 'Safe', badgeInactiveClass: 'bg-status-safe-bg text-status-safe' },
];

function buildParams(overrides: Record<string, string> = {}): Record<string, string> {
    const base: Record<string, string> = {};
    if (props.filters.status)  base.status  = props.filters.status;
    if (props.filters.section) base.section = props.filters.section;
    if (props.filters.mood)    base.mood    = props.filters.mood;
    if (props.filters.sort)    base.sort    = props.filters.sort;
    return { ...base, ...overrides };
}

function setFilter(filter: string) {
    const params = filter === 'All'
        ? (props.filters.sort ? { sort: props.filters.sort } : {})
        : buildParams({ status: filter.toLowerCase() });

    router.get(route('post-management.index'), params, { preserveState: true, replace: true });
}

function toggleSort() {
    const next = props.filters.sort === 'asc' ? 'desc' : 'asc';
    router.get(route('post-management.index'), buildParams({ sort: next }), { preserveState: true, replace: true });
}

function goToPage(page: number) {
    router.get(route('post-management.index'), buildParams({ page: String(page) }), { preserveState: true, replace: true });
}

/** Inertia PATCH request to toggle post flag state */
function toggleFlag(post: Post) {
    router.patch(route('post-management.toggle-status', post.id), {}, {
        preserveScroll: true,
        only: ['posts', 'filters'],
        onSuccess: () => closePost(),
    });
}
</script>

<template>

    <Head title="Posts" />

    <!-- Admin layout wrapper container -->
    <AdminLayout title="Posts">
        <div class="space-y-5">

            <!-- Filter tabs + sort toggle row -->
            <div class="flex items-center justify-between gap-3">
                <FilterTabs :model-value="activeFilter" :tabs="tabs" @update:model-value="setFilter" />

                <button @click="toggleSort"
                    class="shrink-0 flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-border-light text-text-secondary hover:bg-hover-soft transition-all">
                    <i :class="['fas text-[10px]', filters.sort === 'asc' ? 'fa-arrow-up' : 'fa-arrow-down']"></i>
                    {{ filters.sort === 'asc' ? 'Oldest first' : 'Latest first' }}
                </button>
            </div>

            <!-- Responsive grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                <!-- Render post card items -->
                <PostCard
                    v-for="post in posts.data"
                    :key="post.id"
                    :post="post"
                    @toggle-flag="toggleFlag(post)"
                    @view="openPost(post)"
                />

                <!-- Empty state when no posts -->
                <div v-if="posts.data.length === 0"
                    class="col-span-full py-20 flex flex-col items-center gap-3 text-text-muted">
                    <DocumentTextIcon class="w-10 h-10 opacity-20" />
                    <p class="text-sm">No posts in this category</p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="posts.meta.last_page > 1" class="flex items-center justify-between gap-2 pt-1">
                <p class="text-xs text-text-muted">
                    Page {{ posts.meta.current_page }} of {{ posts.meta.last_page }}
                    <span class="ml-1 opacity-60">({{ posts.meta.total }} posts)</span>
                </p>

                <div class="flex items-center gap-1">
                    <button
                        :disabled="posts.meta.current_page === 1"
                        @click="goToPage(posts.meta.current_page - 1)"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg border border-border-light text-text-secondary hover:bg-hover-soft transition-all disabled:opacity-30 disabled:cursor-not-allowed"
                    >
                        <i class="fas fa-chevron-left text-[10px]"></i>
                    </button>

                    <button
                        v-for="page in posts.meta.last_page"
                        :key="page"
                        @click="goToPage(page)"
                        :class="[
                            'px-3 py-1.5 text-xs font-medium rounded-lg border transition-all',
                            page === posts.meta.current_page
                                ? 'bg-[#4a5e3a] text-white border-[#4a5e3a]'
                                : 'border-border-light text-text-secondary hover:bg-hover-soft',
                        ]"
                    >
                        {{ page }}
                    </button>

                    <button
                        :disabled="posts.meta.current_page === posts.meta.last_page"
                        @click="goToPage(posts.meta.current_page + 1)"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg border border-border-light text-text-secondary hover:bg-hover-soft transition-all disabled:opacity-30 disabled:cursor-not-allowed"
                    >
                        <i class="fas fa-chevron-right text-[10px]"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Post detail modal -->
        <PostDetailModal
            :show="selectedPost !== null"
            :post="selectedPost"
            @close="closePost"
            @toggle-flag="selectedPost && toggleFlag(selectedPost)"
        />
    </AdminLayout>
</template>
