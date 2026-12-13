<template>
    <div>
        <p class="eyebrow">Your workspace</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight break-words sm:text-4xl">Welcome back, {{ user.name }}.</h1>
        <p class="mt-3 text-muted">A little imagination. Something entirely yours.</p>

        <div class="mt-10 rounded-3xl border border-line bg-white px-6 py-16 text-center sm:px-10 sm:py-20">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-accent text-3xl text-ink" aria-hidden="true">✳</span>
            <h2 class="mt-6 text-2xl font-semibold tracking-tight">A blank canvas. Endless possibilities.</h2>
            <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">This is your space to bring ideas to life. Your creations will live here.</p>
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
