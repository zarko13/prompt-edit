<template>
    <div @keydown.esc="menuOpen = false">
        <header class="flex items-center justify-between gap-4 border-b border-line bg-white px-5 py-4 lg:hidden">
            <Link href="/" class="flex items-center gap-2 text-lg font-bold tracking-tight" aria-label="PromptEdit home">
                <span class="flex size-8 items-center justify-center rounded-lg bg-ink text-accent" aria-hidden="true">✳</span>
                PromptEdit<span class="-ml-2 text-accent-dark"></span>
            </Link>

            <button type="button" class="button-secondary p-2.5" :aria-expanded="menuOpen" aria-controls="dashboard-navigation" :aria-label="menuOpen ? 'Close navigation' : 'Open navigation'" @click="menuOpen = !menuOpen">
                <X v-if="menuOpen" class="size-5" aria-hidden="true" />
                <Menu v-else class="size-5" aria-hidden="true" />
            </button>
        </header>

        <aside id="dashboard-navigation" class="flex-col border-b border-line bg-white px-5 py-6 lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:w-64 lg:overflow-y-auto lg:border-r lg:border-b-0 lg:py-8" :class="menuOpen ? 'flex' : 'hidden lg:flex'">
            <Link href="/" class="hidden items-center gap-2 px-2 text-xl font-bold tracking-tight lg:flex" aria-label="PromptEdit home">
                <span class="flex size-8 items-center justify-center rounded-lg bg-ink text-accent" aria-hidden="true">✳</span>
                PromptEdit<span class="-ml-2 text-accent-dark">.</span>
            </Link>

            <p class="eyebrow px-3 lg:mt-12">Your workspace</p>

            <nav class="mt-4 flex flex-col gap-2" aria-label="Dashboard navigation">
                <SidebarLink href="/dashboard" @click="menuOpen = false">
                    <LayoutDashboard class="size-5" aria-hidden="true" />
                    Dashboard
                </SidebarLink>

                <template v-if="user.is_admin">
                    <SidebarLink href="/admin/users" @click="menuOpen = false">
                        <Users class="size-5" aria-hidden="true" />
                        Users
                    </SidebarLink>
                    <SidebarLink href="/admin/generations" @click="menuOpen = false">
                        <Images class="size-5" aria-hidden="true" />
                        Generations
                    </SidebarLink>
                    <SidebarLink href="/admin/credits" @click="menuOpen = false">
                        <Wallet class="size-5" aria-hidden="true" />
                        Credits
                    </SidebarLink>
                    <SidebarLink href="/admin/webhooks" @click="menuOpen = false">
                        <Webhook class="size-5" aria-hidden="true" />
                        Webhooks
                    </SidebarLink>
                    <SidebarLink href="/admin/transactions" @click="menuOpen = false">
                        <ArrowLeftRight class="size-5" aria-hidden="true" />
                        Transactions
                    </SidebarLink>
                </template>

                <template v-else>
                    <SidebarLink href="/generations" @click="menuOpen = false">
                        <Images class="size-5" aria-hidden="true" />
                        Generations
                    </SidebarLink>
                    <SidebarLink href="/credits" @click="menuOpen = false">
                        <Wallet class="size-5" aria-hidden="true" />
                        Credits
                    </SidebarLink>
                </template>
            </nav>

            <div class="pt-8 lg:mt-auto">
                <div class="border-t border-line pt-5">
                    <div class="flex min-w-0 items-center gap-3 px-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-canvas text-muted" aria-hidden="true">
                            <UserRound class="size-4" />
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold" :title="user.name">{{ user.name }}</p>
                        </div>
                    </div>

                    <button type="button" class="sidebar-link mt-4" @click="logout">
                        <LogOut class="size-5" aria-hidden="true" />
                        Log out
                    </button>
                </div>
            </div>
        </aside>
    </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";
import { ArrowLeftRight, Images, LayoutDashboard, LogOut, Menu, UserRound, Users, Wallet, Webhook, X } from "@lucide/vue";
import SidebarLink from "@/components/SidebarLink.vue";
import AuthService from "@/Service/AuthService";
import Redirect from "@/Helpers/Redirect";
import Broadcast from "@/Helpers/Broadcast";

export default {
    components: {
        ArrowLeftRight,
        SidebarLink,
        Link,
        Images,
        LayoutDashboard,
        LogOut,
        Menu,
        UserRound,
        Users,
        Wallet,
        Webhook,
        X
    },

    data() {
        return {
            menuOpen: false
        };
    },

    computed: {
        user: function(){
            return AuthService.getUser();
        }
    },

    methods: {
        logout: async function(){
            const response = (await AuthService.logout()).showErrors();

            if(response.errors){
                return;
            }

            Broadcast.leave();
            Redirect.to("/");
        }
    }
};
</script>
