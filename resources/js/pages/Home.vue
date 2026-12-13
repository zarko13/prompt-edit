<template>
    <div>
        <Head title="Create something you imagined" />

        <header class="border-b border-line bg-canvas">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-5 sm:px-8">
                <Link href="/" class="flex shrink-0 items-center gap-2 text-lg font-bold tracking-tight sm:text-xl" aria-label="PromptEdit home">
                    <span class="flex size-7 items-center justify-center rounded-lg bg-ink text-accent sm:size-8" aria-hidden="true">✳</span>
                    PromptEdit<span class="-ml-2 text-accent-dark">.</span>
                </Link>

                <nav class="hidden items-center gap-8 text-sm font-medium md:flex" aria-label="Main navigation">
                    <a href="#inspiration" class="hover:text-accent-dark">Inspiration</a>
                    <a href="#how-it-works" class="hover:text-accent-dark">How it works</a>
                </nav>

                <nav class="flex shrink-0 items-center gap-3 text-sm font-semibold whitespace-nowrap" aria-label="Account">
                    <Link v-if="user" href="/dashboard" class="button-dark">Dashboard <span aria-hidden="true">↗</span></Link>
                    <template v-else>
                        <Link href="/login" class="hover:text-accent-dark">Log in</Link>
                        <Link href="/register" class="button-dark px-3 sm:px-4">Register</Link>
                    </template>
                </nav>
            </div>
        </header>

        <main>
            <section class="home-hero relative isolate overflow-hidden px-5 pb-20 pt-20 text-center sm:px-8 sm:pb-24 sm:pt-24">
                <div class="hero-images pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                    <img src="/images/home/landscape.jpg" alt="" class="hero-image hero-image-one" />
                    <img src="/images/home/architecture.jpg" alt="" class="hero-image hero-image-two" />
                    <img src="/images/home/nature.jpg" alt="" class="hero-image hero-image-three" />
                    <img src="/images/home/fashion.jpg" alt="" class="hero-image hero-image-four" />
                </div>

                <div class="mx-auto flex max-w-4xl flex-col items-center">
                    <p class="inline-flex items-center gap-2 rounded-full border border-accent-dark/25 bg-white/85 px-4 py-2 text-xs font-medium sm:text-sm">
                        <span class="size-2 rounded-full bg-accent-dark" aria-hidden="true"></span>
                        Your imagination. A whole new canvas.
                    </p>

                    <h1 class="mt-8 text-[clamp(3.2rem,7.5vw,6.8rem)] leading-[1.02] font-bold tracking-[-0.065em]">
                        Big ideas.<br />
                        <span class="hero-highlight">Beautiful images.</span>
                    </h1>

                    <p class="mt-7 max-w-xl text-base leading-relaxed text-muted sm:text-xl">
                        Turn the picture in your head into something real.
                        Describe it, add a reference, and make it yours.
                    </p>

                    <div class="mt-9 flex flex-wrap justify-center gap-3">
                        <Link :href="startUrl" class="button-primary px-7 py-4">
                            Start creating <span aria-hidden="true">→</span>
                        </Link>
                        <a href="#inspiration" class="button-secondary px-7 py-4">Find inspiration</a>
                    </div>

                    <div class="mt-10 flex flex-wrap justify-center gap-x-6 gap-y-2 text-xs text-muted sm:text-sm">
                        <span><span class="mr-1 text-accent-dark" aria-hidden="true">✓</span> Text to image</span>
                        <span><span class="mr-1 text-accent-dark" aria-hidden="true">✓</span> Reference images</span>
                        <span><span class="mr-1 text-accent-dark" aria-hidden="true">✓</span> Your choice of format</span>
                    </div>
                </div>
            </section>

            <section id="inspiration" class="scroll-mt-8 border-y border-line bg-white px-5 py-16 sm:px-8 sm:py-20">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
                        <div>
                            <p class="eyebrow">A little inspiration</p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">What will you imagine?</h2>
                        </div>
                        <p class="max-w-xs text-sm leading-relaxed text-muted">A place, a mood, a different perspective.<br />Every image starts with an idea.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-x-3 gap-y-6 sm:gap-5 lg:grid-cols-4">
                        <figure v-for="image in inspiration" :key="image.title" class="group">
                            <div class="overflow-hidden rounded-2xl bg-canvas">
                                <img :src="image.src" :alt="image.alt" width="600" height="750" loading="lazy" class="aspect-[4/5] w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-105" />
                            </div>
                            <figcaption class="flex flex-col items-start gap-1 pt-4 text-sm xl:flex-row xl:items-center xl:justify-between">
                                <span class="font-semibold">{{ image.title }}</span>
                                <span class="text-xs text-muted">{{ image.category }}</span>
                            </figcaption>
                        </figure>
                    </div>
                    <p class="mt-6 text-xs text-muted">Inspiration photography from Unsplash.</p>
                </div>
            </section>

            <section id="how-it-works" class="scroll-mt-8 px-5 py-16 sm:px-8 sm:py-24">
                <div class="mx-auto max-w-7xl">
                    <div class="max-w-xl">
                        <p class="eyebrow">Less setup. More creating.</p>
                        <h2 class="mt-3 text-3xl font-semibold tracking-tight sm:text-5xl">From a thought<br />to your next creation.</h2>
                    </div>

                    <div class="mt-12 grid gap-8 md:grid-cols-3 md:gap-12">
                        <div v-for="step in steps" :key="step.number" class="border-t border-line pt-6">
                            <span class="flex size-10 items-center justify-center rounded-full bg-accent text-sm font-semibold">{{ step.number }}</span>
                            <h3 class="mt-5 text-xl font-semibold tracking-tight">{{ step.title }}</h3>
                            <p class="mt-3 max-w-sm text-sm leading-7 text-muted">{{ step.description }}</p>
                        </div>
                    </div>

                    <div class="mt-16 flex flex-col items-start justify-between gap-6 rounded-3xl bg-ink p-8 text-white sm:flex-row sm:items-center sm:p-10">
                        <div>
                            <h3 class="text-2xl font-semibold tracking-tight sm:text-3xl">Give that idea a place to start.</h3>
                            <p class="mt-2 text-sm text-white/65">Your next image is one prompt away.</p>
                        </div>
                        <Link :href="startUrl" class="button-primary shrink-0 px-6 py-4">Let’s create <span aria-hidden="true">↗</span></Link>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-line px-5 py-7 sm:px-8">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 text-sm">
                <span class="font-semibold">PromptEdit<span class="text-accent-dark">.</span></span>
                <span class="text-muted">A little imagination goes a long way.</span>
            </div>
        </footer>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import AuthService from "@/Service/AuthService";

export default {
    components: {
        Head,
        Link
    },

    data() {
        return {
            inspiration: [
                { title: "Somewhere extraordinary", category: "Landscape", src: "/images/home/landscape.jpg", alt: "A mountain cabin reflected in a still alpine lake" },
                { title: "A fresh perspective", category: "Architecture", src: "/images/home/architecture.jpg", alt: "Sculptural white architecture against a blue sky" },
                { title: "Out of the ordinary", category: "Editorial", src: "/images/home/fashion.jpg", alt: "A fashion scene on a city shopping street" },
                { title: "A slower kind of moment", category: "Nature", src: "/images/home/nature.jpg", alt: "Golden sunlight over layers of mountain ridges" }
            ],
            steps: [
                { number: "01", title: "Start with an idea", description: "Describe what you want to see. A few words or a detailed scene — the direction is yours." },
                { number: "02", title: "Make it your own", description: "Add reference images, choose a format, and set the quality. See the estimated cost before you create." },
                { number: "03", title: "Bring it to life", description: "Generate your image and see where your imagination takes you. Keep creating as your ideas evolve." }
            ]
        };
    },

    computed: {
        user: function(){
            return AuthService.getUser();
        },

        startUrl: function(){
            return this.user ? "/dashboard" : "/register";
        }
    }
};
</script>
