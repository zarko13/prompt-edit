<template>
    <div class="min-h-svh">
        <Head title="Dashboard" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <AdminDashboard v-if="user.is_admin" />
            <ClientDashboard v-else />
        </main>
    </div>
</template>

<script>
import { Head } from "@inertiajs/vue3";
import Navigation from "@/components/Navigation.vue";
import AdminDashboard from "@/components/Admin/Dashboard.vue";
import ClientDashboard from "@/components/Client/Dashboard.vue";
import AuthService from "@/Service/AuthService";

export default {
    components: {
        Head,
        Navigation,
        AdminDashboard,
        ClientDashboard
    },

    computed: {
        user: function(){
            return AuthService.getUser();
        }
    }
};
</script>
