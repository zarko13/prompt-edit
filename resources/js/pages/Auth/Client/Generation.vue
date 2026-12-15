<template>
    <div class="min-h-svh">
        <Head title="Generation" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <Link href="/generations" class="inline-flex items-center gap-2 text-sm text-muted hover:text-ink">
                <ArrowLeft class="size-4" aria-hidden="true" />
                Back to generations
            </Link>
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-3xl font-semibold tracking-tight">Generation</h1>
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
                        <div class="border-t border-line pt-5">
                            <dt class="text-muted">Cost</dt>
                            <dd class="mt-2 text-2xl font-semibold break-all tabular-nums">${{ generation.total }}</dd>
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

    mounted: function(){
        Broadcast.listen("generation.updated", this.refreshGeneration);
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
