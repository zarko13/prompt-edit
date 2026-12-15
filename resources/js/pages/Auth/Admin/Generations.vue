<template>
    <div class="min-h-svh">
        <Head title="Generations" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <h1 class="text-3xl font-semibold tracking-tight">Generations</h1>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-label="Generations">
                <div class="grid gap-4 p-6 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                    <div class="min-w-0">
                        <label for="generations-from-date" class="form-label">From</label>
                        <input id="generations-from-date" v-model="fromDate" @change="getGenerations" type="date" :max="toDate || today" class="form-input" />
                    </div>
                    <div class="min-w-0">
                        <label for="generations-to-date" class="form-label">To</label>
                        <input id="generations-to-date" v-model="toDate" @change="getGenerations" type="date" :min="fromDate" :max="today" class="form-input" />
                    </div>
                    <div>
                        <label for="generations-status" class="form-label">Status</label>
                        <select id="generations-status" v-model="status" @change="getGenerations" class="form-input">
                            <option value="">All statuses</option>
                            <option v-for="option in statuses" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="generations-quality" class="form-label">Quality</label>
                        <select id="generations-quality" v-model="quality" @change="getGenerations" class="form-input">
                            <option value="">All qualities</option>
                            <option v-for="option in qualities" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="generations-size" class="form-label">Size</label>
                        <select id="generations-size" v-model="size" @change="getGenerations" class="form-input">
                            <option value="">All sizes</option>
                            <option v-for="option in sizes" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Generations table" tabindex="0">
                    <table class="w-full min-w-[1200px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Generation</th>
                                <th scope="col" class="px-4 py-3 font-medium">User</th>
                                <th scope="col" class="px-4 py-3 font-medium">Status</th>
                                <th scope="col" class="px-4 py-3 font-medium">Created</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Total · USD</th>
                                <th scope="col" class="px-4 py-3 text-right font-medium">Provider cost · USD</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Profit · USD</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="generation in genrations.data" :key="generation.id">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img v-if="generation.has_image" :src="generation.image_url" alt="" loading="lazy" width="48" height="48" class="size-12 shrink-0 rounded-lg object-cover" />
                                        <span v-else class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-canvas text-muted" aria-hidden="true">
                                            <ImageIcon class="size-5" />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="max-w-56 truncate font-medium" :title="generation.prompt">{{ limit(generation.prompt) }}</p>
                                            <p class="mt-1 text-xs text-muted">#{{ generation.id }} · {{ generation.display_size }} · {{ generation.display_quality }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <Link v-if="generation.user" :href="'/admin/users/' + generation.user.id" class="hover:underline">
                                        <p class="font-medium break-words">{{ generation.user.name }}</p>
                                        <p class="mt-1 text-xs break-all text-muted">{{ generation.user.email }}</p>
                                    </Link>
                                    <span v-else class="text-muted">User unavailable</span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="generation.status_class">
                                        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                        {{ generation.display_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-muted">{{ formatDate(generation.created_at) }}</td>
                                <td class="px-4 py-4 text-right font-medium tabular-nums">${{ generation.total }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">${{ generation.provider_cost }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ generation.profit }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/generations/' + generation.id" class="button-secondary" :aria-label="'View generation ' + generation.id">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!genrations.data.length">
                                <td colspan="8" class="px-6 py-8 text-center text-muted">No generations to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav v-if="genrations.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Generations pagination">
                    <p class="text-sm text-muted">Page {{ genrations.current_page }} of {{ genrations.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="genrations.prev_page_url" :href="genrations.prev_page_url" :only="['genrations']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="genrations.next_page_url" :href="genrations.next_page_url" :only="['genrations']" preserve-state preserve-scroll class="button-secondary">Next</Link>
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
import { Image as ImageIcon } from "@lucide/vue";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";
import Str from "@/Helpers/Str";
import Broadcast from "@/Helpers/Broadcast";

export default {
    props: {
        genrations: { type: Object, required: true },
        sizes: { type: Array, required: true },
        qualities: { type: Array, required: true },
        statuses: { type: Array, required: true }
    },

    components: {
        Head,
        Navigation,
        Link,
        ImageIcon
    },

    data() {
        const params = new URLSearchParams(this.$page.url.split("?")[1]);

        return {
            fromDate: params.get("from_date") || "",
            toDate: params.get("to_date") || "",
            status: params.get("status") || "",
            quality: params.get("quality") || "",
            size: params.get("size") || "",
            today: DateHelper.today()
        };
    },

    mounted: function(){
        Broadcast.listen("generation.updated", this.refreshGenerations);
    },

    watch: {
        "$page.url": function(url){
            const params = new URLSearchParams(url.split("?")[1]);
            this.fromDate = params.get("from_date") || "";
            this.toDate = params.get("to_date") || "";
            this.status = params.get("status") || "";
            this.quality = params.get("quality") || "";
            this.size = params.get("size") || "";
        }
    },

    methods: {
        formatDate: DateHelper.format,
        limit: Str.limit,

        refreshGenerations: function(){
            Redirect.reload({ only: ["genrations"] });
        },

        getGenerations: function(){
            Redirect.to("/admin/generations", {
                data: {
                    from_date: this.fromDate,
                    to_date: this.toDate,
                    status: this.status,
                    quality: this.quality,
                    size: this.size
                },
                only: ["genrations"],
                preserveState: true,
                preserveScroll: true
            });
        }
    }
};
</script>
