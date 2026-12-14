<template>
    <div class="min-h-svh">
        <Head title="Generations" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <ClientGenerations :generations="genrations" :sizes="sizes" :qualities="qualities" :statuses="statuses" :max-prompt-length="max_prompt_length" :max-reference-images="max_reference_images" />
        </main>
    </div>
</template>

<script>
import { Head } from "@inertiajs/vue3";
import Navigation from "@/components/Navigation.vue";
import ClientGenerations from "@/components/Client/Generations.vue";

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
        ClientGenerations
    }
};
</script>
