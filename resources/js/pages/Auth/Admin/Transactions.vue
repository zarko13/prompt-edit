<template>
    <div class="min-h-svh">
        <Head title="Transactions" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <h1 class="text-3xl font-semibold tracking-tight">Transactions</h1>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-label="Transactions">
                <div class="grid gap-4 p-6 sm:grid-cols-3">
                    <div class="min-w-0">
                        <label for="transactions-from-date" class="form-label">From</label>
                        <input id="transactions-from-date" v-model="fromDate" @change="getTransactions" type="date" :max="toDate || today" class="form-input" />
                    </div>
                    <div class="min-w-0">
                        <label for="transactions-to-date" class="form-label">To</label>
                        <input id="transactions-to-date" v-model="toDate" @change="getTransactions" type="date" :min="fromDate" :max="today" class="form-input" />
                    </div>
                    <div>
                        <label for="transactions-type" class="form-label">Type</label>
                        <select id="transactions-type" v-model="type" @change="getTransactions" class="form-input">
                            <option value="">All types</option>
                            <option v-for="option in types" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Transactions table" tabindex="0">
                    <table class="w-full min-w-[960px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">ID</th>
                                <th scope="col" class="px-6 py-3 font-medium">User</th>
                                <th scope="col" class="px-6 py-3 font-medium">Type</th>
                                <th scope="col" class="px-6 py-3 font-medium">From balance</th>
                                <th scope="col" class="px-6 py-3 font-medium">To balance</th>
                                <th scope="col" class="px-6 py-3 font-medium">Date</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Amount · USD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="transaction in transactions.data" :key="transaction.id">
                                <td class="px-6 py-4 font-medium">#{{ transaction.id }}</td>
                                <td class="px-6 py-4">
                                    <Link v-if="transaction.user" :href="'/admin/users/' + transaction.user.id" class="hover:underline">
                                        <p class="font-medium break-words">{{ transaction.user.name }}</p>
                                        <p class="mt-1 text-xs break-all text-muted">{{ transaction.user.email }}</p>
                                    </Link>
                                    <span v-else class="text-muted">—</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ transaction.display_type }}</td>
                                <td class="px-6 py-4 text-muted">{{ transaction.display_from_balance ?? "—" }}</td>
                                <td class="px-6 py-4 text-muted">{{ transaction.display_to_balance ?? "—" }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(transaction.created_at) }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ transaction.amount }}</td>
                            </tr>
                            <tr v-if="!transactions.data.length">
                                <td colspan="7" class="px-6 py-8 text-center text-muted">No transactions to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav v-if="transactions.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Transactions pagination">
                    <p class="text-sm text-muted">Page {{ transactions.current_page }} of {{ transactions.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="transactions.prev_page_url" :href="transactions.prev_page_url" :only="['transactions']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="transactions.next_page_url" :href="transactions.next_page_url" :only="['transactions']" preserve-state preserve-scroll class="button-secondary">Next</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Next</button>
                    </div>
                </nav>
            </section>
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import Navigation from "@/components/Navigation.vue";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        transactions: { type: Object, required: true },
        types: { type: Array, required: true }
    },

    components: {
        Head,
        Link,
        Navigation
    },

    data() {
        const params = new URLSearchParams(this.$page.url.split("?")[1]);

        return {
            fromDate: params.get("from_date") || "",
            toDate: params.get("to_date") || "",
            type: params.get("type") || "",
            today: DateHelper.today()
        };
    },

    watch: {
        "$page.url": function(url){
            const params = new URLSearchParams(url.split("?")[1]);
            this.fromDate = params.get("from_date") || "";
            this.toDate = params.get("to_date") || "";
            this.type = params.get("type") || "";
        }
    },

    methods: {
        formatDate: DateHelper.format,

        getTransactions: function(){
            Redirect.to("/admin/transactions", {
                data: {
                    from_date: this.fromDate,
                    to_date: this.toDate,
                    type: this.type
                },
                only: ["transactions"],
                preserveState: true,
                preserveScroll: true
            });
        }
    }
};
</script>
