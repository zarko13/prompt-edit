<template>
    <div class="min-h-svh">
        <Head :title="'Credit #' + credit.id" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <Link href="/admin/credits" class="inline-flex items-center gap-2 text-sm text-muted hover:text-ink">
                <ArrowLeft class="size-4" aria-hidden="true" />
                Back to credits
            </Link>
            <h1 class="mt-6 text-3xl font-semibold tracking-tight">Credit #{{ credit.id }}</h1>

            <div class="mt-8 grid items-start gap-6 xl:grid-cols-2">
                <section class="min-w-0 rounded-2xl border border-line bg-white p-6" aria-labelledby="credit-details-heading">
                    <h2 id="credit-details-heading" class="text-lg font-semibold tracking-tight">Details</h2>
                    <dl class="mt-5 grid gap-5 text-sm">
                        <div>
                            <dt class="text-muted">Amount</dt>
                            <dd class="mt-2 text-3xl font-semibold break-all tabular-nums">${{ credit.amount }}</dd>
                        </div>
                        <div class="border-t border-line pt-5">
                            <dt class="text-muted">User</dt>
                            <dd class="mt-2">
                                <Link v-if="credit.user" :href="'/admin/users/' + credit.user.id" class="hover:underline">
                                    <p class="font-medium break-words">{{ credit.user.name }}</p>
                                    <p class="mt-1 break-all text-muted">{{ credit.user.email }}</p>
                                </Link>
                                <span v-else class="text-muted">User unavailable</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-muted">Created</dt>
                            <dd class="mt-1 font-medium">{{ formatDate(credit.created_at) }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="min-w-0 rounded-2xl border border-line bg-white p-6" aria-labelledby="credit-transaction-heading">
                    <h2 id="credit-transaction-heading" class="text-lg font-semibold tracking-tight">Transaction</h2>
                    <dl v-if="transaction" class="mt-5 grid gap-5 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-muted">ID</dt>
                            <dd class="mt-1 font-medium">#{{ transaction.id }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Amount</dt>
                            <dd class="mt-1 font-medium break-all tabular-nums">${{ transaction.amount }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Type</dt>
                            <dd class="mt-1 font-medium">{{ transaction.display_type }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">From balance</dt>
                            <dd class="mt-1 font-medium">{{ transaction.display_from_balance ?? "—" }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">To balance</dt>
                            <dd class="mt-1 font-medium">{{ transaction.display_to_balance ?? "—" }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-muted">Created</dt>
                            <dd class="mt-1 font-medium">{{ formatDate(transaction.created_at) }}</dd>
                        </div>
                    </dl>
                    <p v-else class="mt-5 text-sm text-muted">No transaction to display.</p>
                </section>
            </div>
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import { ArrowLeft } from "@lucide/vue";
import Navigation from "@/components/Navigation.vue";
import DateHelper from "@/Helpers/DateHelper";

export default {
    props: {
        credit: { type: Object, required: true },
        transaction: { type: Object, default: null }
    },

    components: {
        Head,
        Link,
        ArrowLeft,
        Navigation
    },

    methods: {
        formatDate: DateHelper.format
    }
};
</script>
