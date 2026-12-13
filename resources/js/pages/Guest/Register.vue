<template>
    <div class="flex min-h-svh flex-col">
        <Head title="Create an account" />

        <header class="px-5 py-6 sm:px-8">
            <Link href="/" class="inline-flex items-center gap-2 text-xl font-bold tracking-tight" aria-label="PromptEdit home">
                <span class="flex size-8 items-center justify-center rounded-lg bg-ink text-accent" aria-hidden="true">✳</span>
                PromptEdit<span class="-ml-2 text-accent-dark">.</span>
            </Link>
        </header>

        <main class="flex flex-1 items-center justify-center px-5 pb-12 pt-6 sm:px-8">
            <div class="w-full max-w-md">
                <div class="rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-9">
                    <p class="eyebrow">A new place to create</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight">Create your account.</h1>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Bring your ideas to life. Start with a little imagination.</p>

                    <form class="mt-8 flex flex-col gap-5" @submit.prevent="register">
                        <div>
                            <label for="name" class="form-label">Name</label>
                            <input id="name" v-model="name" name="name" type="text" autocomplete="name" placeholder="Your name" class="form-input" required />
                        </div>

                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input id="email" v-model="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" class="form-input" required />
                        </div>

                        <div>
                            <label for="password" class="form-label">Password</label>
                            <input id="password" v-model="password" name="password" type="password" autocomplete="new-password" placeholder="Create a password" class="form-input" required />
                        </div>

                        <button type="submit" :disabled="!canRegister || loading" class="button-primary mt-2 w-full py-3.5">
                            Create account <span aria-hidden="true">→</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-muted">
                        Already have an account?
                        <Link href="/login" class="font-semibold text-ink underline decoration-line underline-offset-4 hover:text-accent-dark">Log in</Link>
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
            name: "",
            email: "",
            password: "",
            loading: false
        };
    },

    computed: {
        canRegister: function(){
            return Boolean(this.name.trim() && this.email.trim() && this.password);
        }
    },

    methods: {
        register: async function(){
            if(!this.canRegister || this.loading){
                return;
            }

            this.loading = true;
            const response = (await AuthService.register(this.name, this.email, this.password)).showErrors();
            this.loading = false;

            if(response.errors){
                return;
            }

            Toast.success("Account created");
            Redirect.to("/dashboard");
        }
    }
};
</script>
