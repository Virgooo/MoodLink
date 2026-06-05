<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    ClockIcon,
    CheckCircleIcon,
    XCircleIcon,
    CheckIcon,
    NoSymbolIcon,
    UserMinusIcon,
    MagnifyingGlassIcon,
    PlusIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
} from '@heroicons/vue/24/outline';

type VerificationStatus = 'pending' | 'verified' | 'unverified';
type AccountStatus      = 'active' | 'suspended';
type TabFilter          = 'All' | 'Pending' | 'Verified' | 'Suspended';

interface Student {
    id:                  number;
    student_id:          string;
    name:                string;
    year_level:          string;
    section:             string;
    verification_status: VerificationStatus;
    account_status:      AccountStatus;
}

// ── Mock data ─────────────────────────────────────────────────────────────────
const STUDENTS: Student[] = [
    { id:  1, student_id: '2021-00123', name: 'Maria Santos',    year_level: '3rd Year', section: 'DW31',  verification_status: 'verified',   account_status: 'active'    },
    { id:  2, student_id: '2021-00456', name: 'Juan dela Cruz',  year_level: '2nd Year', section: 'DX30',  verification_status: 'verified',   account_status: 'suspended' },
    { id:  3, student_id: '2022-00789', name: 'Ana Reyes',       year_level: '2nd Year', section: 'DX31A', verification_status: 'pending',    account_status: 'active'    },
    { id:  4, student_id: '2020-01011', name: 'Carlos Bautista', year_level: '4th Year', section: 'DW31',  verification_status: 'verified',   account_status: 'active'    },
    { id:  5, student_id: '2023-01213', name: 'Lea Villanueva',  year_level: '1st Year', section: 'DX30',  verification_status: 'pending',    account_status: 'active'    },
    { id:  6, student_id: '2022-01415', name: 'Mark Ocampo',     year_level: '2nd Year', section: 'DX31A', verification_status: 'unverified', account_status: 'active'    },
    { id:  7, student_id: '2021-01617', name: 'Sofia Mendoza',   year_level: '3rd Year', section: 'DW32',  verification_status: 'verified',   account_status: 'active'    },
    { id:  8, student_id: '2023-01819', name: 'Rico Fontanilla', year_level: '1st Year', section: 'DX32',  verification_status: 'pending',    account_status: 'active'    },
    { id:  9, student_id: '2020-02021', name: 'Diane Castillo',  year_level: '4th Year', section: 'DW31',  verification_status: 'unverified', account_status: 'active'    },
    { id: 10, student_id: '2021-02223', name: 'Paolo Guerrero',  year_level: '3rd Year', section: 'DX30',  verification_status: 'verified',   account_status: 'suspended' },
    { id: 11, student_id: '2022-02425', name: 'Trisha Lim',      year_level: '2nd Year', section: 'DX31A', verification_status: 'pending',    account_status: 'active'    },
    { id: 12, student_id: '2023-02627', name: 'Nico Adriano',    year_level: '1st Year', section: 'DW32',  verification_status: 'unverified', account_status: 'active'    },
    { id: 13, student_id: '2020-02829', name: 'Camille Torres',  year_level: '4th Year', section: 'DX32',  verification_status: 'verified',   account_status: 'active'    },
    { id: 14, student_id: '2021-03031', name: 'Luis Evangelista',year_level: '3rd Year', section: 'DW31',  verification_status: 'verified',   account_status: 'suspended' },
    { id: 15, student_id: '2022-03233', name: 'Hannah Peralta',  year_level: '2nd Year', section: 'DX30',  verification_status: 'pending',    account_status: 'active'    },
];

// ── Filters ───────────────────────────────────────────────────────────────────
const TABS: TabFilter[]  = ['All', 'Pending', 'Verified', 'Suspended'];
const YEAR_LEVELS        = ['All', '1st Year', '2nd Year', '3rd Year', '4th Year'];

const activeTab   = ref<TabFilter>('All');
const searchQuery = ref('');
const yearFilter  = ref('All');

// ── Filter pipeline ───────────────────────────────────────────────────────────
const afterSearch = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return STUDENTS;
    return STUDENTS.filter(s =>
        s.student_id.toLowerCase().includes(q) ||
        s.name.toLowerCase().includes(q) ||
        s.year_level.toLowerCase().includes(q)
    );
});

const afterYear = computed(() =>
    yearFilter.value === 'All'
        ? afterSearch.value
        : afterSearch.value.filter(s => s.year_level === yearFilter.value)
);

function byTab(list: Student[], tab: TabFilter): Student[] {
    switch (tab) {
        case 'Pending':   return list.filter(s => s.verification_status === 'pending');
        case 'Verified':  return list.filter(s => s.verification_status === 'verified' && s.account_status === 'active');
        case 'Suspended': return list.filter(s => s.account_status === 'suspended');
        default:          return list;
    }
}

const tabCounts = computed<Record<TabFilter, number>>(() => ({
    All:       afterYear.value.length,
    Pending:   byTab(afterYear.value, 'Pending').length,
    Verified:  byTab(afterYear.value, 'Verified').length,
    Suspended: byTab(afterYear.value, 'Suspended').length,
}));

const filtered = computed(() => byTab(afterYear.value, activeTab.value));

// ── Pagination ────────────────────────────────────────────────────────────────
const PAGE_SIZE   = 7;
const currentPage = ref(1);

watch(filtered, () => { currentPage.value = 1; });

const totalPages = computed(() => Math.max(1, Math.ceil(filtered.value.length / PAGE_SIZE)));

const pageRows = computed(() => {
    const start = (currentPage.value - 1) * PAGE_SIZE;
    return filtered.value.slice(start, start + PAGE_SIZE);
});

const pageNumbers = computed((): (number | '…')[] => {
    const total   = totalPages.value;
    const current = currentPage.value;
    if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
    if (current <= 4)         return [1, 2, 3, 4, 5, '…', total];
    if (current >= total - 3) return [1, '…', total - 4, total - 3, total - 2, total - 1, total];
    return [1, '…', current - 1, current, current + 1, '…', total];
});

// ── Badge maps ────────────────────────────────────────────────────────────────
const V_BADGE: Record<VerificationStatus, string> = {
    pending:    'bg-amber-100 text-amber-600',
    verified:   'bg-green-100 text-green-600',
    unverified: 'bg-gray-100 text-gray-500',
};
const V_ICON = {
    pending:    ClockIcon,
    verified:   CheckCircleIcon,
    unverified: XCircleIcon,
} as const;
const V_LABEL: Record<VerificationStatus, string> = {
    pending:    'Pending',
    verified:   'Verified',
    unverified: 'Unverified',
};
const A_BADGE: Record<AccountStatus, string> = {
    active:    'bg-emerald-100 text-emerald-600',
    suspended: 'bg-red-100 text-red-500',
};
const A_ICON = {
    active:    CheckIcon,
    suspended: NoSymbolIcon,
} as const;

// ── Avatar ────────────────────────────────────────────────────────────────────
const PALETTE = [
    'bg-amber-400', 'bg-emerald-500', 'bg-sky-500', 'bg-violet-500',
    'bg-rose-400',  'bg-teal-500',    'bg-indigo-400', 'bg-orange-400',
];
function avatarBg(name: string)      { return PALETTE[name.charCodeAt(0) % PALETTE.length]; }
function initials(name: string)      {
    const p = name.trim().split(/\s+/);
    return p.length >= 2 ? (p[0][0] + p[p.length - 1][0]).toUpperCase() : name.slice(0, 2).toUpperCase();
}
</script>

<template>
    <Head title="User Accounts" />

    <AdminLayout title="User Accounts">
        <div class="space-y-4">

            <!-- Subtitle -->
            <p class="text-sm text-gray-400 -mt-2">Manage student account verification and access control.</p>

            <!-- Top bar -->
            <div class="flex items-center gap-3 flex-wrap">
                <!-- Search -->
                <div class="relative flex-1 min-w-52 max-w-sm">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-3 h-3 text-gray-400 pointer-events-none" />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search by name, student ID, or year level..."
                        class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#4a5e3a]/20 focus:border-[#4a5e3a] transition-colors"
                    />
                </div>

                <!-- Year level -->
                <select
                    v-model="yearFilter"
                    class="py-2 pl-3 pr-8 text-sm rounded-xl border border-gray-200 bg-white text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#4a5e3a]/20 focus:border-[#4a5e3a] transition-colors"
                >
                    <option v-for="y in YEAR_LEVELS" :key="y" :value="y">
                        {{ y === 'All' ? 'All Year Levels' : y }}
                    </option>
                </select>

                <!-- Add student -->
                <button class="ml-auto inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg bg-[#4a5e3a] text-white hover:bg-[#3d4f30] transition-colors">
                    <PlusIcon class="w-3 h-3" />
                    Add Student
                </button>
            </div>

            <!-- Tab pills -->
            <div class="flex items-center gap-2 flex-wrap">
                <button
                    v-for="tab in TABS"
                    :key="tab"
                    @click="activeTab = tab"
                    :class="[
                        'inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold rounded-full border transition-colors',
                        activeTab === tab
                            ? 'bg-[#4a5e3a] text-white border-[#4a5e3a]'
                            : 'bg-white text-gray-500 border-gray-200 hover:border-gray-300 hover:text-gray-700',
                    ]"
                >
                    {{ tab }}
                    <span :class="[
                        'text-[10px] font-bold px-1.5 py-0.5 rounded-full',
                        activeTab === tab ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500',
                    ]">
                        {{ tabCounts[tab] }}
                    </span>
                </button>
            </div>

            <!-- Table card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col min-h-130">
                <div class="flex-1 min-h-0 overflow-x-auto">
                <table class="w-full">
                    <colgroup>
                        <col />
                        <col class="w-36" />
                        <col class="w-28" />
                        <col class="w-32" />
                        <col class="w-32" />
                        <col class="w-48" />
                    </colgroup>
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/70">
                            <th class="px-5 py-3 text-left text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Student</th>
                            <th class="px-4 py-3 text-left text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Student ID</th>
                            <th class="px-4 py-3 text-left text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Year Level</th>
                            <th class="px-4 py-3 text-left text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Verification</th>
                            <th class="px-4 py-3 text-left text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Account Status</th>
                            <th class="px-4 py-3 text-right text-[10px] font-semibold tracking-widest text-gray-400 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Rows -->
                        <tr
                            v-for="(s, i) in pageRows"
                            :key="s.id"
                            :class="['align-middle transition-colors hover:bg-gray-50/60', i < pageRows.length - 1 ? 'border-b border-gray-50' : '']"
                        >
                            <!-- Student -->
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div :class="['w-8 h-8 shrink-0 rounded-full flex items-center justify-center text-xs font-bold text-white', avatarBg(s.name)]">
                                        {{ initials(s.name) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ s.name }}</p>
                                        <p class="text-xs text-gray-400">{{ s.section }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Student ID -->
                            <td class="px-4 py-3">
                                <span class="text-sm font-mono text-gray-500">{{ s.student_id }}</span>
                            </td>

                            <!-- Year Level -->
                            <td class="px-4 py-3">
                                <span class="text-sm text-gray-600">{{ s.year_level }}</span>
                            </td>

                            <!-- Verification -->
                            <td class="px-4 py-3">
                                <span :class="['inline-flex w-fit items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold', V_BADGE[s.verification_status]]">
                                    <component :is="V_ICON[s.verification_status]" class="w-3 h-3" />
                                    {{ V_LABEL[s.verification_status] }}
                                </span>
                            </td>

                            <!-- Account Status -->
                            <td class="px-4 py-3">
                                <span :class="['inline-flex w-fit items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold', A_BADGE[s.account_status]]">
                                    <component :is="A_ICON[s.account_status]" class="w-3 h-3" />
                                    {{ s.account_status === 'active' ? 'Active' : 'Suspended' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Pending -->
                                    <template v-if="s.verification_status === 'pending'">
                                        <button class="w-20 py-1.5 rounded-lg text-xs font-semibold bg-[#4a5e3a] text-white hover:bg-[#3d4f30] transition-colors">Verify</button>
                                        <button class="w-20 py-1.5 rounded-lg text-xs font-semibold border border-red-300 text-red-500 hover:bg-red-50 transition-colors">Reject</button>
                                    </template>

                                    <!-- Unverified -->
                                    <template v-else-if="s.verification_status === 'unverified'">
                                        <button class="w-20 py-1.5 rounded-lg text-xs font-semibold border border-[#4a5e3a] text-[#4a5e3a] hover:bg-[#4a5e3a]/10 transition-colors">Verify</button>
                                    </template>

                                    <!-- Verified + Active -->
                                    <template v-else-if="s.verification_status === 'verified' && s.account_status === 'active'">
                                        <button class="w-20 py-1.5 rounded-lg text-xs font-semibold border border-orange-300 text-orange-500 hover:bg-orange-50 transition-colors">Suspend</button>
                                    </template>

                                    <!-- Suspended -->
                                    <template v-else-if="s.account_status === 'suspended'">
                                        <button class="w-20 py-1.5 rounded-lg text-xs font-semibold border border-blue-300 text-blue-500 hover:bg-blue-50 transition-colors">Reactivate</button>
                                    </template>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty state -->
                        <tr v-if="filtered.length === 0">
                            <td colspan="6" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-300">
                                    <UserMinusIcon class="w-8 h-8" />
                                    <p class="text-sm">No students found</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>

                <!-- Pagination -->
                <div v-if="filtered.length > 0" class="shrink-0 flex items-center justify-between px-5 py-3 border-t border-gray-100 bg-white">
                    <p class="text-xs text-gray-400">
                        Showing
                        <span class="font-semibold text-gray-600">{{ (currentPage - 1) * PAGE_SIZE + 1 }}</span>–<span class="font-semibold text-gray-600">{{ Math.min(currentPage * PAGE_SIZE, filtered.length) }}</span>
                        of <span class="font-semibold text-gray-600">{{ filtered.length }}</span>
                    </p>

                    <div class="flex items-center gap-1">
                        <button
                            @click="currentPage--"
                            :disabled="currentPage === 1"
                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                        >
                            <ChevronLeftIcon class="w-3 h-3" />
                        </button>

                        <template v-for="p in pageNumbers" :key="p">
                            <span v-if="p === '…'" class="w-8 h-8 flex items-center justify-center text-xs text-gray-400">…</span>
                            <button
                                v-else
                                @click="currentPage = p as number"
                                :class="[
                                    'w-8 h-8 flex items-center justify-center rounded-lg border text-xs font-semibold transition-colors',
                                    currentPage === p
                                        ? 'bg-[#4a5e3a] text-white border-[#4a5e3a]'
                                        : 'border-gray-200 text-gray-600 hover:bg-gray-50',
                                ]"
                            >{{ p }}</button>
                        </template>

                        <button
                            @click="currentPage++"
                            :disabled="currentPage === totalPages"
                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                        >
                            <ChevronRightIcon class="w-3 h-3" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
