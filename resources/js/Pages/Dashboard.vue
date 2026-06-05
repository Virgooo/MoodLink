<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatCard from '@/Components/Dashboard/StatCard.vue';
import MoodEntry from '@/Components/Dashboard/MoodEntry.vue';
import MoodTrends from '@/Components/Dashboard/MoodTrends.vue';
import {
  HeartIcon,
  AcademicCapIcon,
  ExclamationTriangleIcon,
  ClockIcon,
} from '@heroicons/vue/24/outline';

const isLoading = ref(true);


const props = defineProps<{
  /**
   * StatCard data from Laravel controller via Inertia
   */
  moodLogsToday: number;
  activeStudents: number;
  flaggedPosts: number;
  escalationRequests: number;
  /**
  * MoodEntry data from Laravel controller via Inertia
  */
  moodEntries: Array<{
    id: string;
    mood: 'happy' | 'sad' | 'anxious' | 'neutral';
    message: string;
    time: string;
    name: string;
    flagged: boolean;
  }>;
  /**
  * Widget data from Laravel controller via Inertia
  */
  appointments: Array<{
    id: string;
    name: string;
    time: string;
    date: string;
    label: 'Urgent' | 'Consultation';
    style: string;
  }>;
}>();

/** 
 * StatCard Submodule UI mapping and reactive state section
 **/
const STAT_CARDS = [
  { key: 'moodLogsToday',      title: 'Mood Logs Today',       icon: HeartIcon,               color: 'blue'   as const, changeUp: true  },
  { key: 'activeStudents',     title: 'Active Students',        icon: AcademicCapIcon,          color: 'green'  as const, changeUp: true  },
  { key: 'flaggedPosts',       title: 'Flagged Posts',          icon: ExclamationTriangleIcon,  color: 'red'    as const, changeUp: false },
  { key: 'escalationRequests', title: 'Escalation Requests',    icon: ClockIcon,                color: 'orange' as const, changeUp: false },
];

type StatKey = 'moodLogsToday' | 'activeStudents' | 'flaggedPosts' | 'escalationRequests';

const statCards = computed(() =>
  STAT_CARDS.map(card => ({
    ...card,
    value: props[card.key as StatKey] ?? 0,
    change: null,
  }))
);

function refresh() {
  isLoading.value = true;
  router.reload({
    only: ['moodLogsToday', 'activeStudents', 'flaggedPosts', 'escalationRequests', 'moodEntries', 'appointments'],
    preserveUrl: true,
    onFinish: () => { isLoading.value = false; },
  });
}

let pollTimer: ReturnType<typeof setInterval> | null = null;

onMounted(() => {
  setTimeout(() => { isLoading.value = false; }, 700);
  pollTimer = setInterval(refresh, 15_000);
});
onUnmounted(() => { if (pollTimer) clearInterval(pollTimer); });
</script>

<template>

  <Head title="Dashboard" />

  <AdminLayout title="Dashboard">
    <div class="space-y-6">

      <!-- Stat Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <template v-if="isLoading">
          <div v-for="i in 4" :key="i" class="rounded-2xl p-5 bg-gray-200 animate-pulse h-28" />
        </template>
        <template v-else>
          <StatCard v-for="card in statCards" :key="card.key" :title="card.title" :value="card.value" :icon="card.icon"
            :color="card.color" :change="card.change" :change-up="card.changeUp" />
        </template>
      </div>

      <!-- Main Grid -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- MoodSpace Feed -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-border-light shadow-sm flex flex-col">
          <div class="px-5 pt-5 pb-4 border-b border-border-light flex items-center justify-between">
            <div>
              <h3 class="text-base font-semibold text-text-primary">MoodSpace Feed</h3>
              <p class="text-xs text-text-muted mt-0.5">Today's student mood entries</p>
            </div>
          </div>

          <div class="p-4 flex-1 flex flex-col gap-3 overflow-y-auto max-h-96">
            <template v-if="isLoading">
              <div v-for="i in 4" :key="i" class="flex gap-3 p-4 rounded-xl bg-post-card-bg animate-pulse">
                <div class="shrink-0 w-9 h-9 rounded-full bg-gray-300" />
                <div class="flex-1 space-y-2">
                  <div class="flex justify-between">
                    <div class="h-3 bg-gray-300 rounded w-1/3" />
                    <div class="h-3 bg-gray-300 rounded w-12" />
                  </div>
                  <div class="h-3 bg-gray-300 rounded w-full" />
                  <div class="h-3 bg-gray-300 rounded w-2/3" />
                  <div class="h-4 bg-gray-200 rounded-full w-16 mt-1" />
                </div>
              </div>
            </template>
            <template v-else>
              <MoodEntry v-for="entry in moodEntries" :key="entry.id" :name="entry.name" :time="entry.time"
                :mood="entry.mood" :message="entry.message" :flagged="entry.flagged" />
            </template>
          </div>

          <div class="px-5 py-3 border-t border-border-light">
            <a :href="route('post-management.index')" class="text-xs text-sidebar font-medium hover:underline">
              View all posts →
            </a>
          </div>
        </div>

        <!-- Mood Trends -->
        <div class="flex flex-col">
          <template v-if="isLoading">
            <div class="bg-white rounded-2xl border border-border-light shadow-sm flex-1 p-5 animate-pulse space-y-4">
              <div class="h-4 bg-gray-200 rounded w-1/2" />
              <div class="h-8 bg-gray-200 rounded-lg" />
              <div class="flex gap-2">
                <div v-for="i in 4" :key="i" class="h-6 bg-gray-200 rounded-full flex-1" />
              </div>
              <div v-for="i in 4" :key="i" class="space-y-1">
                <div class="h-3 bg-gray-200 rounded w-1/4" />
                <div class="h-2 bg-gray-200 rounded-full" />
              </div>
            </div>
          </template>
          <template v-else>
            <MoodTrends class="flex-1" />
          </template>
        </div>
      </div>

      <!-- Bottom Row -->
      <div class="grid grid-cols-1 gap-6">

        <!-- Upcoming Appointments -->
        <div class="bg-white rounded-2xl border border-border-light shadow-sm">
          <div class="px-5 pt-5 pb-4 border-b border-border-light flex items-center justify-between">
            <h3 class="text-base font-semibold text-text-primary">Upcoming Appointments</h3>
            <a href="/appointments" class="text-xs text-sidebar font-medium hover:underline">View all →</a>
          </div>
          <template v-if="isLoading">
            <div v-for="i in 3" :key="i"
              class="flex items-center justify-between px-5 py-3.5 border-b border-border-light last:border-0 animate-pulse">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-200 shrink-0" />
                <div class="space-y-1.5">
                  <div class="h-3 bg-gray-200 rounded w-32" />
                  <div class="h-3 bg-gray-200 rounded w-24" />
                </div>
              </div>
              <div class="h-6 bg-gray-200 rounded-full w-20" />
            </div>
          </template>
          <div v-else class="divide-y divide-border-light">
            <div v-if="appointments.length === 0"
              class="flex flex-col items-center justify-center py-12 text-center min-h-50">
              <p class="text-sm text-text-muted">No upcoming appointments</p>
            </div>
            <div v-for="apt in appointments" :key="apt.id"
              class="flex items-center justify-between px-5 py-3.5 hover:bg-gray-50 transition-colors">
              <div class="flex items-center gap-3">
                <div
                  class="w-8 h-8 rounded-full bg-avatar-bg flex items-center justify-center text-xs font-bold text-text-primary shrink-0">
                  {{ apt.name.charAt(0) }}
                </div>
                <div>
                  <p class="text-sm font-medium text-text-primary">{{ apt.name }}</p>
                  <p class="text-xs text-text-muted">{{ apt.date }} · {{ apt.time }}</p>
                </div>
              </div>
              <span :class="['text-xs font-semibold px-2.5 py-1 rounded-full', apt.style]">
                {{ apt.label }}
              </span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>