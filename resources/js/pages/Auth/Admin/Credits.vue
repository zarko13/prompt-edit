<template>
    <div class="min-h-svh">
        <Head title="Credits" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <h1 class="text-3xl font-semibold tracking-tight">Credits</h1>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-label="Credits">
                <div class="grid gap-4 p-6 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="credits-from-date" class="form-label">From</label>
                        <input id="credits-from-date" v-model="fromDate" @change="getCredits" type="date" :max="toDate || today" class="form-input" />
                    </div>
                    <div class="min-w-0">
                        <label for="credits-to-date" class="form-label">To</label>
                        <input id="credits-to-date" v-model="toDate" @change="getCredits" type="date" :min="fromDate" :max="today" class="form-input" />
                    </div>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Credits table" tabindex="0">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">User</th>
                                <th scope="col" class="px-6 py-3 font-medium">Date</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Amount · USD</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="credit in credits.data" :key="credit.id">
                                <td class="px-6 py-4">
                                    <Link v-if="credit.user" :href="'/admin/users/' + credit.user.id" class="hover:underline">
                                        <p class="font-medium break-words">{{ credit.user.name }}</p>
                                        <p class="mt-1 text-xs break-all text-muted">{{ credit.user.email }}</p>
                                    </Link>
                                    <span v-else class="text-muted">User unavailable</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(credit.created_at) }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ credit.amount }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/credits/' + credit.id" class="button-secondary" :aria-label="'View credit ' + credit.id">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!credits.data.length">
                                <td colspan="4" class="px-6 py-8 text-center text-muted">No credits to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav v-if="credits.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Credits pagination">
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
import { Head, Link } from "@inertiajs/vue3";
import Navigation from "@/components/Navigation.vue";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        credits: { type: Object, required: true }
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

    methods: {
        formatDate: DateHelper.format,

        getCredits: function(){
            Redirect.to("/admin/credits", {
                data: {
                    from_date: this.fromDate,
                    to_date: this.toDate
                },
                only: ["credits"],
                preserveState: true,
                preserveScroll: true
            });
        }
    }
};
</script>
