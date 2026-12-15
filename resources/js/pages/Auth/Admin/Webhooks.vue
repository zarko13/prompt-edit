<template>
    <div class="min-h-svh">
        <Head title="Webhooks" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <h1 class="text-3xl font-semibold tracking-tight">Webhooks</h1>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-label="Webhooks">
                <div class="grid gap-4 p-6 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="min-w-0">
                        <label for="webhooks-from-date" class="form-label">From</label>
                        <input id="webhooks-from-date" v-model="fromDate" @change="getWebhooks" type="date" :max="toDate || today" class="form-input" />
                    </div>
                    <div class="min-w-0">
                        <label for="webhooks-to-date" class="form-label">To</label>
                        <input id="webhooks-to-date" v-model="toDate" @change="getWebhooks" type="date" :min="fromDate" :max="today" class="form-input" />
                    </div>
                    <div>
                        <label for="webhooks-reference" class="form-label">Reference</label>
                        <input id="webhooks-reference" v-model="reference" @input="getWebhooks" type="search" placeholder="Search by reference" class="form-input" />
                    </div>
                    <div>
                        <label for="webhooks-type" class="form-label">Type</label>
                        <select id="webhooks-type" v-model="type" @change="getWebhooks" class="form-input">
                            <option value="">All types</option>
                            <option v-for="option in types" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Webhooks table" tabindex="0">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Reference</th>
                                <th scope="col" class="px-6 py-3 font-medium">Type</th>
                                <th scope="col" class="px-6 py-3 font-medium">Generation</th>
                                <th scope="col" class="px-6 py-3 font-medium">Received</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="webhook in webhooks.data" :key="webhook.id">
                                <td class="px-6 py-4 font-medium break-all">{{ webhook.reference }}</td>
                                <td class="px-6 py-4">{{ webhook.display_type }}</td>
                                <td class="px-6 py-4">
                                    <Link v-if="webhook.generation_id" :href="'/admin/generations/' + webhook.generation_id" class="font-medium hover:underline">#{{ webhook.generation_id }}</Link>
                                    <span v-else class="text-muted">—</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(webhook.created_at) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/webhooks/' + webhook.id" class="button-secondary" :aria-label="'View webhook ' + webhook.reference">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!webhooks.data.length">
                                <td colspan="5" class="px-6 py-8 text-center text-muted">No webhooks to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav v-if="webhooks.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Webhooks pagination">
                    <p class="text-sm text-muted">Page {{ webhooks.current_page }} of {{ webhooks.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="webhooks.prev_page_url" :href="webhooks.prev_page_url" :only="['webhooks']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="webhooks.next_page_url" :href="webhooks.next_page_url" :only="['webhooks']" preserve-state preserve-scroll class="button-secondary">Next</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Next</button>
                    </div>
                </nav>
            </section>
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import { useDebounceFn } from "@vueuse/core";
import Navigation from "@/components/Navigation.vue";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        webhooks: { type: Object, required: true },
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
            reference: params.get("reference") || "",
            type: params.get("type") || "",
            today: DateHelper.today()
        };
    },

    created: function(){
        this.getWebhooks = useDebounceFn(this.getWebhooks, 500);
    },

    watch: {
        "$page.url": function(url){
            const params = new URLSearchParams(url.split("?")[1]);
            this.fromDate = params.get("from_date") || "";
            this.toDate = params.get("to_date") || "";
            this.reference = params.get("reference") || "";
            this.type = params.get("type") || "";
        }
    },

    methods: {
        formatDate: DateHelper.format,

        getWebhooks: function(){
            Redirect.to("/admin/webhooks", {
                data: {
                    from_date: this.fromDate,
                    to_date: this.toDate,
                    reference: this.reference,
                    type: this.type
                },
                only: ["webhooks"],
                preserveState: true,
                preserveScroll: true
            });
        }
    }
};
</script>
