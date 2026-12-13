<template>
    <div @keydown.esc="menuOpen = false">
        <header class="flex items-center justify-between gap-4 border-b border-line bg-white px-5 py-4 lg:hidden">
            <Link href="/" class="flex items-center gap-2 text-lg font-bold tracking-tight" aria-label="PromptEdit home">
                <span class="flex size-8 items-center justify-center rounded-lg bg-ink text-accent" aria-hidden="true">✳</span>
                PromptEdit<span class="-ml-2 text-accent-dark">.</span>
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
                <Link href="/dashboard" class="sidebar-link sidebar-link-active" aria-current="page" @click="menuOpen = false">
                    <LayoutDashboard class="size-5" aria-hidden="true" />
                    Dashboard
                </Link>

                <template v-if="user.is_admin">
                    <button type="button" disabled class="sidebar-link">
                        <Users class="size-5" aria-hidden="true" />
                        Users
                    </button>
                    <button type="button" disabled class="sidebar-link">
                        <Images class="size-5" aria-hidden="true" />
                        Generations
                    </button>
                </template>

                <template v-else>
                    <button type="button" disabled class="sidebar-link">
                        <Images class="size-5" aria-hidden="true" />
                        My generations
                    </button>
                    <button type="button" disabled class="sidebar-link">
                        <Wallet class="size-5" aria-hidden="true" />
                        Balance
                    </button>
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
import { Images, LayoutDashboard, LogOut, Menu, UserRound, Users, Wallet, X } from "@lucide/vue";
import AuthService from "@/Service/AuthService";
import Toast from "@/Helpers/Toast";
import Redirect from "@/Helpers/Redirect";

export default {
    components: {
        Link,
        Images,
        LayoutDashboard,
        LogOut,
        Menu,
        UserRound,
        Users,
        Wallet,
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
            
            Redirect.to("/");
        }
    }
};
</script>
