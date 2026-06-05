<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    ChartPieIcon,
    ListBulletIcon,
    ExclamationTriangleIcon,
    HeartIcon,
    ArrowTrendingUpIcon,
    ExclamationCircleIcon,
    CalendarDaysIcon,
    ArrowUpIcon,
    MinusIcon,
    ArrowDownIcon,
    ArrowDownTrayIcon,
    ArrowLeftIcon,
    ArrowRightIcon,
    MagnifyingGlassIcon,
    UserIcon,
    CheckIcon,
    ChatBubbleLeftRightIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline';

const period    = ref('This Week');
const activeTab = ref('overview');

const tabs = [
    { key: 'overview', label: 'Overview',         icon: ChartPieIcon            },
    { key: 'sections', label: 'Section Reports',  icon: ListBulletIcon          },
    { key: 'atrisk',   label: 'At-Risk Students', icon: ExclamationTriangleIcon },
];

// ── Overview ──────────────────────────────────────────────────────────────────
const overviewStats = [
    { label: 'Total Mood Logs',  value: '248', icon: HeartIcon,               color: 'text-blue-500',   bg: 'bg-blue-50'   },
    { label: 'Avg Daily Logs',   value: '35',  icon: ArrowTrendingUpIcon,     color: 'text-green-500',  bg: 'bg-green-50'  },
    { label: 'At-Risk Students', value: '9',   icon: ExclamationCircleIcon,   color: 'text-red-500',    bg: 'bg-red-50'    },
    { label: 'Appointments Set', value: '6',   icon: CalendarDaysIcon,        color: 'text-purple-500', bg: 'bg-purple-50' },
];

const moodBreakdown = [
    { label: 'Excited',  count: 89, pct: 36, color: 'bg-green-400',  text: 'text-green-600'  },
    { label: 'Content',  count: 69, pct: 28, color: 'bg-blue-400',   text: 'text-blue-600'   },
    { label: 'Stressed', count: 55, pct: 22, color: 'bg-orange-400', text: 'text-orange-600' },
    { label: 'Drained',  count: 35, pct: 14, color: 'bg-red-400',    text: 'text-red-500'    },
];

// ── Section Reports ───────────────────────────────────────────────────────────
const sectionFilter = ref('All');
const sections      = ['All', 'DW31', 'DX30', 'DX31A'];
const sectionData   = [
    { section: 'DW31',  total: 88, excited: 38, content: 22, stressed: 15, drained: 13, atRisk: 2 },
    { section: 'DX30',  total: 72, excited: 28, content: 20, stressed: 14, drained: 10, atRisk: 1 },
    { section: 'DX31A', total: 88, excited: 35, content: 25, stressed: 16, drained: 12, atRisk: 2 },
];

const filteredSections = computed(() =>
    sectionFilter.value === 'All'
        ? sectionData
        : sectionData.filter(s => s.section === sectionFilter.value)
);

const selectedSection = ref<typeof sectionData[0] | null>(null);
const studentSearch   = ref('');

function selectSection(row: typeof sectionData[0]) {
    selectedSection.value = row;
    selectedStudent.value = null;
    studentSearch.value   = '';
}
function backToSections() {
    selectedSection.value = null;
    selectedStudent.value = null;
    studentSearch.value   = '';
}
function backToSection() {
    selectedStudent.value = null;
}

// ── Students ──────────────────────────────────────────────────────────────────
const studentRange    = ref('7');
const selectedStudent = ref<typeof students[0] | null>(null);

const students = [
    {
        id: 1, studentNo: '202610139', name: 'Dela Cruz, Juan',
        initials: 'JD', anonymousName: 'Anonymous Tabayoyon',
        section: 'DW31', yearLevel: '3rd Year', trend: 'declining' as const,
        moodCounts: { Excited: 1, Content: 1, Stressed: 3, Drained: 2 },
        stats: { totalLogs: 7, totalPosts: 3, flaggedPosts: 1 },
        recentLogs: [
            { mood: 'Stressed', note: 'Worried about the upcoming exams',      date: 'Mar 9, 2026' },
            { mood: 'Drained',  note: 'Feeling overwhelmed with the workload', date: 'Mar 8, 2026' },
            { mood: 'Stressed', note: 'Had a difficult group project meeting',  date: 'Mar 7, 2026' },
            { mood: 'Content',  note: 'Finished a task ahead of deadline',     date: 'Mar 6, 2026' },
            { mood: 'Drained',  note: 'Tired after a long day of classes',     date: 'Mar 5, 2026' },
        ],
        days7:  [3, 2, 2, 1, 2, 1, 1],
        days30: [4,3,3,3,2,3,3,2,3,2,2,2,1,2,2,1,2,1,2,1,1,2,1,1,2,1,2,1,1,1],
    },
    {
        id: 2, studentNo: '202610172', name: 'Santos, Maria',
        initials: 'MS', anonymousName: 'Anonymous Rivera',
        section: 'DW31', yearLevel: '2nd Year', trend: 'stable' as const,
        moodCounts: { Excited: 2, Content: 3, Stressed: 2, Drained: 0 },
        stats: { totalLogs: 7, totalPosts: 2, flaggedPosts: 0 },
        recentLogs: [
            { mood: 'Excited',  note: 'Had a great day in class',          date: 'Mar 9, 2026' },
            { mood: 'Content',  note: "Enjoyed today's lecture",           date: 'Mar 8, 2026' },
            { mood: 'Stressed', note: 'Deadline pressure is building up',  date: 'Mar 7, 2026' },
            { mood: 'Content',  note: 'Submitted my report on time',       date: 'Mar 6, 2026' },
            { mood: 'Excited',  note: 'Got a high score on the quiz',      date: 'Mar 5, 2026' },
        ],
        days7:  [3, 3, 2, 3, 2, 3, 3],
        days30: [3,3,2,3,3,2,3,2,3,3,2,3,2,3,3,2,3,3,2,3,2,3,3,2,3,2,3,3,2,3],
    },
    {
        id: 3, studentNo: '202610198', name: 'Reyes, Pedro',
        initials: 'PR', anonymousName: 'Anonymous Santos',
        section: 'DX30', yearLevel: '1st Year', trend: 'improving' as const,
        moodCounts: { Excited: 3, Content: 3, Stressed: 1, Drained: 0 },
        stats: { totalLogs: 7, totalPosts: 4, flaggedPosts: 0 },
        recentLogs: [
            { mood: 'Excited',  note: 'Great feedback from my professor',      date: 'Mar 9, 2026' },
            { mood: 'Excited',  note: 'Made new friends today',                date: 'Mar 8, 2026' },
            { mood: 'Content',  note: 'Relaxed study session with classmates', date: 'Mar 7, 2026' },
            { mood: 'Content',  note: 'Feeling more confident in studies',     date: 'Mar 6, 2026' },
            { mood: 'Stressed', note: 'Struggled with the assignment',         date: 'Mar 5, 2026' },
        ],
        days7:  [1, 2, 2, 3, 3, 4, 4],
        days30: [1,1,2,2,2,2,2,3,2,3,3,3,3,3,3,4,3,4,3,4,4,4,3,4,4,4,4,4,4,4],
    },
    {
        id: 4, studentNo: '202610221', name: 'Garcia, Ana',
        initials: 'AG', anonymousName: 'Anonymous Flores',
        section: 'DX31A', yearLevel: '4th Year', trend: 'declining' as const,
        moodCounts: { Excited: 0, Content: 1, Stressed: 3, Drained: 3 },
        stats: { totalLogs: 7, totalPosts: 2, flaggedPosts: 2 },
        recentLogs: [
            { mood: 'Drained',  note: 'Cannot focus on studying anymore',    date: 'Mar 9, 2026' },
            { mood: 'Stressed', note: 'Thesis deadline is approaching fast', date: 'Mar 8, 2026' },
            { mood: 'Drained',  note: 'No energy left after all-nighter',    date: 'Mar 7, 2026' },
            { mood: 'Stressed', note: 'Struggling with thesis revisions',    date: 'Mar 6, 2026' },
            { mood: 'Content',  note: 'Had a short rest, felt a bit better', date: 'Mar 5, 2026' },
        ],
        days7:  [4, 3, 3, 2, 2, 1, 1],
        days30: [4,4,4,4,3,4,3,4,3,3,3,3,2,3,2,3,2,2,2,2,1,2,1,2,1,2,1,2,1,1],
    },
    {
        id: 5, studentNo: '202610250', name: 'Lopez, Carlos',
        initials: 'CL', anonymousName: 'Anonymous Cruz',
        section: 'DX31A', yearLevel: '3rd Year', trend: 'stable' as const,
        moodCounts: { Excited: 2, Content: 3, Stressed: 2, Drained: 0 },
        stats: { totalLogs: 7, totalPosts: 1, flaggedPosts: 0 },
        recentLogs: [
            { mood: 'Content',  note: 'Steady progress on my project',  date: 'Mar 9, 2026' },
            { mood: 'Stressed', note: 'Too many requirements this week', date: 'Mar 8, 2026' },
            { mood: 'Content',  note: 'Managed to finish all tasks',     date: 'Mar 7, 2026' },
            { mood: 'Excited',  note: 'Presented in class and did well', date: 'Mar 6, 2026' },
            { mood: 'Content',  note: 'Normal day, nothing unusual',     date: 'Mar 5, 2026' },
        ],
        days7:  [3, 3, 3, 2, 3, 3, 2],
        days30: [3,2,3,3,2,3,2,3,3,2,3,2,3,3,2,3,3,2,3,2,3,3,2,3,2,3,3,2,3,2],
    },
];

const sectionStudents = computed(() =>
    selectedSection.value
        ? students.filter(s => s.section === selectedSection.value!.section)
        : []
);

const filteredStudents = computed(() => {
    const q = studentSearch.value.trim().toLowerCase();
    if (!q) return sectionStudents.value;
    return sectionStudents.value.filter(s =>
        s.name.toLowerCase().includes(q) || s.studentNo.includes(q)
    );
});

const trendConfig = {
    improving: { label: 'Improving', icon: ArrowUpIcon,   color: 'text-green-600', bg: 'bg-green-50',  border: 'border-green-200' },
    stable:    { label: 'Stable',    icon: MinusIcon,     color: 'text-blue-600',  bg: 'bg-blue-50',   border: 'border-blue-200'  },
    declining: { label: 'Declining', icon: ArrowDownIcon, color: 'text-red-600',   bg: 'bg-red-50',    border: 'border-red-200'   },
};

const chartPoints = computed(() => {
    if (!selectedStudent.value) return '';
    const data = studentRange.value === '7' ? selectedStudent.value.days7 : selectedStudent.value.days30;
    const w = 400, h = 80, pad = 10;
    const xStep = (w - pad * 2) / (data.length - 1);
    return data.map((v, i) => {
        const x = pad + i * xStep;
        const y = h - pad - ((v - 1) / 3) * (h - pad * 2);
        return `${x.toFixed(1)},${y.toFixed(1)}`;
    }).join(' ');
});

const xLabels = computed(() =>
    studentRange.value === '7'
        ? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
        : ['Day 1', 'Day 5', 'Day 10', 'Day 15', 'Day 20', 'Day 25', 'Day 30']
);

const moodBarConfig: Record<string, { bar: string; dot: string; label: string }> = {
    Excited:  { bar: 'bg-amber-400',  dot: 'bg-amber-400',  label: 'text-amber-600'  },
    Content:  { bar: 'bg-green-500',  dot: 'bg-green-500',  label: 'text-green-700'  },
    Stressed: { bar: 'bg-red-400',    dot: 'bg-red-400',    label: 'text-red-600'    },
    Drained:  { bar: 'bg-slate-400',  dot: 'bg-slate-400',  label: 'text-slate-500'  },
};

const maxMoodCount = computed(() => {
    if (!selectedStudent.value) return 1;
    return Math.max(...Object.values(selectedStudent.value.moodCounts), 1);
});

// ── At-Risk Students ──────────────────────────────────────────────────────────
const atRiskStudents = ref([
    { id: 1, studentNo: '202610139', name: 'Dela Cruz, Juan', section: 'DW31',  flaggedDays: 12, moods: ['Stressed', 'Drained'], last: '2 hours ago', hasAppointment: false },
    { id: 4, studentNo: '202610221', name: 'Garcia, Ana',     section: 'DX31A', flaggedDays:  9, moods: ['Drained', 'Stressed'], last: '5 hours ago', hasAppointment: false },
    { id: 2, studentNo: '202610172', name: 'Santos, Maria',   section: 'DW31',  flaggedDays:  8, moods: ['Stressed'],            last: '1 day ago',   hasAppointment: true  },
    { id: 5, studentNo: '202610250', name: 'Lopez, Carlos',   section: 'DX31A', flaggedDays:  7, moods: ['Drained', 'Stressed'], last: '3 hours ago', hasAppointment: false },
]);

function moodTagColor(mood: string) {
    const map: Record<string, string> = {
        Excited:  'bg-green-100 text-green-700',
        Content:  'bg-blue-100 text-blue-700',
        Stressed: 'bg-orange-100 text-orange-700',
        Drained:  'bg-red-100 text-red-600',
    };
    return map[mood] ?? 'bg-gray-100 text-gray-500';
}

// ── Consult modal ─────────────────────────────────────────────────────────────
const showModal   = ref(false);
const consultForm = ref({ student: '', section: '', date: '', time: '', purpose: '', notes: '' });

function openConsultModal(student: { name: string; section: string } | null = null) {
    consultForm.value = {
        student: student?.name ?? '',
        section: student?.section ?? '',
        date: '', time: '', purpose: '', notes: '',
    };
    showModal.value = true;
}

function submitConsult() {
    if (!consultForm.value.student || !consultForm.value.date || !consultForm.value.time) return;
    const match = atRiskStudents.value.find(s => s.name === consultForm.value.student);
    if (match) match.hasAppointment = true;
    showModal.value = false;
}
</script>

<template>
    <Head title="Summary Reports" />
    <AdminLayout>
        <div class="space-y-6">

            <!-- Toolbar -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="p in ['This Week', 'This Month', 'All Time']"
                        :key="p"
                        @click="period = p"
                        :class="[
                            'px-4 py-2 text-xs font-semibold rounded-xl border transition-all whitespace-nowrap',
                            period === p
                                ? 'bg-sidebar text-white border-sidebar'
                                : 'bg-white text-text-secondary border-border-light hover:border-sidebar/40',
                        ]"
                    >{{ p }}</button>
                </div>
                <button class="flex items-center gap-2 px-4 py-2 text-xs font-semibold bg-white border border-border-light rounded-xl text-text-secondary hover:border-sidebar/40 transition-all shrink-0 whitespace-nowrap">
                    <ArrowDownTrayIcon class="w-3 h-3" /> Export PDF
                </button>
            </div>

            <!-- Tab Bar -->
            <div class="flex flex-wrap gap-1 bg-gray-100 p-1 rounded-2xl w-fit">
                <button
                    v-for="tab in tabs"
                    :key="tab.key"
                    @click="activeTab = tab.key; backToSections()"
                    :class="[
                        'flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl transition-all whitespace-nowrap',
                        activeTab === tab.key
                            ? 'bg-white text-text-primary shadow-sm'
                            : 'text-text-muted hover:text-text-secondary',
                    ]"
                >
                    <component :is="tab.icon" class="w-3 h-3" />
                    {{ tab.label }}
                </button>
            </div>

            <!-- ══ OVERVIEW ══ -->
            <template v-if="activeTab === 'overview'">

                <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
                    <div
                        v-for="stat in overviewStats"
                        :key="stat.label"
                        class="bg-white rounded-2xl border border-border-light shadow-sm p-5 flex items-center gap-4"
                    >
                        <div :class="['w-11 h-11 rounded-xl flex items-center justify-center shrink-0', stat.bg]">
                            <component :is="stat.icon" :class="[stat.color, 'w-5 h-5']" />
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-text-primary">{{ stat.value }}</p>
                            <p class="text-xs text-text-muted mt-0.5">{{ stat.label }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-5">
                    <div>
                        <h3 class="text-base font-semibold text-text-primary">Mood Distribution</h3>
                        <p class="text-xs text-text-muted mt-0.5">All sections — {{ period.toLowerCase() }}</p>
                    </div>
                    <div class="flex rounded-xl overflow-hidden h-5 gap-0.5">
                        <div
                            v-for="item in moodBreakdown"
                            :key="item.label"
                            :class="['h-full transition-all duration-500', item.color]"
                            :style="{ width: item.pct + '%' }"
                            :title="item.label + ': ' + item.pct + '%'"
                        />
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
                        <div v-for="item in moodBreakdown" :key="item.label" class="flex items-center gap-3">
                            <div class="flex items-center gap-2 shrink-0 w-28">
                                <div :class="['w-3 h-3 rounded-full shrink-0', item.color]" />
                                <span class="text-sm font-medium text-text-secondary">{{ item.label }}</span>
                            </div>
                            <div class="flex-1 h-2 rounded-full bg-gray-100 overflow-hidden">
                                <div :class="['h-full rounded-full', item.color]" :style="{ width: item.pct + '%' }" />
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <span :class="['text-xs font-semibold', item.text]">{{ item.pct }}%</span>
                                <span class="text-xs text-text-muted">({{ item.count }})</span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- ══ SECTION REPORTS ══ -->
            <template v-if="activeTab === 'sections'">

                <!-- Student detail view -->
                <template v-if="selectedStudent">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <button
                                @click="backToSection"
                                class="w-8 h-8 rounded-xl border border-border-light flex items-center justify-center text-text-muted hover:border-sidebar/40 hover:text-sidebar transition-all"
                            >
                                <ArrowLeftIcon class="w-3.5 h-3.5" />
                            </button>
                            <div>
                                <h2 class="text-lg font-bold text-text-primary leading-tight">Student Mood Report</h2>
                                <p class="text-xs text-text-muted">{{ selectedStudent.name }} · {{ selectedSection?.section }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Profile card -->
                    <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5">
                        <div class="flex flex-wrap items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-sidebar/10 flex items-center justify-center shrink-0 font-bold text-xl text-sidebar">
                                {{ selectedStudent.initials }}
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-10 gap-y-3 flex-1">
                                <div>
                                    <p class="text-[11px] text-text-muted mb-0.5">Anonymous Name</p>
                                    <p class="text-sm font-semibold text-text-primary">{{ selectedStudent.anonymousName }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-text-muted mb-0.5">Student Number</p>
                                    <p class="text-sm font-semibold text-text-primary font-mono">{{ selectedStudent.studentNo }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-text-muted mb-0.5">Year Level</p>
                                    <p class="text-sm font-semibold text-text-primary">{{ selectedStudent.yearLevel }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-text-muted mb-0.5">Section</p>
                                    <p class="text-sm font-semibold text-text-primary">{{ selectedStudent.section }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mood Summary + Stats -->
                    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                        <div class="xl:col-span-2 bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-5">
                            <h3 class="text-base font-semibold text-text-primary">Mood Summary</h3>
                            <div class="space-y-4">
                                <div
                                    v-for="(count, mood) in selectedStudent.moodCounts"
                                    :key="mood"
                                    v-show="count > 0"
                                    class="flex items-center gap-4"
                                >
                                    <span class="w-20 text-sm text-text-secondary shrink-0 text-right">{{ mood }}</span>
                                    <div class="flex-1 h-7 bg-gray-100 rounded-lg overflow-hidden">
                                        <div
                                            :class="['h-full rounded-lg transition-all duration-700', moodBarConfig[mood]?.bar ?? 'bg-gray-300']"
                                            :style="{ width: (count / maxMoodCount * 100) + '%' }"
                                        />
                                    </div>
                                    <span class="w-5 text-sm font-semibold text-text-secondary shrink-0">{{ count }}</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-x-5 gap-y-2 pt-3 border-t border-border-light">
                                <div
                                    v-for="(count, mood) in selectedStudent.moodCounts"
                                    :key="mood"
                                    v-show="count > 0"
                                    class="flex items-center gap-1.5"
                                >
                                    <span :class="['w-2.5 h-2.5 rounded-full shrink-0', moodBarConfig[mood]?.dot ?? 'bg-gray-300']" />
                                    <span class="text-xs text-text-secondary">{{ mood }}</span>
                                    <span class="text-xs font-semibold text-text-primary">{{ count }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-3">
                            <h3 class="text-base font-semibold text-text-primary">Summary Report</h3>
                            <div class="space-y-3">
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <p class="text-xs text-text-muted mb-1">Total Mood Logs</p>
                                    <p class="text-2xl font-extrabold text-text-primary">{{ selectedStudent.stats.totalLogs }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <p class="text-xs text-text-muted mb-1">Total Posts</p>
                                    <p class="text-2xl font-extrabold text-text-primary">{{ selectedStudent.stats.totalPosts }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <p class="text-xs text-text-muted mb-1">Flagged Posts</p>
                                    <p :class="['text-2xl font-extrabold', selectedStudent.stats.flaggedPosts > 0 ? 'text-red-500' : 'text-text-primary']">
                                        {{ selectedStudent.stats.flaggedPosts }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mood Trend -->
                    <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-text-primary">Mood Trend</h3>
                                <p class="text-xs text-text-muted mt-0.5">
                                    Mood is
                                    <span :class="['font-semibold', trendConfig[selectedStudent.trend].color]">
                                        {{ trendConfig[selectedStudent.trend].label }}
                                    </span>
                                </p>
                            </div>
                            <div class="flex gap-1">
                                <button
                                    v-for="[key, lbl] in [['7','7 Days'],['30','30 Days']]"
                                    :key="key"
                                    @click="studentRange = key"
                                    :class="[
                                        'px-3 py-1.5 text-xs font-semibold rounded-lg border transition-all',
                                        studentRange === key
                                            ? 'bg-sidebar text-white border-sidebar'
                                            : 'bg-white text-text-secondary border-border-light hover:border-sidebar/40',
                                    ]"
                                >{{ lbl }}</button>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <div class="flex flex-col justify-between pb-5 text-right shrink-0 w-14">
                                <span class="text-[10px] text-text-muted">Excited</span>
                                <span class="text-[10px] text-text-muted">Content</span>
                                <span class="text-[10px] text-text-muted">Stressed</span>
                                <span class="text-[10px] text-text-muted">Drained</span>
                            </div>
                            <div class="flex-1">
                                <svg viewBox="0 0 420 100" class="w-full h-28" preserveAspectRatio="none">
                                    <line v-for="y in [10, 36, 63, 90]" :key="y"
                                        x1="0" :y1="y" x2="420" :y2="y" stroke="#f0f0f0" stroke-width="1" />
                                    <polygon :points="'10,90 ' + chartPoints + ' 410,90'"
                                        fill="rgba(99,102,241,0.08)" stroke="none" />
                                    <polyline :points="chartPoints"
                                        fill="none" stroke="#6366f1" stroke-width="2.5"
                                        stroke-linejoin="round" stroke-linecap="round" />
                                    <circle
                                        v-for="(pt, i) in chartPoints.split(' ')" :key="i"
                                        :cx="pt.split(',')[0]" :cy="pt.split(',')[1]"
                                        r="3.5" fill="white" stroke="#6366f1" stroke-width="2"
                                    />
                                </svg>
                                <div class="flex justify-between mt-1">
                                    <span v-for="d in xLabels" :key="d" class="text-[10px] text-text-muted">{{ d }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Mood Logs -->
                    <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-4">
                        <h3 class="text-base font-semibold text-text-primary">Recent Mood Logs</h3>
                        <div class="divide-y divide-border-light">
                            <div
                                v-for="(log, i) in selectedStudent.recentLogs"
                                :key="i"
                                class="flex items-center gap-4 py-3"
                            >
                                <span :class="['text-xs font-semibold px-2.5 py-1 rounded-full shrink-0', moodTagColor(log.mood)]">
                                    {{ log.mood }}
                                </span>
                                <p class="flex-1 text-sm text-text-secondary">{{ log.note }}</p>
                                <span class="text-xs text-text-muted shrink-0 whitespace-nowrap">{{ log.date }}</span>
                            </div>
                        </div>
                    </div>

                </template>

                <!-- Section detail + student list -->
                <template v-else-if="selectedSection">

                    <div class="flex items-center gap-3">
                        <button
                            @click="backToSections"
                            class="w-8 h-8 rounded-xl border border-border-light flex items-center justify-center text-text-muted hover:border-sidebar/40 hover:text-sidebar transition-all shrink-0"
                        >
                            <ArrowLeftIcon class="w-3.5 h-3.5" />
                        </button>
                        <div>
                            <h2 class="text-lg font-bold text-text-primary leading-tight">Section {{ selectedSection.section }}</h2>
                            <p class="text-xs text-text-muted">Mood summary and student list</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-4">
                        <h3 class="text-sm font-semibold text-text-primary">Mood Overview</h3>
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
                            <div class="bg-gray-50 rounded-xl p-3 text-center">
                                <p class="text-xl font-extrabold text-text-primary">{{ selectedSection.total }}</p>
                                <p class="text-[11px] text-text-muted mt-0.5">Total</p>
                            </div>
                            <div class="bg-green-50 rounded-xl p-3 text-center">
                                <p class="text-xl font-extrabold text-green-600">{{ selectedSection.excited }}</p>
                                <p class="text-[11px] text-text-muted mt-0.5">Excited</p>
                            </div>
                            <div class="bg-blue-50 rounded-xl p-3 text-center">
                                <p class="text-xl font-extrabold text-blue-600">{{ selectedSection.content }}</p>
                                <p class="text-[11px] text-text-muted mt-0.5">Content</p>
                            </div>
                            <div class="bg-orange-50 rounded-xl p-3 text-center">
                                <p class="text-xl font-extrabold text-orange-600">{{ selectedSection.stressed }}</p>
                                <p class="text-[11px] text-text-muted mt-0.5">Stressed</p>
                            </div>
                            <div class="bg-red-50 rounded-xl p-3 text-center">
                                <p class="text-xl font-extrabold text-red-600">{{ selectedSection.drained }}</p>
                                <p class="text-[11px] text-text-muted mt-0.5">Drained</p>
                            </div>
                            <div class="bg-red-100 rounded-xl p-3 text-center">
                                <p class="text-xl font-extrabold text-red-700">{{ selectedSection.atRisk }}</p>
                                <p class="text-[11px] text-text-muted mt-0.5">At-Risk</p>
                            </div>
                        </div>
                        <div class="flex rounded-xl overflow-hidden h-2.5">
                            <div class="bg-green-400  h-full" :style="{ width: (selectedSection.excited  / selectedSection.total * 100) + '%' }" />
                            <div class="bg-blue-400   h-full" :style="{ width: (selectedSection.content  / selectedSection.total * 100) + '%' }" />
                            <div class="bg-orange-400 h-full" :style="{ width: (selectedSection.stressed / selectedSection.total * 100) + '%' }" />
                            <div class="bg-red-400    h-full" :style="{ width: (selectedSection.drained  / selectedSection.total * 100) + '%' }" />
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-semibold text-text-primary">Students</h3>
                                <p class="text-xs text-text-muted mt-0.5">{{ filteredStudents.length }} of {{ sectionStudents.length }} students</p>
                            </div>
                            <div class="relative">
                                <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-3 h-3 text-text-muted" />
                                <input
                                    v-model="studentSearch"
                                    type="text"
                                    placeholder="Search by name or student no."
                                    class="pl-8 pr-4 py-2 text-xs border border-border-light rounded-xl bg-white focus:outline-none focus:border-sidebar/50 w-64"
                                />
                            </div>
                        </div>

                        <div v-if="filteredStudents.length" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                            <button
                                v-for="s in filteredStudents"
                                :key="s.id"
                                @click="selectedStudent = s; studentRange = '7'"
                                class="bg-gray-50 rounded-xl border border-border-light p-4 text-left hover:border-sidebar/40 hover:shadow-sm transition-all group"
                            >
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-9 h-9 rounded-full bg-sidebar/10 flex items-center justify-center shrink-0 font-bold text-sm text-sidebar group-hover:bg-sidebar group-hover:text-white transition-all">
                                        {{ s.initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-text-primary truncate">{{ s.name }}</p>
                                        <p class="text-xs text-text-muted font-mono">{{ s.studentNo }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-border-light text-text-muted">{{ s.yearLevel }}</span>
                                    <span :class="[
                                        'inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full border',
                                        trendConfig[s.trend].color, trendConfig[s.trend].bg, trendConfig[s.trend].border,
                                    ]">
                                        <component :is="trendConfig[s.trend].icon" class="w-2.5 h-2.5" />
                                        {{ trendConfig[s.trend].label }}
                                    </span>
                                </div>
                            </button>
                        </div>

                        <div v-else class="py-10 text-center">
                            <MagnifyingGlassIcon class="w-7 h-7 text-gray-300 mb-2 mx-auto" />
                            <p class="text-sm text-text-muted">No students match "{{ studentSearch }}"</p>
                        </div>
                    </div>

                </template>

                <!-- All-sections table -->
                <template v-else>
                    <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-text-primary">Section-Based Mood Reports</h3>
                                <p class="text-xs text-text-muted mt-0.5">Click a section to view its students and mood details</p>
                            </div>
                            <select
                                v-model="sectionFilter"
                                class="text-xs border border-border-light rounded-xl px-3 py-2 text-text-secondary bg-white focus:outline-none focus:border-sidebar/50"
                            >
                                <option v-for="s in sections" :key="s">{{ s }}</option>
                            </select>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-xs text-text-muted border-b border-border-light">
                                        <th class="text-left pb-3 font-semibold pr-4">Section</th>
                                        <th class="text-center pb-3 font-semibold px-3">Total</th>
                                        <th class="text-center pb-3 font-semibold px-3">Excited</th>
                                        <th class="text-center pb-3 font-semibold px-3">Content</th>
                                        <th class="text-center pb-3 font-semibold px-3">Stressed</th>
                                        <th class="text-center pb-3 font-semibold px-3">Drained</th>
                                        <th class="text-center pb-3 font-semibold px-3">At-Risk</th>
                                        <th class="text-center pb-3 font-semibold px-3">Distribution</th>
                                        <th class="pb-3 px-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-light">
                                    <tr
                                        v-for="row in filteredSections"
                                        :key="row.section"
                                        class="hover:bg-gray-50/50 transition-colors cursor-pointer group"
                                        @click="selectSection(row)"
                                    >
                                        <td class="py-4 font-semibold text-sidebar pr-4">{{ row.section }}</td>
                                        <td class="py-4 text-center text-text-secondary px-3">{{ row.total }}</td>
                                        <td class="py-4 text-center text-green-600 font-medium px-3">{{ row.excited }}</td>
                                        <td class="py-4 text-center text-blue-600 font-medium px-3">{{ row.content }}</td>
                                        <td class="py-4 text-center text-orange-600 font-medium px-3">{{ row.stressed }}</td>
                                        <td class="py-4 text-center text-red-600 font-medium px-3">{{ row.drained }}</td>
                                        <td class="py-4 text-center px-3">
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-600 text-xs font-bold">
                                                {{ row.atRisk }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-3">
                                            <div class="flex rounded-full overflow-hidden h-2 w-32 mx-auto">
                                                <div class="bg-green-400  h-full" :style="{ width: (row.excited  / row.total * 100) + '%' }" />
                                                <div class="bg-blue-400   h-full" :style="{ width: (row.content  / row.total * 100) + '%' }" />
                                                <div class="bg-orange-400 h-full" :style="{ width: (row.stressed / row.total * 100) + '%' }" />
                                                <div class="bg-red-400    h-full" :style="{ width: (row.drained  / row.total * 100) + '%' }" />
                                            </div>
                                        </td>
                                        <td class="py-4 px-3 text-right">
                                            <span class="text-xs text-sidebar font-medium opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                                View students <ArrowRightIcon class="inline w-2.5 h-2.5" />
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>

            </template>

            <!-- ══ AT-RISK STUDENTS ══ -->
            <template v-if="activeTab === 'atrisk'">
                <div class="bg-white rounded-2xl border border-border-light shadow-sm p-5 space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold text-text-primary">At-Risk Students</h3>
                            <p class="text-xs text-text-muted mt-0.5">Students with consistently negative mood patterns</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-bold bg-red-100 text-red-700 rounded-full">
                            {{ atRiskStudents.length }} Flagged
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div
                            v-for="s in atRiskStudents"
                            :key="s.id"
                            class="flex flex-wrap items-center gap-4 p-4 rounded-xl border border-border-light hover:border-red-200 hover:bg-red-50/30 transition-all"
                        >
                            <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                                <UserIcon class="w-4 h-4 text-red-500" />
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-semibold text-text-primary">{{ s.name }}</p>
                                    <span class="text-xs text-text-muted">· {{ s.studentNo }} · {{ s.section }}</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mt-1.5">
                                    <span
                                        v-for="mood in s.moods"
                                        :key="mood"
                                        :class="['text-[11px] font-medium px-2 py-0.5 rounded-full', moodTagColor(mood)]"
                                    >{{ mood }}</span>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <p class="text-xs font-semibold text-red-600">{{ s.flaggedDays }} days flagged</p>
                                <p class="text-[11px] text-text-muted mt-0.5">Last log: {{ s.last }}</p>
                            </div>

                            <div class="shrink-0">
                                <span
                                    v-if="s.hasAppointment"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-green-100 text-green-700 rounded-xl"
                                >
                                    <CheckIcon class="w-2.5 h-2.5" /> Consultation Set
                                </span>
                                <button
                                    v-else
                                    @click="openConsultModal(s)"
                                    class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-sidebar text-white rounded-xl hover:opacity-90 transition-opacity"
                                >
                                    <ChatBubbleLeftRightIcon class="w-3 h-3" /> Consult
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

        </div>

        <!-- Consult Modal -->
        <Teleport to="body">
            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="showModal = false" />
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-5">

                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold text-text-primary">Schedule Consultation</h3>
                        <button @click="showModal = false" class="text-text-muted hover:text-text-secondary transition-colors text-lg leading-none">
                            <XMarkIcon class="w-4 h-4" />
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-text-secondary mb-1.5">Student Name</label>
                            <input
                                v-model="consultForm.student"
                                type="text"
                                placeholder="Student name"
                                class="w-full px-3 py-2 text-sm border border-border-light rounded-xl focus:outline-none focus:border-sidebar/50"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-secondary mb-1.5">Section</label>
                            <input
                                v-model="consultForm.section"
                                type="text"
                                placeholder="e.g. DW31"
                                class="w-full px-3 py-2 text-sm border border-border-light rounded-xl focus:outline-none focus:border-sidebar/50"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-secondary mb-1.5">Purpose</label>
                            <input
                                v-model="consultForm.purpose"
                                type="text"
                                placeholder="e.g. Mood Follow-up"
                                class="w-full px-3 py-2 text-sm border border-border-light rounded-xl focus:outline-none focus:border-sidebar/50"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-secondary mb-1.5">Date</label>
                            <input
                                v-model="consultForm.date"
                                type="date"
                                class="w-full px-3 py-2 text-sm border border-border-light rounded-xl focus:outline-none focus:border-sidebar/50"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-secondary mb-1.5">Time</label>
                            <input
                                v-model="consultForm.time"
                                type="time"
                                class="w-full px-3 py-2 text-sm border border-border-light rounded-xl focus:outline-none focus:border-sidebar/50"
                            />
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-text-secondary mb-1.5">Notes <span class="font-normal text-text-muted">(optional)</span></label>
                            <textarea
                                v-model="consultForm.notes"
                                rows="3"
                                placeholder="Additional notes..."
                                class="w-full px-3 py-2 text-sm border border-border-light rounded-xl focus:outline-none focus:border-sidebar/50 resize-none"
                            />
                        </div>
                    </div>

                    <div class="flex gap-3 pt-1">
                        <button
                            @click="showModal = false"
                            class="flex-1 px-4 py-2.5 text-sm font-semibold border border-border-light rounded-xl text-text-secondary hover:bg-gray-50 transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            @click="submitConsult"
                            class="flex-1 px-4 py-2.5 text-sm font-semibold bg-sidebar text-white rounded-xl hover:opacity-90 transition-opacity"
                        >
                            Confirm Consultation
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

    </AdminLayout>
</template>
