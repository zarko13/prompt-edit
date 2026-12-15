<template>
    <div class="min-h-svh">
        <Head :title="user.name" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <Link href="/admin/users" class="inline-flex items-center gap-2 text-sm text-muted hover:text-ink">
                <ArrowLeft class="size-4" aria-hidden="true" />
                Back to users
            </Link>

            <div class="mt-6">
                <h1 class="text-3xl font-semibold tracking-tight break-words">{{ user.name }}</h1>
                <p class="mt-2 break-all text-muted">{{ user.email }}</p>
                <p class="mt-2 text-sm text-muted">Registered {{ formatDate(user.created_at) }}</p>
            </div>

            <section class="mt-8 grid gap-5 sm:grid-cols-2" aria-label="User balances">
                <div v-for="balance in balances" :key="balance.id" class="min-w-0 rounded-2xl border border-line bg-white p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-sm font-medium text-muted">{{ balance.display_type }}</h2>
                        <Wallet class="size-5 text-muted" aria-hidden="true" />
                    </div>
                    <p class="mt-5 text-4xl font-semibold tracking-tight break-all tabular-nums">${{ balance.balance }}</p>
                </div>
            </section>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="user-credits-heading">
                <div class="p-6">
                    <h2 id="user-credits-heading" class="text-lg font-semibold tracking-tight">Credits</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Date</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Amount · USD</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="credit in credits.data" :key="credit.id">
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(credit.created_at) }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ credit.amount }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/credits/' + credit.id" class="button-secondary" :aria-label="'View credit ' + credit.id">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!credits.data.length">
                                <td colspan="3" class="px-6 py-8 text-center text-muted">No credits to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav v-if="credits.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Credits pagination">
                    <p class="text-sm text-muted">Page {{ credits.current_page }} of {{ credits.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="credits.prev_page_url" :href="credits.prev_page_url" :data="{ generations_page: generations.current_page }" :only="['credits']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="credits.next_page_url" :href="credits.next_page_url" :data="{ generations_page: generations.current_page }" :only="['credits']" preserve-state preserve-scroll class="button-secondary">Next</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Next</button>
                    </div>
                </nav>
            </section>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="user-generations-heading">
                <div class="p-6">
                    <h2 id="user-generations-heading" class="text-lg font-semibold tracking-tight">Generations</h2>
                </div>
                <div class="overflow-x-auto" role="region" aria-label="User generations table" tabindex="0">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Generation</th>
                                <th scope="col" class="px-4 py-3 font-medium">Status</th>
                                <th scope="col" class="px-4 py-3 font-medium">Created</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Cost · USD</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="generation in generations.data" :key="generation.id">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img v-if="generation.has_image" :src="generation.image_url" alt="" loading="lazy" width="48" height="48" class="size-12 shrink-0 rounded-lg object-cover" />
                                        <span v-else class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-canvas text-muted" aria-hidden="true">
                                            <ImageIcon class="size-5" />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="max-w-56 truncate font-medium" :title="generation.prompt">{{ limit(generation.prompt) }}</p>
                                            <p class="mt-1 text-xs text-muted">{{ generation.display_size }} · {{ generation.display_quality }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="generation.status_class">
                                        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                        {{ generation.display_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-muted">{{ formatDate(generation.created_at) }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ generation.total }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/generations/' + generation.id" class="button-secondary" :aria-label="'View generation ' + generation.id">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!generations.data.length">
                                <td colspan="5" class="px-6 py-8 text-center text-muted">No generations to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav v-if="generations.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Generations pagination">
                    <p class="text-sm text-muted">Page {{ generations.current_page }} of {{ generations.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="generations.prev_page_url" :href="generations.prev_page_url" :data="{ credits_page: credits.current_page }" :only="['generations']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="generations.next_page_url" :href="generations.next_page_url" :data="{ credits_page: credits.current_page }" :only="['generations']" preserve-state preserve-scroll class="button-secondary">Next</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Next</button>
                    </div>
                </nav>
            </section>
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import { ArrowLeft, Image as ImageIcon, Wallet } from "@lucide/vue";
import Navigation from "@/components/Navigation.vue";
import DateHelper from "@/Helpers/DateHelper";
import Str from "@/Helpers/Str";
import Broadcast from "@/Helpers/Broadcast";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        user: { type: Object, required: true },
        balances: { type: Array, required: true },
        credits: { type: Object, required: true },
        generations: { type: Object, required: true }
    },

    components: {
        Head,
        Link,
        ArrowLeft,
        ImageIcon,
        Wallet,
        Navigation
    },

    mounted: function(){
        Broadcast.listen("balance.updated", this.refreshBalances);
        Broadcast.listen("generation.updated", this.refreshGenerations);
    },

    methods: {
        formatDate: DateHelper.format,
        limit: Str.limit,

        refreshGenerations: function(event){
            if(event.user_id === this.user.id){
                Redirect.reload({ only: ["generations"] });
            }
        },

        refreshBalances: function(event){
            if(event.user_id === this.user.id){
                Redirect.reload({ only: ["balances"] });
            }
        }
    }
};
</script>
