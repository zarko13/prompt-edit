<template>
    <div class="min-h-svh">
        <Head title="Generations" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <CreateGenerationModal ref="createGenerationModal" :sizes="sizes" :qualities="qualities" :max-prompt-length="max_prompt_length" :max-reference-images="max_reference_images" @created="getGenerations" />
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-3xl font-semibold tracking-tight">Generations</h1>
                <button type="button" class="button-primary" @click="$refs.createGenerationModal.open()">
                    <Plus class="size-4" aria-hidden="true" />
                    New generation
                </button>
            </div>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-label="Your generations">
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

                <div v-if="genrations.data.length" class="grid gap-6 border-t border-line p-6 sm:grid-cols-2 xl:grid-cols-3">
                    <Link v-for="generation in genrations.data" :key="generation.id" :href="'/generations/' + generation.id" class="block min-w-0 overflow-hidden rounded-2xl border border-line transition-shadow hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">
                        <div class="flex aspect-square items-center justify-center bg-canvas">
                            <img v-if="generation.has_image" :src="generation.image_url" :alt="limit(generation.prompt)" loading="lazy" class="size-full object-contain" />
                            <ImageIcon v-else class="size-10 text-muted" aria-hidden="true" />
                        </div>
                        <div class="p-5">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="generation.status_class">
                                <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                {{ generation.display_status }}
                            </span>
                            <p class="mt-3 line-clamp-2 min-h-10 text-sm font-medium break-words" :title="generation.prompt">{{ limit(generation.prompt) }}</p>
                            <p class="mt-2 text-xs text-muted">{{ generation.display_size }} · {{ generation.display_quality }}</p>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-line pt-4">
                                <p class="text-xs text-muted">{{ formatDate(generation.created_at) }}</p>
                                <p class="text-sm font-medium break-all tabular-nums">${{ generation.total }}</p>
                            </div>
                        </div>
                    </Link>
                </div>
                <p v-else class="border-t border-line px-6 py-12 text-center text-muted">No generations to display.</p>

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
import { Image as ImageIcon, Plus } from "@lucide/vue";
import CreateGenerationModal from "@/components/Client/CreateGenerationModal.vue";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";
import Str from "@/Helpers/Str";
import Broadcast from "@/Helpers/Broadcast";

export default {
    props: {
        genrations: { type: Object, required: true },
        sizes: { type: Array, required: true },
        qualities: { type: Array, required: true },
        statuses: { type: Array, required: true },
        max_prompt_length: { type: Number, required: true },
        max_reference_images: { type: Number, required: true }
    },

    components: {
        Head,
        Navigation,
        CreateGenerationModal,
        Link,
        ImageIcon,
        Plus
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
        const params = new URLSearchParams(this.$page.url.split("?")[1]);

        if(params.get("create") === "1"){
            this.$refs.createGenerationModal.open();
        }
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
            Redirect.to("/generations", {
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
