<template>
    <div class="min-h-svh">
        <Head :title="'Generation #' + generation.id" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <Link href="/admin/generations" class="inline-flex items-center gap-2 text-sm text-muted hover:text-ink">
                <ArrowLeft class="size-4" aria-hidden="true" />
                Back to generations
            </Link>
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-3xl font-semibold tracking-tight">Generation #{{ generation.id }}</h1>
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-medium" :class="generation.status_class">
                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                    {{ generation.display_status }}
                </span>
            </div>

            <div class="mt-8 grid items-start gap-6 xl:grid-cols-3">
                <section class="min-w-0 overflow-hidden rounded-2xl border border-line bg-white xl:col-span-2" aria-label="Generated image">
                    <a v-if="generation.has_image" :href="generation.image_url" target="_blank" rel="noopener noreferrer" class="block bg-canvas" aria-label="Open generated image">
                        <img :src="generation.image_url" alt="Generated image" class="max-h-[75vh] w-full object-contain" />
                    </a>
                    <div v-else class="flex aspect-square flex-col items-center justify-center gap-4 bg-canvas p-6 text-muted">
                        <ImageIcon class="size-12" aria-hidden="true" />
                        <p class="text-sm">No image available.</p>
                    </div>
                </section>

                <section class="min-w-0 rounded-2xl border border-line bg-white p-6" aria-labelledby="generation-details-heading">
                    <h2 id="generation-details-heading" class="text-lg font-semibold tracking-tight">Details</h2>
                    <dl class="mt-5 grid gap-5 text-sm">
                        <div>
                            <dt class="text-muted">User</dt>
                            <dd class="mt-1">
                                <Link v-if="generation.user" :href="'/admin/users/' + generation.user.id" class="hover:underline">
                                    <p class="font-medium break-words">{{ generation.user.name }}</p>
                                    <p class="mt-1 break-all text-muted">{{ generation.user.email }}</p>
                                </Link>
                                <span v-else class="text-muted">User unavailable</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-muted">Reference</dt>
                            <dd class="mt-1 font-medium break-all">{{ generation.reference }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Provider reference</dt>
                            <dd class="mt-1 font-medium break-all">{{ generation.provider_reference ?? "—" }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Size</dt>
                            <dd class="mt-1 font-medium">{{ generation.display_size }} · {{ generation.size }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Quality</dt>
                            <dd class="mt-1 font-medium">{{ generation.display_quality }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Created</dt>
                            <dd class="mt-1 font-medium">{{ formatDate(generation.created_at) }}</dd>
                        </div>
                        <div v-if="generation.completed_at">
                            <dt class="text-muted">Completed</dt>
                            <dd class="mt-1 font-medium">{{ formatDate(generation.completed_at) }}</dd>
                        </div>
                        <div v-if="generation.image_url_expires_at">
                            <dt class="text-muted">Image expires</dt>
                            <dd class="mt-1 font-medium">{{ formatDate(generation.image_url_expires_at) }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Markup</dt>
                            <dd class="mt-1 font-medium">{{ generation.markup_percentage }}%</dd>
                        </div>
                    </dl>
                </section>

                <section class="min-w-0 rounded-2xl border border-line bg-white p-6 xl:col-span-3" aria-labelledby="generation-prompt-heading">
                    <h2 id="generation-prompt-heading" class="text-lg font-semibold tracking-tight">Prompt</h2>
                    <p class="mt-4 text-sm leading-relaxed whitespace-pre-wrap break-words">{{ generation.prompt }}</p>
                </section>

                <section v-if="generation.reference_images.length" class="min-w-0 rounded-2xl border border-line bg-white p-6 xl:col-span-3" aria-labelledby="generation-references-heading">
                    <h2 id="generation-references-heading" class="text-lg font-semibold tracking-tight">Reference images</h2>
                    <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
                        <a v-for="(url, index) in generation.reference_images" :key="index" :href="url" target="_blank" rel="noopener noreferrer" class="overflow-hidden rounded-xl border border-line bg-canvas">
                            <img :src="url" :alt="'Reference image ' + (index + 1)" loading="lazy" class="aspect-square w-full object-contain" />
                        </a>
                    </div>
                </section>
            </div>

            <section v-if="generation.error" class="mt-8 rounded-2xl border border-red-200 bg-red-50 p-6" aria-labelledby="generation-error-heading">
                <h2 id="generation-error-heading" class="text-lg font-semibold text-red-700">Error</h2>
                <pre class="mt-4 overflow-auto text-sm whitespace-pre-wrap break-words text-red-700"><code>{{ formattedError }}</code></pre>
            </section>

            <section class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4" aria-label="Generation totals">
                <div class="min-w-0 rounded-2xl border border-line bg-white p-6">
                    <h2 class="text-sm text-muted">Tokens</h2>
                    <p class="mt-3 text-2xl font-semibold break-all tabular-nums">{{ generation.tokens }}</p>
                </div>
                <div class="min-w-0 rounded-2xl border border-line bg-white p-6">
                    <h2 class="text-sm text-muted">Total</h2>
                    <p class="mt-3 text-2xl font-semibold break-all tabular-nums">${{ generation.total }}</p>
                </div>
                <div class="min-w-0 rounded-2xl border border-line bg-white p-6">
                    <h2 class="text-sm text-muted">Provider cost</h2>
                    <p class="mt-3 text-2xl font-semibold break-all tabular-nums">${{ generation.provider_cost }}</p>
                </div>
                <div class="min-w-0 rounded-2xl border border-line bg-white p-6">
                    <h2 class="text-sm text-muted">Profit</h2>
                    <p class="mt-3 text-2xl font-semibold break-all tabular-nums">${{ generation.profit }}</p>
                </div>
            </section>

            <div class="mt-8 grid items-start gap-6 2xl:grid-cols-2">
                <section v-for="breakdown in breakdowns" :key="breakdown.label" class="min-w-0 overflow-hidden rounded-2xl border border-line bg-white" :aria-label="breakdown.label + ' breakdown'">
                    <h2 class="p-6 text-lg font-semibold tracking-tight">{{ breakdown.label }}</h2>
                    <template v-if="breakdown.data">
                        <div class="overflow-x-auto" role="region" :aria-label="breakdown.label + ' token costs'" tabindex="0">
                            <table class="w-full min-w-[560px] text-left text-sm">
                                <thead class="border-y border-line bg-canvas text-xs text-muted">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 font-medium">Category</th>
                                        <th scope="col" class="px-4 py-3 text-right font-medium">Tokens</th>
                                        <th scope="col" class="px-4 py-3 text-right font-medium">Rate · USD / 1M</th>
                                        <th scope="col" class="px-6 py-3 text-right font-medium">Cost · USD</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line">
                                    <tr v-for="category in categories" :key="category.key">
                                        <td class="px-6 py-4 font-medium">{{ category.label }}</td>
                                        <td class="px-4 py-4 text-right tabular-nums">{{ breakdown.data[category.key + '_tokens'] }}</td>
                                        <td class="px-4 py-4 text-right tabular-nums">${{ breakdown.data[category.key + '_rate'] }}</td>
                                        <td class="px-6 py-4 text-right tabular-nums">${{ breakdown.data[category.key + '_cost'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <dl class="grid gap-5 border-t border-line p-6 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-muted">Total tokens</dt>
                                <dd class="mt-1 font-medium break-all tabular-nums">{{ breakdown.data.tokens }}</dd>
                            </div>
                            <div>
                                <dt class="text-muted">Provider cost</dt>
                                <dd class="mt-1 font-medium break-all tabular-nums">${{ breakdown.data.provider_cost }}</dd>
                            </div>
                            <div>
                                <dt class="text-muted">Profit</dt>
                                <dd class="mt-1 font-medium break-all tabular-nums">${{ breakdown.data.profit }}</dd>
                            </div>
                            <div>
                                <dt class="text-muted">Total</dt>
                                <dd class="mt-1 font-semibold break-all tabular-nums">${{ breakdown.data.total }}</dd>
                            </div>
                        </dl>
                    </template>
                    <p v-else class="border-t border-line p-6 text-sm text-muted">No breakdown available.</p>
                </section>
            </div>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="generation-transactions-heading">
                <h2 id="generation-transactions-heading" class="p-6 text-lg font-semibold tracking-tight">Transactions</h2>
                <div class="overflow-x-auto" role="region" aria-label="Generation transactions" tabindex="0">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">ID</th>
                                <th scope="col" class="px-4 py-3 font-medium">Type</th>
                                <th scope="col" class="px-4 py-3 font-medium">From balance</th>
                                <th scope="col" class="px-4 py-3 font-medium">To balance</th>
                                <th scope="col" class="px-4 py-3 font-medium">Date</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Amount · USD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="transaction in generation.transactions" :key="transaction.id">
                                <td class="px-6 py-4 font-medium">#{{ transaction.id }}</td>
                                <td class="px-4 py-4">{{ transaction.display_type }}</td>
                                <td class="px-4 py-4 text-muted">{{ transaction.display_from_balance ?? "—" }}</td>
                                <td class="px-4 py-4 text-muted">{{ transaction.display_to_balance ?? "—" }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-muted">{{ formatDate(transaction.created_at) }}</td>
                                <td class="px-6 py-4 text-right font-medium tabular-nums">${{ transaction.amount }}</td>
                            </tr>
                            <tr v-if="!generation.transactions.length">
                                <td colspan="6" class="px-6 py-8 text-center text-muted">No transactions to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="generation-webhooks-heading">
                <h2 id="generation-webhooks-heading" class="p-6 text-lg font-semibold tracking-tight">Webhooks</h2>
                <div class="overflow-x-auto" role="region" aria-label="Generation webhooks" tabindex="0">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Reference</th>
                                <th scope="col" class="px-4 py-3 font-medium">Type</th>
                                <th scope="col" class="px-4 py-3 font-medium">Received</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="webhook in generation.webhooks" :key="webhook.id">
                                <td class="px-6 py-4 font-medium break-all">{{ webhook.reference }}</td>
                                <td class="px-4 py-4">{{ webhook.display_type }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-muted">{{ formatDate(webhook.created_at) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/webhooks/' + webhook.id" class="button-secondary" :aria-label="'View webhook ' + webhook.reference">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!generation.webhooks.length">
                                <td colspan="4" class="px-6 py-8 text-center text-muted">No webhooks to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</template>

<script>
import Navigation from "@/components/Navigation.vue";
import { Head, Link } from "@inertiajs/vue3";
import { ArrowLeft, Image as ImageIcon } from "@lucide/vue";
import DateHelper from "@/Helpers/DateHelper";
import Broadcast from "@/Helpers/Broadcast";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        generation: { type: Object, required: true }
    },

    components: {
        Head,
        Navigation,
        Link,
        ArrowLeft,
        ImageIcon
    },

    data() {
        return {
            categories: [
                { key: "prompt", label: "Prompt" },
                { key: "images", label: "Images" },
                { key: "output", label: "Output" },
                { key: "reasoning", label: "Reasoning" }
            ]
        };
    },

    mounted: function(){
        Broadcast.listen("generation.updated", this.refreshGeneration);
    },

    computed: {
        breakdowns: function(){
            return [
                { label: "Estimate", data: this.generation.estimate_breakdown },
                { label: "Actual", data: this.generation.actual_breakdown }
            ];
        },

        formattedError: function(){
            return JSON.stringify(this.generation.error, null, 4);
        }
    },

    methods: {
        formatDate: DateHelper.format,

        refreshGeneration: function(event){
            if(event.id === this.generation.id){
                Redirect.reload({ only: ["generation"] });
            }
        }
    }
};
</script>
