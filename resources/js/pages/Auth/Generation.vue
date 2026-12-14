<template>
    <div class="min-h-svh">
        <Head title="Generation" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <Link href="/generations" class="inline-flex items-center gap-2 text-sm text-muted hover:text-ink">
                <ArrowLeft class="size-4" aria-hidden="true" />
                Back to generations
            </Link>
            <AdminGeneration v-if="user.is_admin" :generation="generation" class="mt-6" />
            <ClientGeneration v-else :generation="generation" class="mt-6" />
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import { ArrowLeft } from "@lucide/vue";
import Navigation from "@/components/Navigation.vue";
import AdminGeneration from "@/components/Admin/Generation.vue";
import ClientGeneration from "@/components/Client/Generation.vue";
import AuthService from "@/Service/AuthService";

export default {
    props: {
        generation: { type: Object, required: true }
    },

    components: {
        Head,
        Link,
        ArrowLeft,
        Navigation,
        AdminGeneration,
        ClientGeneration
    },

    computed: {
        user: function(){
            return AuthService.getUser();
        }
    }
};
</script>
