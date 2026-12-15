<template>
    <div>
        <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-label="Balance totals">
            <div v-for="balance in balances" :key="balance.key" class="min-w-0 rounded-2xl border border-line bg-white p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-medium text-muted">{{ balance.label }}</h2>
                    <Wallet class="size-5 text-muted" aria-hidden="true" />
                </div>
                <p class="mt-5 text-4xl font-semibold tracking-tight break-all tabular-nums">${{ balance.balance }}</p>
            </div>
        </section>

        <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="admin-report-heading">
            <div class="p-6">
                <h2 id="admin-report-heading" class="text-lg font-semibold tracking-tight">Report</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="min-w-0">
                        <label for="report-from-date" class="form-label">From</label>
                        <input id="report-from-date" v-model="reportFromDate" @change="getAdminReport" type="date" :max="reportToDate || today" class="form-input" required />
                    </div>
                    <div class="min-w-0">
                        <label for="report-to-date" class="form-label">To</label>
                        <input id="report-to-date" v-model="reportToDate" @change="getAdminReport" type="date" :min="reportFromDate" :max="today" class="form-input" required />
                    </div>
                    <div class="min-w-0 sm:col-span-2 xl:col-span-1">
                        <label for="report-user" class="form-label">User</label>
                        <select id="report-user" v-model="userId" @change="getAdminReport" class="form-input">
                            <option :value="null">All users</option>
                            <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }} · {{ user.email }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <template v-if="adminReport">
                <div class="border-t border-line p-6">
                    <dl class="grid grid-cols-2 gap-5 sm:grid-cols-4">
                        <div v-for="status in adminReport.count_by_status" :key="status.key">
                            <dt class="text-sm text-muted">{{ status.label }}</dt>
                            <dd class="mt-2 text-3xl font-semibold tabular-nums">{{ status.count }}</dd>
                        </div>
                    </dl>
                    <dl class="mt-6 grid gap-5 border-t border-line pt-6 xl:grid-cols-3">
                        <div class="min-w-0">
                            <dt class="text-sm text-muted">Total charged</dt>
                            <dd class="mt-2 text-2xl font-semibold break-all tabular-nums">${{ adminReport.totals.total }}</dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-sm text-muted">Provider cost</dt>
                            <dd class="mt-2 text-2xl font-semibold break-all tabular-nums">${{ adminReport.totals.provider_cost }}</dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-sm text-muted">Profit</dt>
                            <dd class="mt-2 text-2xl font-semibold break-all tabular-nums">${{ adminReport.totals.profit }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Daily generation report" tabindex="0">
                    <table class="w-full min-w-[1200px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Date</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Succeeded</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Input text tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Input image tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Output tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Reasoning tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Total tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Charged · USD</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Provider cost · USD</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Profit · USD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="day in adminReport.daily_stats" :key="day.date">
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(day.date, "DD MMM YYYY") }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.generations }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.input_text_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.input_image_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.output_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.reasoning_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.total_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">${{ day.total }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">${{ day.provider_cost }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ day.profit }}</td>
                            </tr>
                            <tr v-if="!adminReport.daily_stats.length">
                                <td colspan="10" class="px-6 py-8 text-center text-muted">No generations to display.</td>
                            </tr>
                        </tbody>
                        <tfoot class="border-t border-line bg-canvas font-semibold">
                            <tr>
                                <th scope="row" class="px-6 py-4">Total</th>
                                <td class="px-4 py-4 text-right tabular-nums">{{ adminReport.totals.generations }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ adminReport.totals.input_text_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ adminReport.totals.input_image_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ adminReport.totals.output_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ adminReport.totals.reasoning_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ adminReport.totals.total_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">${{ adminReport.totals.total }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">${{ adminReport.totals.provider_cost }}</td>
                                <td class="px-6 py-4 text-right tabular-nums">${{ adminReport.totals.profit }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </template>
        </section>

        <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="provider-report-heading">
            <div class="p-6">
                <h2 id="provider-report-heading" class="text-lg font-semibold tracking-tight">Provider report</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="provider-from-date" class="form-label">From</label>
                        <input id="provider-from-date" v-model="fromDate" @change="getProviderReport" type="date" :max="toDate || today" class="form-input" required />
                    </div>
                    <div class="min-w-0">
                        <label for="provider-to-date" class="form-label">To</label>
                        <input id="provider-to-date" v-model="toDate" @change="getProviderReport" type="date" :min="fromDate" :max="today" class="form-input" required />
                    </div>
                </div>
            </div>

            <template v-if="providerReport">
                <div class="border-t border-line p-6">
                    <dl class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm text-muted">Generations</dt>
                            <dd class="mt-2 text-3xl font-semibold tabular-nums">{{ providerReport.total.generations }}</dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-sm text-muted">Provider cost</dt>
                            <dd class="mt-2 text-3xl font-semibold break-all tabular-nums">${{ providerReport.total.cost_usd }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Daily provider usage" tabindex="0">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Date</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Generations</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Input text tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Input image tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Output tokens</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Reasoning tokens</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Cost · USD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="day in providerReport.data" :key="day.date">
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(day.date, "DD MMM YYYY") }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.generations }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.input_text_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.input_image_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.output_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ day.reasoning_tokens }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ day.cost_usd }}</td>
                            </tr>
                            <tr v-if="!providerReport.data.length">
                                <td colspan="7" class="px-6 py-8 text-center text-muted">No usage to display.</td>
                            </tr>
                        </tbody>
                        <tfoot class="border-t border-line bg-canvas font-semibold">
                            <tr>
                                <th scope="row" class="px-6 py-4">Total</th>
                                <td class="px-4 py-4 text-right tabular-nums">{{ providerReport.total.generations }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ providerReport.total.input_text_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ providerReport.total.input_image_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ providerReport.total.output_tokens }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">{{ providerReport.total.reasoning_tokens }}</td>
                                <td class="px-6 py-4 text-right tabular-nums">${{ providerReport.total.cost_usd }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </template>
        </section>
    </div>
</template>

<script>
import { Wallet } from "@lucide/vue";
import BalanceService from "@/Service/BalanceService";
import GenerationService from "@/Service/GenerationService";
import UserService from "@/Service/UserService";
import DateHelper from "@/Helpers/DateHelper";
import Broadcast from "@/Helpers/Broadcast";

export default {
    components: {
        Wallet
    },

    data() {
        const today = DateHelper.today();

        return {
            balances: [],
            fromDate: DateHelper.startOfMonth(),
            toDate: today,
            today: today,
            providerReport: null,
            reportFromDate: DateHelper.startOfMonth(),
            reportToDate: today,
            adminReport: null,
            users: [],
            userId: null
        };
    },

    mounted: async function(){
        Broadcast.listen("balance.updated", this.getBalancesSum);
        Broadcast.listen("generation.updated", this.getAdminReport);
        await Promise.all([this.getBalancesSum(), this.getProviderReport(), this.getUsers(), this.getAdminReport()]);
    },

    methods: {
        formatDate: DateHelper.format,

        getUsers: async function(){
            const response = await UserService.getUsers();

            if(response.errors){
                response.showErrors();
                return;
            }

            this.users = response.data.users;
        },

        getAdminReport: async function(){
            if(!this.reportFromDate || !this.reportToDate){
                return;
            }

            this.adminReport = null;
            const response = await GenerationService.getAdminReport(this.reportFromDate, this.reportToDate, this.userId);

            if(response.errors){
                response.showErrors();
                return;
            }

            this.adminReport = response.data;
        },

        getProviderReport: async function(){
            if(!this.fromDate || !this.toDate){
                return;
            }

            this.providerReport = null;
            const response = await GenerationService.getProviderReport(this.fromDate, this.toDate);

            if(response.errors){
                response.showErrors();
                return;
            }

            this.providerReport = response.data.usage;
        },

        getBalancesSum: async function(){
            const response = await BalanceService.getBalancesSum();

            if(response.errors){
                response.showErrors();
                return;
            }

            this.balances = response.data;
        }
    }
};
</script>
