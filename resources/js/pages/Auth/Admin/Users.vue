<template>
    <div class="min-h-svh">
        <Head title="Users" />
        <Navigation />

        <main class="px-5 py-10 sm:px-8 sm:py-14 lg:ml-64 lg:px-12">
            <h1 class="text-3xl font-semibold tracking-tight">Users</h1>

            <section class="mt-8 overflow-hidden rounded-2xl border border-line bg-white" aria-label="Users">
                <div class="p-6">
                    <div class="max-w-md">
                        <label for="users-email" class="form-label">Email</label>
                        <input id="users-email" v-model="email" @input="getUsers" type="search" placeholder="Search by email" class="form-input" />
                    </div>
                </div>

                <div class="overflow-x-auto" role="region" aria-label="Users table" tabindex="0">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead class="border-y border-line bg-canvas text-xs text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Name</th>
                                <th scope="col" class="px-6 py-3 font-medium">Email</th>
                                <th scope="col" class="px-6 py-3 font-medium">Registered</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr v-for="user in users.data" :key="user.id">
                                <td class="px-6 py-4 font-medium break-words">{{ user.name }}</td>
                                <td class="px-6 py-4 break-all text-muted">{{ user.email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-muted">{{ formatDate(user.created_at) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="'/admin/users/' + user.id" class="button-secondary" :aria-label="'View details for ' + user.name">Details</Link>
                                </td>
                            </tr>
                            <tr v-if="!users.data.length">
                                <td colspan="4" class="px-6 py-8 text-center text-muted">No users to display.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav v-if="users.last_page > 1" class="flex flex-wrap items-center justify-between gap-4 border-t border-line px-6 py-4" aria-label="Users pagination">
                    <p class="text-sm text-muted">Page {{ users.current_page }} of {{ users.last_page }}</p>
                    <div class="flex gap-3">
                        <Link v-if="users.prev_page_url" :href="users.prev_page_url" :only="['users']" preserve-state preserve-scroll class="button-secondary">Previous</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Previous</button>
                        <Link v-if="users.next_page_url" :href="users.next_page_url" :only="['users']" preserve-state preserve-scroll class="button-secondary">Next</Link>
                        <button v-else type="button" disabled class="button-secondary cursor-not-allowed opacity-50">Next</button>
                    </div>
                </nav>
            </section>
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import { useDebounceFn } from "@vueuse/core";
import Navigation from "@/components/Navigation.vue";
import DateHelper from "@/Helpers/DateHelper";
import Redirect from "@/Helpers/Redirect";

export default {
    props: {
        users: { type: Object, required: true }
    },

    components: {
        Head,
        Link,
        Navigation
    },

    data() {
        const params = new URLSearchParams(this.$page.url.split("?")[1]);

        return {
            email: params.get("email") || ""
        };
    },

    created: function(){
        this.getUsers = useDebounceFn(this.getUsers, 500);
    },

    watch: {
        "$page.url": function(url){
            const params = new URLSearchParams(url.split("?")[1]);
            this.email = params.get("email") || "";
        }
    },

    methods: {
        formatDate: DateHelper.format,

        getUsers: function(){
            Redirect.to("/admin/users", {
                data: {
                    email: this.email
                },
                only: ["users"],
                preserveState: true,
                preserveScroll: true
            });
        }
    }
};
</script>
