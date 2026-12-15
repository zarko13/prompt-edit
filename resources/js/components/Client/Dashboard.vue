<template>
    <div>
        <AddFundsModal ref="addFundsModal" />
        <div class="grid gap-8">
            <section class="grid gap-5 sm:grid-cols-2" aria-label="Your balances">
                <div v-for="balance in balances" :key="balance.id" class="rounded-2xl border border-line bg-white p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-sm font-medium text-muted">{{ balance.display_type }}</h2>
                        <Wallet class="size-5 text-muted" aria-hidden="true" />
                    </div>
                    <p class="mt-5 text-4xl font-semibold tracking-tight break-all tabular-nums">${{ balance.balance }}</p>
                </div>

                <button type="button" class="button-secondary sm:col-span-2" @click="$refs.addFundsModal.open()">
                    <Plus class="size-4" aria-hidden="true" />
                    Add funds
                </button>
            </section>

            <section class="min-w-0 rounded-2xl border border-line bg-white p-6" aria-labelledby="statistics-heading">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="statistics-heading" class="text-lg font-semibold tracking-tight">Statistics</h2>
                    <CalendarDays class="size-5 text-muted" aria-hidden="true" />
                </div>

                <div class="mt-5 grid min-w-0 gap-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="stats-from-date" class="form-label">From</label>
                        <input id="stats-from-date" v-model="fromDate" @change="getDashboardStats" type="date" :max="toDate || today" class="form-input" required />
                    </div>
                    <div class="min-w-0">
                        <label for="stats-to-date" class="form-label">To</label>
                        <input id="stats-to-date" v-model="toDate" @change="getDashboardStats" type="date" :min="fromDate" :max="today" class="form-input" required />
                    </div>
                </div>

                <div v-if="statistics" class="mt-6 border-t border-line pt-6">
                    <dl class="grid grid-cols-2 gap-5 sm:grid-cols-4">
                        <div v-for="status in statistics.count_by_status" :key="status.key">
                            <dt class="text-sm text-muted">{{ status.label }}</dt>
                            <dd class="mt-2 text-3xl font-semibold tabular-nums">{{ status.count }}</dd>
                        </div>
                    </dl>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
                        <span class="text-sm text-muted">Total charged</span>
                        <span class="min-w-0 break-all text-xl font-semibold tabular-nums">${{ statistics.total }}</span>
                    </div>
                </div>
            </section>
        </div>

        <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="generations-heading">
            <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-6">
                <div>
                    <h2 id="generations-heading" class="text-lg font-semibold tracking-tight">Recent generations</h2>
                    <p class="mt-1 text-sm text-muted">Your last five ideas, brought to life.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <Link href="/generations" class="button-secondary">
                        View all <ArrowUpRight class="size-4" aria-hidden="true" />
                    </Link>
                    <Link href="/generations?create=1" class="button-primary">
                        <Plus class="size-4" aria-hidden="true" />
                        New generation
                    </Link>
                </div>
            </div>

            <div v-if="generations.length" class="overflow-x-auto" role="region" aria-label="Recent generations table" tabindex="0">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-y border-line bg-canvas text-xs text-muted">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium">Generation</th>
                            <th scope="col" class="px-4 py-3 font-medium">Status</th>
                            <th scope="col" class="px-4 py-3 font-medium">Created</th>
                            <th scope="col" class="px-6 py-3 text-right font-medium">Cost · USD</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr v-for="generation in generations" :key="generation.id">
                            <td class="px-6 py-4">
                                <Link :href="'/generations/' + generation.id" class="flex items-center gap-3 rounded-lg hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">
                                    <img v-if="generation.has_image" :src="generation.image_url" alt="" width="48" height="48" class="size-12 shrink-0 rounded-lg object-cover" />
                                    <span v-else class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-canvas text-muted" aria-hidden="true">
                                        <ImageIcon class="size-5" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="max-w-56 truncate font-medium" :title="generation.prompt">{{ limit(generation.prompt) }}</p>
                                        <p class="mt-1 text-xs text-muted">{{ generation.display_size }} · {{ generation.display_quality }}</p>
                                    </div>
                                </Link>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="generation.status_class">
                                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                    {{ generation.display_status }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-muted">{{ formatDate(generation.created_at) }}</td>
                            <td class="px-6 py-4 text-right tabular-nums">
                                <span class="font-medium">${{ generation.total }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p v-else class="border-t border-line px-6 py-8 text-center text-sm text-muted">No generations yet.</p>
        </section>
    </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";
import { ArrowUpRight, CalendarDays, Image as ImageIcon, Plus, Wallet } from "@lucide/vue";
import AddFundsModal from "@/components/Client/AddFundsModal.vue";
import BalanceService from "@/Service/BalanceService";
import GenerationService from "@/Service/GenerationService";
import DateHelper from "@/Helpers/DateHelper";
import Str from "@/Helpers/Str";
import Broadcast from "@/Helpers/Broadcast";

export default {
    components: {
        Link,
        AddFundsModal,
        ArrowUpRight,
        CalendarDays,
        ImageIcon,
        Plus,
        Wallet
    },

    data() {
        const today = DateHelper.today();

        return {
            balances: [],
            today: today,
            fromDate: DateHelper.startOfMonth(),
            toDate: today,
            statistics: null,
            generations: []
        };
    },

    mounted: async function(){
        Broadcast.listen("balance.updated", this.getBalances);
        Broadcast.listen("generation.updated", this.getDashboardStats);
        Broadcast.listen("generation.updated", this.getRecentGenerations);
        await Promise.all([this.getBalances(), this.getDashboardStats(), this.getRecentGenerations()]);
    },

    methods: {
        formatDate: DateHelper.format,
        limit: Str.limit,

        getRecentGenerations: async function(){
            const response = await GenerationService.getRecentGenerations();

            if(response.errors){
                response.showErrors();
                return;
            }

            this.generations = response.data.generations;
        },

        getBalances: async function(){
            const response = await BalanceService.getBalances();

            if(response.errors){
                response.showErrors();
                return;
            }

            this.balances = response.data.balances;
        },

        getDashboardStats: async function(){
            const response = await GenerationService.getDashboardStats(this.fromDate, this.toDate);

            if(response.errors){
                response.showErrors();
                return;
            }

            this.statistics = response.data;
        }
    }
};
</script>
