<template>
    <div class="min-h-svh">
        <Head title="Credits" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <ClientCredits :credits="credits" />
        </main>
    </div>
</template>

<script>
import { Head } from "@inertiajs/vue3";
import Navigation from "@/components/Navigation.vue";
import ClientCredits from "@/components/Client/Credits.vue";

export default {
    props: {
        credits: {
            type: Object,
            required: true
        }
    },

    components: {
        Head,
        Navigation,
        ClientCredits
    }
};
</script>
