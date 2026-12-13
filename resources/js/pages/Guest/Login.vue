<template>
    <div class="flex min-h-svh flex-col">
        <Head title="Log in" />

        <header class="px-5 py-6 sm:px-8">
            <Link href="/" class="inline-flex items-center gap-2 text-xl font-bold tracking-tight" aria-label="PromptEdit home">
                <span class="flex size-8 items-center justify-center rounded-lg bg-ink text-accent" aria-hidden="true">✳</span>
                PromptEdit<span class="-ml-2 text-accent-dark">.</span>
            </Link>
        </header>

        <main class="flex flex-1 items-center justify-center px-5 pb-12 pt-6 sm:px-8">
            <div class="w-full max-w-md">
                <div class="rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-9">
                    <p class="eyebrow">Your next idea is waiting</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight">Welcome back.</h1>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Log in and pick up where your imagination left off.</p>

                    <form class="mt-8 flex flex-col gap-5" @submit.prevent="login">
                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input id="email" v-model="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" class="form-input" required />
                        </div>

                        <div>
                            <label for="password" class="form-label">Password</label>
                            <input id="password" v-model="password" name="password" type="password" autocomplete="current-password" placeholder="Your password" class="form-input" required />
                        </div>

                        <button type="submit" :disabled="!canLogin || loading" class="button-primary mt-2 w-full py-3.5">
                            Log in <span aria-hidden="true">→</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-muted">
                        Don’t have an account?
                        <Link href="/register" class="font-semibold text-ink underline decoration-line underline-offset-4 hover:text-accent-dark">Register</Link>
                    </p>
                </div>

                <div class="mt-6 text-center">
                    <Link href="/" class="text-sm text-muted hover:text-ink"><span aria-hidden="true">←</span> Back to home</Link>
                </div>
            </div>
        </main>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import AuthService from "@/Service/AuthService";
import Toast from "@/Helpers/Toast";
import Redirect from "@/Helpers/Redirect";

export default {
    components: {
        Head,
        Link
    },

    data() {
        return {
            email: "",
            password: "",
            loading: false
        };
    },

    computed: {
        canLogin: function(){
            return Boolean(this.email.trim() && this.password);
        }
    },

    methods: {
        login: async function(){
            if(!this.canLogin || this.loading){
                return;
            }

            this.loading = true;
            const response = (await AuthService.login(this.email, this.password)).showErrors();
            this.loading = false;

            if(response.errors){
                return;
            }
            
            Redirect.to("/dashboard");
        }
    }
};
</script>
