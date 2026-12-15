<template>
    <div class="min-h-svh">
        <Head :title="'Webhook #' + webhook.id" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <Link href="/admin/webhooks" class="inline-flex items-center gap-2 text-sm text-muted hover:text-ink">
                <ArrowLeft class="size-4" aria-hidden="true" />
                Back to webhooks
            </Link>
            <h1 class="mt-6 text-3xl font-semibold tracking-tight">Webhook #{{ webhook.id }}</h1>

            <section class="mt-8 rounded-2xl border border-line bg-white p-6" aria-label="Webhook details">
                <dl class="grid gap-6 text-sm sm:grid-cols-2 xl:grid-cols-4">
                    <div class="min-w-0">
                        <dt class="text-muted">Reference</dt>
                        <dd class="mt-2 font-medium break-all">{{ webhook.reference }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Type</dt>
                        <dd class="mt-2 font-medium">{{ webhook.display_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Generation</dt>
                        <dd class="mt-2 font-medium">
                            <Link v-if="webhook.generation_id" :href="'/admin/generations/' + webhook.generation_id" class="hover:underline">#{{ webhook.generation_id }}</Link>
                            <span v-else class="text-muted">—</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted">Received</dt>
                        <dd class="mt-2 font-medium">{{ formatDate(webhook.created_at) }}</dd>
                    </div>
                </dl>
            </section>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-labelledby="webhook-payload-heading">
                <h2 id="webhook-payload-heading" class="p-6 text-lg font-semibold tracking-tight">Payload</h2>
                <pre class="max-h-[70vh] overflow-auto border-t border-line bg-canvas p-6 text-xs leading-relaxed sm:text-sm" tabindex="0" aria-label="Webhook payload"><code>{{ formattedPayload }}</code></pre>
            </section>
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
        webhook: { type: Object, required: true }
    },

    components: {
        Head,
        Link,
        ArrowLeft,
        Navigation
    },

    computed: {
        formattedPayload: function(){
            return JSON.stringify(this.webhook.payload, null, 4);
        }
    },

    methods: {
        formatDate: DateHelper.format
    }
};
</script>
