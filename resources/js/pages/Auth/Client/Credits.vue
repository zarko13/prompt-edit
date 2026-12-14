<template>
    <div class="min-h-svh">
        <Head title="Credits" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <AddFundsModal ref="addFundsModal" @credited="getCredits" />
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-3xl font-semibold tracking-tight">Credits</h1>
                <button type="button" class="button-primary" @click="$refs.addFundsModal.open()">
                    <Plus class="size-4" aria-hidden="true" />
                    Add funds
                </button>
            </div>

            <section class="mt-8 grid gap-5 sm:grid-cols-2" aria-label="Your balances">
                <div v-for="balance in balances" :key="balance.id" class="rounded-2xl border border-line bg-white p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-sm font-medium text-muted">{{ balance.display_type }}</h2>
                        <Wallet class="size-5 text-muted" aria-hidden="true" />
                    </div>
                    <p class="mt-5 text-4xl font-semibold tracking-tight break-all tabular-nums">${{ balance.balance }}</p>
                </div>
            </section>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="credits-history-heading">
                <div class="px-6 py-6">
                    <h2 id="credits-history-heading" class="text-lg font-semibold tracking-tight">Credit history</h2>
                    <div class="mt-5 grid min-w-0 gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label for="credits-from-date" class="form-label">From</label>
                            <input id="credits-from-date" v-model="fromDate" @change="getCredits()" type="date" :max="toDate || today" class="form-input" />
                        </div>
                        <div class="min-w-0">
                            <label for="credits-to-date" class="form-label">To</label>
                            <input id="credits-to-date" v-model="toDate" @change="getCredits()" type="date" :min="fromDate" :max="today" class="form-input" />
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Date</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Amount · USD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="credit in credits.data" :key="credit.id">
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(credit.created_at) }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ credit.amount }}</td>
                            </tr>
                            <tr v-if="!credits.data.length">
                                <td colspan="2" class="px-6 py-8 text-center text-muted">No credits to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav v-if="credits.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Credit history pagination">
                    <p class="text-sm text-muted">Page {{ credits.current_page }} of {{ credits.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="credits.prev_page_url" :href="credits.prev_page_url" :only="['credits']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="credits.next_page_url" :href="credits.next_page_url" :only="['credits']" preserve-state preserve-scroll class="button-secondary">Next</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Next</button>
                    </div>
                </nav>
            </section>
        </main>
    </div>
</template>

<script>
import Navigation from "@/components/Navigation.vue";
import { Head, Link } from "@inertiajs/vue3";
import { Plus, Wallet } from "@lucide/vue";
import AddFundsModal from "@/components/Client/AddFundsModal.vue";
import BalanceService from "@/Service/BalanceService";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        credits: {
            type: Object,
            required: true
        }
    },

    components: {
        Head,
        Navigation,
        Link,
        AddFundsModal,
        Plus,
        Wallet
    },

    data() {
        const params = new URLSearchParams(this.$page.url.split("?")[1]);

        return {
            balances: [],
            fromDate: params.get("from_date") || "",
            toDate: params.get("to_date") || "",
            today: DateHelper.today()
        };
    },

    watch: {
        "$page.url": function(url){
            const params = new URLSearchParams(url.split("?")[1]);
            this.fromDate = params.get("from_date") || "";
            this.toDate = params.get("to_date") || "";
        }
    },

    mounted: async function(){
        await this.getBalances();
    },

    methods: {
        formatDate: DateHelper.format,

        getCredits: function(){
            Redirect.to("/credits", {
                data: {
                    from_date: this.fromDate,
                    to_date: this.toDate
                },
                only: ["credits"],
                preserveState: true,
                preserveScroll: true
            });
        },

        getBalances: async function(){
            const response = await BalanceService.getBalances();

            if(response.errors){
                response.showErrors();
                return;
            }

            this.balances = response.data.balances;
        }
    }
};
</script>
