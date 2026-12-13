<template>
    <div>
        <p class="eyebrow">Administration</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight break-words sm:text-4xl">Welcome back, {{ user.name }}.</h1>
        <p class="mt-3 text-muted">Your platform, all in one place.</p>

        <div class="mt-10 rounded-3xl border border-line bg-white px-6 py-16 text-center sm:px-10 sm:py-20">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-ink text-3xl text-accent" aria-hidden="true">✳</span>
            <h2 class="mt-6 text-2xl font-semibold tracking-tight">Platform overview</h2>
            <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">This is your space for an overview of users and generations.</p>
        </div>
    </div>
</template>

<script>
import AuthService from "@/Service/AuthService";

export default {
    computed: {
        user: function(){
            return AuthService.getUser();
        }
    }
};
</script>
